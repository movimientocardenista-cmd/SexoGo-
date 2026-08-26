<?php
/**
 * Template Name: Subir Video
 */
get_header();
?>
<main id="main" class="site-main">
    <section class="section">
        <div class="container" style="max-width:640px;">
            <h1 class="section-title"><?php _e('Subir video', 'sexogo'); ?></h1>
            <p class="section-subtitle"><?php _e('Comparte tu contenido. Los videos pasan por moderación antes de publicarse.', 'sexogo'); ?></p>
            <?php echo do_shortcode('[sexogo_upload_form]'); ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
