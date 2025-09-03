<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

    <header class="site-header" id="siteHeader">
        <div class="fix-header">
            <div class="container">

                <!-- Custom Logo -->
                <div class="site-logo">
                    <?php
        $white_logo   = cgrya_get_white_logo_url();
        $default_logo = '';
        if ( has_custom_logo() ) {
          $custom_logo_id = get_theme_mod( 'custom_logo' );
          $default_logo   = wp_get_attachment_image_url( $custom_logo_id, 'full' );
        }
        ?>

                    <?php if ( $default_logo ) : ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link" rel="home">
                        <img src="<?php echo esc_url( $default_logo ); ?>" class="logo-default"
                            alt="<?php bloginfo( 'name' ); ?>" />

                        <?php if ( $white_logo ) : ?>
                        <img src="<?php echo esc_url( $white_logo ); ?>" class="logo-white"
                            alt="<?php bloginfo( 'name' ); ?>" />
                        <?php endif; ?>
                    </a>
                    <?php else : ?>
                    <h1 class="site-title">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <?php bloginfo( 'name' ); ?>
                        </a>
                    </h1>
                    <?php endif; ?>
                </div>

                <!-- Navigation -->
                <nav class="main-navigation">
                    <?php
          wp_nav_menu( array(
            'theme_location' => 'main-menu',
            'container'      => false,
            'menu_class'     => 'menu',
          ) );
        ?>
                </nav>

                <div class="agenda-boton">
                    <a href="">agendar asesoría</a>
                </div>
                <div class="burger">
                    <span class="span1"></span><span class="span2"></span>
                </div>
            </div>
        </div>
    </header>