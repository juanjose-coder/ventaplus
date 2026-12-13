<p align="center">
  <img src="public/img/logo.png" width="110" alt="Logo VentaPlus">
</p>

# INSTITUTO DE EDUCACIÓN SUPERIOR TECNOLÓGICO PÚBLICO
## "PEDRO P. DÍAZ"

### PROYECTO FINAL
#### VentaPlus — Sistema de Ventas e Inventario en Laravel 10

| | |
|---|---|
| **Carrera profesional** | Desarrollo de Sistemas de Información |
| **Curso** | *(escribir nombre del curso)* |
| **Integrantes** | 1. Juan José Condori  Bolivar <br> 2. Katheryn Magdiel Yerba Hancco  |
| **Semestre** | IV |
| **Año académico** | 2026 |
| **Video de sustentación** | *(pegar enlace de YouTube)* |

---

## 1. Objetivos

- Construir una aplicación web en Laravel con **login, dashboard, CRUD de tablas relacionadas y un proceso transaccional de ventas** con facturación y PDF.
- Aplicar el patrón **MVC**: migraciones y modelos Eloquent para los datos, controladores para la lógica y vistas Blade para la interfaz.
- Reutilizar código mediante una **clase base de CRUD** y vistas genéricas, en lugar de repetir lo mismo en cada tabla.
- Garantizar la consistencia de los datos con **transacciones de base de datos**: una venta y el descuento de stock se guardan juntos o no se guardan.
- Calcular de forma automática el **Subtotal, el impuesto (IGV u otros) y el Total** de cada venta, con impuestos **configurables desde la propia aplicación**.
- Emitir **boletas de venta y facturas electrónicas** (con serie y correlativo) con los datos de la empresa emisora configurados en el sistema y los datos del cliente tomados del módulo de clientes, aplicando las reglas de SUNAT para cada tipo de comprobante.

### Cumplimiento de la rúbrica

| Criterio | Cómo se cumplió | Puntaje |
|---|---|---|
| **Dashboard** | Pantalla con título, logo y menú lateral personalizado con iconos, tarjetas de resumen y gráfico | 5 |
| **Login** | Login personalizado con iconos, mensajes (SweetAlert2 y alertas) y efectos (fondo animado, burbujas, tarjeta que entra suave, temblor al fallar, spinner) | 5 |
| **CRUD** | Listado, creación, edición y borrado de **todas** las tablas maestras (categorías, marcas, proveedores, clientes, impuestos, productos y usuarios) con tablas relacionadas, más la configuración de la empresa (datos y logo) | 5 |
| **Transacciones** | Formulario de venta con tipo de comprobante (boleta o factura), datos del cliente, Subtotal, impuestos y Total, actualización de stock y generación del comprobante en PDF | 5 |

---

## 2. Temas tratados

Laravel 10, rutas y middleware, migraciones y *seeders*, Eloquent y relaciones (`belongsTo`, `hasMany`), vistas Blade con layouts, validación de formularios, autenticación propia con roles, transacciones (`DB::transaction`), carga de archivos (logo), comprobantes de pago electrónicos (boleta y factura), generación de PDF con DomPDF.

### Tecnologías utilizadas

| Tecnología | Para qué se usó |
|---|---|
| **Laravel 10** (PHP 8.1+) | Framework principal (patrón MVC) |
| **MySQL / MariaDB** | Base de datos |
| **AdminLTE 3** (Bootstrap 4) | Plantilla del dashboard |
| **Font Awesome 5** | Iconos del menú, botones y login |
| **SweetAlert2** | Mensajes y confirmaciones |
| **Chart.js** | Gráfico de ventas del dashboard |
| **barryvdh/laravel-dompdf** | Generación del PDF de la venta |

---

## 3. Marco teórico

**MVC.** Laravel separa la aplicación en tres capas: el **modelo** (`app/Models`) representa las tablas y sus relaciones, el **controlador** (`app/Http/Controllers`) recibe la petición y aplica la lógica, y la **vista** (`resources/views`) muestra el resultado con el motor de plantillas Blade.

**Rutas y middleware.** Las rutas (`routes/web.php`) conectan una dirección web con un método de un controlador. El *middleware* es un filtro que se ejecuta antes del controlador: `auth` exige haber iniciado sesión y `rol:admin` exige ser administrador.

**Migraciones y Eloquent.** Una migración describe una tabla en PHP y permite recrear toda la base de datos con un solo comando (`php artisan migrate`). Eloquent convierte cada tabla en una clase y cada relación en un método, por ejemplo `$producto->impuesto`.

**Transacciones.** Una transacción agrupa varias operaciones en una sola: si una falla, se deshacen todas. En una venta es indispensable, porque se registra la cabecera, se registran los detalles y se descuenta el stock; si ocurriera un error a la mitad, los datos quedarían inconsistentes.

**Precio con impuesto incluido.** En Perú el precio de venta al público ya incluye el IGV. Por eso el sistema no *suma* el impuesto al precio, sino que lo **separa** del total:

```
Base (subtotal) = Importe / (1 + tasa / 100)
Impuesto        = Importe − Base
```

Con un producto de S/ 1.80 y una tasa del 18 %: Base = 1.80 / 1.18 = **S/ 1.53** e IGV = 1.80 − 1.53 = **S/ 0.27**. El total sigue siendo S/ 1.80. Con tasa 0 % (exonerado) la base es igual al importe y el impuesto es S/ 0.00.

**Comprobantes de pago (SUNAT).** En Perú, quien vende debe entregar un comprobante de pago. Los dos que usa este sistema son:

| Comprobante | Se emite a | Datos del cliente | Serie |
|---|---|---|---|
| **Boleta de venta** | Consumidores finales (no da derecho a crédito fiscal) | Opcionales hasta S/ 700.00; **obligatorios** (nombres y documento de identidad) si el total **supera S/ 700.00** o si el cliente lo solicita | Empieza con **B** (B001) |
| **Factura** | Empresas o personas que necesitan sustentar costo o gasto y usar el crédito fiscal del IGV | Razón social y **RUC** (siempre) | Empieza con **F** (F001) |

Ambos deben mostrar los datos del emisor (razón social, nombre comercial, domicilio fiscal, dirección del establecimiento y RUC), la denominación del comprobante, la serie y el número correlativo, la fecha de emisión, el detalle de los bienes (descripción, cantidad, unidad de medida y precios), el monto de los tributos con su nombre y su tasa, y el importe total. Los comprobantes electrónicos reales, además, se generan en formato XML (UBL 2.1) con firma electrónica y se envían a SUNAT o a un operador autorizado (OSE).

> **Alcance del proyecto.** VentaPlus genera los comprobantes con todos los datos y reglas anteriores, pero **no los firma ni los envía a SUNAT**. Por eso cada PDF lleva la leyenda "Documento de demostración elaborado con fines académicos, sin validez tributaria". Fuente de las reglas: orientación de SUNAT sobre boleta de venta y factura (orientacion.sunat.gob.pe) y la Resolución de Superintendencia N.° 303-2018/SUNAT.

---

---

## 4. Decisión de diseño: impuestos y comprobantes

### Impuesto asignado a cada producto

El impuesto no está escrito dentro del código: se guarda en la tabla `impuestos` (IGV 18 %, Exonerado 0 % y los que el administrador cree) y **cada producto elige el suyo**. Se eligió esta forma, y no un único impuesto para toda la venta, porque permite mezclar en un mismo comprobante productos con IGV y productos exonerados, que es como trabajan los sistemas de facturación reales.

Esto se logra con cuatro piezas:

1. Una **tabla `impuestos`** (nombre, porcentaje y si es el impuesto "por defecto") con su **CRUD propio** en *Maestros → Impuestos*, para crear IGV, Exonerado, ISC, etc.
2. En el **formulario de producto**, un desplegable **Impuesto** que sale de esa tabla y trae **IGV (18%) preseleccionado**.
3. En **Nueva venta**, cada línea del carrito muestra su **tipo de impuesto y el monto**, y el resumen suma Subtotal, un renglón por cada impuesto y Total. En la venta no se elige el impuesto: lo trae el producto.
4. El **detalle de la venta guarda una copia** del impuesto aplicado (nombre, tasa, base y monto). Así, si el IGV cambia más adelante, las ventas ya registradas y sus PDF no se alteran.

### Comprobantes electrónicos y datos de la empresa

Un comprobante de venta no puede ser solo una lista de productos: debe identificar a quien vende y a quien compra. Por eso se agregó:

1. Un **módulo Empresa** (*Administración → Empresa*, solo administrador) con RUC, razón social, nombre comercial, domicilio fiscal, dirección del establecimiento, teléfono, correo y **logo**. Es un único registro; las series (B001 para boletas y F001 para facturas) vienen definidas por defecto.
2. Un **tipo de comprobante** en la venta: boleta o factura, cada uno con su serie y su propio correlativo (`B001-00000001`, `F001-00000001`).
3. Los **datos del cliente se toman del módulo Clientes**: al elegirlo en la venta, sus datos se copian solos al comprobante (la pantalla de venta no los repite). Si el comprobante es factura, la lista solo muestra clientes con RUC.
4. Las **reglas de SUNAT** se validan en pantalla y de nuevo en el servidor: la factura exige un cliente con RUC y la boleta de más de S/ 700.00 exige un cliente con DNI (no se puede emitir a "Cliente Varios").
5. Al emitir, la venta **guarda una copia** de los datos de la empresa y del cliente. Así, si luego se edita la empresa o el cliente, los comprobantes ya emitidos no cambian.
6. Cada producto tiene su **unidad de medida** (código SUNAT: NIU, KGM, LTR...), porque la factura la exige en el detalle.

---

## 5. Estructura final del proyecto

```
ventaplus/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php        ← login / logout
│   │   │   ├── CrudController.php        ← clase base de los CRUD
│   │   │   ├── CategoriaController.php
│   │   │   ├── MarcaController.php
│   │   │   ├── ProveedorController.php
│   │   │   ├── ClienteController.php
│   │   │   ├── ImpuestoController.php    ← CRUD de impuestos
│   │   │   ├── EmpresaController.php     ← datos y logo de la empresa
│   │   │   ├── ProductoController.php    ← CRUD con tablas relacionadas
│   │   │   ├── UserController.php
│   │   │   ├── DashboardController.php
│   │   │   └── VentaController.php       ← transacción de ventas + PDF
│   │   └── Middleware/RolMiddleware.php  ← control de roles
│   ├── Models/                           ← User, Categoria, Marca, Proveedor, Cliente, Empresa,
│   │                                       Impuesto, Producto, Venta, DetalleVenta
│   └── Support/NumeroALetras.php         ← monto en letras del comprobante
├── database/
│   ├── migrations/                       ← estructura de las 10 tablas
│   └── seeders/DatabaseSeeder.php        ← datos de prueba
├── lang/es/validation.php                ← mensajes de validación en español
├── public/
│   ├── css/ (app.css, login.css)         ← estilos y efectos del login
│   ├── js/venta.js                       ← carrito e impuestos de la venta
│   └── img/ (logo.png y empresa/ con el logo subido)
├── resources/views/
│   ├── layouts/app.blade.php             ← plantilla AdminLTE (menú, navbar)
│   ├── auth/login.blade.php
│   ├── dashboard.blade.php
│   ├── crud/ (index, form)               ← vistas genéricas de los CRUD
│   ├── empresa/edit.blade.php            ← configuración de la empresa
│   └── ventas/ (index, create, show, pdf)
├── routes/web.php                        ← rutas del sistema
├── SQL/ventaplus.sql                     ← script de la base de datos
├── docs/img/                             ← imágenes de la documentación
└── README.md
```

---

## 6. Proceso de desarrollo

En esta sección se explica, paso a paso y con el código completo de cada archivo, cómo se construyó el sistema. Las capturas que demuestran el resultado están en la sección 7.

### 6.1 Creación del proyecto y configuración del entorno

Se instalaron **PHP 8.1 o superior, Composer y MySQL** (con XAMPP). El proyecto se creó con Laravel 10 desde la terminal y se agregó la librería que genera los PDF:

```bash
composer create-project laravel/laravel:^10.0 ventaplus
cd ventaplus
composer require barryvdh/laravel-dompdf:^2.0
php artisan serve
```

Se fijó la versión 10 (`^10.0`) porque el proyecto exige PHP 8.1 como mínimo, y se verificó el resultado en `http://localhost:8000`.

Luego se creó la base de datos vacía **`ventaplus`** (cotejamiento `utf8mb4_unicode_ci`) desde phpMyAdmin:

Y se configuró el archivo `.env` con la conexión a la base de datos, el nombre de la aplicación y los controladores de sesión y caché:

**Archivo:** `.env`

```env
APP_NAME=VentaPlus
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ventaplus
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
```

En `config/app.php` se definió la zona horaria y el idioma de la aplicación, de modo que las fechas salgan en hora de Lima y los mensajes de validación en español:

**Archivo:** `config/app.php`

```php
'timezone' => 'America/Lima',
'locale'   => 'es',
```

**Archivo:** `lang/es/validation.php`

Los mensajes de validación en español están en este archivo:

```php
<?php

return [
    'array'    => 'El campo :attribute debe ser una lista.',
    'boolean'  => 'El campo :attribute debe ser verdadero o falso.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'digits'   => 'El campo :attribute debe tener :digits dígitos.',
    'digits_between' => 'El campo :attribute debe tener entre :min y :max dígitos.',
    'email'    => 'El campo :attribute debe ser un correo válido.',
    'exists'   => 'El valor seleccionado en :attribute no es válido.',
    'in'       => 'El valor seleccionado en :attribute no es válido.',
    'integer'  => 'El campo :attribute debe ser un número entero.',
    'max' => [
        'array'   => 'El campo :attribute no debe tener más de :max elementos.',
        'numeric' => 'El campo :attribute no debe ser mayor que :max.',
        'string'  => 'El campo :attribute no debe superar los :max caracteres.',
    ],
    'min' => [
        'array'   => 'El campo :attribute debe tener al menos :min elementos.',
        'numeric' => 'El campo :attribute debe ser al menos :min.',
        'string'  => 'El campo :attribute debe tener al menos :min caracteres.',
    ],
    'numeric'  => 'El campo :attribute debe ser un número.',
    'required' => 'El campo :attribute es obligatorio.',
    'string'   => 'El campo :attribute debe ser texto.',
    'unique'   => 'Ya existe un registro con ese valor en :attribute.',

    'custom' => [],

    'attributes' => [
        'nombre' => 'nombre',
        'razon_social' => 'razón social',
        'categoria_id' => 'categoría',
        'marca_id' => 'marca',
        'proveedor_id' => 'proveedor',
        'cliente_id' => 'cliente',
        'stock_minimo' => 'stock mínimo',
        'descripcion' => 'descripción',
        'direccion' => 'dirección',
        'telefono' => 'teléfono',
        'codigo' => 'código',
        'password' => 'contraseña',
        'email' => 'correo electrónico',
        'name' => 'nombre',
        'rol' => 'rol',
    ],
];
```

### 6.2 Diseño de la base de datos y migraciones

Se analizó qué necesita una tienda y se llegó a **10 tablas**: 8 maestras (`users`, `categorias`, `marcas`, `proveedores`, `clientes`, `impuestos`, `empresas` y `productos`) y 2 transaccionales (`ventas` y `detalle_ventas`).

Las relaciones principales son:

- Un **producto** pertenece a una **categoría**, una **marca**, un **impuesto** y (opcionalmente) un **proveedor**.
- Una **venta** pertenece a un **cliente** y a un **usuario** (el vendedor).
- Una **venta** tiene muchos **detalles**, y cada detalle apunta a un **producto**.
- La tabla **empresas** (un solo registro) no se une con llaves foráneas: sus datos, y los del cliente, se **copian a cada venta** al emitir el comprobante, para que no cambien después.

Cada tabla tiene su migración en `database/migrations/`, con sus llaves foráneas. Laravel las ejecuta en el orden que indica el prefijo de su nombre: `impuestos` se numeró primero (`..._000000_`) porque `productos` depende de ella.

**Usuarios.** Además de los datos de acceso, guarda el rol (`admin` o `vendedor`) y si el usuario está activo:

**Archivo:** `database/migrations/2014_10_12_000000_create_users_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('rol', 20)->default('vendedor'); // admin | vendedor
            $table->boolean('activo')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
```

**Impuestos.** Guarda el nombre, el porcentaje y cuál es el impuesto por defecto (el que se preselecciona al crear un producto):

**Archivo:** `database/migrations/2024_01_01_000000_create_impuestos_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('impuestos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50)->unique();          // IGV, Exonerado, ISC...
            $table->decimal('porcentaje', 5, 2);             // 18.00, 0.00, ...
            $table->boolean('es_defecto')->default(false);   // el que se preselecciona en el producto
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('impuestos');
    }
};
```

**Empresas.** Guarda los datos del emisor de los comprobantes: RUC, razón social, nombre comercial, domicilio fiscal, dirección del establecimiento, contacto, logo y las series de boleta (B001) y factura (F001), que vienen definidas por defecto. Solo habrá un registro:

