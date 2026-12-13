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
