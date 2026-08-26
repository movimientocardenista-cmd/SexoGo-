<?php
/**
 * Template Name: Sistema de Referidos
 */
get_header();
?>

<main id="main" class="site-main">
    <section class="section">
        <div class="container">
            <h1 class="section-title text-center"><?php _e('Sistema de referidos', 'sexogo'); ?></h1>
            <p class="section-subtitle text-center" style="margin-left:auto;margin-right:auto;">
                <?php _e('Invita a amigos y gana recompensas. Cada nuevo miembro cuenta.', 'sexogo'); ?>
            </p>

            <?php echo do_shortcode('[sexogo_referral]'); ?>

            <div style="max-width:640px;margin:48px auto 0;color:var(--text-secondary);">
                <h3 style="color:var(--text-primary);margin-bottom:16px;"><?php _e('¿Cómo funciona?', 'sexogo'); ?></h3>
                <ol style="padding-left:20px;line-height:1.8;">
                    <li><?php _e('Copia tu enlace o código de referido único.', 'sexogo'); ?></li>
                    <li><?php _e('Compártelo con amigos por WhatsApp, redes o email.', 'sexogo'); ?></li>
                    <li><?php _e('Cuando se registren usando tu enlace, se suman a tus referidos.', 'sexogo'); ?></li>
                    <li><?php _e('Acumula puntos y desbloquea beneficios exclusivos.', 'sexogo'); ?></li>
                </ol>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
