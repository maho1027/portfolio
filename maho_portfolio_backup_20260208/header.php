<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <div id="loading">
        <div class="loading-content">
            <img src="<?php echo get_template_directory_uri(); ?>/images/yacht.png" alt="Loading" class="loading-ship">
            
            <div class="loading-text">Lapport Design</div>
        </div>
    </div>

    <header id="header">
        <div class="header-logo">
            <a href="<?php echo home_url(); ?>" class="text-logo">
                Lapport Design
            </a>
        </div>

        <div class="burger-btn">
            <span class="bar bar_top"></span>
            <span class="bar bar_mid"></span>
            <span class="bar bar_bottom"></span>
        </div>

        <nav class="sp-nav">
            <ul class="nav-menu">
                <li><a href="<?php echo home_url(); ?>"><i class="fa-solid fa-house"></i> Home</a></li>
                <li><a href="<?php echo home_url(); ?>#concept"><i class="fa-solid fa-anchor"></i> Concept</a></li>
                <li><a href="<?php echo home_url(); ?>#works"><i class="fa-solid fa-briefcase"></i> Works</a></li>
                <li><a href="<?php echo home_url(); ?>#about"><i class="fa-solid fa-user"></i> About</a></li>
                <li><a href="<?php echo home_url(); ?>#contact"><i class="fa-solid fa-envelope"></i> Contact</a></li>
            </ul>        
        </nav>
    </header>