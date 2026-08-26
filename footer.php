<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
                    Sexo<span>Go</span>
                </a>
                <p><?php _e('Experiencia sutil y elegante. Cámaras en vivo, comunidad y más.', 'sexogo'); ?></p>
            </div>

            <div class="footer-links">
                <h4><?php _e('Explorar', 'sexogo'); ?></h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/camaras/')); ?>"><?php _e('Cámaras Live', 'sexogo'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/camaras/?orientacion=hetero')); ?>"><?php _e('Hetero', 'sexogo'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/camaras/?orientacion=gay')); ?>"><?php _e('Gay', 'sexogo'); ?></a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4><?php _e('Miembros', 'sexogo'); ?></h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/miembros/')); ?>"><?php _e('Área de miembros', 'sexogo'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/referidos/')); ?>"><?php _e('Sistema de referidos', 'sexogo'); ?></a></li>
                    <li><a href="<?php echo esc_url(wp_login_url()); ?>"><?php _e('Iniciar sesión', 'sexogo'); ?></a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4><?php _e('Legal', 'sexogo'); ?></h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/aviso-legal/')); ?>"><?php _e('Aviso legal', 'sexogo'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/privacidad/')); ?>"><?php _e('Privacidad', 'sexogo'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/terminos/')); ?>"><?php _e('Términos', 'sexogo'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/contacto/')); ?>"><?php _e('Contacto', 'sexogo'); ?></a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> SexoGo. <?php _e('Todos los derechos reservados. Solo para mayores de 18 años.', 'sexogo'); ?></p>
            <p><?php _e('Diseño sutil · Experiencia premium', 'sexogo'); ?></p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
