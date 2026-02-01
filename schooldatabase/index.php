<?php
require_once 'database/db_connect.php';
$conn = getDBConnection();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Онлайн школа English</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="logo">
                <i class="fas fa-sun fa-2x"></i>
                <h1>Онлайн школа English</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="#about">О нас</a></li>
                    <li><a href="#features">Программа</a></li>
                    <li><a href="#registration">Запись</a></li>
                    <li><a href="#contact">Контакты</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="about">
        <div class="container">
            <h2>Добро пожаловать!</h2>
            <p>Подготовка к ОГЭ и ЕГЭ! Индивидуальный подход, профессиональные педагоги и современные методики обучения.</p>
            <a href="#registration" class="btn">Записаться на пробный урок!</a>
        </div>
        <div>
            <img src="/images/eng.jpg" alt="">
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <h2 style="text-align: center; margin-bottom: 2rem;">Почему выбирают нас?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">👨‍🏫</div>
                    <h3>Опытные педагоги</h3>
                    <p>Высококвалифицированные преподаватели, сдавшие экзамены на 100 баллов</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">☕</div>
                    <h3>Комфорт вашего ребенка</h3>
                    <p>Уютная атмосфера, индивидуальный подход к каждому ребенку</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎨</div>
                    <h3>Интерактивные занятия</h3>
                    <p>Современенные методики обучения: просмотр фильмов на английском, настольные игры, рисование и все для развития письма, речи и аудирования </p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📝</div>
                    <h3>Стопроцентный результат</h3>
                    <p>Учителя проводят тесты стабильно раз в месяц, для отслеживания развития навыков или ошибок, которые следует отработать в будущем</p>
                </div>
            </div>
            <div>
                <img src="/images/engl.jpg" alt="">
            </div>
        </div>
    </section>

    <!-- Registration Form -->
    <section class="registration" id="registration">
        <div class="container">
            <h2 style="text-align: center; margin-bottom: 2rem;">Запись в школу</h2>
            
            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    Спасибо, что выбрали нас! Ваша заявка успешно отправлена. Мы свяжемся с вами в течение 24 часов.
                </div>
            <?php elseif(isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    Произошла ошибка при отправке формы. Пожалуйста, попробуйте еще раз.
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <form action="apply.php" method="POST">
                    <div class="form-group">
                        <label for="child_name"><i class="fas fa-child"></i> Имя ребенка *</label>
                        <input type="text" id="child_name" name="child_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="age"><i class="fas fa-birthday-cake"></i> Возраст ребенка *</label>
                        <select id="age" name="age" required>
                            <option value="">Выберите возраст</option>
                            <option value="2">7 лет</option>
                            <option value="3">10 лет</option>
                            <option value="4">12 лет</option>
                            <option value="5">15 лет</option>
                            <option value="6">17 лет</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="parent_name"><i class="fas fa-user"></i> Имя родителя *</label>
                        <input type="text" id="parent_name" name="parent_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone"><i class="fas fa-phone"></i> Телефон *</label>
                        <input type="tel" id="phone" name="phone" placeholder="+7 (XXX) XXX-XX-XX" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="email" name="email">
                    </div>
                    
                    <div class="form-group">
                        <label for="message"><i class="fas fa-comment"></i> Дополнительная информация</label>
                        <textarea id="message" name="message" rows="4" placeholder="Особенности ребенка, пожелания и т.д."></textarea>
                    </div>
                    
                    <button type="submit" class="btn" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Отправить заявку на обучение
                    </button>
                </form>
            </div>
        </div>
    </section>
<?php
session_start();
if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
    echo '<div class="alert alert-error">';
    echo '<ul>';
    foreach ($_SESSION['errors'] as $error) {
        echo '<li>' . htmlspecialchars($error) . '</li>';
    }
    echo '</ul>';
    echo '</div>';
    
    // Очищаем ошибки после показа
    unset($_SESSION['errors']);
}

// Восстанавливаем данные формы
if (isset($_SESSION['form_data'])) {
    foreach ($_SESSION['form_data'] as $key => $value) {
        echo "<script>document.getElementById('$key').value = '" . addslashes($value) . "';</script>";
    }
    unset($_SESSION['form_data']);
}
?>
    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <h3>Контакты</h3>
            <div class="contact-info">
                <div>
                    <i class="fas fa-map-marker-alt"></i>
                    <p>г. Москва, ул. английская, 123</p>
                </div>
                <div>
                    <i class="fas fa-phone"></i>
                    <p>+7 (495) 123-45-67</p>
                </div>
                <div>
                    <i class="fas fa-envelope"></i>
                    <p>info@english.ru</p>
                </div>
            </div>
            <p style="margin-top: 2rem;">© 2026 Онлайн школа English. Все права защищены.</p>
        </div>
    </footer>
</body>
</html>

<?php $conn->close(); ?>