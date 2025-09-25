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
  gsap.utils.toArray(".animation-text").forEach(elem => {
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
  gsap.utils.toArray(".animation-opacity").forEach(elem => {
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

