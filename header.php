<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

    <nav class="navbar">
        <div class="container nav-container">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
                <?php bloginfo( 'name' ); ?>
            </a>

            <button class="mobile-menu-btn" aria-label="<?php esc_attr_e( 'Toggle menu', 'evangelical' ); ?>">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>

            <div class="nav-menu">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'menu_class'     => 'nav-links',
                    'container'      => false,
                    'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                    'fallback_cb'    => 'wp_page_menu',
                ) );
                ?>
                <div class="nav-actions">
                    <a href="#" class="nav-login"><?php esc_html_e( 'Log In', 'evangelical' ); ?></a>
                    <a href="#" class="donate-btn"><?php esc_html_e( 'Partner With Us', 'evangelical' ); ?></a>
                </div>
            </div>
        </div>
    </nav>
