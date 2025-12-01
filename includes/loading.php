<style>
/* ===== LOADING PROFESIONAL ===== */
.loading-overlay {
    position: fixed;
    inset: 0;
    background: rgba(250, 247, 238, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    opacity: 0;
    visibility: hidden;
    transition: all var(--transicion-normal);
}

.loading-overlay.active {
    opacity: 1;
    visibility: visible;
}

.loading-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: var(--espaciado-lg);
    text-align: center;
}

.loading-spinner {
    width: 60px;
    height: 60px;
    position: relative;
}

.loading-spinner::before,
.loading-spinner::after {
    content: '';
    position: absolute;
    border-radius: var(--radio-full);
    border: 4px solid transparent;
    border-top-color: var(--verde-principal);
    animation: spin 1s linear infinite;
}

.loading-spinner::before {
    width: 60px;
    height: 60px;
    border-width: 4px;
    border-top-color: var(--verde-principal);
    border-right-color: var(--verde-claro);
    animation-duration: 1s;
}

.loading-spinner::after {
    width: 40px;
    height: 40px;
    top: 10px;
    left: 10px;
    border-width: 3px;
    border-top-color: var(--verde-claro);
    border-right-color: var(--naranja);
    animation-duration: 0.8s;
    animation-direction: reverse;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}

.loading-text {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--verde-oscuro);
    letter-spacing: 0.5px;
    opacity: 0.8;
}

.loading-dots {
    display: inline-flex;
    gap: 0.25rem;
    margin-left: 0.25rem;
}

.loading-dots span {
    width: 6px;
    height: 6px;
    border-radius: var(--radio-full);
    background: var(--verde-principal);
    animation: dotPulse 1.4s ease-in-out infinite;
}

.loading-dots span:nth-child(1) {
    animation-delay: 0s;
}

.loading-dots span:nth-child(2) {
    animation-delay: 0.2s;
}

.loading-dots span:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes dotPulse {
    0%, 80%, 100% {
        transform: scale(0.8);
        opacity: 0.5;
    }
    40% {
        transform: scale(1.2);
        opacity: 1;
    }
}

@media (max-width: 480px) {
    .loading-spinner {
        width: 50px;
        height: 50px;
    }
    
    .loading-spinner::before {
        width: 50px;
        height: 50px;
    }
    
    .loading-spinner::after {
        width: 34px;
        height: 34px;
        top: 8px;
        left: 8px;
    }
    
    .loading-text {
        font-size: 0.9rem;
    }
}
</style>

<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-container">
        <div class="loading-spinner"></div>
        <div class="loading-text">
            Cargando<span class="loading-dots">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </div>
    </div>
</div>

<script>
// ===== FUNCIONES DE LOADING =====
function mostrarLoading() {
    var loading = document.getElementById('loadingOverlay');
    if (loading) {
        loading.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
}

function ocultarLoading() {
    var loading = document.getElementById('loadingOverlay');
    if (loading) {
        loading.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Mostrar loading al cargar la página
window.addEventListener('load', function() {
    setTimeout(function() {
        ocultarLoading();
    }, 400);
});

// Mostrar loading inmediatamente si la página aún se está cargando
if (document.readyState === 'loading') {
    mostrarLoading();
} else {
    // Si ya está cargada, ocultar después de un breve delay para suavizar la transición
    setTimeout(function() {
        ocultarLoading();
    }, 200);
}
</script>

