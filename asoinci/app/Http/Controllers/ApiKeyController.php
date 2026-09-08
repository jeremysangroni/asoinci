<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ApiKey;
use Illuminate\Support\Facades\Session;

class ApiKeyController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'usuarioAdmin']);
    }

    /**
     * Muestra la lista de empresas y sus API Keys.
     */
    public function index()
    {
        $apiKeys = ApiKey::orderBy('created_at', 'desc')->get();
        return view('api_keys', compact('apiKeys'));
    }

    /**
     * Registra una nueva empresa y genera su API Key única.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'empresa'  => 'required|string|max:100',
            'contacto' => 'nullable|string|max:100',
            'email'    => 'nullable|email|max:100',
        ]);

        $credentials = ApiKey::generateCredentials();
        $empresaUpper = mb_strtoupper(trim($request->empresa), 'UTF-8');
        $contactoUpper = $request->contacto ? mb_strtoupper(trim($request->contacto), 'UTF-8') : null;
        $emailUpper = $request->email ? mb_strtoupper(trim($request->email), 'UTF-8') : null;

        ApiKey::create([
            'empresa'      => $empresaUpper,
            'contacto'     => $contactoUpper,
            'email'        => $emailUpper,
            'key_hash'     => $credentials['key_hash'],
            'key_prefix'   => $credentials['key_prefix'],
            'status'       => 'ACTIVO',
            'ip_whitelist' => null,
        ]);

        Session::flash('new_api_key', $credentials['plain_key']);
        Session::flash('new_api_company', $empresaUpper);
        Session::flash('message', "Empresa '{$empresaUpper}' registrada con éxito. Copia la API Key generada a continuación.");
        Session::flash('alert-class', 'alert-success');

        return redirect()->route('api_keys.index');
    }

    /**
     * Alterna el estado de una API Key entre ACTIVO y REVOCADO.
     */
    public function toggleStatus(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|integer|exists:api_keys,id'
        ]);

        $apiKey = ApiKey::findOrFail($request->id);
        $newStatus = ($apiKey->status === 'ACTIVO') ? 'REVOCADO' : 'ACTIVO';
        $apiKey->status = $newStatus;
        $apiKey->save();

        $actionText = ($newStatus === 'ACTIVO') ? 'activado' : 'revocado';
        Session::flash('message', "El acceso para '{$apiKey->empresa}' ha sido {$actionText}.");
        Session::flash('alert-class', ($newStatus === 'ACTIVO') ? 'alert-success' : 'alert-warning');

        return redirect()->route('api_keys.index');
    }

    /**
     * Regenera la API Key de una empresa si fue comprometida o extraviada.
     */
    public function regenerate(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|integer|exists:api_keys,id'
        ]);

        $apiKey = ApiKey::findOrFail($request->id);
        $credentials = ApiKey::generateCredentials();

        $apiKey->update([
            'key_hash'   => $credentials['key_hash'],
            'key_prefix' => $credentials['key_prefix'],
            'status'     => 'ACTIVO'
        ]);

        Session::flash('new_api_key', $credentials['plain_key']);
        Session::flash('new_api_company', $apiKey->empresa);
        Session::flash('message', "Se ha regenerado una nueva API Key para '{$apiKey->empresa}'. Copia la nueva clave.");
        Session::flash('alert-class', 'alert-success');

        return redirect()->route('api_keys.index');
    }

    /**
     * Elimina el registro y clave de una empresa.
     */
    public function destroy(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|integer|exists:api_keys,id'
        ]);

        $apiKey = ApiKey::findOrFail($request->id);
        $empresa = $apiKey->empresa;
        $apiKey->delete();

        Session::flash('message', "El acceso API de '{$empresa}' ha sido eliminado definitivamente.");
        Session::flash('alert-class', 'alert-danger');

        return redirect()->route('api_keys.index');
    }
}