**Archivo:** `database/migrations/2024_01_01_000008_create_empresas_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Datos del emisor de los comprobantes. Es una tabla de un solo registro.
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('ruc', 11);
            $table->string('razon_social', 150);
            $table->string('nombre_comercial', 150)->nullable();
            $table->string('direccion_fiscal', 200);              // domicilio fiscal
            $table->string('direccion_establecimiento', 200)->nullable(); // punto de emisión
            $table->string('telefono', 20)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('logo', 200)->nullable();              // ruta dentro de public/
            $table->string('serie_boleta', 4)->default('B001');   // la serie de boleta empieza con B
            $table->string('serie_factura', 4)->default('F001');  // la serie de factura empieza con F
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empresas');
    }
};
```

**Categorías, marcas, proveedores y clientes.** Son las tablas maestras simples:

**Archivo:** `database/migrations/2024_01_01_000001_create_categorias_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->string('descripcion', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
```

**Archivo:** `database/migrations/2024_01_01_000002_create_marcas_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marcas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marcas');
    }
};
```

**Archivo:** `database/migrations/2024_01_01_000003_create_proveedores_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proveedores', function (Blueprint $table) {
            $table->id();
            $table->string('razon_social', 150);
            $table->string('ruc', 11)->unique();
            $table->string('telefono', 20)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('direccion', 200)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedores');
    }
};
```

**Archivo:** `database/migrations/2024_01_01_000004_create_clientes_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('documento', 11)->unique(); // DNI o RUC
            $table->string('telefono', 20)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('direccion', 200)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
```

**Productos.** Es la tabla relacionada: tiene llaves foráneas hacia categoría, marca, proveedor (opcional) e impuesto, y la unidad de medida con su código SUNAT (`NIU` por defecto). El precio se guarda con el impuesto incluido:

**Archivo:** `database/migrations/2024_01_01_000005_create_productos_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 30)->unique();
            $table->string('nombre', 150);
            $table->string('descripcion', 500)->nullable();
            $table->foreignId('categoria_id')->constrained('categorias');
            $table->foreignId('marca_id')->constrained('marcas');
            $table->foreignId('proveedor_id')->nullable()->constrained('proveedores')->nullOnDelete();
            $table->foreignId('impuesto_id')->constrained('impuestos');
            $table->string('unidad_medida', 5)->default('NIU');   // código SUNAT: NIU, KGM, LTR...
            $table->decimal('precio', 10, 2);            // precio de venta con el impuesto incluido
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('stock_minimo')->default(5);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
```

**Ventas.** Guarda la cabecera del comprobante: tipo (boleta o factura), serie y correlativo (únicos juntos), cliente, vendedor, fecha, subtotal, suma de impuestos y total. Incluye una **copia de los datos del cliente** (nombre, tipo y número de documento, dirección) y de la **empresa emisora** (`emisor`, en formato JSON) al momento de emitir:

**Archivo:** `database/migrations/2024_01_01_000006_create_ventas_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_comprobante', 10);              // boleta | factura
            $table->string('serie', 4);                          // B001, F001
            $table->unsignedInteger('correlativo');              // 1, 2, 3...
            $table->string('numero', 30)->unique();              // B001-00000001
            $table->foreignId('cliente_id')->constrained('clientes');
            // Copia de los datos del cliente al emitir (el comprobante no cambia si luego se edita el cliente)
            $table->string('cliente_nombre', 150);
            $table->string('cliente_tipo_doc', 1);               // 1 = DNI, 6 = RUC, 0 = sin documento
            $table->string('cliente_documento', 11)->nullable();
            $table->string('cliente_direccion', 200)->nullable();
            // Copia de los datos de la empresa emisora al emitir
            $table->json('emisor');
            $table->foreignId('user_id')->constrained('users');
            $table->dateTime('fecha');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('impuestos', 10, 2);       // suma de los impuestos de todas las líneas
            $table->decimal('total', 10, 2);
            $table->timestamps();

            $table->unique(['serie', 'correlativo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
```

**Detalle de ventas.** Cada línea guarda, además del producto y la cantidad, la unidad de medida, el valor unitario (precio sin impuesto), el precio unitario y el importe, y una **copia del impuesto aplicado** (nombre, tasa, base y monto). Así una venta ya registrada no cambia aunque el impuesto se modifique después:

**Archivo:** `database/migrations/2024_01_01_000007_create_detalle_ventas_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos');
            $table->unsignedInteger('cantidad');
            $table->string('unidad', 5)->default('NIU');
            $table->decimal('valor_unitario', 12, 4);    // precio sin impuesto
            $table->decimal('precio', 10, 2);            // precio unitario con impuesto
            $table->decimal('importe', 10, 2);           // cantidad x precio (impuesto incluido)
            // Copia del impuesto aplicado: si mañana cambia el IGV, la venta antigua no se altera
            $table->string('impuesto_nombre', 50);
            $table->decimal('impuesto_tasa', 5, 2);
            $table->decimal('subtotal', 10, 2);          // importe sin impuesto
            $table->decimal('monto_impuesto', 10, 2);    // importe - subtotal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_ventas');
    }
};
```

### 6.3 Modelos y relaciones (Eloquent)

Cada tabla tiene su modelo en `app/Models/`. En ellos se declaran los campos que pueden guardarse (`$fillable`) y las relaciones entre tablas (`belongsTo`, `hasMany`).

**`User`** cifra la contraseña automáticamente (cast `hashed`) y tiene el método `esAdmin()`, que usa el menú para mostrar la opción *Usuarios* solo al administrador:

**Archivo:** `app/Models/User.php`

```php
<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'activo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'activo' => 'boolean',
    ];

    public function esAdmin(): bool
    {
        return $this->rol === 'admin';
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }
}
```

**`Categoria`, `Marca`, `Proveedor` y `Cliente`** son modelos simples; las tres primeras tienen una relación `hasMany` hacia los productos:

**Archivo:** `app/Models/Categoria.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';
    protected $fillable = ['nombre', 'descripcion'];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}
```

**Archivo:** `app/Models/Marca.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Marca extends Model
{
    protected $table = 'marcas';
    protected $fillable = ['nombre'];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}
```

**Archivo:** `app/Models/Proveedor.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    protected $fillable = ['razon_social', 'ruc', 'telefono', 'email', 'direccion'];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}
```

**Archivo:** `app/Models/Cliente.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $fillable = ['nombre', 'documento', 'telefono', 'email', 'direccion'];

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }
}
```

**`Empresa`** representa a la empresa emisora. Entrega la URL del logo para las pantallas, el logo en base64 para incrustarlo en el PDF (DomPDF no siempre carga imágenes por URL) y `datosEmisor()`, que devuelve los datos que se copian a cada venta:

**Archivo:** `app/Models/Empresa.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Datos de la empresa emisora de los comprobantes. Solo existe un registro.
 */
class Empresa extends Model
{
    protected $table = 'empresas';
    protected $fillable = [
        'ruc', 'razon_social', 'nombre_comercial', 'direccion_fiscal', 'direccion_establecimiento',
        'telefono', 'email', 'logo', 'serie_boleta', 'serie_factura',
    ];

    /** La empresa configurada (o null si todavía no se registró). */
    public static function actual(): ?self
    {
        return self::first();
    }

    /** Nombre que se muestra en el menú: el comercial o, si no hay, la razón social. */
    public function getNombreVisibleAttribute(): string
    {
        return $this->nombre_comercial ?: $this->razon_social;
    }

    /** URL del logo para las pantallas (si no hay logo propio se usa el de VentaPlus). */
    public function getLogoUrlAttribute(): string
    {
        return $this->logo && file_exists(public_path($this->logo))
            ? asset($this->logo) . '?v=' . filemtime(public_path($this->logo))
            : asset('img/logo.png');
    }

    /** Logo en base64 para incrustarlo en el PDF (DomPDF no siempre carga imágenes por URL). */
    public function logoParaPdf(): ?string
    {
        $ruta = $this->logo && file_exists(public_path($this->logo)) ? public_path($this->logo) : public_path('img/logo.png');
        if (!file_exists($ruta)) {
            return null;
        }
        $mime = mime_content_type($ruta) ?: 'image/png';

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($ruta));
    }

    /** Datos que se copian a cada venta al emitir el comprobante. */
    public function datosEmisor(): array
    {
        return [
            'ruc'                       => $this->ruc,
            'razon_social'              => $this->razon_social,
            'nombre_comercial'          => $this->nombre_comercial,
            'direccion_fiscal'          => $this->direccion_fiscal,
            'direccion_establecimiento' => $this->direccion_establecimiento ?: $this->direccion_fiscal,
            'telefono'                  => $this->telefono,
            'email'                     => $this->email,
        ];
    }
}
```

**`Impuesto`** agrega una etiqueta lista para mostrar (por ejemplo `IGV (18%)`) y el método `porDefecto()`, que devuelve el impuesto marcado como predeterminado:

**Archivo:** `app/Models/Impuesto.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Impuesto extends Model
{
    protected $table = 'impuestos';
    protected $fillable = ['nombre', 'porcentaje', 'es_defecto'];
    protected $casts = ['porcentaje' => 'float', 'es_defecto' => 'boolean'];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }

    /** Texto para mostrar: "IGV (18%)", "Exonerado (0%)" */
    public function getEtiquetaAttribute(): string
    {
        return self::formatear($this->nombre, $this->porcentaje);
    }

    public static function formatear(string $nombre, $porcentaje): string
    {
        $p = rtrim(rtrim(number_format((float) $porcentaje, 2, '.', ''), '0'), '.');

        return "{$nombre} ({$p}%)";
    }

    /** Impuesto que se preselecciona al crear un producto (el marcado "por defecto", o el primero). */
    public static function porDefecto(): ?self
    {
        return self::where('es_defecto', true)->first() ?? self::orderBy('id')->first();
    }
}
```

**`Producto`** pertenece a una categoría, una marca, un proveedor y un impuesto, y define la lista de unidades de medida disponibles (código SUNAT y nombre):

**Archivo:** `app/Models/Producto.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';

    /** Unidades de medida más usadas (código SUNAT => nombre). */
    public const UNIDADES = [
        'NIU' => 'Unidad (NIU)',
        'KGM' => 'Kilogramo (KGM)',
        'LTR' => 'Litro (LTR)',
        'MTR' => 'Metro (MTR)',
        'BX'  => 'Caja (BX)',
        'ZZ'  => 'Servicio (ZZ)',
    ];

    protected $fillable = [
        'codigo', 'nombre', 'descripcion', 'categoria_id', 'marca_id',
        'proveedor_id', 'impuesto_id', 'unidad_medida', 'precio', 'stock', 'stock_minimo',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    public function impuesto()
    {
        return $this->belongsTo(Impuesto::class);
    }
}
```

**`Venta`** pertenece a un cliente y a un usuario y tiene muchos detalles. Convierte el campo `emisor` en arreglo, entrega el título del comprobante ("BOLETA DE VENTA ELECTRÓNICA" o "FACTURA ELECTRÓNICA"), el documento del cliente ("DNI …", "RUC …"), las operaciones gravadas y exoneradas, y `resumenImpuestos()`, que agrupa el monto de impuesto por tipo:

**Archivo:** `app/Models/Venta.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';
    protected $fillable = [
        'tipo_comprobante', 'serie', 'correlativo', 'numero', 'cliente_id',
        'cliente_nombre', 'cliente_tipo_doc', 'cliente_documento', 'cliente_direccion',
        'emisor', 'user_id', 'fecha', 'subtotal', 'impuestos', 'total',
    ];
    protected $casts = ['fecha' => 'datetime', 'emisor' => 'array'];

    /** Título que va en el comprobante. */
    public function getTituloComprobanteAttribute(): string
    {
        return $this->tipo_comprobante === 'factura' ? 'FACTURA ELECTRÓNICA' : 'BOLETA DE VENTA ELECTRÓNICA';
    }

    /** Tipo y número de documento del cliente: "DNI 45872136", "RUC 20456789123" o "-". */
    public function getClienteDocumentoEtiquetaAttribute(): string
    {
        return match ($this->cliente_tipo_doc) {
            '1'     => 'DNI ' . $this->cliente_documento,
            '6'     => 'RUC ' . $this->cliente_documento,
            default => '-',
        };
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    /** Suma de las líneas con impuesto (tasa mayor a 0): operaciones gravadas. */
    public function getOpGravadasAttribute(): float
    {
        return round($this->detalles->where('impuesto_tasa', '>', 0)->sum('subtotal'), 2);
    }

    /** Suma de las líneas con tasa 0: operaciones exoneradas. */
    public function getOpExoneradasAttribute(): float
    {
        return round($this->detalles->where('impuesto_tasa', '<=', 0)->sum('subtotal'), 2);
    }

    /**
     * Monto de impuesto agrupado por tipo (para el resumen de la venta y el PDF).
     * Devuelve, por ejemplo: [['etiqueta' => 'IGV (18%)', 'monto' => 0.27], ...]
     */
    public function resumenImpuestos()
    {
        return $this->detalles
            ->groupBy(fn ($d) => $d->impuesto_nombre . '|' . $d->impuesto_tasa)
            ->map(fn ($grupo) => [
                'etiqueta' => $grupo->first()->etiqueta_impuesto,
                'monto'    => round($grupo->sum('monto_impuesto'), 2),
            ])
            ->values();
    }
}
```

**`DetalleVenta`** pertenece a una venta y a un producto, y expone la etiqueta del impuesto aplicado en esa línea:

**Archivo:** `app/Models/DetalleVenta.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    protected $table = 'detalle_ventas';
    protected $fillable = [
        'venta_id', 'producto_id', 'cantidad', 'unidad', 'valor_unitario', 'precio', 'importe',
        'impuesto_nombre', 'impuesto_tasa', 'subtotal', 'monto_impuesto',
    ];

    /** Texto del impuesto aplicado en esta línea: "IGV (18%)" */
    public function getEtiquetaImpuestoAttribute(): string
    {
        return Impuesto::formatear($this->impuesto_nombre, $this->impuesto_tasa);
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
```

### 6.4 Datos de prueba (*seeder*) y creación de las tablas

El *seeder* crea 2 usuarios, una **empresa de demostración** (se edita en *Administración → Empresa*), los impuestos **IGV 18 %** (por defecto) y **Exonerado 0 %**, categorías, marcas, proveedores, clientes (uno con RUC, para probar la factura, y "Cliente Varios" para boletas) y 10 productos de ejemplo, todos con IGV:

**Archivo:** `database/seeders/DatabaseSeeder.php`

```php
<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Empresa;
use App\Models\Impuesto;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuarios (la contraseña se cifra automáticamente en el modelo)
        User::create(['name' => 'Administrador', 'email' => 'admin@ventaplus.com', 'password' => 'admin123', 'rol' => 'admin', 'activo' => true]);
        User::create(['name' => 'Vendedor Demo', 'email' => 'vendedor@ventaplus.com', 'password' => 'vendedor123', 'rol' => 'vendedor', 'activo' => true]);

        // Empresa emisora de los comprobantes (datos de demostración; se editan en Administración > Empresa)
        Empresa::create([
            'ruc'                       => '20123456789',
            'razon_social'              => 'VENTAPLUS COMERCIAL S.A.C.',
            'nombre_comercial'          => 'VentaPlus',
            'direccion_fiscal'          => 'Av. Principal 123, Lima, Lima, Lima',
            'direccion_establecimiento' => 'Av. Principal 123, Lima, Lima, Lima',
            'telefono'                  => '(01) 555 1234',
            'email'                     => 'ventas@ventaplus.com',
            'serie_boleta'              => 'B001',
            'serie_factura'             => 'F001',
        ]);

        // Impuestos (el primero queda como "por defecto" en los productos nuevos)
        $igv = Impuesto::create(['nombre' => 'IGV', 'porcentaje' => 18, 'es_defecto' => true]);
        Impuesto::create(['nombre' => 'Exonerado', 'porcentaje' => 0, 'es_defecto' => false]);

        // Categorías
        $cat = [];
        foreach ([
            'Bebidas' => 'Gaseosas, aguas y jugos',
            'Lácteos' => 'Leche, yogurt y derivados',
            'Abarrotes' => 'Productos de despensa',
            'Limpieza' => 'Artículos de limpieza del hogar',
            'Tecnología' => 'Accesorios y periféricos',
        ] as $nombre => $desc) {
            $cat[$nombre] = Categoria::create(['nombre' => $nombre, 'descripcion' => $desc])->id;
        }

        // Marcas
        $mar = [];
        foreach (['Coca-Cola', 'Gloria', 'Alicorp', 'Ayudín', 'Logitech', 'Samsung'] as $nombre) {
            $mar[$nombre] = Marca::create(['nombre' => $nombre])->id;
        }

        // Proveedores
        $p1 = Proveedor::create(['razon_social' => 'Distribuidora Lima Norte SAC', 'ruc' => '20512345678', 'telefono' => '987654321', 'email' => 'ventas@limanorte.pe', 'direccion' => 'Av. Túpac Amaru 1200, Lima'])->id;
        $p2 = Proveedor::create(['razon_social' => 'Tecno Import Perú SAC', 'ruc' => '20698765432', 'telefono' => '956123456', 'email' => 'contacto@tecnoimport.pe', 'direccion' => 'Jr. Quilca 450, Lima'])->id;

        // Clientes
        Cliente::create(['nombre' => 'Cliente Varios', 'documento' => '00000000', 'telefono' => null, 'email' => null, 'direccion' => null]);
        Cliente::create(['nombre' => 'María Fernández Quispe', 'documento' => '45872136', 'telefono' => '999111222', 'email' => 'maria@mail.com', 'direccion' => 'San Isidro, Lima']);
        Cliente::create(['nombre' => 'Carlos Ramírez Soto', 'documento' => '40128897', 'telefono' => '988222333', 'email' => 'carlos@mail.com', 'direccion' => 'Miraflores, Lima']);
        Cliente::create(['nombre' => 'Bodega El Sol EIRL', 'documento' => '20456789123', 'telefono' => '977333444', 'email' => 'elsol@mail.com', 'direccion' => 'Surquillo, Lima']);

        // Productos (el precio incluye el impuesto; todos con IGV 18 %)
        $productos = [
            ['P001', 'Gaseosa Coca-Cola 1.5L', 'Bebidas', 'Coca-Cola', $p1, 6.50, 60, 10],
            ['P002', 'Leche Gloria Entera 400g', 'Lácteos', 'Gloria', $p1, 4.80, 80, 15],
            ['P003', 'Yogurt Gloria Fresa 1L', 'Lácteos', 'Gloria', $p1, 8.90, 40, 10],
            ['P004', 'Aceite Primor 1L', 'Abarrotes', 'Alicorp', $p1, 11.50, 35, 8],
            ['P005', 'Fideos Don Vittorio 500g', 'Abarrotes', 'Alicorp', $p1, 3.20, 100, 20],
            ['P006', 'Detergente Ayudín 800g', 'Limpieza', 'Ayudín', $p1, 9.90, 25, 8],
            ['P007', 'Mouse Inalámbrico M185', 'Tecnología', 'Logitech', $p2, 45.00, 15, 5],
            ['P008', 'Teclado K120 USB', 'Tecnología', 'Logitech', $p2, 59.90, 12, 5],
            ['P009', 'Cable USB-C Samsung 1m', 'Tecnología', 'Samsung', $p2, 29.90, 30, 6],
            ['P010', 'Agua Mineral Cielo 625ml', 'Bebidas', 'Coca-Cola', $p1, 1.80, 4, 12], // stock bajo (demo)
        ];

        foreach ($productos as [$codigo, $nombre, $c, $m, $prov, $precio, $stock, $min]) {
            Producto::create([
                'codigo' => $codigo, 'nombre' => $nombre,
                'categoria_id' => $cat[$c], 'marca_id' => $mar[$m], 'proveedor_id' => $prov,
                'impuesto_id' => $igv->id, 'precio' => $precio, 'stock' => $stock, 'stock_minimo' => $min,
            ]);
        }
    }
}
```

