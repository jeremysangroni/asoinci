@extends('layouts.admin')

<style>
.tooltip {
	pointer-events: none !important;
}
.tooltip-inner {
	max-width: 260px;
	text-align: center;
	font-size: 0.82rem;
	padding: 6px 10px;
	box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
</style>

@section('content')
<div class="content-wrapper">
	<div class="container-fluid">
		<!-- Page Header -->
		<div class="row align-items-center mb-4">
			<div class="col">
				<h4 class="mb-1 font-weight-bold">
					<i class="fa fa-key text-primary mr-2"></i>Accesos API & Empresas
				</h4>
				<p class="text-muted small mb-0">Administración de credenciales seguras (API Keys) para la integración y consulta externa de datos de taquilla.</p>
			</div>
			<div class="col-auto">
				<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#newApiKeyModal" style="color: #ffffff;">
					<i class="fa fa-plus-circle mr-1"></i> Nueva Empresa / API Key
				</button>
			</div>
		</div>

		<!-- Alerta destacada cuando se genera una nueva API Key -->
		@if(Session::has('new_api_key'))
		<div class="card border-success mb-4 shadow-sm" style="border-left: 5px solid #28a745;">
			<div class="card-body">
				<div class="d-flex align-items-center mb-2">
					<i class="fa fa-shield text-success fa-2x mr-3"></i>
					<div>
						<h5 class="card-title text-success font-weight-bold mb-0">¡Nueva API Key Generada para: {{ Session::get('new_api_company') }}!</h5>
						<small class="text-danger font-weight-bold">
							<i class="fa fa-exclamation-triangle"></i> Por seguridad, esta es la única vez que se mostrará la clave completa. Cópiala y guárdala ahora.
						</small>
					</div>
				</div>
				<div class="input-group my-3">
					<input type="text" class="form-control font-weight-bold" id="generatedApiKeyInput" value="{{ Session::get('new_api_key') }}" readonly style="background-color: #f8f9fa; font-family: monospace; font-size: 1.1rem; color: #155724;">
					<div class="input-group-append">
						<button class="btn btn-success" type="button" onclick="copyGeneratedKey()">
							<i class="fa fa-copy mr-1"></i> Copiar Clave
						</button>
					</div>
				</div>
				<div class="bg-light p-3 rounded border">
					<small class="font-weight-bold text-dark d-block mb-1"><i class="fa fa-terminal mr-1"></i> Ejemplo de consulta cURL para la empresa:</small>
					<code style="font-size: 0.85rem; color: #0056b3; word-break: break-all;">
						curl -H "Authorization: Bearer {{ Session::get('new_api_key') }}" "{{ url('/api/v1/csv-data?fecha_desde=2024-01-01&fecha_hasta=2024-01-15') }}"
					</code>
				</div>
			</div>
		</div>
		@endif

		<!-- Tabla de Empresas y Accesos -->
		<div class="card shadow-sm">
			<div class="card-header bg-white d-flex justify-content-between align-items-center">
				<span class="font-weight-bold text-secondary">
					<i class="fa fa-list mr-1"></i> Empresas con Acceso Registrado ({{ $apiKeys->count() }})
				</span>
				<button class="btn btn-outline-info btn-sm" data-toggle="modal" data-target="#apiDocsModal">
					<i class="fa fa-book mr-1"></i> Documentación de la API
				</button>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover mb-0">
						<thead class="thead-light text-center">
							<tr>
								<th>Empresa</th>
								<th>Contacto</th>
								<th>Identificador Clave</th>
								<th>Estado</th>
								<th>Último Uso</th>
								<th>Acciones</th>
							</tr>
						</thead>
						<tbody>
							@forelse($apiKeys as $key)
							<tr>
								<td class="align-middle font-weight-bold">
									<i class="fa fa-building-o text-muted mr-1"></i> {{ $key->empresa }}
								</td>
								<td class="align-middle text-center">
									@if($key->contacto)
										<div>{{ $key->contacto }}</div>
									@endif
									@if($key->email)
										<small class="text-muted"><i class="fa fa-envelope-o mr-1"></i>{{ $key->email }}</small>
									@endif
									@if(!$key->contacto && !$key->email)
										<span class="text-muted">-</span>
									@endif
								</td>
								<td class="align-middle text-center">
									<span class="badge badge-secondary p-2" style="font-family: monospace; font-size: 0.85rem;">
										{{ $key->key_prefix }}
									</span>
								</td>
								<td class="align-middle text-center">
									@if($key->isActive())
										<span class="badge badge-success px-2 py-1">
											<i class="fa fa-check-circle mr-1"></i> ACTIVO
										</span>
									@else
										<span class="badge badge-danger px-2 py-1">
											<i class="fa fa-ban mr-1"></i> REVOCADO
										</span>
									@endif
								</td>
								<td class="align-middle text-center">
									@if($key->last_used_at)
										<div>{{ $key->last_used_at->format('d/m/Y H:i') }}</div>
										<small class="text-muted"><i class="fa fa-globe mr-1"></i>IP: {{ $key->last_used_ip }}</small>
									@else
										<small class="text-muted font-italic">Sin actividad aún</small>
									@endif
								</td>
								<td class="align-middle text-center">
									<div class="btn-group" role="group">
										<!-- Botón Activar / Revocar -->
										<form action="{{ route('api_keys.toggle_status') }}" method="POST" style="display:inline-block; margin: 0 2px;">
											{{ csrf_field() }}
											<input type="hidden" name="id" value="{{ $key->id }}">
											@if($key->isActive())
												<button type="submit" class="btn btn-sm btn-outline-warning" data-toggle="tooltip" data-container="body" data-boundary="window" data-placement="top" title="Pausar / Revocar: Desactiva temporalmente el acceso sin borrar la clave ni los datos de la empresa." onclick="return confirm('¿Deseas revocar el acceso a esta empresa? Su API Key dejará de funcionar de inmediato.');">
													<i class="fa fa-pause" style="pointer-events: none;"></i>
												</button>
											@else
												<button type="submit" class="btn btn-sm btn-outline-success" data-toggle="tooltip" data-container="body" data-boundary="window" data-placement="top" title="Reactivar: Vuelve a habilitar las consultas de esta empresa con su clave actual." onclick="return confirm('¿Deseas reactivar el acceso a esta empresa?');">
													<i class="fa fa-play" style="pointer-events: none;"></i>
												</button>
											@endif
										</form>

										<!-- Botón Regenerar Clave -->
										<form action="{{ route('api_keys.regenerate') }}" method="POST" style="display:inline-block; margin: 0 2px;">
											{{ csrf_field() }}
											<input type="hidden" name="id" value="{{ $key->id }}">
											<button type="submit" class="btn btn-sm btn-outline-info" data-toggle="tooltip" data-container="body" data-boundary="window" data-placement="top" title="Regenerar Clave: Emite una nueva API Key si la actual se extravió o fue filtrada (invalida la clave anterior)." onclick="return confirm('¿Regenerar clave? La clave anterior quedará invalidada inmediatamente y se generará una nueva.');">
												<i class="fa fa-refresh" style="pointer-events: none;"></i>
											</button>
										</form>

										<!-- Botón Eliminar -->
										<form action="{{ route('api_keys.destroy') }}" method="POST" style="display:inline-block; margin: 0 2px;">
											{{ csrf_field() }}
											<input type="hidden" name="id" value="{{ $key->id }}">
											<button type="submit" class="btn btn-sm btn-outline-danger" data-toggle="tooltip" data-container="body" data-boundary="window" data-placement="top" title="Eliminar: Borra definitivamente a esta empresa y cancela su acceso para siempre." onclick="return confirm('¿Seguro que deseas eliminar definitivamente el acceso de esta empresa? Esta acción no se puede deshacer.');">
												<i class="fa fa-trash" style="pointer-events: none;"></i>
											</button>
										</form>
									</div>
								</td>
							</tr>
							@empty
							<tr>
								<td colspan="7" class="text-center py-4 text-muted">
									<i class="fa fa-info-circle fa-2x mb-2 d-block text-secondary"></i>
									Aún no hay empresas con acceso API registrado.<br>
									Haz clic en <strong>"Nueva Empresa / API Key"</strong> para emitir la primera credencial.
								</td>
							</tr>
							@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<!-- MODAL: NUEVA EMPRESA / API KEY -->
	<div class="modal fade" id="newApiKeyModal" tabindex="-1" role="dialog" aria-labelledby="newApiKeyModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<form action="{{ route('api_keys.store') }}" method="POST">
					{{ csrf_field() }}
					<div class="modal-header">
						<h5 class="modal-title font-weight-bold" id="newApiKeyModalLabel">
							<i class="fa fa-plus-circle text-primary mr-1"></i> Nueva Empresa / Generar API Key
						</h5>
						<button class="close" type="button" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">
						<div class="form-group">
							<label for="empresa" class="font-weight-bold">Nombre de la Empresa / Cliente: <span class="text-danger">*</span></label>
							<input type="text" name="empresa" id="empresa" class="form-control text-uppercase" style="text-transform: uppercase;" placeholder="EJ: CINES UNIDOS, CINEX, DISTRIBUIDORA..." oninput="this.value = this.value.toUpperCase()" required>
						</div>
						<div class="form-group">
							<label for="contacto">Persona de Contacto / Encargado Técnico:</label>
							<input type="text" name="contacto" id="contacto" class="form-control text-uppercase" style="text-transform: uppercase;" placeholder="EJ: ING. JUAN PÉREZ" oninput="this.value = this.value.toUpperCase()">
						</div>
						<div class="form-group">
							<label for="email">Correo Electrónico:</label>
							<input type="email" name="email" id="email" class="form-control text-uppercase" style="text-transform: uppercase;" placeholder="CONTACTO@EMPRESA.COM" oninput="this.value = this.value.toUpperCase()">
						</div>
					</div>
					<div class="modal-footer">
						<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
						<button class="btn btn-primary" type="submit">
							<i class="fa fa-key mr-1"></i> Generar API Key
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- MODAL: DOCUMENTACIÓN DE LA API -->
	<div class="modal fade" id="apiDocsModal" tabindex="-1" role="dialog" aria-labelledby="apiDocsModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
			<div class="modal-content shadow-lg border-0" style="border-radius: 12px;">
				<div class="modal-header bg-dark text-white py-3 align-items-center">
					<h5 class="modal-title font-weight-bold mb-0" id="apiDocsModalLabel">
						<i class="fa fa-book text-info mr-2"></i> Documentación de la API - ASOINCI
					</h5>
					<div class="ml-auto d-flex align-items-center">
						<button type="button" class="btn btn-danger btn-sm mr-3 font-weight-bold" onclick="exportDocsToPdf()">
							<i class="fa fa-file-pdf-o mr-1"></i> Exportar en PDF
						</button>
						<button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
				</div>
				<div class="modal-body p-4" id="printableApiDocs">
					<div class="border-bottom pb-3 mb-3 text-center d-none d-print-block print-header">
						<h3 style="color: #1a4d2e; font-weight: bold; margin-bottom: 2px;">ASOINCI a.c.</h3>
						<h5 style="color: #555; margin-bottom: 0;">Manual Técnico de Integración de API Taquilla (v1)</h5>
						<small class="text-muted">Documento para consumo de empresas y clientes externos</small>
						<hr style="margin-top: 15px; margin-bottom: 15px;">
					</div>

					<h5 class="font-weight-bold text-dark border-bottom pb-2">1. Información General y Endpoint Base</h5>
					<p class="text-muted small mb-2">La API permite a las empresas consultar y exportar datos históricos y diarios de recaudación de taquilla centralizada en ASOINCI.</p>
					<div class="bg-light p-2 rounded border mb-3">
						<strong>URL del Endpoint:</strong> <code>{{ url('/api/v1/csv-data') }}</code><br>
						<strong>Métodos HTTP soportados:</strong> <span class="badge badge-success">GET</span> y <span class="badge badge-primary">POST</span>
					</div>

					<h5 class="font-weight-bold text-dark border-bottom pb-2 mt-4">2. Autenticación Obligatoria</h5>
					<p class="small text-muted mb-2">Toda petición debe incluir la API Key proporcionada por ASOINCI en una de las siguientes cabeceras HTTP:</p>
					<div class="bg-light p-2 rounded border mb-3">
						<code>Authorization: Bearer &lt;TU_API_KEY&gt;</code> <small class="text-muted">(Estándar recomendado)</small><br>
						<code>X-API-KEY: &lt;TU_API_KEY&gt;</code>
					</div>

					<h5 class="font-weight-bold text-dark border-bottom pb-2 mt-4">3. Parámetros de Consulta</h5>
					<div class="table-responsive mb-3">
						<table class="table table-sm table-bordered small">
							<thead class="thead-light">
								<tr>
									<th>Parámetro</th>
									<th>Tipo</th>
									<th>Obligatorio</th>
									<th>Descripción</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td><code>fecha_desde</code></td>
									<td>String (YYYY-MM-DD)</td>
									<td><span class="badge badge-danger">Requerido</span></td>
									<td>Fecha de inicio del rango (ej: <code>2024-01-01</code>).</td>
								</tr>
								<tr>
									<td><code>fecha_hasta</code></td>
									<td>String (YYYY-MM-DD)</td>
									<td><span class="badge badge-danger">Requerido</span></td>
									<td>Fecha fin del rango (posterior o igual a <code>fecha_desde</code>).</td>
								</tr>
								<tr>
									<td><code>format</code></td>
									<td>String</td>
									<td>Opcional</td>
									<td>Formato de respuesta: <code>json</code> (por defecto), <code>csv</code>, <code>xls</code>, <code>xlsx</code>.</td>
								</tr>
								<tr>
									<td><code>ciudad</code></td>
									<td>String</td>
									<td>Opcional</td>
									<td>Filtrar por ciudad (ej: <code>CARACAS</code>, <code>VALENCIA</code>).</td>
								</tr>
								<tr>
									<td><code>circuito</code></td>
									<td>String</td>
									<td>Opcional</td>
									<td>Filtrar por circuito (ej: <code>CINES UNIDOS</code>, <code>CINEX</code>).</td>
								</tr>
								<tr>
									<td><code>cine</code></td>
									<td>String</td>
									<td>Opcional</td>
									<td>Filtrar por cine específico.</td>
								</tr>
								<tr>
									<td><code>pelicula</code></td>
									<td>String</td>
									<td>Opcional</td>
									<td>Filtrar por título de película (coincidencia parcial).</td>
								</tr>
								<tr>
									<td><code>per_page</code></td>
									<td>Integer</td>
									<td>Opcional</td>
									<td>Registros por página en JSON (por defecto 100, máx 1000).</td>
								</tr>
								<tr>
									<td><code>page</code></td>
									<td>Integer</td>
									<td>Opcional</td>
									<td>Número de página a solicitar (por defecto 1).</td>
								</tr>
							</tbody>
						</table>
					</div>

					<h5 class="font-weight-bold text-dark border-bottom pb-2 mt-4">4. Ejemplo de Uso con Método GET (Parámetros en URL)</h5>
					<p class="small text-muted mb-2">Ideal para consultas directas, navegadores, scripts sencillos o herramientas como Power BI / Excel:</p>
					
					<div class="card mb-3 bg-light border">
						<div class="card-header bg-secondary text-white py-1 small font-weight-bold">cURL (GET)</div>
						<div class="card-body p-2">
							<pre class="mb-0" style="font-size: 0.8rem; color: #1e3a8a;"><code>curl -X GET "{{ url('/api/v1/csv-data?fecha_desde=2024-01-01&fecha_hasta=2024-01-15&per_page=100&format=json') }}" \
  -H "Authorization: Bearer TU_API_KEY" \
  -H "Accept: application/json"</code></pre>
						</div>
					</div>

					<div class="card mb-3 bg-light border">
						<div class="card-header bg-secondary text-white py-1 small font-weight-bold">JavaScript / Fetch (GET)</div>
						<div class="card-body p-2">
							<pre class="mb-0" style="font-size: 0.8rem; color: #1e3a8a;"><code>const url = "{{ url('/api/v1/csv-data') }}?fecha_desde=2024-01-01&fecha_hasta=2024-01-15&per_page=100";

fetch(url, {
  method: "GET",
  headers: {
    "Authorization": "Bearer TU_API_KEY",
    "Accept": "application/json"
  }
})
.then(response => response.json())
.then(data => console.log(data))
.catch(error => console.error("Error:", error));</code></pre>
						</div>
					</div>

					<h5 class="font-weight-bold text-dark border-bottom pb-2 mt-4">5. Ejemplo de Uso con Método POST (Payload en Body JSON)</h5>
					<p class="small text-muted mb-2">Ideal para sistemas empresariales, microservicios y ERPs que prefieren enviar los filtros en el cuerpo de la petición:</p>

					<div class="card mb-3 bg-light border">
						<div class="card-header bg-secondary text-white py-1 small font-weight-bold">cURL (POST con Body JSON)</div>
						<div class="card-body p-2">
							<pre class="mb-0" style="font-size: 0.8rem; color: #1e3a8a;"><code>curl -X POST "{{ url('/api/v1/csv-data') }}" \
  -H "Authorization: Bearer TU_API_KEY" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "fecha_desde": "2024-01-01",
    "fecha_hasta": "2024-01-15",
    "per_page": 100,
    "format": "json"
  }'</code></pre>
						</div>
					</div>

					<div class="card mb-3 bg-light border">
						<div class="card-header bg-secondary text-white py-1 small font-weight-bold">Python (Requests - POST)</div>
						<div class="card-body p-2">
							<pre class="mb-0" style="font-size: 0.8rem; color: #1e3a8a;"><code>import requests

