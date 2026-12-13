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
