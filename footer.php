    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo"><?php bloginfo( 'name' ); ?></a>
                    <p><?php echo esc_html( get_bloginfo( 'description' ) ); ?></p>
                </div>

                <div class="footer-col">
                    <h4><?php esc_html_e( 'Explore', 'evangelical' ); ?></h4>
                    <?php
                    if ( has_nav_menu( 'footer-explore' ) ) {
                        wp_nav_menu( array(
                            'theme_location' => 'footer-explore',
                            'container'      => false,
                            'depth'          => 1,
                        ) );
                    } else {
                        ?>
                        <ul>
                            <li><a href="#"><?php esc_html_e( 'Articles', 'evangelical' ); ?></a></li>
                            <li><a href="#"><?php esc_html_e( 'Sermons', 'evangelical' ); ?></a></li>
                            <li><a href="#"><?php esc_html_e( 'Study Guides', 'evangelical' ); ?></a></li>
                            <li><a href="#"><?php esc_html_e( 'Events', 'evangelical' ); ?></a></li>
                        </ul>
                        <?php
                    }
                    ?>
                </div>

                <div class="footer-col">
                    <h4><?php esc_html_e( 'About', 'evangelical' ); ?></h4>
                    <?php
                    if ( has_nav_menu( 'footer-about' ) ) {
                        wp_nav_menu( array(
                            'theme_location' => 'footer-about',
                            'container'      => false,
                            'depth'          => 1,
                        ) );
                    } else {
                        ?>
                        <ul>
                            <li><a href="#"><?php esc_html_e( 'Our Mission', 'evangelical' ); ?></a></li>
                            <li><a href="#"><?php esc_html_e( 'Statement of Faith', 'evangelical' ); ?></a></li>
                            <li><a href="#"><?php esc_html_e( 'Leadership', 'evangelical' ); ?></a></li>
                            <li><a href="#"><?php esc_html_e( 'Contact', 'evangelical' ); ?></a></li>
                        </ul>
                        <?php
                    }
                    ?>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved. Soli Deo Gloria.', 'evangelical' ); ?></span>
            </div>
        </div>
    </footer>

<?php wp_footer(); ?>
</body>
</html>