url = "{{ url('/api/v1/csv-data') }}"
headers = {
    "Authorization": "Bearer TU_API_KEY",
    "Content-Type": "application/json",
    "Accept": "application/json"
}
payload = {
    "fecha_desde": "2024-01-01",
    "fecha_hasta": "2024-01-15",
    "per_page": 100,
    "format": "json"
}

response = requests.post(url, json=payload, headers=headers)
print(response.json())</code></pre>
						</div>
					</div>

					<h5 class="font-weight-bold text-dark border-bottom pb-2 mt-4">6. Descarga Directa de Archivo (CSV o Excel)</h5>
					<p class="small text-muted mb-2">Para recibir el archivo descargable (.csv o .xlsx) directamente desde la API:</p>
					<div class="card mb-3 bg-light border">
						<div class="card-body p-2">
							<pre class="mb-0" style="font-size: 0.8rem; color: #1e3a8a;"><code># Descargar archivo CSV con cabeceras de Excel
curl -O -J -H "Authorization: Bearer TU_API_KEY" "{{ url('/api/v1/csv-data?fecha_desde=2024-01-01&fecha_hasta=2024-01-15&format=csv') }}"

# Descargar archivo Excel (.xlsx)
curl -O -J -H "Authorization: Bearer TU_API_KEY" "{{ url('/api/v1/csv-data?fecha_desde=2024-01-01&fecha_hasta=2024-01-15&format=xlsx') }}"</code></pre>
						</div>
					</div>

					<h5 class="font-weight-bold text-dark border-bottom pb-2 mt-4">7. Estructura de Respuesta JSON (200 OK)</h5>
					<div class="card mb-3 bg-light border">
						<div class="card-body p-2">
							<pre class="mb-0" style="font-size: 0.78rem; color: #155724;"><code>{
  "status": "success",
  "code": 200,
  "client": {
    "empresa": "NOMBRE_EMPRESA",
    "contacto": "NOMBRE_CONTACTO"
  },
  "filters": {
    "fecha_desde": "2024-01-01",
    "fecha_hasta": "2024-01-15"
  },
  "summary": {
    "total_records": 1250,
    "total_gross": 1850000.0,
    "total_adm": 9500
  },
  "pagination": {
    "current_page": 1,
    "per_page": 100,
    "total_pages": 13,
    "total_records": 1250,
    "has_more": true
  },
  "data": [
    {
      "ciudad": "CARACAS",
      "fecha": "2024-01-01",
      "circuito": "CINES UNIDOS",
      "cine": "EL MARQUES",
      "sala": 1,
      "pelicula": "WONKA",
      "pantalla": "2D",
      "idioma": "DOB",
      "funcion": "INT",
      "gross": 1735.0,
      "adm": 17
    }
  ]
}</code></pre>
						</div>
					</div>

					<h5 class="font-weight-bold text-dark border-bottom pb-2 mt-4">8. Códigos de Estado HTTP</h5>
					<ul class="small mb-0">
						<li><strong>200 OK:</strong> Consulta procesada con éxito o archivo generado.</li>
						<li><strong>401 Unauthorized:</strong> Clave de API ausente o no válida.</li>
						<li><strong>403 Forbidden:</strong> La empresa tiene el acceso en estado REVOCADO.</li>
						<li><strong>422 Unprocessable Entity:</strong> Parámetros de fecha incompletos o rango invertido.</li>
						<li><strong>429 Too Many Requests:</strong> Límite de tasa superado (60 peticiones/minuto).</li>
					</ul>
				</div>
				<div class="modal-footer bg-light justify-content-between">
					<button type="button" class="btn btn-danger btn-sm font-weight-bold" onclick="exportDocsToPdf()">
						<i class="fa fa-file-pdf-o mr-1"></i> Exportar en PDF
					</button>
					<button class="btn btn-secondary" type="button" data-dismiss="modal">Cerrar</button>
				</div>
			</div>
		</div>
	</div>

	<!-- MODAL: ÉXITO AL COPIAR (REEMPLAZA ALERT NATIVO) -->
	<div class="modal fade" id="copiedSuccessModal" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-sm" role="document">
			<div class="modal-content text-center shadow-lg border-0" style="border-radius: 12px;">
				<div class="modal-body py-4">
					<div class="mb-3">
						<span style="display: inline-flex; justify-content: center; align-items: center; width: 64px; height: 64px; background-color: #d4edda; border-radius: 50%;">
							<i class="fa fa-check text-success" style="font-size: 2rem;"></i>
						</span>
					</div>
					<h5 class="font-weight-bold text-dark mb-2">¡API Key Copiada!</h5>
					<p class="text-muted small mb-0">La clave secreta ha sido copiada a tu portapapeles exitosamente.</p>
				</div>
				<div class="modal-footer justify-content-center border-0 pt-0 pb-3">
					<button type="button" class="btn btn-success btn-sm px-4 font-weight-bold" data-dismiss="modal" style="border-radius: 20px;">
						Entendido
					</button>
				</div>
			</div>
		</div>
	</div>

	<!-- MODAL DESTACADO: NUEVA CLAVE GENERADA -->
	@if(Session::has('new_api_key'))
	<div class="modal fade" id="keyGeneratedModal" tabindex="-1" role="dialog" aria-labelledby="keyGeneratedModalLabel" aria-hidden="true" data-backdrop="static">
		<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
			<div class="modal-content shadow-lg border-0" style="border-radius: 12px; overflow: hidden;">
				<div class="modal-header bg-success text-white py-3">
					<h5 class="modal-title font-weight-bold" id="keyGeneratedModalLabel">
						<i class="fa fa-shield mr-2"></i>¡Nueva API Key Generada con Éxito!
					</h5>
					<button class="close text-white" type="button" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body p-4">
					<div class="alert alert-warning border-0 d-flex align-items-center mb-3">
						<i class="fa fa-exclamation-triangle fa-2x mr-3 text-warning"></i>
						<div class="small text-dark font-weight-bold">
							Por motivos de seguridad, esta es la <u>única vez</u> que podrás ver la clave completa. Asegúrate de copiarla y entregarla de forma segura a la empresa.
						</div>
					</div>

					<div class="mb-3">
						<label class="font-weight-bold text-muted small text-uppercase mb-1">Empresa / Cliente Asignado:</label>
						<h4 class="font-weight-bold text-dark mb-0">
							<i class="fa fa-building-o text-primary mr-2"></i>{{ Session::get('new_api_company') }}
						</h4>
					</div>

					<div class="form-group mb-4">
						<label class="font-weight-bold text-muted small text-uppercase mb-1">API Key Secreta (Token):</label>
						<div class="input-group">
							<input type="text" class="form-control font-weight-bold" id="modalGeneratedApiKeyInput" value="{{ Session::get('new_api_key') }}" readonly style="background-color: #f8f9fa; font-family: monospace; font-size: 1.05rem; color: #155724; border: 2px solid #28a745;">
							<div class="input-group-append">
								<button class="btn btn-success px-3" type="button" id="btnCopyModal" onclick="copyKeyFromElement('modalGeneratedApiKeyInput', 'btnCopyModal')">
									<i class="fa fa-copy mr-1"></i> Copiar Clave
								</button>
							</div>
						</div>
					</div>

					<div class="bg-light p-3 rounded border">
						<label class="font-weight-bold text-dark small mb-1">
							<i class="fa fa-terminal text-secondary mr-1"></i> Ejemplo cURL de consulta para la empresa:
						</label>
						<code style="display: block; font-size: 0.85rem; color: #0056b3; word-break: break-all; background: #ffffff; padding: 10px; border-radius: 4px; border: 1px solid #e9ecef;">
							curl -H "Authorization: Bearer {{ Session::get('new_api_key') }}" "{{ url('/api/v1/csv-data?fecha_desde=2024-01-01&fecha_hasta=2024-01-15') }}"
						</code>
					</div>
				</div>
				<div class="modal-footer bg-light justify-content-between py-2">
					<span class="small text-muted"><i class="fa fa-lock mr-1"></i> Clave protegida con cifrado SHA-256</span>
					<button type="button" class="btn btn-secondary px-4 font-weight-bold" data-dismiss="modal">
						Cerrar
					</button>
				</div>
			</div>
		</div>
	</div>
	@endif