Las tablas se crean y se cargan los datos con un solo comando:

```bash
php artisan migrate --seed
```

Además, se exportó el script completo (estructura + datos de prueba) a **`SQL/ventaplus.sql`**, tal como pide la entrega. Sirve como alternativa a las migraciones: se importa desde phpMyAdmin.

### 6.5 Rutas del sistema

Todas las rutas están en `routes/web.php`. Hay una zona **pública** (solo el login, protegida con `guest`) y una zona **privada** (protegida con `auth`). Dentro de la zona privada, los módulos de usuarios y de empresa exigen además el rol administrador (`rol:admin`). Las tablas maestras usan `Route::resource`, que genera de una vez las rutas de listar, crear, guardar, editar, actualizar y eliminar:

**Archivo:** `routes/web.php`

```php
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\ImpuestoController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Zona pública: login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Zona privada: requiere sesión iniciada
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD de tablas maestras
    Route::resource('categorias', CategoriaController::class)->except('show');
    Route::resource('marcas', MarcaController::class)->except('show');
    Route::resource('proveedores', ProveedorController::class)->except('show');
    Route::resource('clientes', ClienteController::class)->except('show');
    Route::resource('impuestos', ImpuestoController::class)->except('show');
    Route::resource('productos', ProductoController::class)->except('show');

    // Transacción de ventas
    Route::get('ventas/{venta}/pdf', [VentaController::class, 'pdf'])->name('ventas.pdf');
    Route::resource('ventas', VentaController::class)->only(['index', 'create', 'store', 'show']);

    // Solo administradores
    Route::middleware('rol:admin')->group(function () {
        Route::resource('usuarios', UserController::class)->except('show');
        Route::get('empresa', [EmpresaController::class, 'edit'])->name('empresa.edit');
        Route::put('empresa', [EmpresaController::class, 'update'])->name('empresa.update');
    });
});
```

El alias `rol` se registra en `app/Http/Kernel.php` y apunta al middleware propio `RolMiddleware`:

**Archivo:** `app/Http/Kernel.php`

```php
'rol' => \App\Http\Middleware\RolMiddleware::class,
```

**Archivo:** `app/Http/Middleware/RolMiddleware.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RolMiddleware
{
    /**
     * Permite el acceso solo a los roles indicados. Uso: ->middleware('rol:admin')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user || !in_array($user->rol, $roles, true)) {
            abort(403, 'No tiene permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}
```

Resumen de las rutas resultantes (se pueden listar con `php artisan route:list`):

| Grupo | Método y URI | Nombre | Controlador | Protección |
|---|---|---|---|---|
| Inicio | `GET /` | — | redirige al dashboard | — |
| Login | `GET /login` · `POST /login` | `login` · `login.post` | `AuthController` | `guest` |
| Cerrar sesión | `POST /logout` | `logout` | `AuthController` | `auth` |
| Dashboard | `GET /dashboard` | `dashboard` | `DashboardController@index` | `auth` |
| Categorías | `/categorias` (index, create, store, edit, update, destroy) | `categorias.*` | `CategoriaController` | `auth` |
| Marcas | `/marcas` (idem) | `marcas.*` | `MarcaController` | `auth` |
| Proveedores | `/proveedores` (idem) | `proveedores.*` | `ProveedorController` | `auth` |
| Clientes | `/clientes` (idem) | `clientes.*` | `ClienteController` | `auth` |
| Impuestos | `/impuestos` (idem) | `impuestos.*` | `ImpuestoController` | `auth` |
| Productos | `/productos` (idem) | `productos.*` | `ProductoController` | `auth` |
| Ventas | `GET /ventas` · `GET /ventas/create` · `POST /ventas` · `GET /ventas/{venta}` | `ventas.index` · `.create` · `.store` · `.show` | `VentaController` | `auth` |
| PDF de la venta | `GET /ventas/{venta}/pdf` | `ventas.pdf` | `VentaController@pdf` | `auth` |
| Usuarios | `/usuarios` (index, create, store, edit, update, destroy) | `usuarios.*` | `UserController` | `auth` + `rol:admin` |
| Empresa | `GET /empresa` · `PUT /empresa` | `empresa.edit` · `empresa.update` | `EmpresaController` | `auth` + `rol:admin` |

### 6.6 Autenticación (Login)

Se hizo un login propio, sin paquetes externos. `AuthController` valida el correo y la contraseña con `Auth::attempt()` y solo deja ingresar a usuarios **activos**; al cerrar sesión invalida la sesión y regenera el token:

**Archivo:** `app/Http/Controllers/AuthController.php`

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credenciales = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Solo pueden ingresar usuarios activos
        $credenciales['activo'] = 1;

        if (Auth::attempt($credenciales, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                ->with('success', '¡Bienvenido, ' . Auth::user()->name . '!');
        }

        return back()
            ->withErrors(['email' => 'Credenciales incorrectas o usuario inactivo.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Sesión cerrada correctamente.');
    }
}
```

La vista del login usa iconos de Font Awesome, burbujas animadas, un mensaje de error cuando las credenciales son incorrectas, un botón para ver u ocultar la contraseña y un spinner al enviar el formulario:

**Archivo:** `resources/views/auth/login.blade.php`

```html
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | VentaPlus</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body class="hold-transition login-page">

<ul class="bubbles"><li></li><li></li><li></li><li></li><li></li><li></li><li></li><li></li></ul>

<div class="login-box">
    <div class="card card-outline card-primary login-card {{ $errors->any() ? 'shake' : '' }}">
        <div class="card-header text-center">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="login-logo-img">
            <h1 class="h2 mb-0"><b>Venta</b>Plus</h1>
            <small class="text-muted">Sistema de Ventas e Inventario</small>
        </div>
        <div class="card-body">
            <p class="login-box-msg"><i class="fas fa-lock mr-1"></i> Ingrese sus credenciales para continuar</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" id="form-login">
                @csrf
                <div class="input-group mb-3">
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control"
                           placeholder="Correo electrónico" required autofocus>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="password" id="password" class="form-control"
                           placeholder="Contraseña" required>
                    <div class="input-group-append">
                        <div class="input-group-text" id="toggle-pass" style="cursor:pointer" title="Mostrar/ocultar">
                            <span class="fas fa-eye" id="icono-ojo"></span>
                        </div>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-7">
                        <div class="icheck-primary">
                            <input type="checkbox" name="remember" id="remember">
                            <label for="remember">&nbsp;Recordarme</label>
                        </div>
                    </div>
                    <div class="col-5">
                        <button type="submit" class="btn btn-primary btn-block btn-login" id="btn-login">
                            <i class="fas fa-sign-in-alt mr-1"></i> Ingresar
                        </button>
                    </div>
                </div>
            </form>

            <hr>
            <p class="text-center text-muted small mb-0">
                <i class="fas fa-info-circle"></i> Demo: <b>admin@ventaplus.com</b> / <b>admin123</b>
            </p>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if (session('status'))
        Swal.fire({toast: true, position: 'top-end', icon: 'info', title: @json(session('status')),
            showConfirmButton: false, timer: 3000, timerProgressBar: true});
    @endif
    @if ($errors->any())
        Swal.fire({icon: 'error', title: 'Acceso denegado', text: @json($errors->first()), confirmButtonColor: '#007bff'});
    @endif

    // Mostrar / ocultar contraseña
    $('#toggle-pass').on('click', function () {
        const campo = $('#password');
        const visible = campo.attr('type') === 'text';
        campo.attr('type', visible ? 'password' : 'text');
        $('#icono-ojo').toggleClass('fa-eye fa-eye-slash');
    });

    // Efecto de carga al enviar
    $('#form-login').on('submit', function () {
        $('#btn-login').prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-1"></span> Verificando...');
    });
</script>
</body>
</html>
```

Los efectos visuales (fondo con degradado animado, burbujas flotantes, tarjeta que entra suavemente, logo flotante y temblor al fallar) están en una hoja de estilos propia:

**Archivo:** `public/css/login.css`

```css
/* Login con efectos: fondo animado, burbujas, tarjeta con entrada suave y botón con hover */
body.login-page {
    min-height: 100vh;
    background: linear-gradient(-45deg, #0f2027, #203a43, #2c5364, #007bff);
    background-size: 400% 400%;
    animation: fondo 14s ease infinite;
    overflow: hidden;
}
@keyframes fondo { 0% {background-position: 0% 50%;} 50% {background-position: 100% 50%;} 100% {background-position: 0% 50%;} }

.login-card {
    border-radius: 14px;
    box-shadow: 0 15px 40px rgba(0,0,0,.35);
    animation: entrar .8s ease both;
    z-index: 2; position: relative;
}
@keyframes entrar { from {opacity: 0; transform: translateY(-40px) scale(.96);} to {opacity: 1; transform: none;} }

.login-card.shake { animation: entrar .8s ease both, temblar .5s .8s; }
@keyframes temblar { 0%,100% {transform: translateX(0);} 20%,60% {transform: translateX(-10px);} 40%,80% {transform: translateX(10px);} }

.login-logo-img { width: 74px; height: 74px; border-radius: 18px; margin-bottom: 8px; box-shadow: 0 6px 14px rgba(0,0,0,.25); animation: flotar 3s ease-in-out infinite; }
@keyframes flotar { 0%,100% {transform: translateY(0);} 50% {transform: translateY(-6px);} }

.btn-login { transition: transform .2s, box-shadow .2s; font-weight: 600; }
.btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(0,123,255,.45); }

.form-control:focus { box-shadow: 0 0 0 .2rem rgba(0,123,255,.25); }
.input-group-text { transition: background .2s, color .2s; }
.input-group:focus-within .input-group-text { background: #007bff; color: #fff; border-color: #007bff; }

/* Burbujas flotantes */
.bubbles { position: absolute; inset: 0; margin: 0; padding: 0; list-style: none; overflow: hidden; z-index: 1; }
.bubbles li { position: absolute; bottom: -160px; display: block; width: 40px; height: 40px; background: rgba(255,255,255,.12); border-radius: 50%; animation: subir 20s linear infinite; }
.bubbles li:nth-child(1) { left: 10%; width: 80px; height: 80px; animation-delay: 0s; }
.bubbles li:nth-child(2) { left: 22%; animation-delay: 2s; animation-duration: 14s; }
.bubbles li:nth-child(3) { left: 35%; width: 110px; height: 110px; animation-delay: 4s; }
.bubbles li:nth-child(4) { left: 48%; width: 60px; height: 60px; animation-delay: 1s; animation-duration: 24s; }
.bubbles li:nth-child(5) { left: 62%; animation-delay: 6s; }
.bubbles li:nth-child(6) { left: 75%; width: 120px; height: 120px; animation-delay: 3s; }
.bubbles li:nth-child(7) { left: 85%; width: 50px; height: 50px; animation-delay: 7s; animation-duration: 16s; }
.bubbles li:nth-child(8) { left: 93%; width: 90px; height: 90px; animation-delay: 5s; }
@keyframes subir { 0% {transform: translateY(0) rotate(0); opacity: 1;} 100% {transform: translateY(-1100px) rotate(600deg); opacity: 0;} }
```

### 6.7 Plantilla AdminLTE, menú y dashboard

Se usó la plantilla **AdminLTE 3**, cargada por CDN. El archivo `layouts/app.blade.php` es el diseño base de todas las pantallas privadas: contiene la barra superior con el usuario y el botón de cerrar sesión, el **menú lateral** (*Ventas*, *Maestros* y *Administración*), los mensajes flash con SweetAlert2 y la confirmación antes de eliminar. El logo y el nombre de la empresa configurada se muestran en la parte superior del menú. Las demás vistas lo extienden con `@extends('layouts.app')`. El menú de Maestros se arma recorriendo un arreglo, de modo que agregar una opción nueva es agregar una línea:

**Archivo:** `resources/views/layouts/app.blade.php`

```html
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') | VentaPlus</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- ====== BARRA SUPERIOR ====== --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('dashboard') }}" class="nav-link">Inicio</a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item d-none d-md-block">
                <span class="nav-link text-muted"><i class="far fa-calendar-alt mr-1"></i> {{ now()->format('d/m/Y') }}</span>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#">
                    <i class="fas fa-user-circle fa-lg mr-1"></i> {{ auth()->user()->name }}
                    <span class="badge badge-{{ auth()->user()->esAdmin() ? 'primary' : 'secondary' }}">{{ ucfirst(auth()->user()->rol) }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <span class="dropdown-item-text text-muted small">{{ auth()->user()->email }}</span>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i> Cerrar sesión
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    {{-- ====== MENÚ LATERAL ====== --}}
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('dashboard') }}" class="brand-link">
            @php $empresaMenu = \App\Models\Empresa::actual(); @endphp
            <img src="{{ $empresaMenu ? $empresaMenu->logo_url : asset('img/logo.png') }}" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.95; background:#fff; object-fit:contain">
            <span class="brand-text font-weight-bold">{{ \Illuminate\Support\Str::limit($empresaMenu?->nombre_visible ?? 'VentaPlus', 16) }}</span>
        </a>
        <div class="sidebar">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">VENTAS</li>
                    <li class="nav-item">
                        <a href="{{ route('ventas.create') }}" class="nav-link {{ request()->routeIs('ventas.create') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cash-register text-success"></i><p>Nueva venta</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('ventas.index') }}" class="nav-link {{ request()->routeIs('ventas.index', 'ventas.show') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-receipt text-info"></i><p>Historial de ventas</p>
                        </a>
                    </li>

                    <li class="nav-header">MAESTROS</li>
                    @php
                        $menu = [
                            ['productos', 'Productos', 'fas fa-boxes'],
                            ['categorias', 'Categorías', 'fas fa-tags'],
                            ['impuestos', 'Impuestos', 'fas fa-percent'],
                            ['marcas', 'Marcas', 'fas fa-copyright'],
                            ['proveedores', 'Proveedores', 'fas fa-truck'],
                            ['clientes', 'Clientes', 'fas fa-users'],
                        ];
                    @endphp
                    @foreach ($menu as [$ruta, $texto, $icono])
                        <li class="nav-item">
                            <a href="{{ route($ruta . '.index') }}" class="nav-link {{ request()->routeIs($ruta . '.*') ? 'active' : '' }}">
                                <i class="nav-icon {{ $icono }}"></i><p>{{ $texto }}</p>
                            </a>
                        </li>
                    @endforeach

                    @if (auth()->user()->esAdmin())
                        <li class="nav-header">ADMINISTRACIÓN</li>
                        <li class="nav-item">
                            <a href="{{ route('usuarios.index') }}" class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-shield text-warning"></i><p>Usuarios</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('empresa.edit') }}" class="nav-link {{ request()->routeIs('empresa.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-building text-info"></i><p>Empresa</p>
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </aside>

    {{-- ====== CONTENIDO ====== --}}
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <h1 class="m-0 text-dark">@yield('header')</h1>
            </div>
        </section>
        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>VentaPlus</strong> &mdash; Sistema de Ventas e Inventario · Laravel {{ app()->version() }}
        <div class="float-right d-none d-sm-inline-block">Proyecto Final</div>
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Mensajes flash (éxito / error) con SweetAlert2
    @if (session('success'))
        Swal.fire({toast: true, position: 'top-end', icon: 'success', title: @json(session('success')),
            showConfirmButton: false, timer: 3500, timerProgressBar: true});
    @endif
    @if (session('error'))
        Swal.fire({icon: 'error', title: 'Ocurrió un problema', text: @json(session('error')), confirmButtonColor: '#007bff'});
    @endif

    // Confirmación antes de eliminar
    $(document).on('submit', '.form-eliminar', function (e) {
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: '¿Eliminar registro?', text: 'Esta acción no se puede deshacer.', icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar', cancelButtonText: 'Cancelar'
        }).then(r => { if (r.isConfirmed) form.submit(); });
    });
