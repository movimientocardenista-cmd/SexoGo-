<?php
/**
 * SexoGo Theme Functions
 * Tema sutil para sitio adulto con cámaras live y referidos
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SEXOGO_VERSION', '1.4.0');
define('SEXOGO_DIR', get_template_directory());
define('SEXOGO_URI', get_template_directory_uri());

// Módulos
require_once SEXOGO_DIR . '/inc/demo-content.php';
require_once SEXOGO_DIR . '/inc/points-system.php';
require_once SEXOGO_DIR . '/inc/cam-providers.php';
require_once SEXOGO_DIR . '/inc/videos-cpt.php';
require_once SEXOGO_DIR . '/inc/chaturbate-feed.php';

/**
 * Setup del tema
 */
function sexogo_setup() {
    load_theme_textdomain('sexogo', SEXOGO_DIR . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');

    register_nav_menus(array(
        'primary'   => __('Menú Principal', 'sexogo'),
        'footer'    => __('Menú Footer', 'sexogo'),
        'member'    => __('Menú Miembros', 'sexogo'),
    ));

    // Tamaños de imagen para cámaras
    add_image_size('cam-thumb', 480, 300, true);
    add_image_size('cam-large', 960, 600, true);
}
add_action('after_setup_theme', 'sexogo_setup');

/**
 * Encolar estilos y scripts
 */
function sexogo_scripts() {
    wp_enqueue_style(
        'sexogo-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'sexogo-style',
        get_stylesheet_uri(),
        array(),
        SEXOGO_VERSION
    );

    wp_enqueue_script(
        'sexogo-main',
        SEXOGO_URI . '/assets/js/main.js',
        array(),
        SEXOGO_VERSION,
        true
    );

    wp_localize_script('sexogo-main', 'sexogoData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('sexogo_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'sexogo_scripts');

/**
 * Custom Post Type: Cámaras Live
 */
function sexogo_register_cpt_cams() {
    $labels = array(
        'name'               => __('Cámaras Live', 'sexogo'),
        'singular_name'      => __('Cámara', 'sexogo'),
        'menu_name'          => __('Cámaras Live', 'sexogo'),
        'add_new'            => __('Añadir nueva', 'sexogo'),
        'add_new_item'       => __('Añadir nueva cámara', 'sexogo'),
        'edit_item'          => __('Editar cámara', 'sexogo'),
        'new_item'           => __('Nueva cámara', 'sexogo'),
        'view_item'          => __('Ver cámara', 'sexogo'),
        'search_items'       => __('Buscar cámaras', 'sexogo'),
        'not_found'          => __('No se encontraron cámaras', 'sexogo'),
        'not_found_in_trash' => __('No hay cámaras en la papelera', 'sexogo'),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array('slug' => 'camaras'),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-video-alt3',
        'supports'           => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'show_in_rest'       => true,
    );

    register_post_type('sexogo_cam', $args);

    // Taxonomía: Orientación (Hetero / Gay)
    register_taxonomy('cam_orientation', 'sexogo_cam', array(
        'labels' => array(
            'name'          => __('Orientación', 'sexogo'),
            'singular_name' => __('Orientación', 'sexogo'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'orientacion'),
        'show_in_rest'      => true,
    ));

    // Taxonomía: Estado (En vivo / Offline)
    register_taxonomy('cam_status', 'sexogo_cam', array(
        'labels' => array(
            'name'          => __('Estado', 'sexogo'),
            'singular_name' => __('Estado', 'sexogo'),
        ),
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'rewrite'           => array('slug' => 'estado'),
        'show_in_rest'      => true,
    ));
}
add_action('init', 'sexogo_register_cpt_cams');

/**
 * Meta boxes para cámaras
 */
function sexogo_cam_meta_boxes() {
    add_meta_box(
        'sexogo_cam_details',
        __('Detalles de la cámara', 'sexogo'),
        'sexogo_cam_meta_callback',
        'sexogo_cam',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'sexogo_cam_meta_boxes');

function sexogo_cam_meta_callback($post) {
    wp_nonce_field('sexogo_cam_save', 'sexogo_cam_nonce');

    $stream_url = get_post_meta($post->ID, '_sexogo_stream_url', true);
    $viewers    = get_post_meta($post->ID, '_sexogo_viewers', true);
    $model_name = get_post_meta($post->ID, '_sexogo_model_name', true);
    ?>
    <p>
        <label for="sexogo_model_name"><strong><?php _e('Nombre del modelo', 'sexogo'); ?></strong></label><br>
        <input type="text" id="sexogo_model_name" name="sexogo_model_name" value="<?php echo esc_attr($model_name); ?>" style="width:100%;">
    </p>
    <?php
    // Campo de proveedor (Chaturbate / Stripchat / Custom)
    if (function_exists('sexogo_provider_meta_field')) {
        sexogo_provider_meta_field($post);
    }
    ?>
    <p>
        <label for="sexogo_stream_url"><strong><?php _e('URL del stream / enlace de afiliado', 'sexogo'); ?></strong></label><br>
        <input type="url" id="sexogo_stream_url" name="sexogo_stream_url" value="<?php echo esc_url($stream_url); ?>" style="width:100%;" placeholder="https://chaturbate.com/in/?track=...">
        <span class="description"><?php _e('Pega aquí tu enlace de afiliado completo de Chaturbate, Stripchat u otro.', 'sexogo'); ?></span>
    </p>
    <p>
        <label for="sexogo_viewers"><strong><?php _e('Espectadores actuales', 'sexogo'); ?></strong></label><br>
        <input type="number" id="sexogo_viewers" name="sexogo_viewers" value="<?php echo esc_attr($viewers); ?>" min="0">
    </p>
    <?php
}

function sexogo_cam_save_meta($post_id) {
    if (!isset($_POST['sexogo_cam_nonce']) || !wp_verify_nonce($_POST['sexogo_cam_nonce'], 'sexogo_cam_save')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    if (isset($_POST['sexogo_model_name'])) {
        update_post_meta($post_id, '_sexogo_model_name', sanitize_text_field($_POST['sexogo_model_name']));
    }
    if (isset($_POST['sexogo_stream_url'])) {
        update_post_meta($post_id, '_sexogo_stream_url', esc_url_raw($_POST['sexogo_stream_url']));
    }
    if (isset($_POST['sexogo_viewers'])) {
        update_post_meta($post_id, '_sexogo_viewers', absint($_POST['sexogo_viewers']));
    }
}
add_action('save_post_sexogo_cam', 'sexogo_cam_save_meta');

/**
 * Sistema de referidos simple
 */
function sexogo_get_user_referral_code($user_id = null) {
    if (!$user_id) {
        $user_id = get_current_user_id();
    }
    if (!$user_id) {
        return '';
    }

    $code = get_user_meta($user_id, 'sexogo_referral_code', true);
    if (!$code) {
        $code = strtoupper(substr(md5($user_id . time()), 0, 8));
        update_user_meta($user_id, 'sexogo_referral_code', $code);
    }
    return $code;
}

function sexogo_get_referral_count($user_id = null) {
    if (!$user_id) {
        $user_id = get_current_user_id();
    }
    return (int) get_user_meta($user_id, 'sexogo_referral_count', true);
}

/**
 * Registrar usuario con código de referido
 */
function sexogo_process_referral_on_register($user_id) {
    if (isset($_POST['sexogo_ref']) && !empty($_POST['sexogo_ref'])) {
        $ref_code = sanitize_text_field($_POST['sexogo_ref']);
        $referrer = get_users(array(
            'meta_key'   => 'sexogo_referral_code',
            'meta_value' => $ref_code,
            'number'     => 1,
            'fields'     => 'ID',
        ));

        if (!empty($referrer)) {
            $referrer_id = $referrer[0];
            update_user_meta($user_id, 'sexogo_referred_by', $referrer_id);

            $count = (int) get_user_meta($referrer_id, 'sexogo_referral_count', true);
            update_user_meta($referrer_id, 'sexogo_referral_count', $count + 1);
        }
    }

    // Generar código propio
    sexogo_get_user_referral_code($user_id);
}
add_action('user_register', 'sexogo_process_referral_on_register');

/**
 * Shortcode: [sexogo_referral]
 */
function sexogo_referral_shortcode() {
    if (!is_user_logged_in()) {
        return '<p class="text-center">' . __('Debes iniciar sesión para ver tu código de referido.', 'sexogo') . '</p>';
    }

    $code  = sexogo_get_user_referral_code();
    $count = sexogo_get_referral_count();
    $link  = home_url('/?ref=' . $code);

    ob_start();
    ?>
    <div class="referral-box">
        <h2><?php _e('Tu enlace de referidos', 'sexogo'); ?></h2>
        <p><?php _e('Comparte este enlace y gana beneficios cuando alguien se registre.', 'sexogo'); ?></p>
        <div class="referral-code"><?php echo esc_html($code); ?></div>
        <p><small><?php echo esc_url($link); ?></small></p>
        <button class="btn btn-primary" onclick="navigator.clipboard.writeText('<?php echo esc_js($link); ?>')">
            <?php _e('Copiar enlace', 'sexogo'); ?>
        </button>

        <div class="referral-stats">
            <div class="stat-item">
                <div class="number"><?php echo esc_html($count); ?></div>
                <div class="label"><?php _e('Referidos', 'sexogo'); ?></div>
            </div>
            <div class="stat-item">
                <div class="number">0</div>
                <div class="label"><?php _e('Puntos', 'sexogo'); ?></div>
            </div>
            <div class="stat-item">
                <div class="number">—</div>
                <div class="label"><?php _e('Nivel', 'sexogo'); ?></div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('sexogo_referral', 'sexogo_referral_shortcode');

/**
 * Shortcode: [sexogo_cams orientation="hetero|gay|all"]
 */
function sexogo_cams_shortcode($atts) {
    $atts = shortcode_atts(array(
        'orientation' => 'all',
        'status'      => 'live',
        'posts'       => 12,
    ), $atts, 'sexogo_cams');

    $args = array(
        'post_type'      => 'sexogo_cam',
        'posts_per_page' => intval($atts['posts']),
        'post_status'    => 'publish',
    );

    $tax_query = array();

    if ($atts['orientation'] !== 'all') {
        $tax_query[] = array(
            'taxonomy' => 'cam_orientation',
            'field'    => 'slug',
            'terms'    => sanitize_title($atts['orientation']),
        );
    }

    if ($atts['status'] !== 'all') {
        $tax_query[] = array(
            'taxonomy' => 'cam_status',
            'field'    => 'slug',
            'terms'    => sanitize_title($atts['status']),
        );
    }

    if (!empty($tax_query)) {
        $args['tax_query'] = $tax_query;
    }

    $query = new WP_Query($args);

    ob_start();

    if ($query->have_posts()) {
        echo '<div class="cams-grid">';
        while ($query->have_posts()) {
            $query->the_post();
            get_template_part('template-parts/content', 'cam');
        }
        echo '</div>';
        wp_reset_postdata();
    } else {
        echo '<p class="text-center">' . __('No hay cámaras disponibles en este momento.', 'sexogo') . '</p>';
    }

    return ob_get_clean();
}
add_shortcode('sexogo_cams', 'sexogo_cams_shortcode');

/**
 * Guardar código de referido desde URL
 */
function sexogo_capture_ref_code() {
    if (isset($_GET['ref']) && !is_user_logged_in()) {
        setcookie('sexogo_ref', sanitize_text_field($_GET['ref']), time() + (7 * DAY_IN_SECONDS), COOKIEPATH, COOKIE_DOMAIN);
    }
}
add_action('init', 'sexogo_capture_ref_code');

/**
 * Widget áreas
 */
function sexogo_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar Principal', 'sexogo'),
        'id'            => 'sidebar-1',
        'description'   => __('Aparece en páginas laterales', 'sexogo'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'sexogo_widgets_init');

/**
 * Clases body personalizadas
 */
function sexogo_body_classes($classes) {
    if (is_user_logged_in()) {
        $classes[] = 'logged-in-member';
    }
    return $classes;
}
add_filter('body_class', 'sexogo_body_classes');
