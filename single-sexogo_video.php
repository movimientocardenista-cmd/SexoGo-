<?php
/**
 * Single Video – reproductor + info + relacionados
 */
get_header();

while (have_posts()) :
    the_post();

    $video_url = get_post_meta(get_the_ID(), '_sexogo_video_url', true);
    $embed     = get_post_meta(get_the_ID(), '_sexogo_embed', true);
    $duration  = get_post_meta(get_the_ID(), '_sexogo_duration', true);
    $views     = (int) get_post_meta(get_the_ID(), '_sexogo_views', true);
    $quality   = get_post_meta(get_the_ID(), '_sexogo_quality', true) ?: 'HD';
    $orients   = get_the_terms(get_the_ID(), 'cam_orientation');
?>

<main id="main" class="site-main">
    <section class="section video-single">
        <div class="container video-single-layout">
            <div class="video-player-col">
                <div class="video-player-box">
                    <?php if ($embed) : ?>
                        <div class="video-embed-responsive">
                            <?php echo $embed; // ya sanitizado al guardar con wp_kses_post ?>
                        </div>
                    <?php elseif ($video_url) : ?>
                        <video class="video-player-main" controls playsinline poster="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'large')); ?>">
                            <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
                            <?php _e('Tu navegador no soporta la reproducción de video.', 'sexogo'); ?>
                        </video>
                    <?php else : ?>
                        <div class="video-no-source">
                            <?php if (has_post_thumbnail()) the_post_thumbnail('large'); ?>
                            <p><?php _e('Fuente de video no disponible.', 'sexogo'); ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="video-single-info">
                    <h1 class="video-single-title"><?php the_title(); ?></h1>
                    <div class="video-single-meta">
                        <?php if ($orients && !is_wp_error($orients)) : ?>
                            <?php foreach ($orients as $o) : ?>
                                <span class="tag tag-<?php echo esc_attr($o->slug); ?>"><?php echo esc_html($o->name); ?></span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <span><?php echo esc_html($quality); ?></span>
                        <?php if ($duration) : ?><span><?php echo esc_html($duration); ?></span><?php endif; ?>
                        <span><?php echo number_format_i18n($views); ?> views</span>
                        <span><?php echo get_the_date(); ?></span>
                    </div>
                    <div class="video-single-desc entry-content">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>

            <aside class="video-related-col">
                <h3><?php _e('Más videos', 'sexogo'); ?></h3>
                <?php echo do_shortcode('[sexogo_videos posts="6" orderby="views"]'); ?>
            </aside>
        </div>
    </section>
</main>

<?php
endwhile;
get_footer();
