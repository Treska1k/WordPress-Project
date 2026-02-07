<?php
/**
 * Детальная страница услуги
 * 
 * @package My Theme
 */

get_header(); ?>

<main class="site_content">
    <div class="container">
        
        <?php while (have_posts()) : the_post(); 
            // данные ACF
            $price = get_field('service_price');
            $features_text = get_field('service_features'); // текстовое поле с характеристиками
            $detailed_description = get_field('service_description'); // детальное описание    
        ?>
        
        <div class="service_layout">
            <!-- основной контент слева -->
            <div class="service_main_content">

                <h1 class="single_service_title"><?php the_title(); ?></h1>
                
                <!-- основное изображение -->
                <?php if (has_post_thumbnail()) : ?>
                    <div class="service_image_container">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>
                
                <!-- детальное описание услуги -->
                <?php if ($detailed_description) : ?>
                    <section class="service_description">
                        <h2 class="section_title">Описание</h2>
                        <div class="service_description_text">
                            <?php echo wpautop($detailed_description); // выводим с преобразованием переносов ?>
                        </div>
                    </section>
                <?php endif; ?>
                
                <!-- характеристики -->
                <?php 
                if ($features_text) :
                    //разбиваем текст на массив по переносу строк
                    $features_array = explode("\n", $features_text);
                    //очищаем от пустых строк
                    $features_array = array_filter($features_array, 'trim');
                    if (!empty($features_array)) :
                ?>
                    <section class="service_features">
                        <h2 class="section_title">Характеристики</h2>
                        <div class="features_container">
                            <ul class="features_list">
                                <?php foreach ($features_array as $index => $feature) : ?>
                                    <li class="feature_item">
                                        <span class="frature_text"><?php echo esc_html(trim($feature)); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </section>
                <?php 
                    endif;
                endif; 
                ?>
                
                
                <!-- блок "другие услуги" -->
                <section class="related_services">
                    <h2 class="section_title">Другие услуги</h2>
                    
                    <?php
                    // 3 случайные услуги кроме текущей
                    $related_args = array(
                        'post_type'      => 'services',
                        'posts_per_page' => 3,
                        'post__not_in'   => array(get_the_ID()),
                        'orderby'        => 'rand',
                        'post_status'    => 'publish',
                    );
                    
                    $related_query = new WP_Query($related_args);
                    
                    if ($related_query->have_posts()) :
                    ?>
                        <div class="related_grid">
                            <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
                                <div class="related_card">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <div class="agerelated_image_container">
                                            <?php the_post_thumbnail('medium'); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <h3 class="related_title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h3>
                                    
                                    <a href="<?php the_permalink(); ?>" class="related_link">
                                        Подробнее
                                    </a>
                                </div>
                            <?php endwhile; ?>
                        </div>
                        
                        <div class="all_services_link">
                            <a href="<?php echo home_url('/services/'); ?>">Смотреть все услуги</a>
                        </div>  
                    <?php 
                        wp_reset_postdata();
                    else :
                    ?>
                        <p class="no_related">Другие услуги временно отсутствуют.</p>
                    <?php endif; ?>
                </section>
                
            </div>
            
            <!-- боковая панель справа -->
            <aside class="service_sidebar">
                <div class="sidebar_card">
                    <h3 class="sidebar_title"><?php the_title(); ?></h3>
        
                    <div class="sidebar_price">
                        <?php if ($price) : ?>
                            <span class="price_text"><?php echo esc_html($price); ?></span>
                            <?php if (strpos($price, 'руб') === false && strpos($price, '₽') === false) : ?>
                                <span class="ruble"> ₽</span>
                            <?php endif; ?>
                        <?php else : ?>
                            Рассчитывается индивидуально
                        <?php endif; ?>
                    </div>
                    
                    <a href="<?php echo home_url('/contacts/'); ?>" class="sidebar_order_button">
                        Заказать услугу
                    </a>
                    
                    <p class="sidebar_note">Точная стоимость рассчитывается после обсуждения деталей</p>
                </div>
            </aside>     
        </div>
        <?php endwhile; ?>    
    </div>
</main>

<?php get_footer(); ?>