# Consultar el valor del USD
## Consultabcv

Este paquete desarrollado en PHP realiza una consulta del valor del USD publicado en el sitio web del Banco Central de Venezuela.

### Requiere de
* PHP >= 8.2
* Laravel 11, 12 o 13 (`illuminate/http`)

### Instalación
```bash
composer require kaizerenrique/consultabcv
```

### :scroll: Ejemplos

```php
use Kaizerenrique\Consultabcv\Consultabcv;

$bcv = new Consultabcv();
$valor = $bcv->valorbcv(); // float|false
```

La URL por defecto es `https://bcv.org.ve/`. Si necesitas usar otra URL o
habilitar la verificación TLS:

```php
$bcv = new Consultabcv(
    url: 'https://bcv.org.ve/',
    verifySsl: true,
);
```

`valorbcv()` devuelve `false` si no se pudo obtener el valor.

### Pruebas
```bash
composer test
```

#### ✒️ Autores
* [kaizerenrique](https://github.com/kaizerenrique)
