<?php

namespace Drupal\umm\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\user\Entity\User;

/**
 * Implements the RemoveForm form controller.
 *
 * This example demonstrates a simple form with a single text input element. We
 * extend FormBase which is the simplest form base class used in Drupal.
 *
 * @see \Drupal\Core\Form\FormBase
 */
class RemoveForm extends FormBase {

  /**
   * Build the simple form.
   *
   * A build form method constructs an array that defines how markup and
   * other form elements are included in an HTML form.
   *
   * @param array $form
   *   Default form array structure.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   Object containing current form state.
   *
   * @return array
   *   The render array defining the elements of the form.
   */
  public function buildForm(array $form, FormStateInterface $form_state, $eid = '', $type = '', $oname = '') {

    $user_storage = \Drupal::entityTypeManager()->getStorage('user');

    if ($type == 'facility') {
      $users = $user_storage->getQuery()
        ->condition('status', 1)
        ->condition('roles', 'facility_designee')
        ->condition('field_facility_designee.target_id', $eid)
        ->execute();
      $matchingUsers = User::loadMultiple($users);
    }
    elseif ($type == 'payer') {
      $users = $user_storage->getQuery()
        ->condition('status', 1)
        ->condition('roles', 'payer_designee')
        ->condition('field_payer_designee.target_id', $eid)
        ->execute();
      $matchingUsers = User::loadMultiple($users);
    }
    elseif ($type == 'partner') {
      $users = $user_storage->getQuery()
        ->condition('status', 1)
        ->condition('roles', 'partner_designee')
        ->condition('field_partner_designee.target_id', $eid)
        ->execute();
      $matchingUsers = User::loadMultiple($users);
    }

    $designees = [];
    foreach ($matchingUsers as $userMatch) {
      $designees[$userMatch->id()] = [
        'fName' => $userMatch->get('field_first_name')->value,
        'lName' => $userMatch->get('field_last_name')->value,
        'email' => $userMatch->get('mail')->value,
      ];
    }

    $header = [
      'fName' => t('First Name'),
      'lName' => t('Last Name'),
      'email' => t('Email'),
    ];

    $form['table'] = [
      '#type' => 'tableselect',
      '#title' => $this->t('Designees'),
      '#header' => $header,
      '#options' => $designees,
      '#empty' => t('No designees found'),
      '#attributes' => ['class' => ['table table-striped']],
    ];

    $form_state->set('eid', $eid);
    $form_state->set('type', $type);
    $form_state->set('oname', $oname);

    $form['actions'] = [
      '#type' => 'actions',
    ];

    if (!empty($designees)) {
      $form['actions']['submit'] = [
        '#type' => 'submit',
        '#value' => $this->t('Remove Designee(s)'),
        '#prefix' => '<div class="col-6 col-md-3 px-0">',
        '#suffix' => '</div>',
      ];
    }

    return $form;
  }

  /**
   * Keep track of how many times the form is placed on the page.
   *
   * @var int
   */
  protected static $instanceId;

  /**
   * Getter method for Form ID.
   *
   * @return string
   *   The unique ID of the form defined by this class.
   */
  public function getFormId() {
    if (empty(self::$instanceId)) {
      self::$instanceId = 1;
    }
    else {
      self::$instanceId++;
    }
    return 'umm_remove_form_' . self::$instanceId;
  }

  /**
   * Implements form validation.
   *
   * @param array $form
   *   The render array of the currently built form.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   Object describing the current state of the form.
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
  }

  /**
   * Implements a form submit handler.
   *
   * @param array $form
   *   The render array of the currently built form.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   Object describing the current state of the form.
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {

    $uids = $form_state->getValue('table');
    $eid = $form_state->get('eid');
    $type = $form_state->get('type');
    $oname = $form_state->get('oname');
    $lang = \Drupal::languageManager()->getCurrentLanguage()->getId();
    if (is_array($uids)) {
      $uids = array_filter($uids);
    }
    foreach ($uids as $key => $val) {
      $user = User::load($val);
      // Remove their association.
      if ($user->hasField('field_' . $type . '_designee')) {
        $items = $user->get('field_' . $type . '_designee');
        for ($i = 0; $i < $items->count(); $i++) {
          if ($items->get($i)->target_id == $eid) {
            $items->removeItem($i);
            // Decrement the counter as removeItem() also does a rekey()
            $i--;
          }
        }
      }
      // Do they need the role anymore?
      if ($user->get('field_' . $type . '_designee')->isEmpty()) {
        // there's nothing left in their designee field; remove the role.
        if ($user->hasRole($type . '_designee')) {
          $user->removeRole($type . '_designee');
        }
      }
      // Get ready for mail.
      $mailManager = \Drupal::service('plugin.manager.mail');
      $params['first_name'] = $user->get('field_first_name')->value;
      $params['last_name'] = $user->get('field_last_name')->value;
      $params['org_name'] = $oname;
      $email = $user->getEmail();
      // Do they need to be deactivated?
      if (!$user->hasRole('administrator') && !$user->hasRole('content')) {
        // May need to add admin-type roles to the above check in the future if more are added.
        $fdesignee = $user->get('field_facility_designee');
        $fmanager = $user->get('field_facility_manager');
        $ptdesignee = $user->get('field_partner_designee');
        $ptmanager = $user->get('field_partner_manager');
        $pydesignee = $user->get('field_payer_designee');
        $pymanager = $user->get('field_payer_manager');
        if ($fdesignee->isEmpty() && $ptdesignee->isEmpty() && $pydesignee->isEmpty() && $fmanager->isEmpty() && $ptmanager->isEmpty() && $pymanager->isEmpty()) {
          // They aren't associated with any other entities so we can safely deactivate them.
          $user->set('status', 0);
          // Send them an email to let them know.
          if ($type == 'partner') {
            $params['type'] = 'state partner';
          }
          else {
            $params['type'] = $type;
          }
          $mailManager->mail('umm', 'deactivated', $email, $lang, $params, $send = TRUE);
        }
        else {
          // They still have one of the other professional role items, so just let them know about this one.
          $currentUser = User::load(\Drupal::currentUser()->id());
          $mfname = $currentUser->get('field_first_name')->value;
          $mlname = $currentUser->get('field_last_name')->value;
          $memail = $currentUser->getEmail();
          $params['manager_name'] = $mfname . ' ' . $mlname;
          $params['manager_email'] = $memail;
        }
      }//end check for non-professional user role
      $user->save();
    }//end foreach user
  }

}
