<?php
/**
 * Страница контактов
 * 
 * @package My Theme
 */

get_header(); ?>

<main class="site_content">
    <div class="container contacts_page">
        
        <h1 class="page_title">Контакты</h1>
        <!-- контактная информция -->
        <section class="page_contact_info">
            <div class="contact_grid">
                <div class="contact_box">
                    <div class="contact_icon">🏢</div>
                    <h3 class="contact_label">Адрес</h3>
                    <p class="contact_text">Санкт-Петербург, ул. Рузовская, д. 4</p>
                </div>
                
                <div class="contact_box">
                    <div class="contact_icon">📞</div>
                    <h3 class="contact_label">Телефон</h3>
                    <p class="contact_text">
                        <a>+7 (999) 123-45-67</a>
                    </p>
                </div>
                
                <div class="contact_box">
                    <div class="contact_icon">✉️</div>
                    <h3 class="contact_label">Email</h3>
                    <p class="contact_text">
                        <a>info@plate-date.ru</a>
                    </p>
                </div>
                
                <div class="contact_box">
                    <div class="contact_icon">🕒</div>
                    <h3 class="contact_label">График работы</h3>
                    <p class="contact_text">
                        Пн-Пт: 9:00 - 20:00<br>
                        Сб-Вс: 10:00 - 18:00
                    </p>
                </div>
            </div>
        </section>
        
        <!-- карта -->
        <section class="contact_map">
            <h2 class="section_title">Мы на карте</h2>
            <!-- яндекс карта -->
            <div class="map_container ">
                <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3A6a428cbb746a25632d4520d844e55c5b056d21010122fe506c02e382b1123c41&amp;source=constructor"
                        width="100%" 
                        height="400" 
                        frameborder="0"
                        style="border-radius: 8px;">
                </iframe>
                
                <p class="map_address">
                    Санкт-Петербург, ул. Рузовская, д. 4
                </p>
            </div>
        </section>
        
        <!-- форма обратной связи -->
        <section class="contact_form_section">
            <h2 class="section_title">Обратная связь</h2>
            <p class="form_subtitle">Задайте вопрос или оставьте заявку</p>
            
            <form id="contact_form" class="contact_form" novalidate>
                <div class="form_field">
                    <label for="name">Имя *</label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           required
                           autocomplete="off"
                           placeholder="Ваше имя"
                           class="form_input">
                    <div class="field_error"></div>
                </div>
                
                <div class="form_field">
                    <label for="email">Email *</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required
                        autocomplete="off"
                        placeholder="example@mail.ru"
                        class="form_input"
                    >
                    <div class="field_error"></div>
                </div>
                
                <div class="form_field">
                    <label for="phone">Телефон *</label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        required
                        autocomplete="off"
                        placeholder="+7 (999) 123-45-67"
                        class="form_input"
                    >
                    <div class="field_error"></div>
                </div>
                
                <div class="form_field">
                    <label for="message">Сообщение *</label>
                    <textarea 
                        id="message" 
                        name="message" 
                        rows="4" 
                        required
                        autocomplete="off"
                        placeholder="Ваше сообщение..."
                        class="form_textarea">
                    </textarea>
                    <div class="field_error"></div>
                </div>
                
                <div class="form_actions">
                    <button type="submit" class="submit_btn">
                        Отправить сообщение
                    </button>
                    <p class="form_note">* — обязательные поля</p>
                </div>       
            </form>

            <!-- сообщение об успешной отправки формы -->
            <div id="form_success" class="success_message">
                <div class="success_icon">✓</div>
                <h3>Спасибо за ваше сообщение!</h3>
                <p>Мы получили вашу заявку и свяжемся с вами в ближайшее время.</p>
            </div>     
        </section>   
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contact_form');
    const successMsg = document.getElementById('form_success');
    
    // скрываем сообщение об успехе при загрузке
    successMsg.style.display = 'none';
    
    // валидация формы
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        let valid = true;
        
        //проверяем обязательные поля
        const requiredFields = form.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            const errorDiv = field.parentElement.querySelector('.field_error');
            
            if (!field.value.trim()) {
                errorDiv.textContent = 'Поле обязательно для заполнения';
                field.classList.add('error');
                valid = false;
            } else {
                errorDiv.textContent = '';
                field.classList.remove('error');
                
                //дополнительная валидация для email
                if (field.type === 'email' && field.value) {
                    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailPattern.test(field.value)) {
                        errorDiv.textContent = 'Введите корректный email';
                        field.classList.add('error');
                        valid = false;
                    }
                }
            }
        });
        
        //сообщение об успехе
        if (valid) {
            form.style.display = 'none';
            successMsg.style.display = 'block';
            
            //через 3 секунды возвращаем форму
            setTimeout(function() {
                form.reset();
                form.style.display = 'block';
                successMsg.style.display = 'none';
            }, 3000);
        }
    });
    
    //убираем ошибки при вводе
    const inputs = form.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            this.classList.remove('error');
            const errorDiv = this.parentElement.querySelector('.field_error');
            errorDiv.textContent = '';
        });
    });
});
</script>

<?php get_footer(); ?>