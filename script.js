document.addEventListener("DOMContentLoaded", function () {
  const sections = document.querySelectorAll(".section");
  const navDots = document.querySelectorAll(".nav-dot");
  const navLinks = document.querySelectorAll(".nav-link");
  const scrollButtons = document.querySelectorAll(".scroll-to-section"); // Добавлено для кнопок
  const header = document.querySelector(".header");
  // const footer = document.querySelector(".footer");

  // Активация секции при загрузке
  activateSection("home");

  // Наблюдатель за скроллом
  let lastScrollTop = 0;
  let isScrolling = false;
  let scrollTimeout;

  // Флаг для блокировки колесика во время анимации
  let isAnimating = false;

  // Оптимизация обработки скролла
  window.addEventListener("scroll", function () {
    if (isAnimating) return;

    const st = window.pageYOffset || document.documentElement.scrollTop;
    const direction = st > lastScrollTop ? "down" : "up";
    lastScrollTop = st <= 0 ? 0 : st;

    // Обновление активной секции при ручном скролле
    updateActiveSection();

    // Изменение шапки при скролле
    if (window.scrollY > 50) {
      header.classList.add("scrolled");
    } else {
      header.classList.remove("scrolled");
    }
  });

  // Навигация по точкам
  navDots.forEach((dot) => {
    dot.addEventListener("click", function () {
      const sectionId = this.getAttribute("data-section");
      scrollToSection(sectionId);
    });
  });

  // Навигация по ссылкам в шапке
  navLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      const sectionId = this.getAttribute("href").substring(1);
      scrollToSection(sectionId);
    });
  });

  // Навигация по кнопкам на главной - ДОБАВЛЕНО
  scrollButtons.forEach((button) => {
    button.addEventListener("click", function (e) {
      e.preventDefault();
      const sectionId = this.getAttribute("href").substring(1);
      scrollToSection(sectionId);
    });
  });

  // Обработчик колесика мыши
  window.addEventListener("wheel", handleWheel, { passive: false });

  // Функция обработки колесика мыши
  function handleWheel(e) {
    if (isAnimating) {
      e.preventDefault();
      return;
    }

    // Определение направления прокрутки
    const delta = Math.sign(e.deltaY);

    if (delta > 0) {
      // Прокрутка вниз
      scrollToNextSection();
    } else if (delta < 0) {
      // Прокрутка вверх
      scrollToPrevSection();
    }

    // Блокируем стандартное поведение скролла
    e.preventDefault();
  }

  // Функция перехода к секции
  function scrollToSection(sectionId) {
    if (isAnimating) return;

    isAnimating = true;
    const targetSection = document.getElementById(sectionId);
    if (!targetSection) return;

    // Деактивация всех секций
    sections.forEach((section) => {
      section.classList.remove("active");
    });

    // Активация нужной секции
    targetSection.classList.add("active");

    // Прокрутка к секции
    window.scrollTo({
      top: targetSection.offsetTop,
      behavior: "smooth",
    });

    // Обновление навигации
    updateNavigation(sectionId);

    // Управление видимостью футера
    // if (sectionId === "contact") {
    //   footer.classList.add("visible");
    // } else {
    //   footer.classList.remove("visible");
    // }

    // Сброс флага после анимации
    setTimeout(() => {
      isAnimating = false;
    }, 1000);
  }

  // Функции для работы с секциями
  function activateSection(sectionId) {
    // Деактивация всех секций
    sections.forEach((section) => {
      section.classList.remove("active");
    });

    // Активация нужной секции
    const activeSection = document.getElementById(sectionId);
    if (activeSection) {
      activeSection.classList.add("active");

      // Обновление навигации
      updateNavigation(sectionId);

      // Управление видимостью футера
      // if (sectionId === "contact") {
      //   footer.classList.add("visible");
      // } else {
      //   footer.classList.remove("visible");
      // }
    }
  }

  function updateNavigation(sectionId) {
    // Обновление точек
    navDots.forEach((dot) => {
      if (dot.getAttribute("data-section") === sectionId) {
        dot.classList.add("active");
      } else {
        dot.classList.remove("active");
      }
    });

    // Обновление ссылок
    navLinks.forEach((link) => {
      if (link.getAttribute("href") === `#${sectionId}`) {
        link.classList.add("active");
      } else {
        link.classList.remove("active");
      }
    });
  }

  function scrollToNextSection() {
    const currentSection = getCurrentSection();
    const nextSection = currentSection.nextElementSibling;

    if (nextSection && nextSection.classList.contains("section")) {
      scrollToSection(nextSection.id);
    }
  }

  function scrollToPrevSection() {
    const currentSection = getCurrentSection();
    const prevSection = currentSection.previousElementSibling;

    if (prevSection && prevSection.classList.contains("section")) {
      scrollToSection(prevSection.id);
    }
  }

  function getCurrentSection() {
    return document.querySelector(".section.active");
  }

  // Обновление активной секции при ручном скролле
  function updateActiveSection() {
    const scrollPosition = window.scrollY + window.innerHeight / 2;

    sections.forEach((section) => {
      const sectionTop = section.offsetTop;
      const sectionHeight = section.offsetHeight;

      if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
        activateSection(section.id);
      }
    });
  }
});
