<?php
/**
 * Home SexoGo – Tube style + Live cams
 */
get_header();
?>

<main id="main" class="site-main">

    <section class="hero hero-enhanced">
        <div class="hero-bg"></div>
        <div class="container hero-content">
            <p class="hero-eyebrow"><?php _e('Solo mayores de 18 · Experiencia premium', 'sexogo'); ?></p>
            <h1>Sexo<span>Go</span></h1>
            <p class="hero-lead"><?php _e('Videos y cámaras en vivo. Hetero y gay. Diseño sutil y feed actualizado.', 'sexogo'); ?></p>
            <div class="hero-cta">
                <a href="#videos" class="btn btn-primary btn-lg"><?php _e('Ver videos', 'sexogo'); ?></a>
                <a href="<?php echo esc_url(get_post_type_archive_link('sexogo_cam')); ?>" class="btn btn-outline btn-lg"><?php _e('Cámaras en vivo', 'sexogo'); ?></a>
            </div>
        </div>
    </section>

    <!-- FEED VIDEOS -->
    <section class="section section-videos" id="videos">
        <div class="container">
            <div class="section-header">
                <div>
                    <h2 class="section-title"><?php _e('Videos más nuevos', 'sexogo'); ?></h2>
                    <p class="section-subtitle"><?php _e('Feed actualizado. Contenido de miembros y destacados.', 'sexogo'); ?></p>
                </div>
                <a href="<?php echo esc_url(get_post_type_archive_link('sexogo_video')); ?>" class="btn btn-outline"><?php _e('Ver todos', 'sexogo'); ?></a>
            </div>

            <div class="cam-filters home-video-filters">
                <button class="filter-btn active" data-filter="all"><?php _e('Todos', 'sexogo'); ?></button>
                <button class="filter-btn" data-filter="hetero"><?php _e('Hetero', 'sexogo'); ?></button>
                <button class="filter-btn" data-filter="gay"><?php _e('Gay', 'sexogo'); ?></button>
            </div>

            <?php echo do_shortcode('[sexogo_videos posts="12" orderby="date"]'); ?>
        </div>
    </section>

    <!-- MÁS VISTOS -->
    <section class="section" style="background:var(--bg-secondary);">
        <div class="container">
            <div class="section-header">
                <div>
                    <h2 class="section-title"><?php _e('Más vistos', 'sexogo'); ?></h2>
                    <p class="section-subtitle"><?php _e('Los videos con más reproducciones.', 'sexogo'); ?></p>
                </div>
            </div>
            <?php echo do_shortcode('[sexogo_videos posts="8" orderby="views"]'); ?>
        </div>
    </section>

    <!-- LIVE CAMS – Feed Chaturbate real -->
    <section class="section section-cams">
        <div class="container">
            <div class="section-header">
                <div>
                    <h2 class="section-title"><?php _e('Cámaras en vivo', 'sexogo'); ?></h2>
                    <p class="section-subtitle"><?php _e('En directo ahora. Feed actualizado automáticamente.', 'sexogo'); ?></p>
                </div>
            </div>
            <div class="cam-filters" id="home-filters">
                <button class="filter-btn active" data-filter="all"><?php _e('Todas', 'sexogo'); ?></button>
                <button class="filter-btn" data-filter="hetero"><?php _e('Hetero', 'sexogo'); ?></button>
                <button class="filter-btn" data-filter="gay"><?php _e('Gay', 'sexogo'); ?></button>
            </div>
            <?php
            // Feed real Chaturbate (afiliado). Si falla la red, muestra mensaje.
            echo do_shortcode('[sexogo_live_feed gender="all" limit="16"]');
            ?>
        </div>
    </section>

    <!-- CTA MIEMBROS -->
    <section class="section section-cta">
        <div class="container text-center">
            <h2 class="section-title"><?php _e('Únete y sube contenido', 'sexogo'); ?></h2>
            <p class="section-subtitle" style="margin-left:auto;margin-right:auto;">
                <?php _e('Regístrate, sube tus videos, gana con referidos y accede a planes Premium.', 'sexogo'); ?>
            </p>
            <div class="cta-buttons">
                <?php if (!is_user_logged_in()) : ?>
                    <a href="<?php echo esc_url(wp_registration_url()); ?>" class="btn btn-primary btn-lg"><?php _e('Crear cuenta gratis', 'sexogo'); ?></a>
                <?php else : ?>
                    <a href="<?php echo esc_url(home_url('/subir-video/')); ?>" class="btn btn-primary btn-lg"><?php _e('Subir video', 'sexogo'); ?></a>
                <?php endif; ?>
                <a href="<?php echo esc_url(home_url('/miembros/')); ?>" class="btn btn-outline btn-lg"><?php _e('Área de miembros', 'sexogo'); ?></a>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
