<?php get_header(); ?>

<!-- приветствие -->
<section class="welcome" style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/2004w-20.jpg'); background-color: rgba(0, 0, 0, 0.7);">
    <div class="overlay"></div>
    <div class="container">
        <h1 class="welcome_title">Plate & Date – идеальный банкет под ключ</h1>
        <p class="welcome_subtitle">Профессиональный кейтеринг, организация банкетов и фуршетов любой сложности в Санкт-Петербурге</p>
        <a href="<?php echo home_url('/services/'); ?>" class="welcome_button">Наши услуги</a>
    </div>
</section>


<!-- ключевые услуги -->
<section class="services_section">
    <div class="container">
        <h2 class="section_title">Ключевые услуги</h2>
        
        <div class="services_grid">
            <?php
            // 3 ключевые услуги
            $services_query = new WP_Query(array(
                'post_type'      => 'services',
                'posts_per_page' => 3,
                'meta_key'       => 'is_featured', // только ключевые услуги
                'meta_value'     => true,
                'orderby'        => 'date',
                'order'          => 'DESC',
            ));
            
            if ($services_query->have_posts()) :
                while ($services_query->have_posts()) : $services_query->the_post();
                    $price = get_field('service_price');
                    $price_display = $price ? $price : 'По запросу';
                    // шаблон карточки
                    get_template_part('template-parts/content', 'service-card');
                endwhile;
                wp_reset_postdata();  
            else:   
            ?>
                <div class="no_services">
                    <p>Нет ключевых услуг.</p>
                </div>             
            <?php
            endif;
            ?>
        </div>
        
        <!-- cсылка на все услуги -->
        <div class="all_services_link">
            <a href="<?php echo home_url('/services/'); ?>" class="see_all_button">
                Смотреть все услуги
            </a>
        </div>
    </div>
</section>

<!-- новости -->
<section class="news_section">
    <div class="container">
        <h2 class="section_title">Последние новости</h2>
        
        <?php
        // 3 последние новости
        $news_query = new WP_Query(array(
            'post_type'      => 'news',
            'posts_per_page' => 3,
            'orderby'        => 'meta_value', // cортировка по полю ACF
            'meta_key'       => 'news_date', // развание поля
            'order'          => 'DESC', // сначала новые
            'meta_type'      => 'DATE', // поле содержит дату
        ));
        
        if ($news_query->have_posts()) :
        ?>
            <div class="news_grid">
                <?php while ($news_query->have_posts()) : $news_query->the_post();  
                    // ACF дата 
                    $event_date = get_field('news_date');
                    // если ACF даты нет, то дата публикации
                    $display_date = $event_date ? $event_date : get_the_date('d.m.Y');
                    
                ?>    
                    <article class="news_card">          
                        <!-- заголовок новости -->
                        <h3 class="news_title">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                        
                        <!-- анонс новости -->
                        <div class="news_text">
                            <?php 
                            if (has_excerpt()) {
                                echo wp_trim_words(get_the_excerpt(), 50);
                            } else {
                                echo wp_trim_words(get_the_content(), 50);
                            }
                            ?>
                        </div>
                        
                        <!-- нижняя часть с датой и ссылкой -->
                        <div class="news_footer">
                            <div class="news_date">
                                <?php echo esc_html($display_date); ?>
                            </div>
                            
                            <a href="<?php the_permalink(); ?>" class="news_link">
                                Читать →
                            </a>
                        </div>                      
                    </article>               
                <?php endwhile; ?>          
            </div>
            
            <!-- ссылка на все новости -->
            <div class="all_news_link">
                <a href="<?php echo home_url('/news/'); ?>" class="see_all_button">
                    Все новости
                </a>
            </div>  
        
            <?php 
            wp_reset_postdata();       
        else : 
            // если новостей нет
        ?>
            <div class="no_news">
                <p>Пока нет новостей.</p>
            </div>  
        <?php endif; ?>  
    </div>
</section>

<!--почему мы? -->
<section class="plus_section">
    <div class="container">
        <h2 class="section_title">Почему выбирают нас?</h2>

        <div class="plus_list">  
            <div class="plus_item">
                <div class="plus_icon">⭐</div>
                <h3 class="plus_title">Опыт более 7 лет</h3>
                <p class="plus_text">Более 500 успешно проведенных мероприятий</p>
            </div>
            
            <div class="plus_item">
                <div class="plus_icon">👨‍🍳</div>
                <h3 class="plus_title">Профессиональные повара</h3>
                <p class="plus_text">Команда шеф-поваров с большим опытом</p>
            </div>
            
            <div class="plus_item">
                <div class="plus_icon">🚚</div>
                <h3 class="plus_title">Собственный транспорт</h3>
                <p class="plus_text">Доставка в любую точку Санкт-Петербурга и Ленинградской области</p>
            </div>
            
            <div class="plus_item">
                <div class="plus_icon">💯</div>
                <h3 class="plus_title">Гарантия качества</h3>
                <p class="plus_text">Используем только свежие и качественные продукты</p>
            </div>     
        </div>
    </div>
</section>

<!-- секция "связаться" -->
<section class="contact_section">
    <div class="container">
        <h2 class="contact_title">Готовы организовать незабываемое мероприятие?</h2>
        <p class="contact_text">Свяжитесь с нами для бесплатной консультации и расчета стоимости</p>
        <a href="<?php echo home_url('/contacts/'); ?>" class="welcome_button">Связаться с нами</a>
    </div>
</section>

<?php get_footer(); ?>