<?php
/**
 * Детальная страница новости
 * 
 * @package My Theme
 */

get_header(); ?>

<main class="site_content">
    <div class="container news_single_container">
        
        <?php while (have_posts()) : the_post(); 
            // данные ACF
            $news_date = get_field('news_date');
            $news_text = get_field('news_text');
        ?>
        
        <article class="news_single">
        
            <h1 class="news-title"><?php the_title(); ?></h1>
            
            <!-- дата публикации из ACF -->
            <div class="news_date">
                <?php 
                if ($news_date) {
                    echo esc_html($news_date);
                } else {
                    echo get_the_date('d.m.Y');
                }
                ?>
            </div>
            
            <!-- основное изображение -->
            <?php if (has_post_thumbnail()) : ?>
                <div class="news_image_container">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>
            
            <!-- полный текст статьи -->
            <?php if ($news_text) : ?>
                <div class="news_content">
                    <?php echo apply_filters('the_content', $news_text); ?>
                </div>
            <?php endif; ?>
            
            <!-- кнопка "все новости" -->
            <div class="all_news_link">
                <a href="<?php echo home_url('/news/'); ?>">← Все новости</a>
            </div>     
        </article>  
        <?php endwhile; ?>
        
        <!-- блок "ппоследние новости" -->
        <section class="latest_news">
            <h2 class="section_title">Последние новости</h2>
            
            <?php
            // 3 последние новости кроме текущей
            $latest_args = array(
                'post_type'      => 'news', 
                'posts_per_page' => 3,
                'post__not_in'   => array(get_the_ID()),
                'orderby'        => 'meta_value', // сортировка по полю ACF
                'meta_key'       => 'news_date', // название ACF поля
                'order'          => 'DESC', // сначала новые
                'meta_type'      => 'DATE', // поле содержит дату
            );
            
            $latest_query = new WP_Query($latest_args);
            
            if ($latest_query->have_posts()) :
            ?>
                <div class="latest_news_grid">
                    <?php while ($latest_query->have_posts()) : $latest_query->the_post(); 
                        $latest_date = get_field('news_date');
                    ?>
                        
                        <div class="latest_card">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="latest_image_container">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('medium'); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <div class="latest_date">
                                <?php 
                                if ($latest_date) {
                                    echo esc_html($latest_date);
                                } else {
                                    echo get_the_date('d.m.Y');
                                }
                                ?>
                            </div>
                            
                            <h3 class="latest_title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            
                            <a href="<?php the_permalink(); ?>" class="latest_link">
                                Читать
                            </a>
                        </div>  
                    <?php endwhile; ?>
                </div>
                
                <div class="all_news_button">
                    <a href="<?php echo home_url('/news/'); ?>">Смотреть все новости</a>
                </div>   
            <?php 
                wp_reset_postdata();
            else :
            ?>
                <p class="no_news">Других новостей пока нет.</p>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php get_footer(); ?>