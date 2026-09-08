<?php

namespace App\Http\Middleware;

use Closure;
use App\ApiKey;
use Illuminate\Http\Request;

class AuthenticateApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $rawKey = $this->extractApiKey($request);

        if (empty($rawKey)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 401,
                'message' => "No se ha proporcionado una API Key. Envíela mediante la cabecera 'Authorization: Bearer <API_KEY>' o 'X-API-KEY: <API_KEY>'."
            ], 401);
        }

        $hash = hash('sha256', $rawKey);
        $client = ApiKey::where('key_hash', $hash)->first();

        if (!$client) {
            return response()->json([
                'status'  => 'error',
                'code'    => 401,
                'message' => 'API Key inválida o no reconocida.'
            ], 401);
        }

        if (!$client->isActive()) {
            return response()->json([
                'status'  => 'error',
                'code'    => 403,
                'message' => 'El acceso a la API para esta empresa ha sido revocado o se encuentra inactivo.'
            ], 403);
        }

        $clientIp = $request->ip();
        if (!$client->isIpAllowed($clientIp)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 403,
                'message' => "La dirección IP ({$clientIp}) no está autorizada para utilizar esta API Key."
            ], 403);
        }

        // Registrar uso y asociar el cliente a la petición
        $client->recordUsage($clientIp);
        $request->attributes->set('api_client', $client);

        return $next($request);
    }

    /**
     * Extrae la API Key desde encabezados o query string.
     */
    private function extractApiKey(Request $request)
    {
        // 1. Authorization: Bearer <token>
        $header = $request->header('Authorization');
        if (!empty($header) && preg_match('/Bearer\s+(\S+)/i', $header, $matches)) {
            return trim($matches[1]);
        }

        // 2. X-API-KEY: <token>
        if ($request->hasHeader('X-API-KEY')) {
            return trim($request->header('X-API-KEY'));
        }

        // 3. Fallback: ?api_key=<token>
        if ($request->filled('api_key')) {
            return trim($request->input('api_key'));
        }

        return null;
    }
}
