<?php
/**
 * Single post genérico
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
                <article>
                    <h1 class="section-title"><?php the_title(); ?></h1>
                    <div class="entry-meta" style="color:var(--text-secondary);margin-bottom:24px;font-size:0.9rem;">
                        <?php echo get_the_date(); ?>
                    </div>
                    <?php if (has_post_thumbnail()) : ?>
                        <div style="margin-bottom:32px;border-radius:var(--radius);overflow:hidden;">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>
                    <div class="entry-content" style="color:var(--text-secondary);line-height:1.8;">
                        <?php the_content(); ?>
                    </div>
                </article>
                <?php
            endwhile;
            ?>
        </div>
    </section>
</main>

<?php
get_footer();
