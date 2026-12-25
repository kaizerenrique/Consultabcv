<?php

declare(strict_types=1);

namespace Kaizerenrique\Consultabcv;

use Illuminate\Http\Client\HttpClientException;
use Illuminate\Support\Facades\Http;

class Consultabcv
{
    public function __construct(
        private readonly string $url = 'https://bcv.org.ve/',
        private readonly bool $verifySsl = false,
    ) {
    }

    /**
     * Obtiene el valor del USD publicado por el BCV.
     *
     * @return float|false Valor del USD o false si no se pudo obtener.
     */
    public function valorbcv(): float|false
    {
        try {
            $response = Http::withOptions([
                'verify' => $this->verifySsl,
            ])->get($this->url)->throw();

            $valor = self::extraerValor($response->body());

            if ($valor === null) {
                throw new \RuntimeException('No se encontró el valor del USD en la respuesta del BCV.');
            }

            return $valor;
        } catch (HttpClientException|\RuntimeException $e) {
            if (function_exists('report')) {
                report($e);
            }

            return false;
        }
    }

    /**
     * Extrae el valor del USD desde el HTML publicado por el BCV.
     */
    public static function extraerValor(string $html): ?float
    {
        $html = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', ' ', $html) ?? $html;
        $text = self::limpiarCampo(strip_tags($html));

        if (! preg_match('/\bUSD\b\s*:?\s*([0-9]+(?:[.,][0-9]+)?)/iu', $text, $coincidencia)) {
            return null;
        }

        return (float) str_replace(',', '.', $coincidencia[1]);
    }

    /**
     * Normaliza espacios y elimina saltos de línea y tabulaciones.
     */
    public static function limpiarCampo(?string $valor = ''): string
    {
        return trim(preg_replace('/[\r\n\t]+/', ' ', $valor ?? '') ?? '');
    }
}