</script>
@stack('scripts')
</body>
</html>
```

Algunos ajustes visuales del panel están en `public/css/app.css`:

**Archivo:** `public/css/app.css`

```css
/* Ajustes visuales del panel */
.brand-link .brand-image { width: 34px; height: 34px; margin-top: -3px; }
.small-box .icon > i { transition: transform .3s; }
.small-box:hover .icon > i { transform: scale(1.15); }
.card { transition: box-shadow .2s; }
.table td, .table th { vertical-align: middle; }
.content-header h1 { font-size: 1.6rem; font-weight: 600; }
.nav-sidebar .nav-link { transition: background .2s, padding-left .2s; }
.nav-sidebar .nav-link:hover:not(.active) { padding-left: 1.25rem; }
```

`DashboardController` calcula los datos del resumen: ventas e ingresos de hoy, cantidad de productos y clientes, productos con stock bajo, últimas ventas y el total vendido en cada uno de los últimos 7 días:

**Archivo:** `app/Http/Controllers/DashboardController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Venta;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = Carbon::today();

        $ventasHoy = Venta::whereDate('fecha', $hoy)->count();
        $totalHoy = Venta::whereDate('fecha', $hoy)->sum('total');
        $totalProductos = Producto::count();
        $totalClientes = Cliente::count();

        $stockBajo = Producto::whereColumn('stock', '<=', 'stock_minimo')
            ->orderBy('stock')->limit(6)->get();

        $ultimasVentas = Venta::with('cliente')->latest('fecha')->limit(6)->get();

        // Ventas de los últimos 7 días para el gráfico
        $labels = [];
        $valores = [];
        for ($i = 6; $i >= 0; $i--) {
            $dia = Carbon::today()->subDays($i);
            $labels[] = $dia->format('d/m');
            $valores[] = (float) Venta::whereDate('fecha', $dia)->sum('total');
        }

        return view('dashboard', compact(
            'ventasHoy', 'totalHoy', 'totalProductos', 'totalClientes',
            'stockBajo', 'ultimasVentas', 'labels', 'valores'
        ));
    }
}
```

La vista del dashboard muestra 4 tarjetas, el gráfico de ventas de los últimos 7 días con Chart.js, la lista de productos con stock bajo y las últimas ventas:

**Archivo:** `resources/views/dashboard.blade.php`

```html
@extends('layouts.app')
@section('title', 'Dashboard')
@section('header')
    <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
@endsection

@section('content')
<div class="callout callout-info">
    <h5><i class="fas fa-hand-sparkles mr-1"></i> ¡Hola, {{ auth()->user()->name }}!</h5>
    <p class="mb-0">Bienvenido al sistema <b>VentaPlus</b>. Aquí tiene el resumen del día.</p>
</div>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner"><h3>{{ $ventasHoy }}</h3><p>Ventas de hoy</p></div>
            <div class="icon"><i class="fas fa-shopping-cart"></i></div>
            <a href="{{ route('ventas.index') }}" class="small-box-footer">Ver ventas <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner"><h3>S/ {{ number_format($totalHoy, 2) }}</h3><p>Ingresos de hoy</p></div>
            <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
            <a href="{{ route('ventas.create') }}" class="small-box-footer">Nueva venta <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner"><h3>{{ $totalProductos }}</h3><p>Productos registrados</p></div>
            <div class="icon"><i class="fas fa-boxes"></i></div>
            <a href="{{ route('productos.index') }}" class="small-box-footer">Ver productos <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner"><h3>{{ $totalClientes }}</h3><p>Clientes</p></div>
            <div class="icon"><i class="fas fa-users"></i></div>
            <a href="{{ route('clientes.index') }}" class="small-box-footer">Ver clientes <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card card-primary card-outline">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-chart-bar mr-1"></i> Ventas de los últimos 7 días (S/)</h3></div>
            <div class="card-body"><canvas id="grafico" height="120"></canvas></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card card-danger card-outline">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-exclamation-triangle mr-1"></i> Productos con stock bajo</h3></div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Producto</th><th class="text-center">Stock</th><th class="text-center">Mínimo</th></tr></thead>
                    <tbody>
                    @forelse ($stockBajo as $p)
                        <tr><td>{{ $p->nombre }}</td>
                            <td class="text-center"><span class="badge badge-danger">{{ $p->stock }}</span></td>
                            <td class="text-center">{{ $p->stock_minimo }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">Todo el stock está en orden ✔</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card card-success card-outline">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-receipt mr-1"></i> Últimas ventas</h3></div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>N°</th><th>Fecha</th><th>Cliente</th><th class="text-right">Total</th><th></th></tr></thead>
            <tbody>
            @forelse ($ultimasVentas as $v)
                <tr>
                    <td>{{ $v->numero }}</td>
                    <td>{{ $v->fecha->format('d/m/Y H:i') }}</td>
                    <td>{{ $v->cliente->nombre }}</td>
                    <td class="text-right">S/ {{ number_format($v->total, 2) }}</td>
                    <td class="text-right"><a href="{{ route('ventas.show', $v) }}" class="btn btn-xs btn-info"><i class="fas fa-eye"></i></a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-3">Aún no hay ventas registradas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('grafico'), {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{label: 'Ventas (S/)', data: @json($valores),
                backgroundColor: 'rgba(0,123,255,.65)', borderColor: '#007bff', borderWidth: 1, borderRadius: 4}]
        },
        options: {plugins: {legend: {display: false}}, scales: {y: {beginAtZero: true}}}
    });
</script>
@endpush
```

### 6.8 Clase base de los CRUD y vistas genéricas

Para no repetir código en cada tabla maestra se creó la clase abstracta **`CrudController`**, que implementa `index` (con buscador y paginación), `create`, `store`, `edit`, `update` y `destroy`. Cada tabla solo declara qué la hace distinta: sus **columnas** (`columns`), sus **campos de formulario** (`fields`) y sus **reglas de validación** (`rules`). Además ofrece los ganchos opcionales `searchable`, `with` y `beforeSave`. Si se intenta borrar un registro que tiene datos relacionados, la base de datos lo impide y el sistema muestra un mensaje en lugar de fallar:

**Archivo:** `app/Http/Controllers/CrudController.php`

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

/**
 * Controlador base para los CRUD de las tablas maestras.
 * Cada tabla maestra hereda de esta clase y solo define:
 *  - el modelo, la ruta y los textos
 *  - las columnas del listado (columns)
 *  - los campos del formulario (fields)
 *  - las reglas de validación (rules)
 */
abstract class CrudController extends Controller
{
    protected string $model;
    protected string $route;
    protected string $title;
    protected string $singular;
    protected string $icon = 'fas fa-list';

    abstract protected function columns(): array;
    abstract protected function fields(): array;
    abstract protected function rules(?int $id = null): array;

    /** Columnas donde actúa el buscador del listado. */
    protected function searchable(): array
    {
        return [];
    }

    /** Relaciones a cargar en el listado (evita consultas N+1). */
    protected function with(): array
    {
        return [];
    }

    /** Permite transformar los datos antes de guardar. */
    protected function beforeSave(array $data, $item = null): array
    {
        return $data;
    }

    protected function meta(): array
    {
        return [
            'route'    => $this->route,
            'title'    => $this->title,
            'singular' => $this->singular,
            'icon'     => $this->icon,
        ];
    }

    public function index(Request $request)
    {
        $modelo = $this->model;
        $query = $modelo::with($this->with());

        $q = trim((string) $request->get('q', ''));
        if ($q !== '' && $this->searchable()) {
            $query->where(function ($w) use ($q) {
                foreach ($this->searchable() as $columna) {
                    $w->orWhere($columna, 'like', "%{$q}%");
                }
            });
        }

        $rows = $query->orderByDesc('id')->paginate(10)->withQueryString();

        return view('crud.index', $this->meta() + [
            'rows'    => $rows,
            'columns' => $this->columns(),
            'q'       => $q,
        ]);
    }

    public function create()
    {
        return view('crud.form', $this->meta() + [
            'fields' => $this->fields(),
            'item'   => null,
        ]);
    }

    public function store(Request $request)
    {
        $modelo = $this->model;
        $data = $request->validate($this->rules());
        $modelo::create($this->beforeSave($data, null));

        return redirect()->route($this->route . '.index')
            ->with('success', $this->singular . ' registrado correctamente.');
    }

    public function edit($id)
    {
        $modelo = $this->model;

        return view('crud.form', $this->meta() + [
            'fields' => $this->fields(),
            'item'   => $modelo::findOrFail($id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $modelo = $this->model;
        $item = $modelo::findOrFail($id);
        $data = $request->validate($this->rules((int) $id));
        $item->update($this->beforeSave($data, $item));

        return redirect()->route($this->route . '.index')
            ->with('success', $this->singular . ' actualizado correctamente.');
    }

    public function destroy($id)
    {
        $modelo = $this->model;
        $item = $modelo::findOrFail($id);

        try {
            $item->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'No se puede eliminar: el registro está relacionado con otros datos.');
        }

        return redirect()->route($this->route . '.index')
            ->with('success', $this->singular . ' eliminado correctamente.');
    }
}
```

Las dos vistas genéricas se adaptan a cualquier tabla a partir de lo que declara cada controlador. El **listado** dibuja las columnas, el buscador, los botones y la paginación (y entiende tipos de columna como `money`, `stock`, `percent` y `defecto`):

**Archivo:** `resources/views/crud/index.blade.php`

```html
@extends('layouts.app')
@section('title', $title)
@section('header')
    <i class="{{ $icon }} mr-2"></i> {{ $title }}
@endsection

@section('content')
<div class="card card-primary card-outline">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <form method="GET" class="form-inline">
                    <div class="input-group input-group-sm">
                        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar...">
                        <div class="input-group-append">
                            <button class="btn btn-default"><i class="fas fa-search"></i></button>
                            @if ($q !== '')
                                <a href="{{ route($route . '.index') }}" class="btn btn-default" title="Limpiar"><i class="fas fa-times"></i></a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-6 text-md-right mt-2 mt-md-0">
                <a href="{{ route($route . '.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Nuevo {{ strtolower($singular) }}
                </a>
            </div>
        </div>
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped mb-0">
            <thead class="thead-light">
                <tr>
                    <th style="width:60px">#</th>
                    @foreach ($columns as $c)
                        <th>{{ $c['label'] }}</th>
                    @endforeach
                    <th style="width:110px" class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td>{{ $row->id }}</td>
                    @foreach ($columns as $c)
                        @php $v = data_get($row, $c['key']); $t = $c['type'] ?? 'text'; @endphp
                        <td>
                            @if ($t === 'money')
                                S/ {{ number_format($v, 2) }}
                            @elseif ($t === 'percent')
                                {{ rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.') }} %
                            @elseif ($t === 'defecto')
                                @if ($v) <span class="badge badge-primary"><i class="fas fa-star mr-1"></i>Por defecto</span> @else — @endif
                            @elseif ($t === 'stock')
                                <span class="badge badge-{{ $v <= $row->stock_minimo ? 'danger' : 'success' }}">{{ $v }}</span>
                            @elseif ($t === 'rol')
                                <span class="badge badge-{{ $v === 'admin' ? 'primary' : 'secondary' }}">{{ ucfirst($v) }}</span>
                            @elseif ($t === 'bool')
                                <span class="badge badge-{{ $v ? 'success' : 'secondary' }}">{{ $v ? 'Activo' : 'Inactivo' }}</span>
                            @else
                                {{ $v !== null && $v !== '' ? $v : '—' }}
                            @endif
                        </td>
                    @endforeach
                    <td class="text-center">
                        <a href="{{ route($route . '.edit', $row->id) }}" class="btn btn-sm btn-warning" title="Editar"><i class="fas fa-edit"></i></a>
                        <form action="{{ route($route . '.destroy', $row->id) }}" method="POST" class="d-inline form-eliminar">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="Eliminar"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($columns) + 2 }}" class="text-center text-muted py-4">No hay registros para mostrar.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        <span class="text-muted small">Total: {{ $rows->total() }} registro(s)</span>
        <div class="float-right">{{ $rows->links('pagination::bootstrap-4') }}</div>
    </div>
</div>
@endsection
```

El **formulario** dibuja los campos según su tipo (texto, número, lista desplegable o área de texto). Cuando un campo trae un valor `default`, se preselecciona solo al crear un registro; al editar se respeta el valor guardado:

**Archivo:** `resources/views/crud/form.blade.php`

```html
@extends('layouts.app')
@section('title', ($item ? 'Editar ' : 'Nuevo ') . $singular)
@section('header')
    <i class="{{ $icon }} mr-2"></i> {{ $item ? 'Editar' : 'Nuevo' }} {{ strtolower($singular) }}
@endsection

@section('content')
<div class="card card-{{ $item ? 'warning' : 'primary' }} card-outline">
    <form action="{{ $item ? route($route . '.update', $item->id) : route($route . '.store') }}" method="POST">
        @csrf
        @if ($item) @method('PUT') @endif

        <div class="card-body">
            <div class="row">
                @foreach ($fields as $f)
                    @php
                        $name = $f['name'];
                        $type = $f['type'];
                        $valor = $type === 'password' ? '' : old($name, $item ? $item->{$name} : ($f['default'] ?? null));
                        if (is_bool($valor)) { $valor = (int) $valor; }
                    @endphp
                    <div class="col-md-{{ $f['col'] ?? 6 }}">
                        <div class="form-group">
                            <label for="{{ $name }}">{{ $f['label'] }}</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="{{ $f['icon'] ?? 'fas fa-pen' }}"></i></span>
                                </div>

                                @if ($type === 'select')
                                    <select name="{{ $name }}" id="{{ $name }}" class="form-control @error($name) is-invalid @enderror">
                                        @if (!empty($f['nullable']))
                                            <option value="">— Sin asignar —</option>
                                        @else
                                            <option value="" disabled {{ $valor === null || $valor === '' ? 'selected' : '' }}>Seleccione...</option>
                                        @endif
                                        @foreach ($f['options'] as $key => $texto)
                                            <option value="{{ $key }}" {{ (string) $valor === (string) $key ? 'selected' : '' }}>{{ $texto }}</option>
                                        @endforeach
                                    </select>
                                @elseif ($type === 'textarea')
                                    <textarea name="{{ $name }}" id="{{ $name }}" rows="3"
                                              class="form-control @error($name) is-invalid @enderror">{{ $valor }}</textarea>
                                @else
                                    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ $valor }}"
                                           @if (isset($f['step'])) step="{{ $f['step'] }}" @endif
                                           class="form-control @error($name) is-invalid @enderror"
                                           autocomplete="{{ $type === 'password' ? 'new-password' : 'off' }}">
                                @endif

                                @error($name)
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-{{ $item ? 'warning' : 'primary' }}">
                <i class="fas fa-save mr-1"></i> {{ $item ? 'Actualizar' : 'Guardar' }}
            </button>
            <a href="{{ route($route . '.index') }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> Volver</a>
        </div>
    </form>
</div>
@endsection
```

Con esa base, cada CRUD es un controlador corto. Estos son los de las tablas maestras simples:

**Archivo:** `app/Http/Controllers/CategoriaController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Validation\Rule;

class CategoriaController extends CrudController
{
    protected string $model = Categoria::class;
    protected string $route = 'categorias';
    protected string $title = 'Categorías';
    protected string $singular = 'Categoría';
    protected string $icon = 'fas fa-tags';

    protected function columns(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre'],
            ['label' => 'Descripción', 'key' => 'descripcion'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'nombre', 'label' => 'Nombre', 'type' => 'text', 'icon' => 'fas fa-tag', 'col' => 12],
            ['name' => 'descripcion', 'label' => 'Descripción', 'type' => 'textarea', 'icon' => 'fas fa-align-left', 'col' => 12],
        ];
    }

    protected function searchable(): array
    {
        return ['nombre', 'descripcion'];
    }

    protected function rules(?int $id = null): array
    {
        return [
            'nombre'      => ['required', 'string', 'max:100', Rule::unique('categorias', 'nombre')->ignore($id)],
            'descripcion' => ['nullable', 'string', 'max:255'],
        ];
    }
}
```

**Archivo:** `app/Http/Controllers/MarcaController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Validation\Rule;

class MarcaController extends CrudController
{
    protected string $model = Marca::class;
    protected string $route = 'marcas';
    protected string $title = 'Marcas';
    protected string $singular = 'Marca';
    protected string $icon = 'fas fa-copyright';

    protected function columns(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'nombre', 'label' => 'Nombre de la marca', 'type' => 'text', 'icon' => 'fas fa-copyright', 'col' => 12],
        ];
    }

    protected function searchable(): array
    {
        return ['nombre'];
    }

    protected function rules(?int $id = null): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100', Rule::unique('marcas', 'nombre')->ignore($id)],
        ];
    }
}
```

