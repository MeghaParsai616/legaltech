<?php

namespace Drupal\umm\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\user\Entity\User;

/**
 * Implements the SimpleForm form controller.
 *
 * @see \Drupal\Core\Form\FormBase
 */
class SimpleForm extends FormBase {

  /**
   * Build the form.
   *
   * @param array $form
   *   Default form array structure.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   Object containing current form state.
   *
   * @return array
   *   The render array defining the elements of the form.
   */
  public function buildForm(array $form, FormStateInterface $form_state, $eid='', $type='', $oname='') {

    $form['#prefix'] = '<tr>';

    $form['first_name'] = [
      '#type' => 'textfield',
      '#required' => TRUE,
      '#prefix' => '<td>',
      '#suffix' => '</td>',
    ];

    $form['last_name'] = [
      '#type' => 'textfield',
      '#required' => TRUE,
      '#prefix' => '<td>',
      '#suffix' => '</td>',
    ];

    $form['email'] = [
      '#type' => 'email',
      '#prefix' => '<td>',
      '#suffix' => '</td>',
    ];

    $form_state->set('eid',$eid);
    $form_state->set('type',$type);
    $form_state->set('oname',$oname);

    $form['actions'] = [
      '#type' => 'actions',
    ];

    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Add'),
      '#prefix' => '<td>',
      '#suffix' => '</td>',
    ];

    $form['#suffix'] = '</tr>';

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
    if(empty(self::$instanceId)){
      self::$instanceId = 1;
    }else {
      self::$instanceId++;
    }
    return 'umm_simple_form_'.self::$instanceId;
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
    $first_name = trim($form_state->getValue('first_name'));
    $last_name = trim($form_state->getValue('last_name'));
    $email = trim($form_state->getValue('email'));
    if (strlen($first_name) < 1 || strlen($last_name) < 1) {
      $form_state->setErrorByName('name', $this->t('Please enter a first and last name.'));
    }
    // Validate email
    if (!\Drupal::service('email.validator')->isValid($email)) {
       $form_state->setErrorByName('Email', $this->t('Please enter a valid email address.'));
    }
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

    $first_name = trim($form_state->getValue('first_name'));
    $last_name = trim($form_state->getValue('last_name'));
    $email = trim($form_state->getValue('email'));
    $eid = $form_state->get('eid');
    $type = $form_state->get('type');
    $oname = $form_state->get('oname');
    $lang = \Drupal::languageManager()->getCurrentLanguage()->getId();

    //check to see if this user already exists
    if(user_load_by_mail($email) === FALSE){
      //user is new; set up a dummy password, create a username, and set the language
      $password = user_password(8);
      $username = preg_replace('/@.*$/','',$email);
      $rand = rand(100,1000);
      $username = $username.'_'.$rand;
      $username = trim($username);
      
      //make a new user
      $user = \Drupal\user\Entity\User::create();
      $user->setPassword($password);
      $user->enforceIsNew();
      $user->setEmail($email);
      $user->setUsername($username);
      $user->set('langcode',$lang);
      $user->set('field_first_name',$first_name);
      $user->set('field_last_name',$last_name);
      $user->get('field_'.$type.'_designee')->appendItem($eid);
      $user->addRole($type.'_designee');
      $user->activate();

      $newacct = $user->save();
      //send them the email
      _user_mail_notify('register_admin_created', $user);

    }else{
      //user already is in the system; grab them
      $user = user_load_by_mail($email);
      //add this entity
      $user->get('field_'.$type.'_designee')->appendItem($eid);
      //make sure they have the appropriate role
      if(!$user->hasRole($type.'_designee')){
        $user->addRole($type.'_designee');
      }
      //check if they are blocked
      if($user->isActive()){
        //send them an email advising them of their new portal
        $currentUser = \Drupal\user\Entity\User::load(\Drupal::currentUser()->id());
        $mfname = $currentUser->get('field_first_name')->value;
        $mlname = $currentUser->get('field_last_name')->value;
        $mailManager = \Drupal::service('plugin.manager.mail');
        $params['first_name'] = $first_name;
        $params['last_name'] = $last_name;
        $params['manager_name'] = $mfname.' '.$mlname;
        $params['org_name'] = $oname;
        $mailManager->mail('umm', 'additional_designee', $email, $lang, $params, $send = TRUE);
      }else{
        //make them active; they'll receive Drupal's activation email
        $user->set('status',1);
      }

      $updateacct = $user->save();
      
      //send email
      
    }

  }

}
