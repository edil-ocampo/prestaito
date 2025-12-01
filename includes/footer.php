<style>
:root {
        --verde-principal: #3A8C74;
        --verde-claro: #8ED7B4;
        --naranja: #F4B23C;
        --verde-oscuro: #1E4F4A;
        --fondo-crema: #FAF7EE;
    }

    /* ===== FOOTER MINIMALISTA ===== */
    .footer {
        background: var(--verde-oscuro);
        color: var(--fondo-crema);
        padding: 2rem 1.5rem;
        margin-top: auto;
    }

    .footer-contenido {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
    }

    .footer-linea {
        width: 60px;
        height: 2px;
        background: var(--naranja);
        border-radius: 1px;
        margin-bottom: 0.5rem;
    }

    .footer-texto {
        font-size: 0.95rem;
        font-weight: 400;
        opacity: 0.95;
        letter-spacing: 0.3px;
    }

    .by {
        color: var(--verde-claro);
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .by:hover {
        color: var(--naranja);
    }

    .footer-derechos {
        font-size: 0.85rem;
        opacity: 0.75;
        font-weight: 300;
    }

    /* Responsividad mejorada */
    @media (max-width: 480px) {
        .footer {
            padding: 1.75rem 1rem;
        }

        .footer-texto {
            font-size: 0.9rem;
        }

        .footer-derechos {
            font-size: 0.8rem;
        }

        .footer-linea {
            width: 50px;
        }
    }

    @media (min-width: 768px) {
        .footer {
            padding: 2.5rem 2rem;
        }

        .footer-contenido {
            gap: 1.25rem;
        }

        .footer-linea {
            width: 70px;
        }
    }
</style>

<footer class="footer">
        <div class="footer-contenido">
            <div class="footer-linea"></div>
            <p class="footer-texto">
                Desarrollado por <span class="by">Edilberto Ocampo</span>
            </p>
            <p class="footer-derechos">
                © <span id="ano-actual">2025</span> Todos los derechos reservados
            </p>
        </div>
    </footer>

<script>
    // Actualizar año automáticamente
document.getElementById('ano-actual').textContent = new Date().getFullYear();
</script>