**Archivo:** `app/Http/Controllers/ProveedorController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Validation\Rule;

class ProveedorController extends CrudController
{
    protected string $model = Proveedor::class;
    protected string $route = 'proveedores';
    protected string $title = 'Proveedores';
    protected string $singular = 'Proveedor';
    protected string $icon = 'fas fa-truck';

    protected function columns(): array
    {
        return [
            ['label' => 'Razón social', 'key' => 'razon_social'],
            ['label' => 'RUC', 'key' => 'ruc'],
            ['label' => 'Teléfono', 'key' => 'telefono'],
            ['label' => 'Email', 'key' => 'email'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'razon_social', 'label' => 'Razón social', 'type' => 'text', 'icon' => 'fas fa-building', 'col' => 8],
            ['name' => 'ruc', 'label' => 'RUC (11 dígitos)', 'type' => 'text', 'icon' => 'fas fa-id-card', 'col' => 4],
            ['name' => 'telefono', 'label' => 'Teléfono', 'type' => 'text', 'icon' => 'fas fa-phone', 'col' => 6],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'icon' => 'fas fa-envelope', 'col' => 6],
            ['name' => 'direccion', 'label' => 'Dirección', 'type' => 'text', 'icon' => 'fas fa-map-marker-alt', 'col' => 12],
        ];
    }

    protected function searchable(): array
    {
        return ['razon_social', 'ruc', 'email'];
    }

    protected function rules(?int $id = null): array
    {
        return [
            'razon_social' => ['required', 'string', 'max:150'],
            'ruc'          => ['required', 'digits:11', Rule::unique('proveedores', 'ruc')->ignore($id)],
            'telefono'     => ['nullable', 'string', 'max:20'],
            'email'        => ['nullable', 'email', 'max:120'],
            'direccion'    => ['nullable', 'string', 'max:200'],
        ];
    }
}
```

**Archivo:** `app/Http/Controllers/ClienteController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Validation\Rule;

class ClienteController extends CrudController
{
    protected string $model = Cliente::class;
    protected string $route = 'clientes';
    protected string $title = 'Clientes';
    protected string $singular = 'Cliente';
    protected string $icon = 'fas fa-users';

    protected function columns(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'nombre'],
            ['label' => 'DNI / RUC', 'key' => 'documento'],
            ['label' => 'Teléfono', 'key' => 'telefono'],
            ['label' => 'Email', 'key' => 'email'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'nombre', 'label' => 'Nombre o razón social', 'type' => 'text', 'icon' => 'fas fa-user', 'col' => 8],
            ['name' => 'documento', 'label' => 'DNI / RUC', 'type' => 'text', 'icon' => 'fas fa-id-card', 'col' => 4],
            ['name' => 'telefono', 'label' => 'Teléfono', 'type' => 'text', 'icon' => 'fas fa-phone', 'col' => 6],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'icon' => 'fas fa-envelope', 'col' => 6],
            ['name' => 'direccion', 'label' => 'Dirección', 'type' => 'text', 'icon' => 'fas fa-map-marker-alt', 'col' => 12],
        ];
    }

    protected function searchable(): array
    {
        return ['nombre', 'documento', 'email'];
    }

    protected function rules(?int $id = null): array
    {
        return [
            'nombre'    => ['required', 'string', 'max:150'],
            'documento' => ['required', 'digits_between:8,11', Rule::unique('clientes', 'documento')->ignore($id)],
            'telefono'  => ['nullable', 'string', 'max:20'],
            'email'     => ['nullable', 'email', 'max:120'],
            'direccion' => ['nullable', 'string', 'max:200'],
        ];
    }
}
```

**Usuarios.** Solo accesible para el administrador. Si se edita sin escribir contraseña se conserva la anterior, y no se permite eliminar al usuario con la sesión activa:

**Archivo:** `app/Http/Controllers/UserController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Validation\Rule;

class UserController extends CrudController
{
    protected string $model = User::class;
    protected string $route = 'usuarios';
    protected string $title = 'Usuarios';
    protected string $singular = 'Usuario';
    protected string $icon = 'fas fa-user-shield';

    protected function columns(): array
    {
        return [
            ['label' => 'Nombre', 'key' => 'name'],
            ['label' => 'Email', 'key' => 'email'],
            ['label' => 'Rol', 'key' => 'rol', 'type' => 'rol'],
            ['label' => 'Estado', 'key' => 'activo', 'type' => 'bool'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Nombres y apellidos', 'type' => 'text', 'icon' => 'fas fa-user', 'col' => 6],
            ['name' => 'email', 'label' => 'Correo electrónico', 'type' => 'email', 'icon' => 'fas fa-envelope', 'col' => 6],
            ['name' => 'password', 'label' => 'Contraseña (dejar vacío para no cambiarla)', 'type' => 'password', 'icon' => 'fas fa-lock', 'col' => 6],
            ['name' => 'rol', 'label' => 'Rol', 'type' => 'select', 'icon' => 'fas fa-user-tag', 'col' => 3,
                'options' => ['admin' => 'Administrador', 'vendedor' => 'Vendedor']],
            ['name' => 'activo', 'label' => 'Estado', 'type' => 'select', 'icon' => 'fas fa-toggle-on', 'col' => 3,
                'options' => [1 => 'Activo', 0 => 'Inactivo']],
        ];
    }

    protected function searchable(): array
    {
        return ['name', 'email'];
    }

    protected function rules(?int $id = null): array
    {
        return [
            'name'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($id)],
            'password' => [$id ? 'nullable' : 'required', 'string', 'min:6'],
            'rol'      => ['required', Rule::in(['admin', 'vendedor'])],
            'activo'   => ['required', 'boolean'],
        ];
    }

    protected function beforeSave(array $data, $item = null): array
    {
        // Si no se escribe contraseña al editar, se conserva la anterior.
        // (El modelo User ya cifra la contraseña automáticamente con el cast "hashed").
        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }

    public function destroy($id)
    {
        if ((int) $id === auth()->id()) {
            return back()->with('error', 'No puede eliminar su propio usuario.');
        }

        return parent::destroy($id);
    }
}
```

La clase `Controller` es la base de todos los controladores:

**Archivo:** `app/Http/Controllers/Controller.php`

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
```

### 6.9 CRUD de impuestos

`ImpuestoController` hereda de `CrudController` y solo define sus tres campos: nombre, porcentaje y si se preselecciona en los productos nuevos. Como únicamente puede haber **un impuesto por defecto**, el gancho `beforeSave` desmarca a los demás cuando se marca uno. Un impuesto que ya usan productos no se puede eliminar:

**Archivo:** `app/Http/Controllers/ImpuestoController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Impuesto;
use Illuminate\Validation\Rule;

/**
 * CRUD de impuestos (IGV, Exonerado, ISC...).
 * Cada producto elige uno de estos impuestos; la venta lo aplica automáticamente.
 */
class ImpuestoController extends CrudController
{
    protected string $model = Impuesto::class;
    protected string $route = 'impuestos';
    protected string $title = 'Impuestos';
    protected string $singular = 'Impuesto';
    protected string $icon = 'fas fa-percent';

    protected function columns(): array
    {
        return [
            ['label' => 'Impuesto', 'key' => 'nombre'],
            ['label' => 'Porcentaje', 'key' => 'porcentaje', 'type' => 'percent'],
            ['label' => 'Por defecto', 'key' => 'es_defecto', 'type' => 'defecto'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'nombre', 'label' => 'Nombre del impuesto', 'type' => 'text', 'icon' => 'fas fa-tag', 'col' => 5],
            ['name' => 'porcentaje', 'label' => 'Porcentaje (%)', 'type' => 'number', 'step' => '0.01', 'icon' => 'fas fa-percent', 'col' => 4],
            ['name' => 'es_defecto', 'label' => 'Preseleccionar en productos nuevos', 'type' => 'select', 'icon' => 'fas fa-star', 'col' => 3,
                'default' => 0,
                'options' => [1 => 'Sí', 0 => 'No']],
        ];
    }

    protected function searchable(): array
    {
        return ['nombre'];
    }

    protected function rules(?int $id = null): array
    {
        return [
            'nombre'     => ['required', 'string', 'max:50', Rule::unique('impuestos', 'nombre')->ignore($id)],
            'porcentaje' => ['required', 'numeric', 'min:0', 'max:100'],
            'es_defecto' => ['required', 'boolean'],
        ];
    }

    protected function beforeSave(array $data, $item = null): array
    {
        // Solo un impuesto puede ser el "por defecto": al marcar este, se desmarcan los demás.
        if (!empty($data['es_defecto'])) {
            Impuesto::when($item, fn ($q) => $q->where('id', '!=', $item->id))
                ->update(['es_defecto' => false]);
        }

        return $data;
    }
}
```

### 6.10 Configuración de la empresa (datos y logo)

Los comprobantes necesitan identificar a quien vende. Por eso se creó el módulo **Empresa** (*Administración → Empresa*, solo para el administrador), donde se registran el RUC, la razón social, el nombre comercial, el domicilio fiscal, la dirección del establecimiento, el teléfono, el correo y el **logo**. Las series de los comprobantes (B001 para boletas y F001 para facturas) vienen definidas por defecto.

Como es un único registro, no usa la clase base de los CRUD: `EmpresaController` tiene solo `edit` y `update`. Valida que el RUC tenga 11 dígitos y que el logo sea una imagen PNG o JPG de hasta 2 MB. El logo se guarda en `public/img/empresa/` y se borra el anterior al subir uno nuevo:

**Archivo:** `app/Http/Controllers/EmpresaController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;

/**
 * Configuración de la empresa emisora (datos y logo que salen en los comprobantes).
 * Es un único registro, por eso no usa la clase base de los CRUD.
 */
class EmpresaController extends Controller
{
    public function edit()
    {
        $empresa = Empresa::actual() ?? new Empresa();

        return view('empresa.edit', compact('empresa'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'ruc'                       => ['required', 'digits:11'],
            'razon_social'              => ['required', 'string', 'max:150'],
            'nombre_comercial'          => ['nullable', 'string', 'max:150'],
            'direccion_fiscal'          => ['required', 'string', 'max:200'],
            'direccion_establecimiento' => ['nullable', 'string', 'max:200'],
            'telefono'                  => ['nullable', 'string', 'max:20'],
            'email'                     => ['nullable', 'email', 'max:120'],
            'logo'                      => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ], [
            'ruc.digits' => 'El RUC debe tener 11 dígitos.',
        ]);

        $empresa = Empresa::actual() ?? new Empresa();
        unset($data['logo']);

        // El logo se guarda en public/img/empresa
        if ($request->hasFile('logo')) {
            $archivo = $request->file('logo');
            $nombre = 'logo-' . time() . '.' . $archivo->getClientOriginalExtension();
            $archivo->move(public_path('img/empresa'), $nombre);

            if ($empresa->logo && file_exists(public_path($empresa->logo))) {
                @unlink(public_path($empresa->logo));   // se borra el logo anterior
            }
            $data['logo'] = 'img/empresa/' . $nombre;
        }

        $empresa->fill($data)->save();

        return redirect()->route('empresa.edit')->with('success', 'Datos de la empresa guardados correctamente.');
    }
}
```

El formulario sube el archivo con `enctype="multipart/form-data"` y muestra una **vista previa del logo** antes de guardar:

**Archivo:** `resources/views/empresa/edit.blade.php`

```html
@extends('layouts.app')
@section('title', 'Empresa')
@section('header')
    <i class="fas fa-building mr-2"></i> Datos de la empresa
@endsection

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('empresa.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-primary card-outline">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-id-card mr-1"></i> Datos del emisor</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label>RUC</label>
                            <input type="text" name="ruc" maxlength="11" class="form-control" value="{{ old('ruc', $empresa->ruc) }}" required>
                        </div>
                        <div class="form-group col-md-8">
                            <label>Razón social</label>
                            <input type="text" name="razon_social" class="form-control" value="{{ old('razon_social', $empresa->razon_social) }}" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label>Nombre comercial <small class="text-muted">(opcional)</small></label>
                            <input type="text" name="nombre_comercial" class="form-control" value="{{ old('nombre_comercial', $empresa->nombre_comercial) }}">
                        </div>
                        <div class="form-group col-md-12">
                            <label>Domicilio fiscal</label>
                            <input type="text" name="direccion_fiscal" class="form-control" value="{{ old('direccion_fiscal', $empresa->direccion_fiscal) }}" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label>Dirección del establecimiento <small class="text-muted">(si es distinta al domicilio fiscal)</small></label>
                            <input type="text" name="direccion_establecimiento" class="form-control" value="{{ old('direccion_establecimiento', $empresa->direccion_establecimiento) }}">
                        </div>
                        <div class="form-group col-md-5">
                            <label>Teléfono</label>
                            <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $empresa->telefono) }}">
                        </div>
                        <div class="form-group col-md-7">
                            <label>Correo</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $empresa->email) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-dark card-outline">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-image mr-1"></i> Logo de la empresa</h3></div>
                <div class="card-body text-center">
                    <img src="{{ $empresa->exists ? $empresa->logo_url : asset('img/logo.png') }}" alt="Logo" id="vista-logo"
                         style="max-width:100%; max-height:150px; object-fit:contain" class="mb-3">
                    <div class="form-group text-left mb-0">
                        <input type="file" name="logo" id="inp-logo" accept="image/png,image/jpeg" class="form-control-file">
                        <small class="text-muted">PNG o JPG, máximo 2 MB. Sale en el menú y en los comprobantes.</small>
                    </div>
                </div>
            </div>
            <div class="callout callout-info small">
                <i class="fas fa-info-circle"></i> Estos datos se copian a cada comprobante al emitirlo. Si luego cambia algo aquí, los comprobantes ya emitidos no se modifican.
            </div>
            <button type="submit" class="btn btn-primary btn-lg btn-block"><i class="fas fa-save mr-1"></i> Guardar</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Vista previa del logo antes de guardar
    document.getElementById('inp-logo').addEventListener('change', function () {
        if (this.files && this.files[0]) {
            document.getElementById('vista-logo').src = URL.createObjectURL(this.files[0]);
        }
    });
</script>
@endpush
```

### 6.11 CRUD de productos con tablas relacionadas

En el formulario de **productos**, la categoría, la marca, el proveedor, la **unidad de medida** y el **impuesto** se eligen desde listas desplegables. La unidad trae `Unidad (NIU)` por defecto y el impuesto trae seleccionado el impuesto por defecto (IGV 18 %). El listado muestra además la categoría, la marca y el impuesto de cada producto, cargados con `with()` para evitar consultas repetidas:

**Archivo:** `app/Http/Controllers/ProductoController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Impuesto;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\Proveedor;
use Illuminate\Validation\Rule;

/**
 * CRUD con TABLAS RELACIONADAS: un producto pertenece a una categoría,
 * una marca y (opcionalmente) un proveedor.
 */
class ProductoController extends CrudController
{
    protected string $model = Producto::class;
    protected string $route = 'productos';
    protected string $title = 'Productos';
    protected string $singular = 'Producto';
    protected string $icon = 'fas fa-boxes';

    protected function with(): array
    {
        return ['categoria', 'marca', 'proveedor', 'impuesto'];
    }

    protected function columns(): array
    {
        return [
            ['label' => 'Código', 'key' => 'codigo'],
            ['label' => 'Producto', 'key' => 'nombre'],
            ['label' => 'Categoría', 'key' => 'categoria.nombre'],
            ['label' => 'Marca', 'key' => 'marca.nombre'],
            ['label' => 'Impuesto', 'key' => 'impuesto.etiqueta'],
            ['label' => 'Precio', 'key' => 'precio', 'type' => 'money'],
            ['label' => 'Stock', 'key' => 'stock', 'type' => 'stock'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'codigo', 'label' => 'Código', 'type' => 'text', 'icon' => 'fas fa-barcode', 'col' => 4],
            ['name' => 'nombre', 'label' => 'Nombre del producto', 'type' => 'text', 'icon' => 'fas fa-box', 'col' => 8],
            ['name' => 'categoria_id', 'label' => 'Categoría', 'type' => 'select', 'icon' => 'fas fa-tags', 'col' => 3,
                'options' => Categoria::orderBy('nombre')->pluck('nombre', 'id')->toArray()],
            ['name' => 'marca_id', 'label' => 'Marca', 'type' => 'select', 'icon' => 'fas fa-copyright', 'col' => 3,
                'options' => Marca::orderBy('nombre')->pluck('nombre', 'id')->toArray()],
            ['name' => 'proveedor_id', 'label' => 'Proveedor (opcional)', 'type' => 'select', 'icon' => 'fas fa-truck', 'col' => 3,
                'nullable' => true,
                'options' => Proveedor::orderBy('razon_social')->pluck('razon_social', 'id')->toArray()],
            ['name' => 'unidad_medida', 'label' => 'Unidad de medida', 'type' => 'select', 'icon' => 'fas fa-ruler', 'col' => 3,
                'default' => 'NIU',                       // unidad por defecto
                'options' => Producto::UNIDADES],
            ['name' => 'precio', 'label' => 'Precio de venta', 'type' => 'number', 'step' => '0.01', 'icon' => 'fas fa-money-bill', 'col' => 3],
            ['name' => 'impuesto_id', 'label' => 'Impuesto', 'type' => 'select', 'icon' => 'fas fa-percent', 'col' => 3,
                'default' => Impuesto::porDefecto()?->id,   // IGV 18 % viene preseleccionado
                'options' => Impuesto::orderByDesc('es_defecto')->orderBy('id')->get()
                    ->mapWithKeys(fn ($i) => [$i->id => $i->etiqueta])->toArray()],
            ['name' => 'stock', 'label' => 'Stock', 'type' => 'number', 'step' => '1', 'icon' => 'fas fa-cubes', 'col' => 3],
            ['name' => 'stock_minimo', 'label' => 'Stock mínimo', 'type' => 'number', 'step' => '1', 'icon' => 'fas fa-exclamation-triangle', 'col' => 3],
            ['name' => 'descripcion', 'label' => 'Descripción', 'type' => 'textarea', 'icon' => 'fas fa-align-left', 'col' => 12],
        ];
    }

