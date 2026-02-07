<?php
/**
 * Шаблон карточки услуги
 *
 * @package PlateDate
 */

$price = isset($price) ? $price : get_field('service_price');
$price_display = $price ? $price : 'По запросу';
?>

<article class="service_card">
    <!-- картинка услуги -->
    <div class="service_image_cantainer">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('medium', array('class' => 'service_image')); ?>
        <?php else : ?>
            <div class="service_image_placeholder">
                🍽️
            </div>
        <?php endif; ?>
    </div>
    
    <div class="service_content">
        <!-- название  -->
        <h3 class="service_title">
            <a href="<?php the_permalink(); ?>"> 
                <?php the_title(); ?>
            </a>
        </h3>
        
        <!-- описание -->
        <div class="service_description">
            <?php echo wp_trim_words(get_the_excerpt(), 50); ?>
        </div>
        
        <!-- нижняя часть с ценой и кнопкой -->
        <div class="service_footer">
            <!-- цена -->
            <div class="service_price">
                <span class="price_text"><?php echo esc_html($price_display); ?></span>
                <?php if (strpos($price_display, 'руб') === false && strpos($price_display, '₽') === false) : ?>
                    <span class="ruble"> ₽</span>
                <?php endif; ?>
            </div>
            
            <!-- кнопка -->
            <a href="<?php the_permalink(); ?>" class="service_button">
                Подробнее
            </a>
        </div>
    </div>
</article>