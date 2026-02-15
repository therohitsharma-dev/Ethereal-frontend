<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title( '|', true, 'right' ); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- Header Placeholder -->
    <div id="header-placeholder"></div>

    <header class="site-header">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="top-bar-left">
                <i class="fa-brands fa-facebook-f"></i>
                <i class="fa-brands fa-instagram"></i>
                <a href="#" class="top-bar-btn hidden-mobile">Pre & Post Care</a>
                <a href="#" class="top-bar-btn hidden-mobile">Gift Cards</a>
            </div>
    
            <div class="top-bar-right">
                <a href="tel:+15551234567" class="top-bar-phone"><i class="fa-solid fa-phone"></i> (555) 123-4567</a>
                <a href="#" class="top-bar-cta">BOOK NOW</a>
            </div>
        </div>
    
        <nav>
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-toggle" aria-label="Toggle Menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <!-- Desktop Nav Left -->
            <div class="nav-menu nav-left desktop-only">
                <a href="<?php echo home_url(); ?>">Home</a>
                <a href="#">About Us</a>
                <a href="#">Membership</a>
                <a href="#">Services</a>
                <a href="#">Consultation</a>
            </div>
    
            <div class="logo"><a href="<?php echo home_url(); ?>" style="text-decoration:none; color:inherit;">Ethereal.</a></div>
    
            <!-- Desktop Nav Right -->
            <div class="nav-menu nav-right desktop-only">
                <a href="#">Shop</a>
                <a href="#">Blog</a>
                <a href="#">FAQ</a>
                <a href="#">Reviews</a>
                <a href="#">Contact Us</a>
            </div>

            <!-- Mobile Menu Overlay -->
            <div class="mobile-menu-overlay" id="mobile-menu-overlay">
                <button id="mobile-menu-close">&times;</button>
                <div class="mobile-nav-links">
                    <a href="<?php echo home_url(); ?>">Home</a>
                    <a href="#">About Us</a>
                    <a href="#">Services</a>
                    <a href="#">Membership</a>
                    <a href="#">Shop</a>
                    <a href="#">Contact Us</a>
                    <a href="#">Book Now</a>
                </div>
            </div>
        </nav>
    </header>
