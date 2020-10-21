<?php

namespace Drupal\atlas_licensing\Form;

use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\RemoveCommand;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\user\Entity\User;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Accept License Form Class.
 */
class AcceptLicenseForm extends FormBase {

  const PARENT_HTML_SELECTOR = '#block-licensemodalblock';

  /**
   * The current user.
   *
   * @var \Drupal\Core\Session\AccountInterface
   */
  protected $currentUser;

  /**
   * {@inheritDoc}
   */
  public function __construct(AccountInterface $account) {
    $this->currentUser = $account;
  }

  /**
   * {@inheritDoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('current_user')
    );
  }

  /**
   * {@inheritDoc}
   */
  public function getFormId() {
    return 'accept_license_form';
  }

  /**
   * {@inheritDoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['accepts_license'] = [
      '#type' => 'checkbox',
      '#required' => TRUE,
      '#title' => t('I agree to these terms & conditions.'),
    ];

    $form['acceps_license_button'] = [
      '#type' => 'submit',
      '#value' => t('Proceed'),
      '#ajax' => [
        'callback' => '::acceptLicenseCallback',
      ],
    ];
    return $form;
  }

  /**
   * {@inheritDoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    // TODO: Implement submitForm() method.
  }

  /**
   * Take action when the user interacts using AJAX.
   */
  public function acceptLicenseCallback(array $form, FormStateInterface $formState) {
    $this->updateUser();
    $response = new AjaxResponse();
    $response->addCommand(new RemoveCommand(self::PARENT_HTML_SELECTOR));
    return $response;
  }

  /**
   * Updates the Accepted License date field.
   */
  protected function updateUser() {
    $user = User::load($this->currentUser->id());
    $timestamp = \Drupal::time()->getRequestTime();
    $date = DrupalDateTime::createFromTimestamp($timestamp, 'UTC');
    $user->set('field_date_accepted_license', $date->format("Y-m-d\TH:i:s"));
    return $user->save();
  }

}
