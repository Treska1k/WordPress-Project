<?php
/**
 *Каталог услуг
 * 
 * @package My Theme
 */

get_header(); ?>

<main class="site_content">
    <div class="container">
        
        <!-- заголовок -->
        <header class="page_header">
            <h1 class="page_title">Наши услуги</h1>
            <p class="page_subtitle">Полный спектр услуг кейтеринга и организации мероприятий</p>
        </header>
        
        <!-- список услуг -->
        <div class="services_catalog">

            <?php if (have_posts()) : ?>
                <div class="services_grid">      
                    <?php while (have_posts()) : the_post();
                        $price = get_field('service_price');
                        $price_display = $price ? $price : 'По запросу';
                        // шаблон карточки
                        get_template_part('template-parts/content', 'service-card');
                    endwhile;
                    wp_reset_postdata();  
                    ?>
                </div>
                
                 <!-- пагинация -->
                <div class="my_pagination">
                    <?php
                    the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => '← Предыдущие',
                        'next_text' => 'Следующие →',
                    ));
                    ?>
                </div> 
                
            <?php else : ?>
                <!-- если услуг нет -->
                <div class="no_services">
                    <p>Услуги временно отсутствуют.</p>
                </div>
            <?php endif; ?>           
        </div>      
    </div>
</main>

<?php get_footer(); ?>