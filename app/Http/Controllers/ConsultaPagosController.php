<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class ConsultaPagosController extends Controller
{
    /**
     * 🔹 Obtener captcha desde el MEF y procesar OCR
     */
    public function obtenerCaptcha()
    {
        try {
            $response = Http::get('https://servicios.mef.gov.py/consultas-publicas/api/captcha');

            if (!$response->ok()) {
                return response()->json(['error' => 'Error al obtener captcha del MEF'], 500);
            }

            $data = $response->json();
            $base64 = $data['ic'];
            $id = $data['id'];

            // Guardar imagen temporalmente
            $imagen = base64_decode($base64);
            $inputPath = storage_path("app/captcha_$id.png");
            file_put_contents($inputPath, $imagen);

            // Procesar OCR con Tesseract
            $outputPath = storage_path("app/output_$id");
            $process = new Process([
                'tesseract',
                $inputPath,
                $outputPath,
                '--psm', '8',
                '-c', 'tessedit_char_whitelist=ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'
            ]);
            $process->run();

            if (!$process->isSuccessful()) {
                Log::error('OCR falló: ' . $process->getErrorOutput());
                throw new ProcessFailedException($process);
            }

            $texto = trim(file_get_contents($outputPath . '.txt'));

            return response()->json([
                'captcha_id' => $id,
                'captcha_codigo' => $texto,
                'captcha_base64' => $base64
            ]);

        } catch (\Exception $e) {
            Log::error('Error al obtener captcha: ' . $e->getMessage());
            return response()->json(['error' => 'Error interno al procesar captcha'], 500);
        }
    }

    /**
     * 🔹 Consultar pagos del MEF usando CI y COD_IC del usuario logueado
     */
    public function consultarPagos(Request $request)
    {
        try {
            // Validar parámetros del formulario
            $request->validate([
                'anio' => 'required|numeric',
                'mes' => 'required|numeric',
                'answer' => 'required|string',
                'captcha_id' => 'required|string',
            ]);

            // Obtener usuario autenticado
            $user = Auth::user();

            if (!$user) {
                return response()->json(['error' => 'No hay sesión activa.'], 401);
            }

            if (!$user->ci || !$user->cod_ic) {
                return response()->json(['error' => 'El usuario no tiene configurado su CI o Código IC.'], 400);
            }

            // Construir parámetros para el MEF
            $params = [
                'ci'     => $user->ci,
                'ic'     => $user->cod_ic,   // usa tu campo real
                'anio'   => $request->input('anio'),
                'mes'    => $request->input('mes'),
                'answer' => $request->input('answer'),
                'id'     => $request->input('captcha_id'),
            ];

            $url = 'https://servicios.mef.gov.py/consultas-publicas/api/pagos/data';

            // Hacer la consulta
            $response = Http::get($url, $params);

            if (!$response->ok()) {
                Log::error('Error al consultar pagos MEF: ' . $response->status());
                return response()->json(['error' => 'Error al conectar con el MEF'], 500);
            }

            $data = $response->json();

            if (empty($data)) {
                return response()->json(['error' => 'No se encontraron resultados'], 404);
            }

            return response()->json([
                'status' => 'ok',
                'resultados' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Error al consultar pagos: ' . $e->getMessage());
            return response()->json(['error' => 'Error interno al consultar pagos'], 500);
        }
    }
}
