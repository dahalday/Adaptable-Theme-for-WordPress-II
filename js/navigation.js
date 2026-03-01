/* CME Adaptable – Mobile Navigation
   Moodle-style left-side slide-in drawer on mobile.
   Desktop navigation is unaffected.
*/
(function () {
  'use strict';

  var toggle   = document.getElementById('nav-toggle');
  var drawer   = document.getElementById('mobile-drawer');
  var overlay  = document.getElementById('mobile-drawer-overlay');
  var closeBtn = document.getElementById('mobile-drawer-close');

  if (!toggle || !drawer) return;

  function openDrawer() {
    drawer.classList.add('open');
    drawer.setAttribute('aria-hidden', 'false');
    if (overlay) {
      overlay.classList.add('active');
      overlay.setAttribute('aria-hidden', 'false');
    }
    toggle.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
    var firstLink = drawer.querySelector('a, button');
    if (firstLink) firstLink.focus();
  }

  function closeDrawer() {
    drawer.classList.remove('open');
    drawer.setAttribute('aria-hidden', 'true');
    if (overlay) {
      overlay.classList.remove('active');
      overlay.setAttribute('aria-hidden', 'true');
    }
    toggle.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
    toggle.focus();
  }

  toggle.addEventListener('click', openDrawer);
  if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
  if (overlay)  overlay.addEventListener('click', closeDrawer);

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && drawer.classList.contains('open')) closeDrawer();
  });

  // Sub-menu toggle inside drawer
  var mobileNav = document.getElementById('mobile-nav');
  if (mobileNav) {
    var parents = mobileNav.querySelectorAll('.has-dropdown > a, .menu-item-has-children > a');
    parents.forEach(function (link) {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        var li = link.parentElement;
        var siblings = li.parentElement.querySelectorAll(':scope > li.open');
        siblings.forEach(function (sib) { if (sib !== li) sib.classList.remove('open'); });
        li.classList.toggle('open');
      });
    });
  }

  // Close drawer on leaf-link click (page navigation)
  if (drawer) {
    drawer.addEventListener('click', function (e) {
      var link = e.target.closest('a');
      if (link && !link.parentElement.classList.contains('has-dropdown') &&
                  !link.parentElement.classList.contains('menu-item-has-children')) {
        closeDrawer();
      }
    });
  }
})();

/* CME Adaptable – Header band search toggle */
(function () {
  'use strict';
  var searchToggle = document.getElementById('cme-search-toggle');
  var searchBox    = document.getElementById('cme-search-box');
  if (!searchToggle || !searchBox) return;
  searchToggle.addEventListener('click', function () {
    var hidden = searchBox.hasAttribute('hidden');
    if (hidden) {
      searchBox.removeAttribute('hidden');
      var input = searchBox.querySelector('input[type="search"]');
      if (input) input.focus();
    } else {
      searchBox.setAttribute('hidden', '');
    }
  });
  document.addEventListener('click', function (e) {
    if (!searchToggle.contains(e.target) && !searchBox.contains(e.target)) {
      searchBox.setAttribute('hidden', '');
    }
  });
})();
