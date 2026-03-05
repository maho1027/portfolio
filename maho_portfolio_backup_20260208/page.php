<?php get_header(); ?>

<main class="page-main">
    <div class="container section">
        <h1 class="section-title"><?php the_title(); ?></h1>
        <div class="page-content">
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) : the_post();
                    the_content();
                endwhile;
            endif;
            ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>