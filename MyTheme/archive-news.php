<?php
/**
 * Архив новостей
 * 
 * @package My Theme
 */

get_header(); ?>

<main class="site_content">
    <div class="container news_container">
        
        <!-- заголовок -->
        <header class="page_header">
            <h1 class="page_title">Новости</h1>  
        </header>

        <?php if (have_posts()) : ?>
            <div class="news_grid">
                <?php while (have_posts()) : the_post();    
                    // ACF дата
                    $event_date = get_field('news_date');  
                    // если ACF даты нет, используем дату публикации
                    $display_date = $event_date ? $event_date : get_the_date('d.m.Y');              
                ?>
                    
                    <article class="news_card">   
                        <!-- заголовок новости -->
                        <h3 class="news_title">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>
                        
                        <!-- изображение новости -->
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="news_image_container">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium'); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <!-- анонс новости -->
                        <div class="news_text">
                            <?php 
                            if (has_excerpt()) {
                                echo wp_trim_words(get_the_excerpt(), 20);
                            } else {
                                echo wp_trim_words(get_the_content(), 20);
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
            <!-- если новостей нет -->
            <div class="no-news">
                <p>Пока нет новостей.</p>
            </div>
        <?php endif; ?>     
    </div>
</main>

<?php get_footer(); ?>