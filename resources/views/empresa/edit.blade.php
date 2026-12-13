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
