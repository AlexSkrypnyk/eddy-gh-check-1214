<?php

declare(strict_types=1);

namespace Drupal\Tests\eddy_gh_check\Kernel;

use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\Attributes\Group;
use Drupal\KernelTests\KernelTestBase;

/**
 * Tests the EddyGhCheckService class.
 *
 * @group eddy_gh_check
 */
#[Group('eddy_gh_check')]
#[RunTestsInSeparateProcesses]
class EddyGhCheckServiceKernelTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['eddy_gh_check'];

  /**
   * The EddyGhCheckService instance.
   *
   * @var \Drupal\eddy_gh_check\EddyGhCheckService
   */
  protected $eddyGhCheckService;

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();

    $this->installConfig(['eddy_gh_check']);

    $this->config('eddy_gh_check.settings')
      ->set('text', '<p>This is <strong>bold</strong> text.</p>')
      ->save();

    $this->eddyGhCheckService = $this->container->get('eddy_gh_check.service');
  }

  /**
   * Tests the getText method of EddyGhCheckService.
   */
  public function testGetText(): void {
    $text = $this->eddyGhCheckService->getText();

    // Assert that the text is sanitized and contains no HTML tags.
    $this->assertEquals('This is bold text.', $text);
  }

}
