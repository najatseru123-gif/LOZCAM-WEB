<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApisPeruController extends Controller
{
    /**
     * 🔹 Consulta DNI desde APIsPERU
     */
    public function consultarDNI($dni)
    {
        $token = env('APISPERU_CONSULTA_TOKEN');
        $url = env('APISPERU_CONSULTA_URL') . "/dni/$dni?token=$token";

        $response = Http::get($url);

        if ($response->successful()) {
            return response()->json($response->json());
        } else {
            return response()->json([
                'error' => 'No se pudo obtener datos del DNI',
                'detalle' => $response->json(),
            ], 404);
        }
    }

    /**
     * 🔹 Consulta RUC desde APIsPERU
     */
    public function consultarRUC($ruc)
    {
        $token = env('APISPERU_CONSULTA_TOKEN');
        $url = env('APISPERU_CONSULTA_URL') . "/ruc/$ruc?token=$token";

        $response = Http::get($url);

        if ($response->successful()) {
            return response()->json($response->json());
        } else {
            return response()->json([
                'error' => 'No se pudo obtener datos del RUC',
                'detalle' => $response->json(),
            ], 404);
        }
    }
}
