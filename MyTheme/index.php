<?php get_header(); ?>

<div class="container">
    
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <h1><?php the_title(); ?></h1>
                
                <div>
                    <?php the_content(); ?>
                </div>
            </article>
            
        <?php endwhile; ?>
        
    <?php else : ?>
        <div>
            <h2>Контент не найден</h2>
            <p>На этой странице пока нет содержимого.</p>
        </div>
    <?php endif; ?>
    
</div>

<?php get_footer(); ?>