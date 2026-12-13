<?php

declare(strict_types=1);

namespace Drupal\Tests\eddy_gh_check\Functional;

use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\Attributes\Group;
use Drupal\Tests\BrowserTestBase;

/**
 * Tests the functionality of EddyGhCheckForm.
 *
 * @coversDefaultClass \Drupal\eddy_gh_check\Form\EddyGhCheckForm
 *
 * @group eddy_gh_check
 */
#[Group('eddy_gh_check')]
#[RunTestsInSeparateProcesses]
class EddyGhCheckFunctionalTest extends BrowserTestBase {

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['eddy_gh_check'];

  /**
   * Tests that text saved through the settings form renders in <noscript>.
   */
  public function testGetText(): void {
    $account = $this->drupalCreateUser(['administer site configuration']);
    $this->assertNotEmpty($account);
    $this->drupalLogin($account);

    $this->drupalGet('admin/config/development/eddy_gh_check');

    $edit = [
      'text' => '<p>This is test content.</p>',
    ];
    $this->submitForm($edit, 'Save configuration');
    $this->assertSession()->statusMessageContains('The configuration options have been saved.');

    $this->drupalGet('<front>');
    $this->assertSession()->responseContains('<noscript>This is test content.</noscript>');
  }

}
