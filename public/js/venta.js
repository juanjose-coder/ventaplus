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
