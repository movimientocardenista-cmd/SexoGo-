<?php
/**
 * Single Cámara Live
 */
get_header();

while (have_posts()) :
    the_post();

    $model_name = get_post_meta(get_the_ID(), '_sexogo_model_name', true) ?: get_the_title();
    $stream_url = get_post_meta(get_the_ID(), '_sexogo_stream_url', true);
    $viewers    = get_post_meta(get_the_ID(), '_sexogo_viewers', true) ?: 0;

    $orientations = get_the_terms(get_the_ID(), 'cam_orientation');
    $status_terms = get_the_terms(get_the_ID(), 'cam_status');
    $is_live = false;
    if ($status_terms && !is_wp_error($status_terms)) {
        foreach ($status_terms as $term) {
            if ($term->slug === 'live' || $term->slug === 'en-vivo') {
                $is_live = true;
                break;
            }
        }
    }
?>

<main id="main" class="site-main">
    <section class="section">
        <div class="container">
            <div style="max-width: 960px; margin: 0 auto;">
                <div style="margin-bottom: 24px; position: relative;">
                    <?php
                    if (function_exists('sexogo_get_cam_embed')) {
                        echo sexogo_get_cam_embed(get_the_ID());
                    } elseif ($stream_url) {
                        echo '<div class="cam-embed-wrapper"><a href="' . esc_url($stream_url) . '" target="_blank" rel="noopener sponsored" class="btn btn-primary btn-lg" style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);">' . __('Entrar a la sala →', 'sexogo') . '</a></div>';
                    } elseif (has_post_thumbnail()) {
                        the_post_thumbnail('cam-large');
                    } else {
                        echo '<div class="cam-offline">' . __('Stream no disponible', 'sexogo') . '</div>';
                    }
                    ?>
                    <?php if ($is_live) : ?>
                        <span class="live-badge" style="position:absolute;top:16px;left:16px;z-index:5;">Live</span>
                    <?php endif; ?>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;margin-bottom:24px;">
                    <div>
                        <h1 style="font-size:1.8rem;margin-bottom:8px;"><?php echo esc_html($model_name); ?></h1>
                        <div class="cam-meta">
                            <?php if ($orientations && !is_wp_error($orientations)) : ?>
                                <?php foreach ($orientations as $o) : ?>
                                    <span class="tag tag-<?php echo esc_attr($o->slug); ?>">
                                        <?php echo esc_html($o->name); ?>
                                    </span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <span style="margin-left:12px;color:var(--text-secondary);">
                                👁 <?php echo esc_html($viewers); ?> <?php _e('espectadores', 'sexogo'); ?>
                            </span>
                        </div>
                    </div>
                    <a href="<?php echo esc_url(get_post_type_archive_link('sexogo_cam')); ?>" class="btn btn-outline">
                        <?php _e('← Volver a cámaras', 'sexogo'); ?>
                    </a>
                </div>

                <div class="entry-content" style="color:var(--text-secondary);">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
endwhile;
get_footer();
