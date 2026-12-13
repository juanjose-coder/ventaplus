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

    /** Orden del listado por id: 'desc' (más nuevos primero) o 'asc'. */
    protected string $orderDir = 'desc';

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

        $rows = $query->orderBy('id', $this->orderDir)->paginate(10)->withQueryString();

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
