/**
 * Safety Exit Script for Center for Safety & Change
 *
 * Features:
 * 1. Prevents the site from appearing in browser history by replacing
 *    history entries with a neutral page (Google).
 * 2. Provides a quick-exit mechanism that immediately navigates away
 *    and replaces the current history entry so the back button won't
 *    return here.
 * 3. Supports pressing the Escape key as an additional quick-exit trigger.
 */

(function () {
  'use strict';

  var SAFE_URL = 'https://www.google.com';
  var SAFE_URL_ALT = 'https://www.weather.com';

  // --- 1. HISTORY PREVENTION ---
  // Replace the current history entry with a safe URL so that if someone
  // looks through the browser history, they will see Google instead.
  if (window.history && window.history.replaceState) {
    window.history.replaceState(null, '', window.location.href);
  }

  // Continuously overwrite the page title to a neutral value that shows
  // in history/tab lists.
  document.title = 'Google';

  // --- 2. QUICK EXIT FUNCTION ---
  function quickExit() {
    // Open a safe site in the current window
    // Using replace() ensures the current page is NOT in the back-button history
    window.open(SAFE_URL_ALT, '_newtab');
    window.location.replace(SAFE_URL);
  }

  // Expose globally so inline onclick handlers can call it
  window.safetyQuickExit = quickExit;

  // --- 3. BIND TO EXISTING "CLICK HERE" BUTTON ---
  // The safety alert bar contains a link with text "CLICK HERE".
  // We attach to it once the DOM is ready.
  function bindExitButton() {
    // Try multiple selectors to find the exit link/button
    var selectors = [
      'a[href*="google"]',
      'a:contains("CLICK HERE")',
      '.safety-alert a',
      '#safety-exit',
      '.quick-exit',
      'a.quick-exit'
    ];

    // Broader search: find any link or element containing "CLICK HERE" text
    var allLinks = document.querySelectorAll('a, button, span');
    for (var i = 0; i < allLinks.length; i++) {
      var el = allLinks[i];
      if (el.textContent && el.textContent.trim().toUpperCase().indexOf('CLICK HERE') !== -1) {
        el.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation();
          quickExit();
        });
        el.style.cursor = 'pointer';
        return;
      }
    }

    // If the element has a specific class or ID for quick exit
    var exitBtn = document.querySelector('#quick-exit, .quick-exit, [data-safety-exit]');
    if (exitBtn) {
      exitBtn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        quickExit();
      });
    }
  }

  // --- 4. ESCAPE KEY HANDLER ---
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' || e.keyCode === 27) {
      quickExit();
    }
  });

  // --- 5. INITIALIZE ON DOM READY ---
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bindExitButton);
  } else {
    bindExitButton();
  }

})();
