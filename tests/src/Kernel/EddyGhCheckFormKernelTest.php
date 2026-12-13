<?php

declare(strict_types=1);

namespace Drupal\Tests\eddy_gh_check\Kernel;

use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\Attributes\Group;
use Drupal\Core\Form\FormState;
use Drupal\KernelTests\KernelTestBase;
use Drupal\eddy_gh_check\Form\EddyGhCheckForm;

/**
 * Tests the EddyGhCheckForm class.
 *
 * @group eddy_gh_check
 */
#[Group('eddy_gh_check')]
#[RunTestsInSeparateProcesses]
class EddyGhCheckFormKernelTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['eddy_gh_check'];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();

    $this->config('eddy_gh_check.settings')
      ->set('text', 'Saved text.')
      ->save();
  }

  /**
   * Tests that the form shows the saved text.
   */
  public function testBuildForm(): void {
    $form = $this->container->get('form_builder')->getForm(EddyGhCheckForm::class);

    $this->assertEquals('eddy_gh_check_settings_form', $form['#form_id']);
    $this->assertEquals('textarea', $form['text']['#type']);
    $this->assertEquals('Saved text.', $form['text']['#default_value']);
  }

  /**
   * Tests that submitting the form saves the text.
   */
  public function testSubmitForm(): void {
    $form_state = (new FormState())->setValues(['text' => 'Submitted text.']);

    $this->container->get('form_builder')->submitForm(EddyGhCheckForm::class, $form_state);

    $this->assertEquals([], $form_state->getErrors());
    $this->assertEquals('Submitted text.', $this->config('eddy_gh_check.settings')->get('text'));
  }

}
