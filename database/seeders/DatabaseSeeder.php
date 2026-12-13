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
            ['Gaseosa Coca-Cola 1.5L', 'Bebidas', 'Coca-Cola', $p1, 6.50, 60, 10],
            ['Leche Gloria Entera 400g', 'Lácteos', 'Gloria', $p1, 4.80, 80, 15],
            ['Yogurt Gloria Fresa 1L', 'Lácteos', 'Gloria', $p1, 8.90, 40, 10],
            ['Aceite Primor 1L', 'Abarrotes', 'Alicorp', $p1, 11.50, 35, 8],
            ['Fideos Don Vittorio 500g', 'Abarrotes', 'Alicorp', $p1, 3.20, 100, 20],
            ['Detergente Ayudín 800g', 'Limpieza', 'Ayudín', $p1, 9.90, 25, 8],
            ['Mouse Inalámbrico M185', 'Tecnología', 'Logitech', $p2, 45.00, 15, 5],
            ['Teclado K120 USB', 'Tecnología', 'Logitech', $p2, 59.90, 12, 5],
            ['Cable USB-C Samsung 1m', 'Tecnología', 'Samsung', $p2, 29.90, 30, 6],
            ['Agua Mineral Cielo 625ml', 'Bebidas', 'Coca-Cola', $p1, 1.80, 4, 12], // stock bajo (demo)
        ];

        // El código (P001, P002...) lo asigna solo el modelo Producto al crear.
        foreach ($productos as [$nombre, $c, $m, $prov, $precio, $stock, $min]) {
            Producto::create([
                'nombre' => $nombre,
                'categoria_id' => $cat[$c], 'marca_id' => $mar[$m], 'proveedor_id' => $prov,
                'impuesto_id' => $igv->id, 'precio' => $precio, 'stock' => $stock, 'stock_minimo' => $min,
            ]);
        }
    }
}
