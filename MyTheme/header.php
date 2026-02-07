<!DOCTYPE html>
<html <?php language_attributes(); ?>> 
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body>
    <header class="site_header">
        <!--верхняя панель-->
        <div class="top_bar">
            <div class="container">
                <div class="contact_info">
                    <a class="phone_email">+7 (999) 123-45-67</a>
                    <a class="phone_email">info@plate-date.ru</a>
                </div>
            </div>
        </div>

        <!--основная часть-->
        <div class="main_header">
            <div class="container">
                <div class="logo">
                    <a href="<?php echo home_url('/'); ?>" class="logo_link">
                        <h1>Plate & Date</h1>
                    </a>
                </div>

                <!--меню-->
                <nav class="main_navigation">
                    <ul class="nav_menu">
                        <li><a href="<?php echo home_url('/'); ?>">Главная</a></li>
                        <li><a href="<?php echo home_url('/services/'); ?>">Услуги</a></li>
                        <li><a href="<?php echo home_url('/news/'); ?>">Новости</a></li>
                        <li><a href="<?php echo home_url('/contacts/'); ?>">Контакты</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="site_content">