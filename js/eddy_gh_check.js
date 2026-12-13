/**
 * @file
 * Eddy GH Check behaviors.
 */

/**
 * @param {Object} Drupal  The Drupal object.
 */
((Drupal) => {
  Drupal.behaviors.eddyGhCheck = {
    formatLoadTime(date) {
      return `Page loaded: ${date.toLocaleString()}`;
    },
    attach(context) {
      const elements = context.querySelectorAll(
        '[data-eddy_gh_check-time]:not(.eddy_gh_check-processed)',
      );

      elements.forEach((element) => {
        element.classList.add('eddy_gh_check-processed');
        element.textContent = this.formatLoadTime(new Date());
      });
    },
  };
})(Drupal);
