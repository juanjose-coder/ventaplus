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

        // El logo se guarda en public/img/empresa para que funcione igual en local y en el hosting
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
