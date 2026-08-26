<?php
/**
 * Archivo de Cámaras Live
 */
get_header();

$current_orient = isset($_GET['orientacion']) ? sanitize_title($_GET['orientacion']) : 'all';
?>

<main id="main" class="site-main">
    <section class="section">
        <div class="container">
            <h1 class="section-title"><?php _e('Cámaras en vivo', 'sexogo'); ?></h1>
            <p class="section-subtitle"><?php _e('Transmisiones en directo. Filtra por orientación.', 'sexogo'); ?></p>

            <div class="cam-filters">
                <a href="<?php echo esc_url(get_post_type_archive_link('sexogo_cam')); ?>" 
                   class="filter-btn <?php echo $current_orient === 'all' ? 'active' : ''; ?>">
                    <?php _e('Todas', 'sexogo'); ?>
                </a>
                <a href="<?php echo esc_url(add_query_arg('orientacion', 'hetero', get_post_type_archive_link('sexogo_cam'))); ?>" 
                   class="filter-btn <?php echo $current_orient === 'hetero' ? 'active' : ''; ?>">
                    <?php _e('Hetero', 'sexogo'); ?>
                </a>
                <a href="<?php echo esc_url(add_query_arg('orientacion', 'gay', get_post_type_archive_link('sexogo_cam'))); ?>" 
                   class="filter-btn <?php echo $current_orient === 'gay' ? 'active' : ''; ?>">
                    <?php _e('Gay', 'sexogo'); ?>
                </a>
            </div>

            <?php
            $args = array(
                'post_type'      => 'sexogo_cam',
                'posts_per_page' => 24,
                'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,
            );

            if ($current_orient !== 'all') {
                $args['tax_query'] = array(
                    array(
                        'taxonomy' => 'cam_orientation',
                        'field'    => 'slug',
                        'terms'    => $current_orient,
                    ),
                );
            }

            $cams = new WP_Query($args);

            if ($cams->have_posts()) :
                echo '<div class="cams-grid">';
                while ($cams->have_posts()) :
                    $cams->the_post();
                    get_template_part('template-parts/content', 'cam');
                endwhile;
                echo '</div>';

                the_posts_pagination(array(
                    'mid_size'  => 2,
                    'prev_text' => __('« Anterior', 'sexogo'),
                    'next_text' => __('Siguiente »', 'sexogo'),
                ));

                wp_reset_postdata();
            else :
                echo '<p class="text-center">' . __('No hay cámaras disponibles con estos filtros.', 'sexogo') . '</p>';
            endif;
            ?>
        </div>
    </section>
</main>

<?php
get_footer();
