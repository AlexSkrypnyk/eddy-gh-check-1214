/**
 * @file
 * Tests for Eddy GH Check behaviors.
 */

describe('Drupal.behaviors.eddyGhCheck', () => {
  beforeEach(() => {
    global.Drupal = { behaviors: {} };

    // Re-execute the IIFE in an isolated module registry so each test
    // re-registers the behavior against the fresh global.Drupal.
    jest.isolateModules(() => {
      require('./eddy_gh_check.js');
    });
  });

  afterEach(() => {
    delete global.Drupal;
  });

  describe('formatLoadTime', () => {
    it('should format a date into a load time string', () => {
      const date = new Date('2025-01-15T10:30:00');
      const result = Drupal.behaviors.eddyGhCheck.formatLoadTime(date);
      expect(result).toMatch(/^Page loaded: /);
      expect(result).toContain('2025');
    });
  });

  describe('attach', () => {
    it('should set text content using formatLoadTime', () => {
      const mockDate = new Date('2025-06-15T12:00:00');
      jest.spyOn(global, 'Date').mockImplementation(() => mockDate);

      document.body.innerHTML = '<div data-eddy_gh_check-time></div>';
      Drupal.behaviors.eddyGhCheck.attach(document);

      const el = document.querySelector('[data-eddy_gh_check-time]');
      expect(el.classList.contains('eddy_gh_check-processed')).toBe(true);
      expect(el.textContent).toBe(
        Drupal.behaviors.eddyGhCheck.formatLoadTime(mockDate),
      );

      jest.restoreAllMocks();
    });

    it('should not re-process already processed elements', () => {
      document.body.innerHTML =
        '<div data-eddy_gh_check-time class="eddy_gh_check-processed">original</div>';
      Drupal.behaviors.eddyGhCheck.attach(document);

      const el = document.querySelector('[data-eddy_gh_check-time]');
      expect(el.textContent).toBe('original');
    });
  });
});