    protected function searchable(): array
    {
        return ['codigo', 'nombre'];
    }

    protected function rules(?int $id = null): array
    {
        return [
            'codigo'       => ['required', 'string', 'max:30', Rule::unique('productos', 'codigo')->ignore($id)],
            'nombre'       => ['required', 'string', 'max:150'],
            'descripcion'  => ['nullable', 'string', 'max:500'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'marca_id'     => ['required', 'exists:marcas,id'],
            'proveedor_id' => ['nullable', 'exists:proveedores,id'],
            'impuesto_id'  => ['required', 'exists:impuestos,id'],
            'unidad_medida' => ['required', Rule::in(array_keys(Producto::UNIDADES))],
            'precio'       => ['required', 'numeric', 'min:0'],
            'stock'        => ['required', 'integer', 'min:0'],
            'stock_minimo' => ['required', 'integer', 'min:0'],
        ];
    }
}
```

### 6.12 Emisión de comprobantes (boleta y factura)

Es la parte más importante del sistema. El flujo es el siguiente:

**a) Controlador.** `VentaController` tiene el historial (con buscador), la pantalla de nueva venta, la emisión, el detalle y el PDF. El registro de la venta (`store`) se ejecuta dentro de `DB::transaction()`: si cualquier paso falla **no se guarda nada**. Dentro de la transacción:

1. Se bloquea cada producto con `lockForUpdate()` (evita que dos ventas simultáneas descuenten el mismo stock), se verifica el stock y se calcula la base y el impuesto de cada línea con la fórmula del marco teórico. El precio y el impuesto se leen siempre de la base de datos, nunca del navegador.
2. Se identifica al cliente según su documento: 11 dígitos es **RUC**, 8 dígitos es **DNI** y `00000000` (Cliente Varios) es sin documento.
3. Se aplican las **reglas de SUNAT**: la **factura** solo se emite a un cliente con RUC, y la **boleta de más de S/ 700.00** exige un cliente con DNI.
4. Se obtiene la **serie** de la empresa (B001 o F001) y el siguiente **correlativo** de esa serie, y se arma el número: `B001-00000001`.
5. Se crea la venta con una **copia de los datos del cliente y de la empresa**, se guardan los detalles y se descuenta el stock.

**Archivo:** `app/Http/Controllers/VentaController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Empresa;
use App\Models\Producto;
use App\Models\Venta;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $ventas = Venta::with(['cliente', 'usuario'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where('numero', 'like', "%{$q}%")
                    ->orWhereHas('cliente', fn ($c) => $c->where('nombre', 'like', "%{$q}%"));
            })
            ->latest('fecha')
            ->paginate(10)
            ->withQueryString();

        return view('ventas.index', compact('ventas', 'q'));
    }

    /** Monto desde el cual la boleta exige identificar al cliente (SUNAT) */
    private const LIMITE_BOLETA_SIN_DOCUMENTO = 700;

    public function create()
    {
        if (!Empresa::actual()) {
            return redirect()->route('ventas.index')
                ->with('error', 'Antes de vender, el administrador debe registrar los datos de la empresa (Administración > Empresa).');
        }

        $clientes = Cliente::orderBy('nombre')->get();
        $productos = Producto::with('impuesto')->where('stock', '>', 0)->orderBy('nombre')->get();

        return view('ventas.create', compact('clientes', 'productos'));
    }

    /**
     * Registra la venta dentro de una TRANSACCIÓN:
     * si algo falla (por ejemplo stock insuficiente) no se guarda nada.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tipo_comprobante'    => ['required', 'in:boleta,factura'],
            'cliente_id'          => ['required', 'exists:clientes,id'],
            'items'               => ['required', 'array', 'min:1'],
            'items.*.producto_id' => ['required', 'exists:productos,id'],
            'items.*.cantidad'    => ['required', 'integer', 'min:1'],
        ], [
            'tipo_comprobante.required' => 'Seleccione el tipo de comprobante (boleta o factura).',
            'items.required' => 'Debe agregar al menos un producto a la venta.',
            'items.min'      => 'Debe agregar al menos un producto a la venta.',
        ]);

        $empresa = Empresa::actual();
        if (!$empresa) {
            return back()->withInput()->with('error', 'Falta registrar los datos de la empresa (Administración > Empresa).');
        }

        try {
            $venta = DB::transaction(function () use ($request, $empresa) {
                // Si un mismo producto viene repetido, se suman las cantidades
                $items = collect($request->items)
                    ->groupBy('producto_id')
                    ->map(fn ($grupo) => (int) $grupo->sum('cantidad'));

                $subtotal = 0;
                $impuestos = 0;
                $total = 0;
                $lineas = [];

                foreach ($items as $productoId => $cantidad) {
                    // lockForUpdate evita que dos ventas simultáneas descuenten el mismo stock
                    $producto = Producto::with('impuesto')->lockForUpdate()->findOrFail($productoId);

                    if ($producto->stock < $cantidad) {
                        throw new \RuntimeException(
                            "Stock insuficiente de «{$producto->nombre}» (disponible: {$producto->stock})."
                        );
                    }

                    // El precio y el impuesto se toman de la base de datos, nunca del navegador.
                    // El precio incluye el impuesto:  base = importe / (1 + tasa/100) ; impuesto = importe - base
                    $tasa = (float) $producto->impuesto->porcentaje;
                    $importe = round($producto->precio * $cantidad, 2);
                    $base = round($importe / (1 + $tasa / 100), 2);
                    $monto = round($importe - $base, 2);

                    $subtotal += $base;
                    $impuestos += $monto;
                    $total += $importe;

                    $lineas[] = [
                        'producto_id'     => $producto->id,
                        'cantidad'        => $cantidad,
                        'unidad'          => $producto->unidad_medida,
                        'valor_unitario'  => round($producto->precio / (1 + $tasa / 100), 4),   // precio sin impuesto
                        'precio'          => $producto->precio,
                        'importe'         => $importe,
                        // copia del impuesto aplicado (la venta no cambia si luego se edita el impuesto)
                        'impuesto_nombre' => $producto->impuesto->nombre,
                        'impuesto_tasa'   => $tasa,
                        'subtotal'        => $base,
                        'monto_impuesto'  => $monto,
                    ];

                    // Actualización de stock
                    $producto->decrement('stock', $cantidad);
                }

                // --- Reglas de SUNAT según el tipo de comprobante ---
                $cliente = Cliente::findOrFail($request->cliente_id);
                [$tipoDoc, $documento] = $this->identificarCliente($cliente);

                if ($request->tipo_comprobante === 'factura' && $tipoDoc !== '6') {
                    throw new \RuntimeException('La factura solo se puede emitir a un cliente con RUC. Seleccione un cliente con RUC.');
                }
                if ($request->tipo_comprobante === 'boleta' && $total > self::LIMITE_BOLETA_SIN_DOCUMENTO && $tipoDoc === '0') {
                    throw new \RuntimeException('Las boletas de más de S/ 700.00 exigen identificar al cliente con su DNI. Seleccione un cliente con DNI.');
                }

                // --- Serie y correlativo (cada serie tiene su propio contador) ---
                $serie = $request->tipo_comprobante === 'factura' ? $empresa->serie_factura : $empresa->serie_boleta;
                $correlativo = (int) Venta::where('serie', $serie)->lockForUpdate()->max('correlativo') + 1;

                $venta = Venta::create([
                    'tipo_comprobante'  => $request->tipo_comprobante,
                    'serie'             => $serie,
                    'correlativo'       => $correlativo,
                    'numero'            => $serie . '-' . str_pad($correlativo, 8, '0', STR_PAD_LEFT),
                    'cliente_id'        => $cliente->id,
                    // copia de los datos del cliente y de la empresa al momento de emitir
                    'cliente_nombre'    => $cliente->nombre,
                    'cliente_tipo_doc'  => $tipoDoc,
                    'cliente_documento' => $documento,
                    'cliente_direccion' => $cliente->direccion,
                    'emisor'            => $empresa->datosEmisor(),
                    'user_id'           => auth()->id(),
                    'fecha'             => now(),
                    'subtotal'          => round($subtotal, 2),
                    'impuestos'         => round($impuestos, 2),
                    'total'             => round($total, 2),
                ]);

                $venta->detalles()->createMany($lineas);

                return $venta;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('ventas.show', $venta)
            ->with('success', 'Venta ' . $venta->numero . ' procesada correctamente. Stock actualizado.');
    }

    public function show(Venta $venta)
    {
        $venta->load(['cliente', 'usuario', 'detalles.producto']);
        $empresa = Empresa::actual();

        return view('ventas.show', compact('venta', 'empresa'));
    }

    public function pdf(Venta $venta)
    {
        $venta->load(['usuario', 'detalles.producto']);
        $logo = Empresa::actual()?->logoParaPdf();

        return Pdf::loadView('ventas.pdf', compact('venta', 'logo'))
            ->setPaper('a4')
            ->download($venta->numero . '.pdf');
    }

    /**
     * Según el documento del cliente: 11 dígitos = RUC (tipo 6), 8 dígitos = DNI (tipo 1).
     * "00000000" (Cliente Varios) o vacío = sin documento (tipo 0).
     */
    private function identificarCliente(Cliente $cliente): array
    {
        $doc = preg_replace('/\D/', '', (string) $cliente->documento);

        if (strlen($doc) === 11) {
            return ['6', $doc];
        }
        if (strlen($doc) === 8 && $doc !== '00000000') {
            return ['1', $doc];
        }

        return ['0', null];
    }
}
```

**b) Vista de nueva venta.** Primero se elige el **tipo de comprobante** (boleta o factura) y luego el **cliente**: la lista sale del módulo Clientes (cada opción muestra el nombre y su DNI o RUC) y los datos del elegido se copian al comprobante internamente. Si el comprobante es factura, la lista solo muestra clientes con RUC. Después se agregan los productos al carrito. Laravel entrega a JavaScript los clientes y los productos (con su impuesto) mediante `window.VENTA`; los arreglos se arman antes con `@php` para que Blade los convierta correctamente a JSON con `@json`. El resumen de la derecha muestra Subtotal, un renglón por cada impuesto y Total:

**Archivo:** `resources/views/ventas/create.blade.php`

```html
@extends('layouts.app')
@section('title', 'Nueva venta')
@section('header')
    <i class="fas fa-cash-register mr-2"></i> Nueva venta
@endsection

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('ventas.store') }}" method="POST" id="form-venta">
    @csrf
    <div class="row">
        {{-- ===== Columna izquierda: datos y carrito ===== --}}
        <div class="col-lg-8">
            <div class="card card-primary card-outline">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-file-invoice mr-1"></i> Comprobante y cliente</h3></div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label class="d-block">Tipo de comprobante</label>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="tipo-boleta" name="tipo_comprobante" value="boleta" class="custom-control-input"
                                   {{ old('tipo_comprobante', 'boleta') === 'boleta' ? 'checked' : '' }}>
                            <label class="custom-control-label" for="tipo-boleta">Boleta de venta electrónica</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="tipo-factura" name="tipo_comprobante" value="factura" class="custom-control-input"
                                   {{ old('tipo_comprobante') === 'factura' ? 'checked' : '' }}>
                            <label class="custom-control-label" for="tipo-factura">Factura electrónica</label>
                        </div>
                    </div>

                    <label>Cliente</label>
                    <select name="cliente_id" id="sel-cliente" class="form-control" required></select>
                    {{-- Los datos del cliente se copian solos al comprobante; aquí solo se avisa si la regla de SUNAT no se cumple --}}
                    <div id="aviso-comprobante" class="alert alert-warning small mt-3 mb-0" style="display:none"></div>
                </div>
            </div>

            <div class="card card-success card-outline">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-plus-circle mr-1"></i> Agregar productos</h3></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-7 mb-2">
                            <select id="sel-producto" class="form-control">
                                <option value="">Seleccione un producto...</option>
                                @foreach ($productos as $p)
                                    <option value="{{ $p->id }}">{{ $p->codigo }} — {{ $p->nombre }} (Stock: {{ $p->stock }}) · S/ {{ number_format($p->precio, 2) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mb-2">
                            <input type="number" id="inp-cantidad" class="form-control" value="1" min="1" placeholder="Cant.">
                        </div>
                        <div class="col-md-3 mb-2">
                            <button type="button" id="btn-agregar" class="btn btn-success btn-block"><i class="fas fa-cart-plus mr-1"></i> Agregar</button>
                        </div>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-bordered mb-0" id="tabla-carrito">
                        <thead class="thead-light">
                            <tr><th>Producto</th><th class="text-right">Precio</th><th style="width:110px">Cantidad</th>
                                <th>Impuesto</th><th class="text-right">Monto impuesto</th>
                                <th class="text-right">Importe</th><th style="width:50px"></th></tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ===== Columna derecha: resumen de facturación ===== --}}
        <div class="col-lg-4">
            <div class="card card-dark card-outline">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-file-invoice-dollar mr-1"></i> Resumen de facturación</h3></div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr><td>Subtotal</td><td class="text-right" id="lbl-subtotal">S/ 0.00</td></tr>
                        {{-- Las filas de impuestos (IGV, Exonerado...) las inserta venta.js antes del TOTAL --}}
                        <tr class="border-top" id="fila-total"><td><b class="h5">TOTAL</b></td><td class="text-right"><b class="h4 text-success" id="lbl-total">S/ 0.00</b></td></tr>
                    </table>
                </div>
                <div class="card-footer">
                    <button type="submit" id="btn-guardar" class="btn btn-success btn-lg btn-block" disabled>
                        <i class="fas fa-check-circle mr-1"></i> Procesar venta
                    </button>
                    <a href="{{ route('ventas.index') }}" class="btn btn-default btn-block mt-2">Cancelar</a>
                </div>
            </div>
            <div class="callout callout-info small">
                <i class="fas fa-info-circle"></i> Los precios incluyen impuesto. Al registrar la venta se descuenta el stock automáticamente.
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
@php
    $clientesJs = $clientes->map(function ($c) {
        return [
            'id'        => $c->id,
            'nombre'    => $c->nombre,
            'documento' => preg_replace('/\D/', '', (string) $c->documento),
            'direccion' => $c->direccion,
        ];
    })->values();
    $productosJs = $productos->map(function ($p) {
        return [
            'id'       => $p->id,
            'codigo'   => $p->codigo,
            'nombre'   => $p->nombre,
            'precio'   => (float) $p->precio,
            'stock'    => $p->stock,
            'impuesto' => $p->impuesto->nombre,
            'tasa'     => (float) $p->impuesto->porcentaje,
        ];
    })->values();
@endphp
<script>
    window.VENTA = {
        clientes: @json($clientesJs),
        clienteActual: @json(old('cliente_id')),
        limiteBoleta: 700,
        productos: @json($productosJs),
        anteriores: @json(old('items', []))
    };
</script>
<script src="{{ asset('js/venta.js') }}"></script>
@endpush
```

**c) Lógica del carrito (`venta.js`).** Con jQuery se arma la lista de clientes según el comprobante, se avisa cuando una boleta supera S/ 700 sin cliente con DNI (y se bloquea el botón), se agregan y quitan productos, se valida el stock, se calcula en cada línea la base y el monto del impuesto, se agrupan los montos por impuesto para el resumen y se pide confirmación con SweetAlert2 antes de procesar la venta. El servidor vuelve a validar todo, por lo que las reglas no dependen del navegador:

**Archivo:** `public/js/venta.js`

```js
/**
 * Lógica del formulario de nueva venta (carrito + cálculo de impuestos).
 * Los datos llegan desde Laravel en window.VENTA (ver ventas/create.blade.php).
 * Cada producto trae su propio impuesto (nombre y tasa), configurado en Maestros > Productos.
 */
