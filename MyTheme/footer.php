</main>
<footer class="site_footer">
    <div class="container">
        <!-- верхняя часть с контактами и меню -->
        <div class="footer_content">
            <!--контакты-->
            <div class="footer_contact">
                <h3>Plate & Date</h3>
                <p class="address">
                    Санкт-Петербург, ул. Рузовская, д. 4<br>
                </p>
                <p class="phone">
                    <strong>Телефон:</strong> 
                    <a>+7 (999) 123-45-67</a>
                </p>
                <p class="email">
                    <strong>Email:</strong> 
                    <a>info@plate-date.ru</a>
                </p>
            </div>

            <!--меню -->
            <div class="footer_menu">
                <h3>Меню</h3>
                <ul class="footer_nav">
                    <li><a href="<?php echo home_url('/'); ?>">Главная</a></li>
                    <li><a href="<?php echo home_url('/services/'); ?>">Услуги</a></li>
                    <li><a href="<?php echo home_url('/news/'); ?>">Новости</a></li>
                    <li><a href="<?php echo home_url('/contacts/'); ?>">Контакты</a></li>
                </ul>
            </div>
        </div>

        <!--нижняя часть с соцсетями и копирайтом -->
        <div class="footer_bottom">
            <div class="social_links">
                <a class="social_link">
                    <i class="fab fa-vk"></i>
                </a>
                <a class="social_link">
                    <i class="fab fa-instagram"></i>
                </a>
                <a class="social_link">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a class="social_link">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>

            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> Plate & Date. Все права защищены.</p>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>