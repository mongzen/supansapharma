/**
 * main.js — Supansapharma Theme
 * Minimal vanilla JS (no jQuery dependency)
 */

(function () {
  'use strict';

  // Mobile nav toggle (also wired in footer.php inline script as fallback)
  var toggleBtn  = document.querySelector('.navbar__toggle');
  var mobileMenu = document.getElementById('mobile-menu');

  if (toggleBtn && mobileMenu) {
    toggleBtn.addEventListener('click', function () {
      var isOpen = toggleBtn.getAttribute('aria-expanded') === 'true';
      toggleBtn.setAttribute('aria-expanded', String(!isOpen));
      mobileMenu.setAttribute('aria-hidden', String(isOpen));
      mobileMenu.hidden = isOpen;
    });
  }

  // Sticky navbar shadow on scroll
  var navbar = document.querySelector('.navbar');
  if (navbar) {
    window.addEventListener('scroll', function () {
      navbar.classList.toggle('navbar--scrolled', window.scrollY > 8);
    }, { passive: true });
  }

}());