$(function () {
    const productos = window.VENTA.productos;     // [{id, codigo, nombre, precio, stock, impuesto, tasa}]
    const clientes = window.VENTA.clientes;       // [{id, nombre, documento, direccion}] (módulo Clientes)
    const LIMITE_BOLETA = window.VENTA.limiteBoleta;   // 700: desde ahí la boleta exige DNI
    let carrito = [];                             // [{id, nombre, precio, stock, cantidad, impuesto, tasa}]
    let totalActual = 0;

    const dinero = n => 'S/ ' + Number(n).toFixed(2);
    const redondear = n => Math.round(n * 100) / 100;
    const esc = t => $('<div>').text(t).html();
    const etiqueta = (nombre, tasa) => nombre + ' (' + Number(tasa) + '%)';   // IGV (18%)

    // ---- Comprobante y cliente ------------------------------------------------
    const tipoComprobante = () => $('input[name=tipo_comprobante]:checked').val();

    // 11 dígitos = RUC, 8 dígitos = DNI ("00000000" es Cliente Varios, sin documento)
    function tipoDocumento(c) {
        if (c.documento.length === 11) return 'RUC';
        if (c.documento.length === 8 && c.documento !== '00000000') return 'DNI';
        return null;
    }

    function clienteElegido() {
        return clientes.find(c => c.id === Number($('#sel-cliente').val()));
    }

    // La lista de clientes depende del comprobante: la factura solo admite clientes con RUC
    function llenarClientes() {
        const factura = tipoComprobante() === 'factura';
        const previo = $('#sel-cliente').val() || window.VENTA.clienteActual;
        const $s = $('#sel-cliente').empty().append('<option value="" disabled selected>Seleccione un cliente...</option>');

        clientes.forEach(function (c) {
            const t = tipoDocumento(c);
            if (factura && t !== 'RUC') return;
            $s.append($('<option>').val(c.id).text(c.nombre + (t ? ' — ' + t + ' ' + c.documento : ' — sin documento')));
        });

        if (previo && $s.find('option[value="' + previo + '"]').length) $s.val(previo);
        validarComprobante();
    }

    // Reglas de SUNAT: se avisa aquí y el servidor las vuelve a validar al registrar
    function validarComprobante() {
        const c = clienteElegido();
        let aviso = '';
        if (tipoComprobante() === 'boleta' && totalActual > LIMITE_BOLETA && (!c || tipoDocumento(c) === null)) {
            aviso = 'La boleta supera S/ ' + LIMITE_BOLETA + ': seleccione un cliente con DNI (no puede ser "Cliente Varios").';
        }
        $('#aviso-comprobante').text(aviso).toggle(aviso !== '');
        $('#btn-guardar').prop('disabled', carrito.length === 0 || aviso !== '');
    }

    function buscar(id) {
        return productos.find(p => p.id === Number(id));
    }

    function nuevaLinea(p, cantidad) {
        return {id: p.id, nombre: p.codigo + ' — ' + p.nombre, precio: p.precio, stock: p.stock,
                cantidad: cantidad, impuesto: p.impuesto, tasa: p.tasa};
    }

    function agregar(id, cantidad) {
        const p = buscar(id);
        if (!p) return;
        const existente = carrito.find(i => i.id === p.id);
        const nueva = (existente ? existente.cantidad : 0) + cantidad;

        if (nueva > p.stock) {
            Swal.fire({icon: 'warning', title: 'Stock insuficiente',
                text: 'Solo hay ' + p.stock + ' unidad(es) disponibles de «' + p.nombre + '».'});
            return;
        }
        if (existente) { existente.cantidad = nueva; }
        else { carrito.push(nuevaLinea(p, cantidad)); }
        pintar();
    }

    function pintar() {
        const $tb = $('#tabla-carrito tbody').empty();
        let subtotal = 0, total = 0;
        const porImpuesto = {};   // {'IGV (18%)': monto, 'Exonerado (0%)': monto}

        if (carrito.length === 0) {
            $tb.append('<tr><td colspan="7" class="text-center text-muted py-3">Aún no agregó productos.</td></tr>');
        }

        carrito.forEach(function (it, i) {
            // El precio incluye el impuesto:  base = importe / (1 + tasa/100) ; impuesto = importe - base
            const importe = redondear(it.precio * it.cantidad);
            const base = redondear(importe / (1 + it.tasa / 100));
            const monto = redondear(importe - base);
            const nombreImp = etiqueta(it.impuesto, it.tasa);

            subtotal += base;
            total += importe;
            porImpuesto[nombreImp] = (porImpuesto[nombreImp] || 0) + monto;

            $tb.append(
                '<tr>' +
                '<td>' + esc(it.nombre) +
                    '<input type="hidden" name="items[' + i + '][producto_id]" value="' + it.id + '">' +
                    '<input type="hidden" name="items[' + i + '][cantidad]" value="' + it.cantidad + '"></td>' +
                '<td class="text-right">' + dinero(it.precio) + '</td>' +
                '<td><input type="number" min="1" max="' + it.stock + '" value="' + it.cantidad + '" class="form-control form-control-sm cambiar-cant" data-i="' + i + '"></td>' +
                '<td><span class="badge badge-info">' + esc(nombreImp) + '</span></td>' +
                '<td class="text-right">' + dinero(monto) + '</td>' +
                '<td class="text-right">' + dinero(importe) + '</td>' +
                '<td class="text-center"><button type="button" class="btn btn-sm btn-danger quitar" data-i="' + i + '"><i class="fas fa-trash"></i></button></td>' +
                '</tr>'
            );
        });

        // Resumen: Subtotal, una fila por cada tipo de impuesto y Total
        $('#lbl-subtotal').text(dinero(subtotal));
        $('.fila-impuesto').remove();
        const nombres = Object.keys(porImpuesto);
        if (nombres.length === 0) {
            $('#fila-total').before('<tr class="fila-impuesto"><td>Impuestos</td><td class="text-right">' + dinero(0) + '</td></tr>');
        }
        nombres.forEach(function (n) {
            $('#fila-total').before('<tr class="fila-impuesto"><td>' + esc(n) + '</td><td class="text-right">' + dinero(porImpuesto[n]) + '</td></tr>');
        });
        $('#lbl-total').text(dinero(total));
        totalActual = total;
        validarComprobante();
    }

    $('#btn-agregar').on('click', function () {
        const id = $('#sel-producto').val();
        const cant = parseInt($('#inp-cantidad').val(), 10);
        if (!id) { Swal.fire({icon: 'info', title: 'Seleccione un producto'}); return; }
        if (!cant || cant < 1) { Swal.fire({icon: 'info', title: 'Ingrese una cantidad válida'}); return; }
        agregar(id, cant);
        $('#sel-producto').val('');
        $('#inp-cantidad').val(1);
    });

    $(document).on('click', '.quitar', function () {
        carrito.splice($(this).data('i'), 1);
        pintar();
    });

    $(document).on('change', '.cambiar-cant', function () {
        const it = carrito[$(this).data('i')];
        let v = parseInt($(this).val(), 10);
        if (!v || v < 1) v = 1;
        if (v > it.stock) {
            Swal.fire({icon: 'warning', title: 'Stock insuficiente', text: 'Máximo disponible: ' + it.stock});
            v = it.stock;
        }
        it.cantidad = v;
        pintar();
    });

    // Confirmación antes de registrar
    let confirmado = false;
    $('#form-venta').on('submit', function (e) {
        if (confirmado) return;
        e.preventDefault();
        if (carrito.length === 0) return;
        const form = this;
        Swal.fire({
            title: '¿Procesar la venta?', text: 'Total a cobrar: ' + $('#lbl-total').text(), icon: 'question',
            showCancelButton: true, confirmButtonColor: '#28a745', confirmButtonText: 'Sí, procesar', cancelButtonText: 'Revisar'
        }).then(function (r) { if (r.isConfirmed) { confirmado = true; form.submit(); } });
    });

    $('input[name=tipo_comprobante]').on('change', llenarClientes);
    $('#sel-cliente').on('change', validarComprobante);

    // Si hubo un error del servidor, se restaura el carrito anterior
    (window.VENTA.anteriores || []).forEach(function (a) {
        const p = buscar(a.producto_id);
        if (p) carrito.push(nuevaLinea(p, parseInt(a.cantidad, 10) || 1));
    });
    llenarClientes();
    pintar();
});
```

**d) Historial y detalle.** El historial lista los comprobantes con su número, tipo, cliente, subtotal, impuestos y total. El detalle muestra los datos del emisor (con el logo de la empresa), el título del comprobante, el cliente, los productos con su precio e importe y el resumen de Subtotal, impuestos y Total. Los datos del emisor y del cliente se leen de la copia guardada en la venta. El desglose por línea va en el comprobante PDF (ver 6.13):

**Archivo:** `resources/views/ventas/index.blade.php`

```html
@extends('layouts.app')
@section('title', 'Historial de ventas')
@section('header')
    <i class="fas fa-receipt mr-2"></i> Historial de ventas
@endsection

@section('content')
<div class="card card-info card-outline">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <form method="GET">
                    <div class="input-group input-group-sm">
                        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar por N° de comprobante o cliente...">
                        <div class="input-group-append">
                            <button class="btn btn-default"><i class="fas fa-search"></i></button>
                            @if ($q !== '')
                                <a href="{{ route('ventas.index') }}" class="btn btn-default"><i class="fas fa-times"></i></a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-6 text-md-right mt-2 mt-md-0">
                <a href="{{ route('ventas.create') }}" class="btn btn-success btn-sm"><i class="fas fa-cash-register mr-1"></i> Nueva venta</a>
            </div>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover table-striped mb-0">
            <thead class="thead-light">
                <tr><th>Comprobante</th><th>Fecha</th><th>Cliente</th><th>Vendedor</th>
                    <th class="text-right">Subtotal</th><th class="text-right">Impuestos</th><th class="text-right">Total</th>
                    <th class="text-center" style="width:120px">Acciones</th></tr>
            </thead>
            <tbody>
            @forelse ($ventas as $v)
                <tr>
                    <td><b>{{ $v->numero }}</b><br><small class="text-muted">{{ $v->tipo_comprobante === 'factura' ? 'Factura' : 'Boleta' }}</small></td>
                    <td>{{ $v->fecha->format('d/m/Y H:i') }}</td>
                    <td>{{ $v->cliente_nombre }}</td>
                    <td>{{ $v->usuario->name }}</td>
                    <td class="text-right">S/ {{ number_format($v->subtotal, 2) }}</td>
                    <td class="text-right">S/ {{ number_format($v->impuestos, 2) }}</td>
                    <td class="text-right"><b>S/ {{ number_format($v->total, 2) }}</b></td>
                    <td class="text-center">
                        <a href="{{ route('ventas.show', $v) }}" class="btn btn-sm btn-info" title="Ver detalle"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('ventas.pdf', $v) }}" class="btn btn-sm btn-danger" title="Descargar PDF"><i class="fas fa-file-pdf"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No hay ventas registradas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        <span class="text-muted small">Total: {{ $ventas->total() }} venta(s)</span>
        <div class="float-right">{{ $ventas->links('pagination::bootstrap-4') }}</div>
    </div>
</div>
@endsection
```

**Archivo:** `resources/views/ventas/show.blade.php`

```html
@extends('layouts.app')
@section('title', 'Comprobante ' . $venta->numero)
@section('header')
    <i class="fas fa-file-invoice mr-2"></i> {{ $venta->tipo_comprobante === 'factura' ? 'Factura' : 'Boleta' }} {{ $venta->numero }}
@endsection

