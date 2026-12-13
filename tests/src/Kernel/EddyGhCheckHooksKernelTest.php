<?php

declare(strict_types=1);

namespace Drupal\Tests\eddy_gh_check\Kernel;

use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\DataProvider;
use Drupal\KernelTests\KernelTestBase;

/**
 * Tests the hooks of the eddy_gh_check module.
 *
 * @group eddy_gh_check
 */
#[Group('eddy_gh_check')]
#[RunTestsInSeparateProcesses]
class EddyGhCheckHooksKernelTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['config', 'system', 'user'];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();

    // The user module deletes the data of every module that is uninstalled.
    $this->installSchema('user', ['users_data']);

    // The module installer runs hook_install(), which enabling the module
    // through $modules skips.
    $this->container->get('module_installer')->install(['eddy_gh_check']);
  }

  /**
   * Tests that installing the module saves its settings and its route.
   */
  public function testInstall(): void {
    $this->assertEquals('Default content to be displayed if JS is disabled.', $this->config('eddy_gh_check.settings')->get('text'));

    $route = $this->container->get('router.route_provider')->getRouteByName('eddy_gh_check.settings_form');
    $this->assertEquals('/admin/config/development/eddy_gh_check', $route->getPath());
  }

  /**
   * Tests that uninstalling the module removes its settings.
   */
  public function testUninstall(): void {
    $this->container->get('module_installer')->uninstall(['eddy_gh_check']);

    $this->assertTrue($this->config('eddy_gh_check.settings')->isNew());
  }

  /**
   * Tests that every page gets the global library.
   */
  public function testPageAttachments(): void {
    $attachments = [];

    eddy_gh_check_page_attachments($attachments);

    $this->assertEquals(['eddy_gh_check/global'], $attachments['#attached']['library']);
  }

  /**
   * Tests the elements that every page gets at its bottom.
   *
   * @dataProvider dataProviderPageBottom
   */
  #[DataProvider('dataProviderPageBottom')]
  public function testPageBottom(?string $text, ?string $expected_noscript): void {
    $config = $this->config('eddy_gh_check.settings');

    if ($text === NULL) {
      $config->clear('text')->save();
    }
    else {
      $config->set('text', $text)->save();
    }

    $page_bottom = [];

    eddy_gh_check_page_bottom($page_bottom);

    if ($expected_noscript === NULL) {
      $this->assertArrayNotHasKey('eddy_gh_check', $page_bottom);
    }
    else {
      $this->assertEquals(['#type' => 'html_tag', '#tag' => 'noscript', '#value' => $expected_noscript], $page_bottom['eddy_gh_check']);
    }

    $this->assertEquals(['#type' => 'html_tag', '#tag' => 'div', '#attributes' => ['data-eddy_gh_check-time' => TRUE]], $page_bottom['eddy_gh_check_time']);
  }

  /**
   * Provides data for testing the page bottom elements.
   */
  public static function dataProviderPageBottom(): array {
    return [
      ['<p>This is <strong>bold</strong> text.</p>', 'This is bold text.'],
      ['', NULL],
      [NULL, NULL],
    ];
  }

}
