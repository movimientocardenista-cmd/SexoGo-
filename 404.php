<?php
/**
 * Página 404
 */
get_header();
?>

<main id="main" class="site-main">
    <section class="section">
        <div class="container text-center">
            <h1 class="section-title" style="font-size:4rem;color:var(--accent);">404</h1>
            <p class="section-subtitle" style="margin:0 auto 32px;">
                <?php _e('La página que buscas no existe o fue movida.', 'sexogo'); ?>
            </p>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                <?php _e('Volver al inicio', 'sexogo'); ?>
            </a>
        </div>
    </section>
</main>

<?php
get_footer();
