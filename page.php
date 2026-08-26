<?php
/**
 * Plantilla genérica de página
 */
get_header();
?>

<main id="main" class="site-main">
    <section class="section">
        <div class="container" style="max-width:800px;">
            <?php
            while (have_posts()) :
                the_post();
                ?>
                <h1 class="section-title"><?php the_title(); ?></h1>
                <div class="entry-content" style="color:var(--text-secondary);line-height:1.8;">
                    <?php the_content(); ?>
                </div>
                <?php
            endwhile;
            ?>
        </div>
    </section>
</main>

<?php
get_footer();
