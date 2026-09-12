// /AULMS/js/aulms.js

document.addEventListener('DOMContentLoaded', function () {
  /* ----------------------------------------
   * 1) Highlight active nav link
   * -------------------------------------- */
  const currentPath = window.location.pathname.replace(/\/+$/, '');

  document.querySelectorAll('.navbar a.nav-link, .navbar a.btn').forEach(function (link) {
    const href = link.getAttribute('href');
    if (!href) return;

    // Ignore external links
    if (href.startsWith('http://') || href.startsWith('https://')) {
      return;
    }

    // Build absolute path from href
    const linkUrl = new URL(href, window.location.origin);
    const linkPath = linkUrl.pathname.replace(/\/+$/, '');

    if (linkPath === currentPath) {
      link.classList.add('active');
    }
  });

  /* ----------------------------------------
   * 2) Auto-dismiss alerts with data-auto-dismiss="true"
   * -------------------------------------- */
  document.querySelectorAll('.alert[data-auto-dismiss="true"]').forEach(function (alert) {
    setTimeout(function () {
      alert.classList.add('fade');
      // Remove after transition if using .fade.show
      setTimeout(function () {
        alert.remove();
      }, 500);
    }, 3000); // 3 seconds
  });

  // You can put other generic LMS behaviour here later.
});
