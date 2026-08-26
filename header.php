<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container header-inner">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
            <?php
            if (has_custom_logo()) {
                the_custom_logo();
            } else {
                echo 'Sexo<span>Go</span>';
            }
            ?>
        </a>

        <button class="nav-toggle" id="nav-toggle" aria-label="Menú" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <nav class="main-nav" id="main-nav" aria-label="<?php esc_attr_e('Menú principal', 'sexogo'); ?>">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => '',
                'fallback_cb'    => 'sexogo_fallback_menu',
            ));
            ?>
        </nav>

        <div class="header-actions">
            <?php if (is_user_logged_in()) : ?>
                <a href="<?php echo esc_url(home_url('/miembros/')); ?>" class="btn btn-outline btn-sm"><?php _e('Mi cuenta', 'sexogo'); ?></a>
            <?php else : ?>
                <a href="<?php echo esc_url(wp_login_url()); ?>" class="btn btn-outline btn-sm"><?php _e('Entrar', 'sexogo'); ?></a>
                <a href="<?php echo esc_url(wp_registration_url()); ?>" class="btn btn-primary btn-sm"><?php _e('Registro', 'sexogo'); ?></a>
            <?php endif; ?>
        </div>
    </div>
</header>

<?php
function sexogo_fallback_menu() {
    echo '<ul>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . __('Inicio', 'sexogo') . '</a></li>';
    echo '<li><a href="' . esc_url(get_post_type_archive_link('sexogo_video')) . '">' . __('Videos', 'sexogo') . '</a></li>';
    echo '<li><a href="' . esc_url(get_post_type_archive_link('sexogo_cam')) . '">' . __('Cámaras Live', 'sexogo') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/precios/')) . '">' . __('Precios', 'sexogo') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/miembros/')) . '">' . __('Miembros', 'sexogo') . '</a></li>';
    echo '<li><a href="' . esc_url(home_url('/referidos/')) . '">' . __('Referidos', 'sexogo') . '</a></li>';
    echo '</ul>';
}
?>
