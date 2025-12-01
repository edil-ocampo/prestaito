// ===== MODAL PRINCIPAL =====
var modal = document.getElementById('modal');

function openModal() {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    modal.classList.remove('active');
    document.body.style.overflow = '';
}

modal.addEventListener('click', function(e) {
    if (e.target === modal) {
        closeModal();
    }
});

// ===== MODAL CONFIRMAR PAGO =====
var modalConfirmar = document.getElementById('modal-confirmar');

function confirmarPago(id, nombre, monto) {
    document.getElementById('confirmar-nombre').textContent = nombre;
    document.getElementById('confirmar-monto').textContent = monto;
    document.getElementById('btn-confirmar-pago').href = '../data/marcar_pagado.php?id=' + id;
    modalConfirmar.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function cerrarConfirmar() {
    modalConfirmar.classList.remove('active');
    document.body.style.overflow = '';
}

modalConfirmar.addEventListener('click', function(e) {
    if (e.target === modalConfirmar) {
        cerrarConfirmar();
    }
});

// ===== MODAL ABONAR =====
var modalAbonar = document.getElementById('modal-abonar');

function abrirModalAbono(prestamoId, nombre, montoTotal) {
    document.getElementById('abono-prestamo-id').value = prestamoId;
    document.getElementById('abono-nombre').textContent = nombre;
    document.getElementById('monto_abono').max = montoTotal;
    // Formatear número con puntos como separadores de miles (formato español)
    var montoFormateado = montoTotal.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    document.getElementById('monto_abono').placeholder = 'Máximo: $' + montoFormateado;
    // Limpiar campos
    document.getElementById('monto_abono').value = '';
    modalAbonar.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function cerrarModalAbono() {
    modalAbonar.classList.remove('active');
    document.body.style.overflow = '';
    // Limpiar formulario
    document.getElementById('monto_abono').value = '';
    document.getElementById('fecha_abono').value = new Date().toISOString().split('T')[0];
}

modalAbonar.addEventListener('click', function(e) {
    if (e.target === modalAbonar) {
        cerrarModalAbono();
    }
});

// ===== OCULTAR ALERTAS =====
var alertas = document.querySelectorAll('.alerta');
alertas.forEach(function(alerta) {
    setTimeout(function() {
        alerta.style.opacity = '0';
        alerta.style.transform = 'translateY(-10px)';
        setTimeout(function() {
            alerta.style.display = 'none';
        }, 300);
    }, 5000);
});

// ===== LOADING EN FORMULARIOS =====
// Mostrar loading al enviar formularios
var formPrestamo = document.querySelector('form[action="../data/registrar_prestamo.php"]');
if (formPrestamo) {
    formPrestamo.addEventListener('submit', function() {
        if (typeof mostrarLoading === 'function') {
            mostrarLoading();
        }
    });
}

var formAbono = document.querySelector('form[action="../data/registrar_abono.php"]');
if (formAbono) {
    formAbono.addEventListener('submit', function() {
        if (typeof mostrarLoading === 'function') {
            mostrarLoading();
        }
    });
}

// Mostrar loading al hacer clic en botones de acción
var btnConfirmarPago = document.getElementById('btn-confirmar-pago');
if (btnConfirmarPago) {
    btnConfirmarPago.addEventListener('click', function() {
        if (typeof mostrarLoading === 'function') {
            mostrarLoading();
        }
    });
}

// ===== SWIPE PARA CERRAR (MÓVIL) =====
var modalContent = modal.querySelector('.modal');
var touchStartY = 0;

modalContent.addEventListener('touchstart', function(e) {
    touchStartY = e.touches[0].clientY;
});

modalContent.addEventListener('touchmove', function(e) {
    var diff = e.touches[0].clientY - touchStartY;
    if (diff > 100) {
        closeModal();
    }
});
