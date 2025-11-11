<?php
$message = "";
$showForm = true;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = htmlspecialchars($_POST['name'] ?? '');
  $phone = htmlspecialchars($_POST['phone'] ?? '');
  $email = htmlspecialchars($_POST['email'] ?? '');
  $comment = htmlspecialchars($_POST['comment'] ?? '');
  $service = htmlspecialchars($_POST['service'] ?? '');
  $consent = isset($_POST['consent']);

  if (!$consent) {
    $message = "<p style='color: red;'>Вы должны согласиться с обработкой персональных данных</p>";
  } elseif (empty($service)) {
    $message = "<p style='color: red;'>Пожалуйста, выберите услугу</p>";
  } else {
    $to = "info@inasp.ru";
    $subject = "Заявка с сайта";
    $mail_message = "Имя: $name\nТелефон: $phone\nEmail: $email\n\nКомментарий:\n$comment\n\nУслуга: $service";

    $headers = "From: info@inasp.ru\r\nContent-Type: text/plain; charset=UTF-8\r\n";

    if (mail($to, $subject, $mail_message, $headers, "-finfo@inasp.ru")) {
      header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
      exit;
    } else {
      $message = "<p style='color: red;'>Ошибка при отправке.</p>";
    }
  }
} elseif (isset($_GET['success']) && $_GET['success'] == 1) {
  $message = "<p style='color: green;'>Сообщение успешно отправлено!</p>";
  $showForm = false;
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="format-detection" content="telephone=no">
  <title>Юридические услуги Рязань — Мы решим вашу проблему</title>
  <meta name="description" content="Банкротство физлиц, банкротство через МФЦ, ЗоЗПП, трудовые споры, алименты под ключ. Опыт более 10 лет, 98% выигранных дел. Консультация бесплатно. Рассрочка от 6000₽/мес. Результат гарантирован!" />
  <link rel="stylesheet" href="/style.css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.9.0/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.9.0/ScrollTrigger.min.js"></script>
</head>

<body>
  <!-- Фиксированный фон -->
  <div class="background"></div>

  <!-- Шапка -->
  <div class="hearer-fixed">
    <header class="header">
      <a href="#" class="logo">
        <img src="/img/logo.png" alt="" />
      </a>

      <nav class="nav-links">
        <a href="#home" class="nav-link active">Главная</a>
        <a href="#about" class="nav-link">О компании</a>
        <a href="#services-ur" class="nav-link">Юридические услуги</a>
        <a href="#services-in" class="nav-link">Инжиниринговые услуги</a>
        <a href="#contact" class="nav-link">Контакты</a>
      </nav>
      <div class="burger">☰</div>

      <div class="header-contact">
        <a href="tel:+74912990013" class="nav-link">+7 (491) 299-00-13</a>
        <a id="#" class="contact-btn openFormButton" style="cursor: pointer;">Написать нам</a>
      </div>
    </header>
  </div>

  <div class="sp-t-orange"></div>

  <!-- Навигационные точки - ИСПРАВЛЕНЫ ID -->
  <div class="nav-container">
    <div class="nav-dots">
      <div class="nav-dot active" data-title="Главная" data-section="home"></div>
      <div class="nav-dot" data-title="О компании" data-section="about"></div>
      <div class="nav-dot" data-title="О компании Принципы" data-section="about1"></div>
      <div class="nav-dot" data-title="Юридические услуги" data-section="services-ur"></div>
      <!-- Исправлено -->
      <div class="nav-dot" data-title="Инжиниринговые услуги" data-section="services-in"></div>
      <!-- Исправлено -->
      <div class="nav-dot" data-title="Контакты" data-section="contact"></div>

      <div class="nav-dot" data-title="Футер" data-section="footer"></div>
    </div>
  </div>

  <!-- Контейнер для секций -->
  <div class="sections-container">
    <!-- Секция 1: Главная -->
    <section id="home" class="section sp-t-pink active">
      <div class="home-content">
        <div style="overflow: hidden;">
          <h1 class="section-title animation-text">МНОГОПРОФИЛЬНАЯ КОНСАЛТИНГОВАЯ&nbsp;КОМПАНИЯ</h1>
        </div>
        <div style="overflow: hidden;">
          <h2 class="section-subtitle animation-text">ПРЕВРАЩАЕМ ПРОБЛЕМЫ В&nbsp;РЕШЕНИЯ</h2>
        </div>
        <div class="section-buttons animation-opacity">
          <!-- Добавлены обработчики для кнопок -->
          <a href="#services-ur" class="btn btn-outline scroll-to-section">Юридические<br /> услуги</a>
          <a href="#services-in" class="btn btn-outline scroll-to-section">Инжиниринговые<br /> услуги</a>
          <a href="#" class="btn btn-primary scroll-to-section openFormButton">Получить консультацию</a>
        </div>
      </div>

      <div class="home-sidebar animation-opacity">
        <h3 class="home-sidebar-title">Команда сертифицированных инженеров и&nbsp;юристов</h3>
        <p class="home-sidebar-text"><span class="home-highlight">10 + лет</span> опыта успешной работы</p>
      </div>
    </section>

    <!-- Секция 2: О компании -->
    <section id="about" class="section sp-t-wine">
      <div style="overflow: hidden;">
        <h2 class="section-title animation-text sp-b-yellow">О&nbsp;компании</h2>
      </div>
      <div style="overflow: hidden;">
        <p class="section-content animation-text sp-b-purple">НКО &laquo;Инфо-Аспект&raquo;&nbsp;&mdash; это консалтинговая компания специализирующаяся на&nbsp;защите прав граждан, решении правовых вопросов любой сложности, а&nbsp;также на&nbsp;решении вопросов промышленного инжиниринга. Мы&nbsp;имеем многопрофильную структуру, поэтому к&nbsp;решению вопросов привлекается множество специалистов различного профиля:</p>
      </div>
      <div class="project-grid-single">
        <div class="project-card animation-opacity">
          <h3>Юристы</h3>
        </div>
        <div class="project-card animation-opacity">
          <h3>Инженеры</h3>
        </div>
        <div class="project-card animation-opacity">
          <h3>Технологи</h3>
        </div>
        <div class="project-card animation-opacity">
          <h3>Конструкторы</h3>
        </div>
        <div class="project-card animation-opacity">
          <h3>Экономисты</h3>
        </div>
        <div class="project-card animation-opacity">
          <h3>Бухгалтеры</h3>
        </div>
        <div class="project-card animation-opacity">
          <h3>Научные сотрудники</h3>
        </div>
      </div>
    </section>

    <!-- Секция 2.1: О компании Принципы -->
    <section id="about1" class="section sp-t-wine">
      <div style="overflow: hidden;">
        <h2 class="section-title animation-text sp-b-purple">Наши принципы</h2>
      </div>
      <div class="project-grid-single">
        <div class="project-card animation-opacity">
          <h3 class="project-title">Индивидуальный подход:</h3>
          <p>Каждое дело уникально, поэтому мы&nbsp;разрабатываем персональную стратегию защиты ваших интересов.</p>
        </div>
        <div class="project-card animation-opacity">
          <h3 class="project-title">Результативность:</h3>
          <p>Нацелены не&nbsp;на&nbsp;процесс, а&nbsp;на&nbsp;достижение конкретного результата для клиента.</p>
        </div>
        <div class="project-card animation-opacity">
          <h3 class="project-title">Прозрачность:</h3>
          <p>Честно оцениваем перспективы дела и&nbsp;информируем о&nbsp;всех этапах работы.</p>
        </div>
        <div class="project-card animation-opacity">
          <h3 class="project-title">Доступность:</h3>
          <p>Предлагаем качественные юридические услуги по&nbsp;справедливым ценам.</p>
        </div>
      </div>
    </section>

    <!-- Секция 3: Услуги-юр -->
    <section id="services-ur" class="section sp-t-wine">
      <div style="overflow: hidden;">
        <h2 class="section-title animation-text sp-b-yellow">Юридические услуги</h2>
      </div>
      <div style="overflow: hidden;">
        <p class="section-content animation-text sp-b-purple">Мы&nbsp;специализируемся на&nbsp;защите прав граждан и&nbsp;решении правовых вопросов любой сложности. Мы&nbsp;работаем больше 10&nbsp;лет, сосредоточив свою экспертизу на&nbsp;наиболее востребованных областях права.</p>
      </div>

      <div class="project-grid">
        <div class="project-card animation-opacity">
          <h3 class="project-title">Банкротство физических лиц</h3>
          <p>«под ключ»</p>
        </div>
        <div class="project-card animation-opacity">
          <h3 class="project-title">Закон о Защите Прав Потребителей</h3>
          <p>Маркетплейсы; Бытовой подряд (услуги); Розничная купля-продажа;</p>
        </div>
        <div class="project-card animation-opacity">
          <h3 class="project-title">Семейные споры</h3>
          <p>Расторжение брака; Алименты; Отцовство; Лишение родительских прав;</p>
        </div>
        <div class="project-card animation-opacity">
          <h3 class="project-title">Трудовые споры</h3>
          <p>Взыскание з/п; Восстановление на работе; Признание отношений трудовыми;</p>
        </div>
        <div class="project-card animation-opacity">
          <h3 class="project-title">Договорная работа</h3>
          <p>Дарение; ДКП автомобиля/недвижимости; Договоры ГПХ; Анализ договоров;</p>
        </div>
        <div class="project-card animation-opacity">
          <h3 class="project-title">Сопровождение бизнеса</h3>
          <p>Регистрация СЗ, ИП, ООО; Регистрация товарного знака; Договоры с сотрудниками, контрагентами;</p>
        </div>
      </div>
    </section>

    <!-- Секция 3: Услуги-инж -->
    <section id="services-in" class="section sp-t-wine">
      <div style="overflow: hidden;">
        <h2 class="section-title animation-text sp-b-yellow">Инжиниринговые услуги</h2>
      </div>
      <div style="overflow: hidden;">
        <p class="section-content animation-text sp-b-purple">Мы&nbsp;подходим к&nbsp;каждому проекту индивидуально, учитывая пожелания клиента, особенности его бизнеса и&nbsp;другие важные аспекты. Наш успех строится на&nbsp;создании сильной команды из&nbsp;лучших специалистов, которые вместе решают самые сложные задачи в&nbsp;нашей отрасли для наших заказчиков. Мы&nbsp;помогаем клиентам двигаться вперед в&nbsp;самых разных сферах: от&nbsp;автомобильной техники до&nbsp;средств пожаротушения, от&nbsp;теплообменных агрегатов до&nbsp;оптического стекла, от&nbsp;благоустройства школьных дворов до&nbsp;решений в&nbsp;области безопасности.</p>
      </div>

      <div class="project-grid">
        <div class="project-card animation-opacity">
          <h3 class="project-title">Разработка документации</h3>
          <p>Создание и&nbsp;оформление технической и&nbsp;плановой документации в&nbsp;соответствии с&nbsp;требованиями</p>
        </div>
        <div class="project-card animation-opacity">
          <h3 class="project-title">Экономический анализ</h3>
          <p>Исследование рынка и&nbsp;экономическое обоснование производства для вашего бизнеса</p>
        </div>
        <div class="project-card animation-opacity">
          <h3 class="project-title">Технологический аудит</h3>
          <p>Комплексная оценка производственных процессов и&nbsp;выявление точек роста</p>
        </div>
        <div class="project-card animation-opacity">
          <h3 class="project-title">Консультации</h3>
          <p>Профессиональные консультации по&nbsp;всем вопросам производства и&nbsp;реализации</p>
        </div>
      </div>
    </section>

    <!-- Секция 5: Контакты -->
    <section id="contact" class="section sp-t-wine">
      <div style="overflow: hidden;">
        <h2 class="section-title animation-text sp-b-yellow">Контакты</h2>
      </div>
      <p class="section-content animation-opacity sp-b-blue">Общество с&nbsp;ограниченной ответственностью <br />&laquo;Научно-консультационное объединение &laquo;ИНФО-АСПЕКТ&raquo;</p>
      <p class="section-content animation-opacity sp-b-blue">Юридический (почтовый) адрес: 39 0000, г. Рязань, ул. Семинарская, д.&nbsp;53, офис 1/1</p>
      <p class="section-content animation-opacity sp-b-blue">Электронная почта: info@inasp.ru</p>
      <p class="section-content animation-opacity sp-b-blue" style="color: white;">Телефон: +7 (491) 299-00-13</p>
      <p class="section-content animation-opacity sp-b-blue">Мы&nbsp;в&nbsp;соцсетях:</p>

      <div class="social-links animation-opacity">
        <a target="_blank" href="https://vk.com/infoasp">
          <img class="logo_social" src="/img/vk.png" alt="">
        </a>
        <a target="_blank" href="https://t.me/tyt_lawyer">
          <img class="logo_social" src="/img/tg.png" alt="">
        </a>
        <!-- <a href="#"><i class="fab fa-dzen"></i></a> -->
      </div>
      <!-- </p> -->
    </section>

  </div>

  <!-- Футер -->
  <div class="sp-t-orange"></div>
  <section id="footer" class="footer">
    <div class="footer-grid">
      <div class="footer-column">
        <a href="#" class="logo">
          <img src="/img/logo.png" alt="" />
        </a>
        <ul class="footer-links">
          <li>г. Рязань, ул. Семинарская, д.&nbsp;53, офис 1/1</li>
          <li>+7 (491) 299-00-13</li>
          <li>info@inasp.ru</li>
        </ul>
      </div>
      <div class="footer-column">
        <br /><a target="_blank" href="/doc/politika_v_oblasti_kachestva.pdf" class="nav-link">Политика в&nbsp;области качества</a> <br />
        <br /><a target="_blank" href="/doc/korporativnaya_politika.pdf" class="nav-link">Корпоративная политика</a> <br />
        <br /><a target="_blank" href="/doc/politika_konfidentsialnosti.pdf" class="nav-link">Политика конфиденциальности</a> <br />
        <br /><a target="_blank" href="/doc/soglasiye_na_obrabotku.pdf" class="nav-link">Согласие на&nbsp;обработку персональных данных</a> <br />
      </div>
      <div class="footer-column">
        <div class="social-links">
          <a target="_blank" href="https://vk.com/infoasp">
            <img class="logo_social" src="/img/vk.png" alt="">
          </a>
          <a target="_blank" href="https://t.me/tyt_lawyer">
            <img class="logo_social" src="/img/tg.png" alt="">
          </a>
          <!-- <a target="_blank" href="#"><i class="fab fa-dzen"></i></a> -->
        </div>
      </div>
    </div>
  </section>

  <!-- Form popup -->
  <div id="popupForm">
    <div id="popupContent">
      <div id="closePopup">&times;</div>

      <div class="message"><?= $message ?></div>

      <form action="" method="POST" <?= $showForm ? "" : "style='display:none;'" ?>>
        <label>
          Имя:
          <input type="text" name="name" required>
        </label>
        <label>
          Телефон:
          <input type="tel" name="phone" required>
        </label>
        <label>
          Email:
          <input type="email" name="email" required>
        </label>
        <label>
          Комментарий:
          <textarea name="comment"></textarea>
        </label>

        <div class="checkbox-group">
          <label class="label-flex"><input type="radio" name="service" value="Юридические услуги" />Юридические услуги</label>
          <label class="label-flex"><input type="radio" name="service" value="Инжиниринг" />Инжиниринг</label>
        </div>

        <label class="label-flex">Я согласен с обработкой персональных данных<input type="checkbox" name="consent" required checked /></label>

        <button type="submit">Отправить</button>
      </form>

    </div>
  </div>

  <!-- Кнопка "Наверх" -->
  <button id="scrollToTopBtn" class="scroll-to-top" style="display:none;">↑</button>

  <!-- Блоки с проектоами и кофе -->
  <div id="corner-counters">
    <div class="corner-counter">
      Успешно <br/>реализованных <br/>проектов&nbsp;<span id="projects-count">62</span>
    </div>
    <div class="corner-counter">
      Выпито чашек <br/>кофе&nbsp;<span id="coffee-count">1054</span>
    </div>
  </div>



  <!-- Form popup -->
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const popup = document.getElementById("popupForm");
      const openBtns = document.querySelectorAll(".openFormButton");
      const closeBtn = document.getElementById("closePopup");
      const messageDiv = document.querySelector(".message");
      const form = document.querySelector("form");

      openBtns.forEach(function(openBtn) {
        openBtn.addEventListener("click", function() {
          popup.style.display = "flex";
          form.style.display = "block";
          messageDiv.innerHTML = "";
          form.reset();
          const consentCheckbox = form.querySelector('input[name="consent"]');
          if (consentCheckbox) consentCheckbox.checked = true;
        });
      });

      closeBtn.addEventListener("click", function() {
        popup.style.display = "none";
      });

      window.addEventListener("click", function(event) {
        if (event.target === popup) {
          popup.style.display = "none";
        }
      });

      form.addEventListener("submit", function(e) {
        const email = form.email.value;
        const phone = form.phone.value;
        const consent = form.consent.checked;
        const serviceSelected = Array.from(document.getElementsByName('service')).some(r => r.checked);

        if (!email.includes("@")) {
          alert("Введите корректный email");
          e.preventDefault();
        }
        if (phone.length < 5) {
          alert("Введите корректный телефон");
          e.preventDefault();
        }
        if (!consent) {
          alert("Вы должны согласиться с обработкой персональных данных");
          e.preventDefault();
        }
        if (!serviceSelected) {
          alert("Пожалуйста, выберите услугу");
          e.preventDefault();
        }
      });

      if (window.history.replaceState) {
        const url = new URL(window.location);
        if (url.searchParams.has('success')) {
          url.searchParams.delete('success');
          window.history.replaceState({}, document.title, url.pathname);
        }
      }

      <?php if (!$showForm): ?>
        popup.style.display = "flex";
        form.style.display = "none";
      <?php endif; ?>
    });
  </script>

  <script src="/script.js"></script>


  <!-- Yandex.Metrika counter -->
  <script type="text/javascript">
    (function(m, e, t, r, i, k, a) {
      m[i] = m[i] || function() {
        (m[i].a = m[i].a || []).push(arguments)
      };
      m[i].l = 1 * new Date();
      for (var j = 0; j < document.scripts.length; j++) {
        if (document.scripts[j].src === r) {
          return;
        }
      }
      k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(k, a)
    })(window, document, 'script', 'https://mc.yandex.ru/metrika/tag.js?id=105200418', 'ym');

    ym(105200418, 'init', {
      ssr: true,
      webvisor: true,
      clickmap: true,
      ecommerce: "dataLayer",
      accurateTrackBounce: true,
      trackLinks: true
    });
  </script>
  <noscript>
    <div><img src="https://mc.yandex.ru/watch/105200418" style="position:absolute; left:-9999px;" alt="" /></div>
  </noscript>
  <!-- /Yandex.Metrika counter -->

</body>

</html>