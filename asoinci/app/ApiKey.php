<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ApiKey extends Model
{
    protected $table = 'api_keys';

    protected $fillable = [
        'empresa',
        'contacto',
        'email',
        'key_hash',
        'key_prefix',
        'status',
        'ip_whitelist',
        'last_used_at',
        'last_used_ip'
    ];

    protected $dates = [
        'last_used_at',
        'created_at',
        'updated_at'
    ];

    /**
     * Genera una nueva API Key criptográficamente segura.
     * Retorna la clave en texto plano (para mostrar una sola vez), el hash SHA-256 y el prefijo identificador.
     */
    public static function generateCredentials()
    {
        $plainKey = 'asok_live_' . bin2hex(random_bytes(20));
        $hash = hash('sha256', $plainKey);
        $prefix = substr($plainKey, 0, 14) . '...' . substr($plainKey, -4);

        return [
            'plain_key'  => $plainKey,
            'key_hash'   => $hash,
            'key_prefix' => $prefix,
        ];
    }

    /**
     * Verifica si una IP dada está permitida por la lista blanca.
     */
    public function isIpAllowed($ip)
    {
        if (empty(trim($this->ip_whitelist))) {
            return true;
        }

        $allowedIps = array_map('trim', explode(',', $this->ip_whitelist));
        return in_array($ip, $allowedIps);
    }

    /**
     * Comprueba si el acceso está activo.
     */
    public function isActive()
    {
        return strtoupper($this->status) === 'ACTIVO';
    }

    /**
     * Registra el uso reciente del API key.
     */
    public function recordUsage($ip)
    {
        $this->update([
            'last_used_at' => now(),
            'last_used_ip' => $ip,
        ]);
    }
}
