document.addEventListener("DOMContentLoaded", function () {
  var yearElement = document.getElementById("year");
  if (yearElement) {
    yearElement.textContent = new Date().getFullYear();
  }

  initPasswordToggles();
  initSlider();
});

function initPasswordToggles() {
  var buttons = document.querySelectorAll(".toggle-password");
  Array.prototype.forEach.call(buttons, function (button) {
    button.addEventListener("click", function () {
      var input = document.getElementById(button.getAttribute("data-target"));
      if (!input) {
        return;
      }
      var isVisible = input.type === "text";
      input.type = isVisible ? "password" : "text";
      button.textContent = isVisible ? "Show" : "Hide";
    });
  });
}

function initSlider() {
  var slider = document.getElementById("slider");
  if (!slider) {
    return;
  }

  var track = slider.querySelector(".slider__track");
  var slides = slider.querySelectorAll(".slide");
  var dots = slider.querySelectorAll(".slider__dot");
  var prev = slider.querySelector(".slider__btn--prev");
  var next = slider.querySelector(".slider__btn--next");
  var count = slides.length;
  var index = 0;

  function show(i) {
    index = (i + count) % count; // loops around
    track.style.transform = "translateX(-" + index * 100 + "%)";
    for (var n = 0; n < count; n++) {
      if (n === index) {
        dots[n].setAttribute("aria-current", "true");
      } else {
        dots[n].removeAttribute("aria-current");
      }
      slides[n].inert = n !== index; // off-screen slides can't be tabbed to
    }
  }
}
