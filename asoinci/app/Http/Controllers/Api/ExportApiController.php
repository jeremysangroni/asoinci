<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ExportDataRequest;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Maatwebsite\Excel\Facades\Excel;

class ExportApiController extends Controller
{
    /**
     * Endpoint principal para consulta y exportación de datos de taquilla (tabla CSV).
     * Soporta formato JSON (con paginación y sumatorias) y descarga de archivos (CSV, XLS, XLSX).
     */
    public function getData(ExportDataRequest $request)
    {
        $client = $request->attributes->get('api_client');
        $desde = $request->input('fecha_desde');
        $hasta = $request->input('fecha_hasta');
        $format = strtolower($request->input('format', 'json'));

        // Construir la consulta con filtros
        $query = DB::table('CSV')
            ->whereBetween('fecha', [$desde, $hasta]);

        if ($request->filled('ciudad')) {
            $query->where('ciudad', $request->input('ciudad'));
        }
        if ($request->filled('circuito')) {
            $query->where('circuito', $request->input('circuito'));
        }
        if ($request->filled('cine')) {
            $query->where('cine', $request->input('cine'));
        }
        if ($request->filled('pelicula')) {
            $query->where('pelicula', 'like', '%' . $request->input('pelicula') . '%');
        }

        // Caso 1: Exportación directa en CSV (optimizado con streaming para cero saturación de memoria)
        if ($format === 'csv') {
            return $this->exportStreamingCsv($query, $desde, $hasta);
        }

        // Caso 2: Exportación en Excel (XLS / XLSX)
        if (in_array($format, ['xls', 'xlsx'])) {
            return $this->exportExcelFile($query, $desde, $hasta, $format);
        }

        // Caso 3: Formato JSON estándar para consumo API REST
        return $this->respondJson($query, $request, $client, $desde, $hasta);
    }

    /**
     * Retorna respuesta en formato JSON con métricas, agregados y paginación segura.
     */
    private function respondJson($query, $request, $client, $desde, $hasta)
    {
        // Calcular agregados generales (Total Records, Total Gross, Total Adm)
        $statsQuery = clone $query;
        $stats = $statsQuery->selectRaw('COUNT(*) as total_records, COALESCE(SUM(gross), 0) as total_gross, COALESCE(SUM(adm), 0) as total_adm')->first();

        $totalRecords = (int) $stats->total_records;
        $perPage = (int) $request->input('per_page', 100);
        $page = (int) $request->input('page', 1);
        $totalPages = $totalRecords > 0 ? (int) ceil($totalRecords / $perPage) : 0;
        $offset = ($page - 1) * $perPage;

        $rows = (clone $query)
            ->orderBy('fecha', 'asc')
            ->offset($offset)
            ->limit($perPage)
            ->get();

        $items = $rows->map(function ($row) {
            return [
                'ciudad'   => $row->ciudad,
                'fecha'    => $row->fecha,
                'circuito' => $row->circuito,
                'cine'     => $row->cine,
                'sala'     => (int) $row->sala,
                'pelicula' => $row->pelicula,
                'pantalla' => $row->pantalla,
                'idioma'   => $row->idioma,
                'funcion'  => $row->funcion,
                'gross'    => (float) $row->gross,
                'adm'      => (int) $row->adm,
            ];
        });

        return response()->json([
            'status'     => 'success',
            'code'       => 200,
            'client'     => [
                'empresa'  => $client ? $client->empresa : null,
                'contacto' => $client ? $client->contacto : null,
            ],
            'filters'    => [
                'fecha_desde' => $desde,
                'fecha_hasta' => $hasta,
                'ciudad'      => $request->input('ciudad'),
                'circuito'    => $request->input('circuito'),
                'cine'        => $request->input('cine'),
                'pelicula'    => $request->input('pelicula'),
            ],
            'summary'    => [
                'total_records' => $totalRecords,
                'total_gross'   => (float) $stats->total_gross,
                'total_adm'     => (int) $stats->total_adm,
            ],
            'pagination' => [
                'current_page'  => $page,
                'per_page'      => $perPage,
                'total_pages'   => $totalPages,
                'total_records' => $totalRecords,
                'has_more'      => $page < $totalPages,
            ],
            'data'       => $items,
        ], 200, [
            'Content-Type' => 'application/json; charset=utf-8'
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    /**
     * Genera descarga streaming de archivo CSV sin saturar memoria RAM.
     */
    private function exportStreamingCsv($query, $desde, $hasta)
    {
        $fileName = "Asoinci_Export_{$desde}_al_{$hasta}.csv";

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0'
        ];

        return new StreamedResponse(function () use ($query) {
            $handle = fopen('php://output', 'w');
            
            // BOM UTF-8 para compatibilidad nativa con Excel
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Encabezados del CSV
            fputcsv($handle, [
                'Ciudad', 'Fecha', 'Circuito', 'Cine', 'Sala', 'Película', 'Pantalla', 'Idioma', 'Función', 'Gross', 'Adm'
            ], ';');

            // Procesar por bloques de 1000 registros para evitar colapso de memoria
            (clone $query)->orderBy('fecha', 'asc')->chunk(1000, function ($records) use ($handle) {
                foreach ($records as $row) {
                    fputcsv($handle, [
                        $row->ciudad,
                        $row->fecha,
                        $row->circuito,
                        $row->cine,
                        $row->sala,
                        $row->pelicula,
                        $row->pantalla,
                        $row->idioma,
                        $row->funcion,
                        $row->gross,
                        $row->adm
                    ], ';');
                }
            });

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Genera descarga en formato Excel (.xls / .xlsx) con estilos idénticos al sistema web.
     */
    private function exportExcelFile($query, $desde, $hasta, $format)
    {
        $data = (clone $query)->orderBy('fecha', 'asc')->get();

        $exportData = [];
        foreach ($data as $row) {
            $exportData[] = [
                'Ciudad'   => $row->ciudad,
                'Fecha'    => $row->fecha,
                'Circuito' => $row->circuito,
                'Cine'     => $row->cine,
                'Sala'     => $row->sala,
                'Película' => $row->pelicula,
                'Pantalla' => $row->pantalla,
                'Idioma'   => $row->idioma,
                'Función'  => $row->funcion,
                'Gross'    => $row->gross,
                'Adm'      => $row->adm,
            ];
        }

        $fileName = "Asoinci_Excel_{$desde}_al_{$hasta}";

        return Excel::create($fileName, function ($excel) use ($exportData) {
            $excel->sheet('Data', function ($sheet) use ($exportData) {
                $sheet->row(1, [
                    'Ciudad', 'Fecha', 'Circuito', 'Cine', 'Sala', 'Película', 'Pantalla', 'Idioma', 'Función', 'Gross', 'Adm'
                ]);
                $sheet->row(1, function ($row) {
                    $row->setBackground('#c2d975');
                    $row->setAlignment('center');
                    $row->setFontWeight('bold');
                });
                $sheet->fromArray($exportData, null, 'A2', false, false);
            });
        })->download($format);
    }
}
