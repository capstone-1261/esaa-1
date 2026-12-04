
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="esaa-header">
    <div class="esaa-header-container">

        <!-- Logo and organization name -->
        <a class="esaa-brand" href="<?php echo esc_url(home_url('/')); ?>">

            <img
                src="<?php echo esc_url(get_template_directory_uri() .'/assets/images/esaa-logo.jpg'); ?>"
                alt="ESAA logo"
                class="esaa-logo"
            >

            <span class="esaa-site-title">
                Edmonton Student Advocacy Association
            </span>
        </a>

        <!-- Navigation menu -->
        <nav class="esaa-navigation" aria-label="Main navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'main-menu',
                'container'      => false,
                'menu_class'     => 'esaa-menu',
                'fallback_cb'    => false,
            ));
            ?>
        </nav>

    </div>
</header>
