<?php
/**
 * Plantilla principal (fallback)
 */
get_header();
?>

<main id="main" class="site-main">
    <section class="hero">
        <div class="container">
            <h1><?php _e('Bienvenido a', 'sexogo'); ?> <span>SexoGo</span></h1>
            <p><?php _e('Cámaras en vivo elegantes. Hetero y gay. Comunidad de miembros y referidos.', 'sexogo'); ?></p>
            <div class="hero-cta">
                <a href="<?php echo esc_url(home_url('/camaras/')); ?>" class="btn btn-primary">
                    <?php _e('Ver cámaras en vivo', 'sexogo'); ?>
                </a>
                <a href="<?php echo esc_url(wp_registration_url()); ?>" class="btn btn-outline">
                    <?php _e('Crear cuenta gratis', 'sexogo'); ?>
                </a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section-title"><?php _e('En vivo ahora', 'sexogo'); ?></h2>
            <p class="section-subtitle"><?php _e('Modelos en directo. Filtra por orientación.', 'sexogo'); ?></p>

            <div class="cam-filters">
                <button class="filter-btn active" data-filter="all"><?php _e('Todas', 'sexogo'); ?></button>
                <button class="filter-btn" data-filter="hetero"><?php _e('Hetero', 'sexogo'); ?></button>
                <button class="filter-btn" data-filter="gay"><?php _e('Gay', 'sexogo'); ?></button>
            </div>

            <?php echo do_shortcode('[sexogo_cams posts="8"]'); ?>
        </div>
    </section>
</main>

<?php
get_footer();
