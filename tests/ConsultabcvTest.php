<?php

declare(strict_types=1);

namespace Kaizerenrique\Consultabcv\Tests;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Kaizerenrique\Consultabcv\Consultabcv;

class ConsultabcvTest extends TestCase
{
    public function test_obtiene_el_valor_del_usd(): void
    {
        Http::fake([
            'https://bcv.org.ve/' => Http::response($this->htmlBcv('949,22260000'), 200),
        ]);

        $valor = (new Consultabcv())->valorbcv();

        $this->assertEqualsWithDelta(949.2226, $valor, 0.000001);
        Http::assertSent(fn (Request $request) => $request->url() === 'https://bcv.org.ve/');
    }

    public function test_ignora_el_contenido_de_scripts_y_estilos(): void
    {
        $html = <<<'HTML'
            <html>
                <head><style>.precio::after { content: "USD 1,00"; }</style></head>
                <body>
                    <script>const pipes = "USD | 2,00 ||";</script>
                    <span> USD</span>
                    <strong class="strong-tb">36,50</strong>
                    <h2>Tasas Informativas del Sistema Bancario (Bs/USD)</h2>
                </body>
            </html>
            HTML;

        $this->assertSame(36.5, Consultabcv::extraerValor($html));
    }

    public function test_devuelve_false_si_la_respuesta_no_contiene_el_valor(): void
    {
        Http::fake([
            'https://bcv.org.ve/' => Http::response('<html><body>Sin datos</body></html>', 200),
        ]);

        $this->assertFalse((new Consultabcv())->valorbcv());
    }

    public function test_devuelve_false_si_la_respuesta_es_un_error_http(): void
    {
        Http::fake([
            'https://bcv.org.ve/' => Http::response('Error del servidor', 500),
        ]);

        $this->assertFalse((new Consultabcv())->valorbcv());
    }

    public function test_devuelve_false_si_falla_la_conexion(): void
    {
        Http::fake([
            'https://bcv.org.ve/' => fn () => throw new ConnectionException('Sin conexión'),
        ]);

        $this->assertFalse((new Consultabcv())->valorbcv());
    }

    public function test_extraer_valor_devuelve_null_si_no_encuentra_el_usd(): void
    {
        $this->assertNull(Consultabcv::extraerValor('<html><body>Nada</body></html>'));
    }

    private function htmlBcv(string $valor): string
    {
        return <<<HTML
            <html>
                <body>
                    <div class="row recuadrotsmc">
                        <span> USD</span>
                        <strong class="strong-tb">{$valor}</strong>
                    </div>
                    <h2>Tasas Informativas del Sistema Bancario (Bs/USD)</h2>
                </body>
            </html>
            HTML;
    }
}
