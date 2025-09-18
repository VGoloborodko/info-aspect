document.addEventListener("DOMContentLoaded", function () {
  const sections = document.querySelectorAll(".section");
  const navDots = document.querySelectorAll(".nav-dot");
  const navLinks = document.querySelectorAll(".nav-link");
  const scrollButtons = document.querySelectorAll(".scroll-to-section");
  const header = document.querySelector(".header");

  activateSection("home");

  let lastScrollTop = 0;
  let isAnimating = false;

  // Для тач-свайпа
  let touchStartY = 0;
  let touchEndY = 0;
  const swipeThreshold = 50; // минимальное расстояние свайпа для срабатывания

  window.addEventListener("scroll", function () {
    if (isAnimating) return;

    const st = window.pageYOffset || document.documentElement.scrollTop;
    const direction = st > lastScrollTop ? "down" : "up";
    lastScrollTop = st <= 0 ? 0 : st;

    updateActiveSection();

    if (window.scrollY > 50) {
      header.classList.add("scrolled");
    } else {
      header.classList.remove("scrolled");
    }
  });

  navDots.forEach((dot) => {
    dot.addEventListener("click", function () {
      const sectionId = this.getAttribute("data-section");
      scrollToSection(sectionId);
    });
  });

  navLinks.forEach((link) => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      const sectionId = this.getAttribute("href").substring(1);
      scrollToSection(sectionId);
    });
  });

  scrollButtons.forEach((button) => {
    button.addEventListener("click", function (e) {
      e.preventDefault();
      const sectionId = this.getAttribute("href").substring(1);
      scrollToSection(sectionId);
    });
  });

  window.addEventListener("wheel", handleWheel, { passive: false });

  function handleWheel(e) {
    if (isAnimating) {
      e.preventDefault();
      return;
    }

    const delta = Math.sign(e.deltaY);

    if (delta > 0) {
      scrollToNextSection();
    } else if (delta < 0) {
      scrollToPrevSection();
    }

    e.preventDefault();
  }

  // Обработчики для свайпа на мобильных
  window.addEventListener("touchstart", function (e) {
    touchStartY = e.changedTouches[0].screenY;
  }, { passive: true });

  window.addEventListener("touchmove", function (e) {
    touchEndY = e.changedTouches[0].screenY;
  }, { passive: true });

  window.addEventListener("touchend", function (e) {
    if (isAnimating) return;

    const distance = touchStartY - touchEndY;

    if (Math.abs(distance) > swipeThreshold) {
      if (distance > 0) {
        // свайп вверх - листаем вниз
        scrollToNextSection();
      } else {
        // свайп вниз - листаем вверх
        scrollToPrevSection();
      }
    }
  }, { passive: false });

  function scrollToSection(sectionId) {
    if (isAnimating) return;

    isAnimating = true;
    const targetSection = document.getElementById(sectionId);
    if (!targetSection) return;

    sections.forEach((section) => {
      section.classList.remove("active");
    });

    targetSection.classList.add("active");

    window.scrollTo({
      top: targetSection.offsetTop,
      behavior: "smooth",
    });

    updateNavigation(sectionId);

    setTimeout(() => {
      isAnimating = false;
    }, 1000);
  }

  function activateSection(sectionId) {
    sections.forEach((section) => {
      section.classList.remove("active");
    });

    const activeSection = document.getElementById(sectionId);
    if (activeSection) {
      activeSection.classList.add("active");
      updateNavigation(sectionId);
    }
  }

  function updateNavigation(sectionId) {
    navDots.forEach((dot) => {
      if (dot.getAttribute("data-section") === sectionId) {
        dot.classList.add("active");
      } else {
        dot.classList.remove("active");
      }
    });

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
