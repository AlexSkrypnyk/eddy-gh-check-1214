<?php

declare(strict_types=1);

namespace Drupal\Tests\eddy_gh_check\Unit;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\DataProvider;
use Drupal\Tests\UnitTestCase;
use Drupal\eddy_gh_check\EddyGhCheckService;

/**
 * Tests the EddyGhCheckService class.
 *
 * @group eddy_gh_check
 */
#[Group('eddy_gh_check')]
class EddyGhCheckServiceUnitTest extends UnitTestCase {

  /**
   * Tests the getText method of EddyGhCheckService.
   *
   * @covers \Drupal\eddy_gh_check\EddyGhCheckService::getText
   *
   * @dataProvider dataProviderGetText
   */
  #[DataProvider('dataProviderGetText')]
  public function testGetText(array $settings, string $expected): void {
    $service = new EddyGhCheckService($this->getConfigFactoryStub(['eddy_gh_check.settings' => $settings]));

    $this->assertSame($expected, $service->getText());
  }

  /**
   * Provides data for testing the getText method.
   */
  public static function dataProviderGetText(): array {
    return [
      [['text' => '<p>This is <strong>bold</strong> text.</p>'], 'This is bold text.'],
      [['text' => ''], ''],
      [[], ''],
    ];
  }

  /**
   * Tests the sanitize method of EddyGhCheckService.
   *
   * @covers \Drupal\eddy_gh_check\EddyGhCheckService::sanitize
   *
   * @dataProvider dataProviderSanitize
   */
  #[DataProvider('dataProviderSanitize')]
  public function testSanitize(string $input, string $expected): void {
    $this->assertEquals($expected, EddyGhCheckService::sanitize($input));
  }

  /**
   * Provides data for testing the sanitize method.
   */
  public static function dataProviderSanitize(): array {
    return [
      ['', ''],
      ['<p>This is <strong>bold</strong> text.</p>', 'This is bold text.'],
      ['<div><span>This is some <em>italic</em> text.</span></div>', 'This is some italic text.'],
      ['<script>alert("Hello!");</script>', 'alert("Hello!");'],
    ];
  }

}
