<?php
/**
 * Template Name: Precios y Membresías
 */
get_header();
?>

<main id="main" class="site-main">
    <section class="section">
        <div class="container text-center">
            <h1 class="section-title"><?php _e('Planes y Membresías', 'sexogo'); ?></h1>
            <p class="section-subtitle" style="margin-left:auto;margin-right:auto;">
                <?php _e('Elige el plan que mejor se adapte a ti. Cancela cuando quieras.', 'sexogo'); ?>
            </p>

            <div class="pricing-grid">
                <!-- Free -->
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3><?php _e('Free', 'sexogo'); ?></h3>
                        <div class="price">0€<span>/mes</span></div>
                    </div>
                    <ul class="pricing-features">
                        <li>✓ <?php _e('Acceso a cámaras públicas', 'sexogo'); ?></li>
                        <li>✓ <?php _e('Sistema de referidos', 'sexogo'); ?></li>
                        <li>✓ <?php _e('Puntos y recompensas básicas', 'sexogo'); ?></li>
                        <li class="disabled">✗ <?php _e('Sin anuncios', 'sexogo'); ?></li>
                        <li class="disabled">✗ <?php _e('Acceso prioritario', 'sexogo'); ?></li>
                        <li class="disabled">✗ <?php _e('Soporte prioritario', 'sexogo'); ?></li>
                    </ul>
                    <a href="<?php echo esc_url(wp_registration_url()); ?>" class="btn btn-outline btn-block">
                        <?php _e('Empezar gratis', 'sexogo'); ?>
                    </a>
                </div>

                <!-- Premium -->
                <div class="pricing-card featured">
                    <div class="pricing-badge"><?php _e('Más popular', 'sexogo'); ?></div>
                    <div class="pricing-header">
                        <h3><?php _e('Premium', 'sexogo'); ?></h3>
                        <div class="price">9,90€<span>/mes</span></div>
                    </div>
                    <ul class="pricing-features">
                        <li>✓ <?php _e('Todo del plan Free', 'sexogo'); ?></li>
                        <li>✓ <?php _e('Sin anuncios', 'sexogo'); ?></li>
                        <li>✓ <?php _e('Acceso prioritario a salas', 'sexogo'); ?></li>
                        <li>✓ <?php _e('Filtros avanzados', 'sexogo'); ?></li>
                        <li>✓ <?php _e('Insignia Premium', 'sexogo'); ?></li>
                        <li>✓ <?php _e('Soporte prioritario', 'sexogo'); ?></li>
                    </ul>
                    <a href="#checkout-premium" class="btn btn-primary btn-block">
                        <?php _e('Suscribirme', 'sexogo'); ?>
                    </a>
                </div>

                <!-- Elite -->
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3><?php _e('Elite', 'sexogo'); ?></h3>
                        <div class="price">19,90€<span>/mes</span></div>
                    </div>
                    <ul class="pricing-features">
                        <li>✓ <?php _e('Todo del plan Premium', 'sexogo'); ?></li>
                        <li>✓ <?php _e('Acceso VIP a shows exclusivos', 'sexogo'); ?></li>
                        <li>✓ <?php _e('Puntos x2 en referidos', 'sexogo'); ?></li>
                        <li>✓ <?php _e('Badge Elite dorado', 'sexogo'); ?></li>
                        <li>✓ <?php _e('Soporte 24/7', 'sexogo'); ?></li>
                        <li>✓ <?php _e('Cancelación flexible', 'sexogo'); ?></li>
                    </ul>
                    <a href="#checkout-elite" class="btn btn-outline btn-block">
                        <?php _e('Suscribirme', 'sexogo'); ?>
                    </a>
                </div>
            </div>

            <p style="margin-top:40px;color:var(--text-secondary);font-size:0.9rem;">
                <?php _e('Los pagos se procesan de forma segura. Puedes cancelar en cualquier momento desde tu área de miembros.', 'sexogo'); ?><br>
                <?php _e('Nota: Integra WooCommerce + Subscriptions o MemberPress / Paid Memberships Pro para pagos reales.', 'sexogo'); ?>
            </p>
        </div>
    </section>

    <section class="section" style="background:var(--bg-secondary);">
        <div class="container" style="max-width:700px;">
            <h2 class="section-title text-center"><?php _e('Preguntas frecuentes', 'sexogo'); ?></h2>
            <div class="faq-list">
                <details>
                    <summary><?php _e('¿Puedo cancelar cuando quiera?', 'sexogo'); ?></summary>
                    <p><?php _e('Sí. Desde tu área de miembros puedes cancelar la renovación automática en cualquier momento. Seguirás teniendo acceso hasta el final del periodo pagado.', 'sexogo'); ?></p>
                </details>
                <details>
                    <summary><?php _e('¿Los puntos se acumulan con la membresía?', 'sexogo'); ?></summary>
                    <p><?php _e('Sí. Los planes Premium y Elite dan más puntos por referidos y desbloquean recompensas exclusivas.', 'sexogo'); ?></p>
                </details>
                <details>
                    <summary><?php _e('¿Hay prueba gratuita?', 'sexogo'); ?></summary>
                    <p><?php _e('El plan Free es gratuito para siempre. Puedes probar Premium durante 24h canjeando puntos del sistema de referidos.', 'sexogo'); ?></p>
                </details>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
