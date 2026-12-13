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
