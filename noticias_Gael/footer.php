<footer>
    <nav class="main-nav">
        <?php
        $args = array('theme_location' => "footer-menu");
        wp_nav_menu($args); 
        ?>
    </nav>

    <p>Derechos reservados &copy; <?php echo get_bloginfo('name') . ' ' . date('Y'); ?></p>

    <nav class="main-nav">
        <?php
        $args = array('theme_location' => "legal");
        wp_nav_menu($args); 
        ?>
    </nav>
    
</footer>
<?php wp_footer(); ?>
</body>
</html>