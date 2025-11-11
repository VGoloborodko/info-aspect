// document.addEventListener("DOMContentLoaded", function () {
//   const header = document.querySelector(".header");

//   window.addEventListener("scroll", function () {
//     if (window.scrollY > 50) {
//       header.classList.add("scrolled");
//     } else {
//       header.classList.remove("scrolled");
//     }
//   });
// });

window.addEventListener("load", () => {
  gsap.registerPlugin(ScrollTrigger);

  // Анимация появления снизу
  gsap.utils.toArray(".animation-text").forEach((elem) => {
    gsap.set(elem, { y: "150%" });
    gsap.to(elem, {
      y: 0,
      duration: 1,
      scrollTrigger: {
        trigger: elem,
        start: "top bottom",
        toggleActions: "play reverse play reverse", // Анимация туда-обратно
      },
    });
  });

  // Анимация появления из прозрачности
  gsap.utils.toArray(".animation-opacity").forEach((elem) => {
    gsap.set(elem, { opacity: 0 });
    gsap.to(elem, {
      opacity: 1,
      duration: 1,
      scrollTrigger: {
        trigger: elem,
        start: "top bottom",
        toggleActions: "play reverse play reverse",
      },
    });
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const btn = document.getElementById("scrollToTopBtn");

  // Показать кнопку при скролле вниз на 300px
  window.addEventListener("scroll", function () {
    if (window.scrollY > 300) {
      btn.style.display = "block";
    } else {
      btn.style.display = "none";
    }
  });

  btn.addEventListener("click", function () {
    window.scrollTo({ top: 0, behavior: "smooth" });
  });
});

const PROJECTS_BASE = 62;
const PROJECTS_START_DATE = new Date("2025-11-09");
const COFFEE_BASE = 1054;
const COFFEE_START_DATE = new Date("2025-11-09");

function getWeeksPassed(from) {
  const now = new Date();
  return Math.floor((now - from) / (1000 * 60 * 60 * 24 * 7));
}

function getDaysPassed(from) {
  const now = new Date();
  return Math.floor((now - from) / (1000 * 60 * 60 * 24));
}

// Функция плавной анимации чисел
function animateNumber(element, to, duration) {
  const start = 0;
  const startTime = performance.now();
  function animate(currentTime) {
    const elapsed = currentTime - startTime;
    const progress = Math.min(elapsed / duration, 1);
    const value = Math.floor(progress * (to - start) + start);
    element.textContent = value;
    if (progress < 1) {
      requestAnimationFrame(animate);
    } else {
      element.textContent = to;
    }
  }
  requestAnimationFrame(animate);
}

document.addEventListener("DOMContentLoaded", function () {
  const projects = PROJECTS_BASE + getWeeksPassed(PROJECTS_START_DATE);
  const coffee = COFFEE_BASE + getDaysPassed(COFFEE_START_DATE);

  document.getElementById("projects-count").textContent = 0;
  document.getElementById("coffee-count").textContent = 0;

  setTimeout(function () {
    animateNumber(document.getElementById("projects-count"), projects, 3000);
    animateNumber(document.getElementById("coffee-count"), coffee, 6000);
  }, 1000);
});
