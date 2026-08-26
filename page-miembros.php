<?php
/**
 * Template Name: Área de Miembros
 * Descripción: Dashboard para usuarios registrados
 */
get_header();

if (!is_user_logged_in()) {
    ?>
    <main id="main" class="site-main">
        <section class="section">
            <div class="container text-center">
                <h1 class="section-title"><?php _e('Área de miembros', 'sexogo'); ?></h1>
                <p class="section-subtitle" style="margin:0 auto 32px;">
                    <?php _e('Debes iniciar sesión para acceder a tu área privada.', 'sexogo'); ?>
                </p>
                <a href="<?php echo esc_url(wp_login_url(get_permalink())); ?>" class="btn btn-primary">
                    <?php _e('Iniciar sesión', 'sexogo'); ?>
                </a>
                <a href="<?php echo esc_url(wp_registration_url()); ?>" class="btn btn-outline" style="margin-left:12px;">
                    <?php _e('Crear cuenta', 'sexogo'); ?>
                </a>
            </div>
        </section>
    </main>
    <?php
    get_footer();
    return;
}

$current_user = wp_get_current_user();
?>

<main id="main" class="site-main">
    <section class="section">
        <div class="container">
            <h1 class="section-title">
                <?php printf(__('Hola, %s', 'sexogo'), esc_html($current_user->display_name)); ?>
            </h1>
            <p class="section-subtitle"><?php _e('Bienvenido a tu área de miembros de SexoGo.', 'sexogo'); ?></p>

            <div class="member-dashboard">
                <aside class="member-sidebar">
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/miembros/')); ?>" class="active"><?php _e('Dashboard', 'sexogo'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/referidos/')); ?>"><?php _e('Mis referidos', 'sexogo'); ?></a></li>
                        <li><a href="<?php echo esc_url(get_post_type_archive_link('sexogo_cam')); ?>"><?php _e('Cámaras Live', 'sexogo'); ?></a></li>
                        <li><a href="<?php echo esc_url(get_edit_profile_url()); ?>"><?php _e('Editar perfil', 'sexogo'); ?></a></li>
                        <li><a href="<?php echo esc_url(wp_logout_url(home_url())); ?>"><?php _e('Cerrar sesión', 'sexogo'); ?></a></li>
                    </ul>
                </aside>

                <div class="member-content">
                    <div class="referral-box" style="text-align:left; max-width:none;">
                        <h2><?php _e('Resumen rápido', 'sexogo'); ?></h2>
                        <div class="referral-stats" style="margin-top:24px;">
                            <div class="stat-item">
                                <div class="number"><?php echo esc_html(sexogo_get_referral_count()); ?></div>
                                <div class="label"><?php _e('Referidos', 'sexogo'); ?></div>
                            </div>
                            <div class="stat-item">
                                <div class="number"><?php echo function_exists('sexogo_get_user_points') ? esc_html(sexogo_get_user_points()) : '0'; ?></div>
                                <div class="label"><?php _e('Puntos', 'sexogo'); ?></div>
                            </div>
                            <div class="stat-item">
                                <?php
                                $level = function_exists('sexogo_get_user_level') ? sexogo_get_user_level() : array('name' => 'Nuevo', 'color' => '#888');
                                ?>
                                <div class="number" style="color:<?php echo esc_attr($level['color']); ?>"><?php echo esc_html($level['name']); ?></div>
                                <div class="label"><?php _e('Nivel', 'sexogo'); ?></div>
                            </div>
                        </div>
                        <p style="margin-top:20px;">
                            <a href="<?php echo esc_url(home_url('/referidos/')); ?>" class="btn btn-outline"><?php _e('Mis referidos', 'sexogo'); ?></a>
                            <a href="<?php echo esc_url(home_url('/precios/')); ?>" class="btn btn-primary" style="margin-left:8px;"><?php _e('Ver planes', 'sexogo'); ?></a>
                        </p>
                    </div>

                    <div style="margin-top:40px;">
                        <?php echo do_shortcode('[sexogo_points]'); ?>
                    </div>

                    <div style="margin-top:40px;">
                        <h3 style="margin-bottom:16px;"><?php _e('Cámaras recomendadas', 'sexogo'); ?></h3>
                        <?php echo do_shortcode('[sexogo_cams posts="6"]'); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();
