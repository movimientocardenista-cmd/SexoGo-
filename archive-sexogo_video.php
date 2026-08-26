<?php
/**
 * Archivo de Videos – feed tipo tube
 */
get_header();

$order = isset($_GET['order']) ? sanitize_text_field($_GET['order']) : 'date';
$orient = isset($_GET['orientacion']) ? sanitize_title($_GET['orientacion']) : '';
?>

<main id="main" class="site-main">
    <section class="section">
        <div class="container">
            <div class="section-header">
                <div>
                    <h1 class="section-title"><?php _e('Videos', 'sexogo'); ?></h1>
                    <p class="section-subtitle"><?php _e('Feed actualizado. Filtra y ordena.', 'sexogo'); ?></p>
                </div>
            </div>

            <div class="tube-toolbar">
                <div class="cam-filters">
                    <a href="<?php echo esc_url(get_post_type_archive_link('sexogo_video')); ?>" class="filter-btn <?php echo !$orient ? 'active' : ''; ?>"><?php _e('Todos', 'sexogo'); ?></a>
                    <a href="<?php echo esc_url(add_query_arg('orientacion', 'hetero', get_post_type_archive_link('sexogo_video'))); ?>" class="filter-btn <?php echo $orient === 'hetero' ? 'active' : ''; ?>"><?php _e('Hetero', 'sexogo'); ?></a>
                    <a href="<?php echo esc_url(add_query_arg('orientacion', 'gay', get_post_type_archive_link('sexogo_video'))); ?>" class="filter-btn <?php echo $orient === 'gay' ? 'active' : ''; ?>"><?php _e('Gay', 'sexogo'); ?></a>
                </div>
                <div class="order-filters">
                    <a href="<?php echo esc_url(add_query_arg('order', 'date')); ?>" class="filter-btn <?php echo $order === 'date' ? 'active' : ''; ?>"><?php _e('Más nuevos', 'sexogo'); ?></a>
                    <a href="<?php echo esc_url(add_query_arg('order', 'views')); ?>" class="filter-btn <?php echo $order === 'views' ? 'active' : ''; ?>"><?php _e('Más vistos', 'sexogo'); ?></a>
                </div>
            </div>

            <?php
            $args = array(
                'post_type'      => 'sexogo_video',
                'posts_per_page' => 24,
                'paged'          => max(1, get_query_var('paged')),
            );
            if ($order === 'views') {
                $args['meta_key'] = '_sexogo_views';
                $args['orderby']  = 'meta_value_num';
                $args['order']    = 'DESC';
            } else {
                $args['orderby'] = 'date';
                $args['order']   = 'DESC';
            }
            if ($orient) {
                $args['tax_query'] = array(array(
                    'taxonomy' => 'cam_orientation',
                    'field'    => 'slug',
                    'terms'    => $orient,
                ));
            }

            $q = new WP_Query($args);
            if ($q->have_posts()) :
                echo '<div class="video-grid">';
                while ($q->have_posts()) {
                    $q->the_post();
                    get_template_part('template-parts/content', 'video');
                }
                echo '</div>';

                echo '<div class="pagination-wrap">';
                echo paginate_links(array(
                    'total'   => $q->max_num_pages,
                    'current' => max(1, get_query_var('paged')),
                    'prev_text' => '«',
                    'next_text' => '»',
                ));
                echo '</div>';
                wp_reset_postdata();
            else :
                echo '<p class="text-center">' . esc_html__('No hay videos con estos filtros.', 'sexogo') . '</p>';
            endif;
            ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