@section('content')
<div class="invoice p-4 bg-white elevation-1">
    <div class="row mb-3">
        <div class="col-8">
            <div class="d-flex align-items-center">
                <img src="{{ $empresa ? $empresa->logo_url : asset('img/logo.png') }}" style="max-height:60px; max-width:110px; object-fit:contain" class="mr-3">
                <div>
                    <h5 class="mb-0"><b>{{ $venta->emisor['razon_social'] }}</b></h5>
                    <small class="text-muted">{{ $venta->emisor['direccion_fiscal'] }}</small>
                </div>
            </div>
        </div>
        <div class="col-4 text-right">
            <div class="border rounded p-2 d-inline-block text-center">
                <small>RUC {{ $venta->emisor['ruc'] }}</small><br>
                <b>{{ $venta->titulo_comprobante }}</b><br>
                <b class="text-primary">{{ $venta->numero }}</b>
            </div>
            <div><small class="text-muted">{{ $venta->fecha->format('d/m/Y H:i') }}</small></div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-sm-6">
            <b>Cliente</b><br>
            {{ $venta->cliente_nombre }}<br>
            {{ $venta->cliente_documento_etiqueta }}<br>
            {{ $venta->cliente_direccion }}
        </div>
        <div class="col-sm-6 text-sm-right">
            <b>Vendedor</b><br>{{ $venta->usuario->name }}
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead><tr><th>Código</th><th>Producto</th><th class="text-right">Cant.</th><th class="text-right">Precio</th><th class="text-right">Importe</th></tr></thead>
            <tbody>
            @foreach ($venta->detalles as $d)
                <tr>
                    <td>{{ $d->producto->codigo }}</td>
                    <td>{{ $d->producto->nombre }}</td>
                    <td class="text-right">{{ $d->cantidad }}</td>
                    <td class="text-right">S/ {{ number_format($d->precio, 2) }}</td>
                    <td class="text-right">S/ {{ number_format($d->importe, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="row">
        <div class="col-md-5 ml-auto">
            <table class="table">
                <tr><th>Subtotal</th><td class="text-right">S/ {{ number_format($venta->subtotal, 2) }}</td></tr>
                @foreach ($venta->resumenImpuestos() as $imp)
                    <tr><th>{{ $imp['etiqueta'] }}</th><td class="text-right">S/ {{ number_format($imp['monto'], 2) }}</td></tr>
                @endforeach
                <tr><th class="h5">Total</th><td class="text-right h5 text-success"><b>S/ {{ number_format($venta->total, 2) }}</b></td></tr>
            </table>
        </div>
    </div>

    <div class="row no-print mt-3">
        <div class="col-12">
            <a href="{{ route('ventas.pdf', $venta) }}" class="btn btn-danger"><i class="fas fa-file-pdf mr-1"></i> Descargar PDF</a>
            <a href="{{ route('ventas.create') }}" class="btn btn-success"><i class="fas fa-cash-register mr-1"></i> Nueva venta</a>
            <a href="{{ route('ventas.index') }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> Volver</a>
        </div>
    </div>
</div>
@endsection
```

### 6.13 Generación del comprobante en PDF

Se instaló `barryvdh/laravel-dompdf`. El método `VentaController@pdf` (ver 6.12) carga la vista `ventas/pdf.blade.php` y la descarga con el número del comprobante como nombre (por ejemplo `B001-00000001.pdf`). El comprobante incluye:

- **Emisor:** logo, razón social, nombre comercial, domicilio fiscal, dirección del establecimiento, contacto y RUC.
- **Denominación y número:** "BOLETA DE VENTA ELECTRÓNICA" o "FACTURA ELECTRÓNICA", con la serie y el correlativo.
- **Cliente:** nombre o razón social, DNI o RUC y dirección; además la fecha de emisión, la moneda y el vendedor.
- **Detalle:** cantidad, unidad de medida, código, descripción, valor unitario (sin impuesto), precio unitario (con impuesto) e importe.
- **Totales:** operaciones gravadas y exoneradas, el monto de cada impuesto con su nombre y tasa, el importe total y el **monto en letras**.
- **Leyenda:** "Documento de demostración… sin validez tributaria", porque no se envía a SUNAT.

**Archivo:** `resources/views/ventas/pdf.blade.php`

```html
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $venta->titulo_comprobante }} {{ $venta->numero }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .header { width: 100%; border-bottom: 3px solid #007bff; padding-bottom: 10px; margin-bottom: 14px; }
        .header td { vertical-align: top; }
        .empresa { font-size: 17px; font-weight: bold; color: #007bff; }
        .caja { border: 2px solid #007bff; padding: 8px; text-align: center; width: 200px; }
        .caja .titulo { font-weight: bold; font-size: 12px; }
        .caja .numero { font-weight: bold; font-size: 14px; color: #007bff; }
        .info { width: 100%; margin-bottom: 12px; border: 1px solid #ccc; border-collapse: collapse; }
        .info td { padding: 4px 6px; }
        table.detalle { width: 100%; border-collapse: collapse; }
        table.detalle th { background: #007bff; color: #fff; padding: 6px; text-align: left; font-size: 10px; }
        table.detalle td { border-bottom: 1px solid #ddd; padding: 5px 6px; }
        .r { text-align: right; }
        .totales { width: 48%; margin-left: 52%; margin-top: 12px; border-collapse: collapse; }
        .totales td { padding: 4px 7px; }
        .totales .total td { border-top: 2px solid #007bff; font-size: 14px; font-weight: bold; }
        .son { margin-top: 10px; font-size: 11px; }
        .pie { margin-top: 30px; text-align: center; color: #777; font-size: 9px; }
        .demo { margin-top: 6px; text-align: center; color: #b02a37; font-size: 9px; font-weight: bold; }
    </style>
</head>
<body>
@php $e = $venta->emisor; @endphp
    <table class="header">
        <tr>
            @if ($logo)
                <td style="width:90px"><img src="{{ $logo }}" style="max-width:80px; max-height:80px"></td>
            @endif
            <td>
                <span class="empresa">{{ $e['razon_social'] }}</span><br>
                @if (!empty($e['nombre_comercial'])) {{ $e['nombre_comercial'] }}<br> @endif
                Domicilio fiscal: {{ $e['direccion_fiscal'] }}<br>
                @if (($e['direccion_establecimiento'] ?? '') !== $e['direccion_fiscal']) Establecimiento: {{ $e['direccion_establecimiento'] }}<br> @endif
                @if (!empty($e['telefono'])) Tel.: {{ $e['telefono'] }} @endif
                @if (!empty($e['email'])) · {{ $e['email'] }} @endif
            </td>
            <td class="caja">
                RUC: {{ $e['ruc'] }}<br>
                <span class="titulo">{{ $venta->titulo_comprobante }}</span><br>
                <span class="numero">{{ $venta->numero }}</span>
            </td>
        </tr>
    </table>

    <table class="info">
        <tr>
            <td><b>{{ $venta->tipo_comprobante === 'factura' ? 'Señor(es):' : 'Cliente:' }}</b> {{ $venta->cliente_nombre }}</td>
            <td class="r"><b>Fecha de emisión:</b> {{ $venta->fecha->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td><b>{{ $venta->cliente_tipo_doc === '6' ? 'RUC:' : ($venta->cliente_tipo_doc === '1' ? 'DNI:' : 'Documento:') }}</b> {{ $venta->cliente_documento ?: '-' }}</td>
            <td class="r"><b>Moneda:</b> SOLES</td>
        </tr>
        <tr>
            <td><b>Dirección:</b> {{ $venta->cliente_direccion ?: '-' }}</td>
            <td class="r"><b>Vendedor:</b> {{ $venta->usuario->name }}</td>
        </tr>
    </table>

    <table class="detalle">
        <thead>
            <tr>
                <th class="r">Cant.</th><th>Unidad</th><th>Código</th><th>Descripción</th>
                <th class="r">V. Unit.</th><th class="r">P. Unit.</th><th class="r">Importe</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($venta->detalles as $d)
            <tr>
                <td class="r">{{ $d->cantidad }}</td>
                <td>{{ $d->unidad }}</td>
                <td>{{ $d->producto->codigo }}</td>
                <td>{{ $d->producto->nombre }}</td>
                <td class="r">{{ number_format($d->valor_unitario, 2) }}</td>
                <td class="r">{{ number_format($d->precio, 2) }}</td>
                <td class="r">{{ number_format($d->importe, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <table class="totales">
        @if ($venta->op_gravadas > 0)
            <tr><td>Op. gravadas</td><td class="r">S/ {{ number_format($venta->op_gravadas, 2) }}</td></tr>
        @endif
        @if ($venta->op_exoneradas > 0)
            <tr><td>Op. exoneradas</td><td class="r">S/ {{ number_format($venta->op_exoneradas, 2) }}</td></tr>
        @endif
        @foreach ($venta->resumenImpuestos() as $imp)
            @if ($imp['monto'] > 0)
                <tr><td>{{ $imp['etiqueta'] }}</td><td class="r">S/ {{ number_format($imp['monto'], 2) }}</td></tr>
            @endif
        @endforeach
        <tr class="total"><td>IMPORTE TOTAL</td><td class="r">S/ {{ number_format($venta->total, 2) }}</td></tr>
    </table>

    <div class="son"><b>SON:</b> {{ \App\Support\NumeroALetras::convertir($venta->total) }}</div>

    <div class="pie">Representación impresa de la {{ $venta->titulo_comprobante }} · Generado por VentaPlus el {{ now()->format('d/m/Y H:i') }}</div>
    <div class="demo">DOCUMENTO DE DEMOSTRACIÓN ELABORADO CON FINES ACADÉMICOS · NO HA SIDO ENVIADO A SUNAT Y NO TIENE VALIDEZ TRIBUTARIA</div>
</body>
</html>
```

El monto en letras (`SON: CIENTO DIECIOCHO CON 00/100 SOLES`) lo calcula una clase auxiliar propia:

**Archivo:** `app/Support/NumeroALetras.php`

```php
<?php

namespace App\Support;

/**
 * Convierte un monto a letras para el comprobante: 118.00 => "CIENTO DIECIOCHO CON 00/100 SOLES"
 */
class NumeroALetras
{
    private const UNIDADES = [
        '', 'UNO', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE', 'DIEZ',
        'ONCE', 'DOCE', 'TRECE', 'CATORCE', 'QUINCE', 'DIECISÉIS', 'DIECISIETE', 'DIECIOCHO', 'DIECINUEVE',
        'VEINTE', 'VEINTIUNO', 'VEINTIDÓS', 'VEINTITRÉS', 'VEINTICUATRO', 'VEINTICINCO',
        'VEINTISÉIS', 'VEINTISIETE', 'VEINTIOCHO', 'VEINTINUEVE',
    ];
    private const DECENAS = ['', '', '', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA'];
    private const CENTENAS = [
        '', 'CIENTO', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS',
        'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS',
    ];

    public static function convertir(float $monto, string $moneda = 'SOLES'): string
    {
        $monto = round($monto, 2);
        $entero = (int) floor($monto);
        $centavos = (int) round(($monto - $entero) * 100);

        return trim(self::enteroALetras($entero)) . ' CON ' . str_pad((string) $centavos, 2, '0', STR_PAD_LEFT) . '/100 ' . $moneda;
    }

    private static function enteroALetras(int $n): string
    {
        if ($n === 0) {
            return 'CERO';
        }
        if ($n >= 1000000) {
            $millones = intdiv($n, 1000000);
            $resto = $n % 1000000;
            $texto = $millones === 1 ? 'UN MILLÓN' : self::enteroALetras($millones) . ' MILLONES';

            return $texto . ($resto ? ' ' . self::enteroALetras($resto) : '');
        }
        if ($n >= 1000) {
            $miles = intdiv($n, 1000);
            $resto = $n % 1000;
            $texto = $miles === 1 ? 'MIL' : self::centenas($miles, true) . ' MIL';

            return $texto . ($resto ? ' ' . self::centenas($resto) : '');
        }

        return self::centenas($n);
    }

    /** Convierte de 1 a 999. Si $apocopar es true, "uno" pasa a "un" (veintiún mil). */
    private static function centenas(int $n, bool $apocopar = false): string
    {
        if ($n === 100) {
            return 'CIEN';
        }
        $c = intdiv($n, 100);
        $r = $n % 100;
        $texto = self::CENTENAS[$c];

        if ($r > 0) {
            $texto .= ($texto ? ' ' : '');
            if ($r < 30) {
                $texto .= self::UNIDADES[$r];
            } else {
                $d = intdiv($r, 10);
                $u = $r % 10;
                $texto .= self::DECENAS[$d] . ($u ? ' Y ' . self::UNIDADES[$u] : '');
            }
        }

        if ($apocopar) {
            $texto = preg_replace('/VEINTIUNO$/', 'VEINTIÚN', $texto);
            $texto = preg_replace('/\bUNO$/', 'UN', $texto);
        }

        return $texto;
    }
}
```

El botón **Descargar PDF** aparece en el detalle y en el historial de ventas.

---

## 7. Funcionamiento de la aplicación

Capturas que demuestran la construcción y el funcionamiento del sistema. El código de cada parte está explicado en la sección 6.

### 7.1 Creación del proyecto con Composer

<!-- INSERTAR CAPTURA: terminal con el comando composer create-project y su resultado -->
![Creación del proyecto con Composer](docs/img/paso-01-composer-create-project.png)

### 7.2 Base de datos ventaplus en phpMyAdmin

<!-- INSERTAR CAPTURA: phpMyAdmin con la base ventaplus creada -->
![Base de datos ventaplus en phpMyAdmin](docs/img/paso-02-phpmyadmin-base-datos.png)

### 7.3 Archivo .env con la conexión a la base de datos

<!-- INSERTAR CAPTURA: archivo .env abierto en el editor mostrando las líneas DB_* -->
![Archivo .env con la conexión a la base de datos](docs/img/paso-03-env-configurado.png)

### 7.4 Creación de las tablas y datos de prueba (migrate --seed)

<!-- INSERTAR CAPTURA: terminal con la ejecución de php artisan migrate --seed -->
![Creación de las tablas y datos de prueba (migrate --seed)](docs/img/paso-04-migrate-seed.png)

### 7.5 Tablas creadas en phpMyAdmin

<!-- INSERTAR CAPTURA: phpMyAdmin con la lista de tablas de ventaplus -->
![Tablas creadas en phpMyAdmin](docs/img/paso-05-phpmyadmin-tablas.png)

### 7.6 Modelo entidad-relación

<!-- INSERTAR CAPTURA: diagrama entidad-relación (ya incluido en docs/img) -->
![Modelo entidad-relación](docs/img/modelo-er.png)

### 7.7 Rutas del sistema (route:list)

<!-- INSERTAR CAPTURA: terminal con el resultado de php artisan route:list -->
![Rutas del sistema (route:list)](docs/img/paso-07-route-list.png)

### 7.8 Pantalla de login

<!-- INSERTAR CAPTURA: pantalla de inicio de sesión -->
![Pantalla de login](docs/img/captura-login.png)

### 7.9 Login con credenciales incorrectas

<!-- INSERTAR CAPTURA: pantalla de login mostrando el mensaje de credenciales incorrectas -->
![Login con credenciales incorrectas](docs/img/paso-10-login-error.png)

### 7.10 Dashboard

<!-- INSERTAR CAPTURA: dashboard completo -->
![Dashboard](docs/img/captura-dashboard.png)

### 7.11 Maestro de categorías

<!-- INSERTAR CAPTURA: listado de categorías -->
![Maestro de categorías](docs/img/captura-crud-categorias.png)

### 7.12 Maestro de impuestos: listado

<!-- INSERTAR CAPTURA: listado de impuestos -->
![Maestro de impuestos: listado](docs/img/captura-crud-impuestos.png)

### 7.13 Maestro de impuestos: formulario

<!-- INSERTAR CAPTURA: formulario Nuevo impuesto -->
![Maestro de impuestos: formulario](docs/img/captura-form-impuesto.png)

### 7.14 Configuración de la empresa (datos y logo)

<!-- INSERTAR CAPTURA: pantalla de configuración de la empresa con datos y logo cargados -->
![Configuración de la empresa (datos y logo)](docs/img/captura-empresa.png)

### 7.15 Maestro de productos: listado

<!-- INSERTAR CAPTURA: listado de productos con la columna Impuesto -->
![Maestro de productos: listado](docs/img/captura-crud-productos.png)

### 7.16 Maestro de productos: formulario

<!-- INSERTAR CAPTURA: formulario Nuevo producto completo -->
![Maestro de productos: formulario](docs/img/captura-form-producto.png)

### 7.17 Producto: desplegable de impuesto con IGV (18%) por defecto

<!-- INSERTAR CAPTURA: formulario Nuevo producto con el desplegable Impuesto abierto mostrando IGV (18%) y Exonerado (0%) -->
![Producto: desplegable de impuesto con IGV (18%) por defecto](docs/img/paso-13-producto-impuesto-desplegable.png)



### 7.18 Nueva venta con boleta

<!-- INSERTAR CAPTURA: pantalla Nueva venta con Boleta seleccionada, cliente elegido y un producto en el carrito -->
![Nueva venta con boleta](docs/img/captura-nueva-venta.png)

### 7.19 Nueva venta con factura (solo clientes con RUC)

<!-- INSERTAR CAPTURA: pantalla Nueva venta con Factura seleccionada y un cliente con RUC -->
![Nueva venta con factura (solo clientes con RUC)](docs/img/captura-nueva-venta-factura.png)

### 7.20 Nueva venta con productos con IGV y exonerados

<!-- INSERTAR CAPTURA: carrito con un producto IGV 18% y otro Exonerado 0%, mostrando el resumen -->
![Nueva venta con productos con IGV y exonerados](docs/img/paso-16-venta-igv-y-exonerado.png)

### 7.21 Confirmación antes de procesar la venta

<!-- INSERTAR CAPTURA: ventana de SweetAlert2 ¿Procesar la venta? con el total a cobrar -->
![Confirmación antes de procesar la venta](docs/img/paso-14-confirmar-venta.png)

### 7.22 Detalle del comprobante emitido

<!-- INSERTAR CAPTURA: pantalla de detalle de una venta recién registrada -->
![Detalle del comprobante emitido](docs/img/captura-venta-detalle.png)

### 7.23 Stock actualizado después de la venta

<!-- INSERTAR CAPTURA: listado de productos mostrando que el stock bajó -->
![Stock actualizado después de la venta](docs/img/captura-stock-actualizado.png)

### 7.24 Boleta de venta electrónica en PDF

<!-- INSERTAR CAPTURA: PDF de una boleta abierto -->
![Boleta de venta electrónica en PDF](docs/img/captura-pdf-venta.png)

### 7.25 Factura electrónica en PDF

<!-- INSERTAR CAPTURA: PDF de una factura abierto -->
![Factura electrónica en PDF](docs/img/captura-pdf-factura.png)

### 7.26 Gestión de usuarios

<!-- INSERTAR CAPTURA: listado de usuarios -->
![Gestión de usuarios](docs/img/captura-usuarios.png)


### 7.27  crear Nuevo  usuarios

<!-- INSERTAR CAPTURA: formulario de usuarios -->
![Gestión de usuarios](docs/img/captura-usuarios-create.png)





### 7.28 Maestro de marcas: listado

<!-- INSERTAR CAPTURA: listado de marcas -->
![Maestro de marcas: listado](docs/img/captura-marcas.png)

### 7.29 Maestro de marcas: formulario

<!-- INSERTAR CAPTURA: formulario de nueva marca -->
![Maestro de marcas: formulario](docs/img/captura-marcas-create.png)

### 7.30 Maestro de proveedores: listado

<!-- INSERTAR CAPTURA: listado de proveedores -->
![Maestro de proveedores: listado](docs/img/captura-proveedores.png)

### 7.31 Maestro de proveedores: formulario

<!-- INSERTAR CAPTURA: formulario de nuevo proveedor -->
![Maestro de proveedores: formulario](docs/img/captura-proveedores-create.png)

### 7.32 Maestro de clientes: listado

<!-- INSERTAR CAPTURA: listado de clientes -->
![Maestro de clientes: listado](docs/img/captura-clientes.png)

### 7.33 Maestro de clientes: formulario

<!-- INSERTAR CAPTURA: formulario de nuevo cliente -->
![Maestro de clientes: formulario](docs/img/captura-clientes-create.png)

### 7.34 Estructura de carpetas en el editor

<!-- INSERTAR CAPTURA: explorador de archivos de VS Code con el proyecto completo (app, database, public, resources, routes, SQL, docs) -->
![Estructura de carpetas en el editor](docs/img/paso-15-estructura-final.png)

### 7.35 Repositorio en GitHub

<!-- INSERTAR CAPTURA: repositorio público en GitHub -->
![Repositorio en GitHub](docs/img/captura-github.png)

---

## 8. Instalación y ejecución local

**Requisitos:** PHP 8.1 o superior (extensiones `mbstring`, `xml`, `gd`, `zip`, `pdo_mysql`), Composer y MySQL/MariaDB.

```bash
# 1. Instalar dependencias
composer install

# 2. Configurar entorno
copy .env.example .env        # en Linux/Mac: cp .env.example .env
php artisan key:generate

# 3. Crear una base de datos vacía llamada "ventaplus" (utf8mb4_unicode_ci)
#    y revisar el .env:  DB_DATABASE=ventaplus | DB_USERNAME=root | DB_PASSWORD=

# 4. Crear tablas + datos de prueba
php artisan migrate --seed

# 5. Iniciar el servidor
php artisan serve
```

Abrir **http://localhost:8000**.

> **Alternativa sin artisan:** importar `SQL/ventaplus.sql` desde phpMyAdmin en la base de datos `ventaplus` (no ejecutar después `migrate`).

### Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@ventaplus.com | admin123 |
| Vendedor | vendedor@ventaplus.com | vendedor123 |

---

## 9. Video de sustentación

🎥 **Enlace YouTube:** *(pegar enlace)*

Contenido del video (máximo 10 minutos): presentación de cada integrante, descripción del proyecto, explicación de las carpetas y demostración de la funcionalidad (login, dashboard, configuración de la empresa, CRUD con impuestos, boleta y factura, stock y PDF).

---

## 10. Reparto de trabajo

| Integrante | Responsabilidad |
|---|---|
| Integrante 1 | Base de datos, migraciones, seeders y GitHub |
| Integrante 2 | Login, layout AdminLTE, dashboard y usuarios |
| Integrante 3 | CRUD de categorías, marcas, proveedores, clientes, impuestos y productos, y configuración de la empresa |
| Integrante 4 | Módulo de ventas, boleta y factura, impuestos por línea, stock y PDF |

---

## 11. Conclusiones

- El patrón **MVC** de Laravel, con migraciones, Eloquent y Blade, permitió separar con claridad los datos, la lógica y la interfaz.
- Una **clase base de CRUD** (`CrudController`) con vistas genéricas redujo la repetición: agregar el CRUD de impuestos solo requirió un controlador de unas 60 líneas y una entrada en el menú.
- Las **transacciones de base de datos** garantizan que una venta y el descuento de stock siempre queden consistentes; si algo falla, no se guarda nada.
- Definir los impuestos en una **tabla configurable** fue una decisión clave: el impuesto se administra desde la aplicación, cada producto puede tener el suyo y una misma venta puede mezclar productos con IGV y exonerados.
- Guardar en el detalle de la venta una **copia del impuesto aplicado** evita que un cambio futuro de tasa altere las ventas y los comprobantes ya emitidos.
- Tomar siempre el **precio y el impuesto desde la base de datos** (y no desde el navegador) evita que el cliente manipule los montos.
- Los **comprobantes** siguen la estructura que pide SUNAT (emisor, serie y correlativo, cliente, detalle, tributos y total) y validan sus reglas: la factura solo a clientes con RUC y la boleta de más de S/ 700.00 solo a clientes identificados.
- Copiar a la venta los datos de la **empresa y del cliente** garantiza que un comprobante emitido no cambie aunque luego se editen esos registros.
- Con una plantilla como AdminLTE se obtiene una interfaz profesional en poco tiempo.

---

## 12. Repositorio

Código fuente completo disponible en este repositorio de GitHub.

<p align="center"><i>Proyecto Final · VentaPlus · Laravel 10</i></p>
