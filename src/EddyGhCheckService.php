<?php

declare(strict_types=1);

namespace Drupal\eddy_gh_check;

use Drupal\Core\Config\ConfigFactoryInterface;

/**
 * Provides the sanitized text configured for the eddy_gh_check module.
 */
class EddyGhCheckService {

  /**
   * Constructs a new EddyGhCheckService instance.
   */
  public function __construct(
    /**
     * The config factory.
     */
    protected ConfigFactoryInterface $configFactory,
  ) {
  }

  /**
   * Returns the configured text with HTML tags stripped.
   *
   * @return string
   *   The 'text' value of 'eddy_gh_check.settings', sanitized, or an empty
   *   string when 'text' is not set.
   */
  public function getText(): string {
    $text = $this->configFactory->get('eddy_gh_check.settings')->get('text') ?? '';

    return static::sanitize($text);
  }

  /**
   * Sanitizes text.
   *
   * @param string $string
   *   The string to be cleaned.
   *
   * @return string
   *   The sanitized string.
   */
  public static function sanitize(string $string): string {
    return strip_tags($string);
  }

}