</div>

<script>
$(document).ready(function(){
	$('[data-toggle="tooltip"]').tooltip({
		container: 'body',
		trigger: 'hover',
		boundary: 'window'
	});

	@if(Session::has('new_api_key'))
		$('#keyGeneratedModal').modal('show');
	@endif
});

function copyKeyFromElement(elementId, buttonId) {
	var copyText = document.getElementById(elementId);
	copyText.select();
	copyText.setSelectionRange(0, 99999);
	document.execCommand("copy");

	if (buttonId) {
		var btn = document.getElementById(buttonId);
		var originalHtml = btn.innerHTML;
		btn.innerHTML = '<i class="fa fa-check mr-1"></i> ¡Copiado!';
		btn.classList.remove('btn-success');
		btn.classList.add('btn-dark');

		setTimeout(function(){
			btn.innerHTML = originalHtml;
			btn.classList.remove('btn-dark');
			btn.classList.add('btn-success');
		}, 2000);
	}

	$('#copiedSuccessModal').modal('show');
}

function copyGeneratedKey() {
	copyKeyFromElement('generatedApiKeyInput', null);
}

function exportDocsToPdf() {
	var content = document.getElementById('printableApiDocs').innerHTML;
	var printWindow = window.open('', '_blank', 'width=950,height=800');
	
	printWindow.document.write('<!DOCTYPE html><html><head>');
	printWindow.document.write('<title>ASOINCI - Manual Técnico de la API (v1)</title>');
	printWindow.document.write('<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">');
	printWindow.document.write('<style>');
	printWindow.document.write('* { box-sizing: border-box; font-family: "Inter", -apple-system, BlinkMacSystemFont, sans-serif; }');
	printWindow.document.write('body { color: #212529; padding: 25px; margin: 0; line-height: 1.5; font-size: 13px; background: #fff; }');
	printWindow.document.write('.print-header { display: block !important; margin-bottom: 25px; text-align: center; border-bottom: 2px solid #1a4d2e; padding-bottom: 15px; }');
	printWindow.document.write('.print-header h2 { margin: 0 0 5px 0; color: #1a4d2e; font-size: 24px; font-weight: 700; }');
	printWindow.document.write('.print-header h4 { margin: 0 0 5px 0; color: #495057; font-size: 16px; font-weight: 600; }');
	printWindow.document.write('h5 { color: #1a4d2e; font-size: 15px; border-bottom: 1px solid #dee2e6; padding-bottom: 6px; margin-top: 25px; margin-bottom: 12px; font-weight: 700; page-break-after: avoid; }');
	printWindow.document.write('table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 12px; }');
	printWindow.document.write('th, td { border: 1px solid #ced4da; padding: 7px 10px; text-align: left; }');
	printWindow.document.write('th { background-color: #f1f3f5; font-weight: 600; color: #333; }');
	printWindow.document.write('code { font-family: SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 12px; background: #e9ecef; padding: 2px 6px; border-radius: 3px; color: #c7254e; }');
	printWindow.document.write('pre { background-color: #f8f9fa; border: 1px solid #dee2e6; padding: 12px; border-radius: 5px; overflow-x: auto; margin: 0; }');
	printWindow.document.write('pre code { background: none; padding: 0; color: #0d6efd; font-size: 11px; }');
	printWindow.document.write('.card { border: 1px solid #dee2e6; border-radius: 6px; margin-bottom: 15px; page-break-inside: avoid; }');
	printWindow.document.write('.card-header { background: #343a40; color: white; padding: 6px 12px; font-size: 12px; font-weight: 600; border-radius: 5px 5px 0 0; }');
	printWindow.document.write('.card-body { padding: 10px; }');
	printWindow.document.write('.badge { display: inline-block; padding: 3px 7px; font-size: 11px; font-weight: 600; border-radius: 4px; }');
	printWindow.document.write('.badge-danger { background: #f8d7da; color: #842029; }');
	printWindow.document.write('.badge-success { background: #d1e7dd; color: #0f5132; }');
	printWindow.document.write('.badge-primary { background: #cfe2ff; color: #084298; }');
	printWindow.document.write('@page { size: A4; margin: 15mm; }');
	printWindow.document.write('@media print { body { padding: 0; } .no-print { display: none; } }');
	printWindow.document.write('</style></head><body>');
	printWindow.document.write('<div class="print-header">');
	printWindow.document.write('<h2>ASOINCI a.c.</h2>');
	printWindow.document.write('<h4>Manual Técnico de Integración de API Taquilla (v1)</h4>');
	printWindow.document.write('<small style="color: #6c757d;">Documento oficial para empresas y clientes externos autorizados</small>');
	printWindow.document.write('</div>');
	printWindow.document.write(content);
	printWindow.document.write('</body></html>');
	
	printWindow.document.close();
	printWindow.focus();
	setTimeout(function(){
		printWindow.print();
	}, 400);
}
</script>
@endsection
