// ------- fixed navbar -------
const header = document.querySelector('header');

function fixedNavbar() {
  header.classList.toggle('scrolled', window.pageYOffset > 0);
}

window.addEventListener('scroll', fixedNavbar);

// ------- navbar toggle -------
let menu = document.querySelector('#menu-btn');
let userBtn = document.querySelector('#user-btn');

if (menu) {
  menu.addEventListener('click', function() {
    let nav = document.querySelector('.navbar');
    nav.classList.toggle('active');
  });
}

if (userBtn) {
  userBtn.addEventListener('click', function() {
    let userBox = document.querySelector('.user-box');
    userBox.classList.toggle('active');
  });
}

// ------- home page slider -------
"use strict";
const leftArrow = document.querySelector('.left-arrow .bxs-left-arrow'),
      rightArrow = document.querySelector('.right-arrow .bxs-right-arrow'),
      slider = document.querySelector('.slider_wrapper');

// scroll to right
function scrollRight() {
  if (!slider) return;
  if (slider.scrollWidth === slider.scrollLeft + slider.clientWidth) {
    slider.scrollTo({
      left: 0,
      behavior: "smooth"
    });
  } else {
    slider.scrollBy({
      left: window.innerWidth,
      behavior: "smooth"
    });
  }
}

// scroll to left
function scrollLeft() {
  if (!slider) return;
  if (slider.scrollLeft === 0) {
    slider.scrollTo({
      left: slider.scrollWidth,
      behavior: "smooth"
    });
  } else {
    slider.scrollBy({
      left: -window.innerWidth,
      behavior: "smooth"
    });
  }
}

// auto-slide every 7 seconds
let timerId = setInterval(scrollRight, 7000);

function resetTimer() {
  clearInterval(timerId);
  timerId = setInterval(scrollRight, 7000);
}

// klik kiri / kanan
if (slider) {
  slider.addEventListener('click', function(ev) {
    if (ev.target === leftArrow) {
      scrollLeft();
      resetTimer();
    } else if (ev.target === rightArrow) {
      scrollRight();
      resetTimer();
    }
  });
}

if (rightArrow) rightArrow.addEventListener("click", () => { scrollRight(); resetTimer(); });
if (leftArrow) leftArrow.addEventListener("click", () => { scrollLeft(); resetTimer(); });
