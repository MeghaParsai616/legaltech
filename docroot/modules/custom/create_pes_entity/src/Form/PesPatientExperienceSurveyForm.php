<?php

namespace Drupal\create_pes_entity\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

const DID_NOT_ANSWER = -7;

/**
 * PesPatientExperienceSurveyForm controller.
 */
class PesPatientExperienceSurveyForm extends FormBase {

  /**
   * Returns a unique string identifying the form.
   *
   * The returned ID should be a unique string that can be a valid PHP function
   * name, since it's used in hook implementation names such as
   * hook_form_FORM_ID_alter().
   *
   * @return string
   *   The unique string identifying the form.
   */
  public function getFormId() {
    return 'PES Patient Experience Survey Form';
  }

  /*
   *    P R I V A T E    C O N V E N I E N C E    F U N C T I O N S
   */

  private function getFacilityId() {
    $returnValue = NULL;
    $facilityId = \Drupal::request()->query->get('id');

    if (!empty($facilityId)) {
      $id = intval($facilityId);
      if ($id) {
        $returnValue = $id;
      }
    }

    return $returnValue;
  }

  /**
   * Form constructor.
   *
   * @param array $form
   *   An associative array containing the structure of the form.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   The current state of the form.
   *
   * @return array
   *   The form structure.
   */
  public function buildForm(array $form, FormStateInterface $form_state) {

    /*
     *    I F    F O R M    S U B M I T T E D    ,    S H O W    R E S U L T S    P A G E
     */

    if ( $form_state->isRebuilding()) {
        $form['results'] = [
            '#type' => 'item',
            '#markup' => $this->t('<h2 class="mt-5">Thank You</h2><p>Thank you for providing a review of this facility!</p><p>As a reminder, you will not see your review published immediately after submission, as responses are subject to review and are only published for a facility once 20 responses have been received.</p>'),
        ];
    }
    else {

        /*
         *     O T H E R W I S E    ,    P R E S E N T    S U R V E Y    F O R M
         */

        $facilityId = $this->getFacilityId();
        // add some code to bail out of screen, if we don't get a facility id to being with

        $form['facility_id'] = [
            '#type' => 'hidden',
            '#value' => $facilityId,
        ];

        $form['intro-1'] = [
          '#type' => 'item',
          '#markup' => $this->t('<h2 class="mt-5">Leave a Review</h2><p>Thank you for submitting anonymous feedback on the services you received at this addiction treatment facility. This information will help potential patients learn more about the facility and help the facility identify opportunities for improvement.</p>'),
        ];

        $form['intro-2'] = [
          '#type' => 'item',
          '#markup' => $this->t('<p>The responses you provide will not be linked to your name or any other identifying information. You will not see your review published immediately after submission as responses are subject to review and are only published for a facility once 20 responses have been received. This requirement helps protect the privacy of patients and increase measure reliability.</p>'),
        ];

        $form['respondent_type'] = [
            '#type' => 'radios',
            '#title' => $this->t('1. Please tell us if you are:'),
            '#description' => $this->t("If you have not been a patient at the facility, please think only about the patient's experience with the facility when answering.  Try to answer the questions as best you can from the patient's point-of-view."),
            '#required' => TRUE,
            '#options' => array(
                1 => $this->t('The patient who received services at this facility'),
                2 => $this->t('A family member or friend of the patient'),
            ),
        ];

        $form['extent_helped'] = [
            '#type' => 'radios',
            '#title' => $this->t('2. How much have you/the patient been helped by the treatment here?'),
            '#required' => FALSE,
            '#options' => array(
                1 => $this->t('Not at all'),
                2 => $this->t('A little'),
                3 => $this->t('Somewhat'),
                4 => $this->t('A lot'),
                77 => $this->t('Don\'t Know/Don\'t Want to Answer')
            ),
        ];

        $form['facility_rating'] = [
            '#type' => 'radios',
            '#title' => $this->t('3. Using <u>any number from 0 to 10</u>, where 0 is the worst treatment facility possible and 10 is the best treatment facility possible, what number would you use to rate this treatment facility?'),
            '#required' => FALSE,
            '#options' => array(
                0 => $this->t('0 Worst treatment possible'),
                1 => $this->t('1'),
                2 => $this->t('2'),
                3 => $this->t('3'),
                4 => $this->t('4'),
                5 => $this->t('5'),
                6 => $this->t('6'),
                7 => $this->t('7'),
                8 => $this->t('8'),
                9 => $this->t('9'),
                10 => $this->t('10 Best treatment possible'),
                77 => $this->t('Don\'t Know/Don\'t Want to Answer'),
            ),
        ];

        $form['text_review_raw'] = [
            '#type' => 'textarea',
            '#title' => $this->t('4. What is the facility doing right? What could be done to improve this facility?'),
            '#rows' => 5,
            '#cols' => 60,
            '#maxlength' => 2000,
        ];

        $form['ability_to_deal'] = [
            '#type' => 'radios',
            '#title' => $this->t("5. Compared to when you/the patient entered this treatment facility, how would you rate your/the patient's ability to deal with daily problems now?"),
            '#required' => FALSE,
            '#options' => array(
                1 => $this->t('Much worse'),
                2 => $this->t('A little worse'),
                3 => $this->t('About the same'),
                4 => $this->t('A little better'),
                5 => $this->t('Much better'),
                77 => $this->t('Don\'t Know/Don\'t Want to Answer'),
            ),
        ];

        $form['talked_including_family'] = [
            '#type' => 'radios',
            '#title' => $this->t('6. Have staff in this treatment facility talked with you/the patient about including <u>family or friends</u> in counseling or treatment?'),
            '#required' => FALSE,
            '#options' => array(
                1 => $this->t('Yes'),
                2 => $this->t('No'),
                77 => $this->t('Don\'t Know/Don\'t Want to Answer'),
            ),
        ];

        $form['treatment_right_away'] = [
            '#type' => 'radios',
            '#title' => $this->t('7. When you/the patient needed treatment <u>right away</u>, how often did you/the patient see someone from this treatment facility as soon as you/the patient wanted? '),
            '#required' => FALSE,
            '#options' => array(
                1 => $this->t('Never'),
                2 => $this->t('Sometimes'),
                3 => $this->t('Usually'),
                4 => $this->t('Always'),
                77 => $this->t('Don\'t Know/Don\'t Want to Answer'),
            ),
        ];

        $form['staff_showed_respect'] = [
            '#type' => 'radios',
            '#title' => $this->t('8. During treatment, how often did treatment staff show respect for what you/the patient had to say? '),
            '#required' => FALSE,
            '#options' => array(
                1 => $this->t('Never'),
                2 => $this->t('Sometimes'),
                3 => $this->t('Usually'),
                4 => $this->t('Always'),
                77 => $this->t('Don\'t Know/Don\'t Want to Answer'),
            ),
        ];

        $form['info_on_services'] = [
            '#type' => 'radios',
            '#title' => $this->t('9. During treatment, were you/the patient given information about different kinds of treatment services and facilities that are available?'),
            '#required' => FALSE,
            '#options' => array(
                1 => $this->t('Yes'),
                2 => $this->t('No'),
                77 => $this->t('Don\'t Know/Don\'t Want to Answer'),
            ),
        ];

        $form['length_of_treatment'] = [
            '#type' => 'radios',
            '#title' => $this->t('10. How long have you/ the patient received treatment at this facility?'),
            '#required' => FALSE,
            '#options' => array(
                1 => $this->t('Less than 1 week'),
                2 => $this->t('1-2 weeks'),
                3 => $this->t('3-4 weeks'),
                4 => $this->t('1-2 months'),
                5 => $this->t('More than 2 months'),
                77 => $this->t('Don\'t Know/Don\'t Want to Answer'),
            ),
        ];

        $form['accept'] = [
          '#type' => 'checkbox',
          '#title' => $this->t('I affirm that I have read and agree to the TERMS OF SERVICE.'),
          '#required' => TRUE,
        ];

        $termsOfServiceContent = NULL;
        require_once  "includes/PesPatientExperienceSurveryForm-TermsOfService.php";

        $form['terms_of_service'] = [
            '#type' => 'details',
            '#title' => $this->t('Please review our Terms of Service'),
            '#description' => $this->t($termsOfServiceContent),
            '#open' => FALSE,
        ];
        // Group submit handlers in an actions element with a key of "actions" so
        // that it gets styled correctly, and so that other modules may add actions
        // to the form. This is not required, but is convention.
        $form['actions'] = [
          '#type' => 'actions',
        ];

        // Add a submit button that handles the submission of the form.
        $form['actions']['submit'] = [
          '#type' => 'submit',
          '#value' => $this->t('Submit'),
        ];

        honeypot_add_form_protection($form, $form_state, array('honeypot', 'time_restriction'));
    }

    return $form;

  }

  /**
   * Validate that Facility Id is passed in
   *
   * @param array $form
   *   The form.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   The form state.
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
    parent::validateForm($form, $form_state);

    // Check facility id - it is included as a hidden field in the form and it originally taken from the URL.
    // If it's missing or not a number, it could be a URL hack, so we reject the form
    $facility_id = $form_state->getValue('facility_id');
    if (empty($facility_id)) {
        $form_state->setErrorByName('accept',$this->t('Unfortunately we cannot tie your response to a facilty - sorry. Can you please try again later?'));
    }
    else {
        $facility_id = intval($facility_id);
        if ( $facility_id == 0) { // not an integer
            $form_state->setErrorByName('accept',$this->t('Unfortunately we cannot tie your response to a facilty - sorry. Can you please try again later?'));
        }
    }
  }

  /**
   * Form submission handler.
   *
   * @param array $form
   *   An associative array containing the structure of the form.
   * @param \Drupal\Core\Form\FormStateInterface $form_state
   *   The current state of the form.
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $storage = \Drupal::entityTypeManager()->getStorage('pes')->create();

    // Standard values for PES.
    $storage->langcode = 'en';
    $storage->status = 0;
    $storage->publish_review = 0;
    $storage->user_id = 0;
    $values = $form_state->getValues();

    // Values from Patient Survey Form.
    $storage->facility_id = $values['facility_id'] ?? NULL;
    $storage->respondent_type = $values['respondent_type'] ?? NULL;
    $storage->extent_helped = $values['extent_helped'] ?? DID_NOT_ANSWER;
    $storage->facility_rating = $values['facility_rating'] ?? DID_NOT_ANSWER;

    $storage->text_review_edited = NULL;
    $text_review_raw = trim($values['text_review_raw'] ?? '');
    if (!empty($text_review_raw)) {
      $storage->text_review_raw = $text_review_raw;
      // Making a variable to use more than once.
      $editedReview = \Drupal::service('pes.nlp_client')->parse($text_review_raw);
      $storage->text_review_edited = $editedReview;
      $storage->nlp_or_human_review = $editedReview ? 1 : 0;
    }
    else {
      // They didn't do a narrative review.
      $storage->nlp_or_human_review = -7;
    }

    $storage->ability_to_deal = $values['ability_to_deal'] ?? DID_NOT_ANSWER;
    $storage->talked_including_family = $values['talked_including_family'] ?? DID_NOT_ANSWER;
    $storage->treatment_right_away = $values['treatment_right_away'] ?? DID_NOT_ANSWER;
    $storage->staff_showed_respect = $values['staff_showed_respect'] ?? DID_NOT_ANSWER;
    $storage->info_on_services = $values['info_on_services'] ?? DID_NOT_ANSWER;
    $storage->length_of_treatment = $values['length_of_treatment'] ?? DID_NOT_ANSWER;

    // Determine Case Id and Name based on previous highest value in PES table.
    $max_caseId = \Drupal::database()->query('SELECT MAX(case_id) FROM {pes}')->fetchField();
    if ($max_caseId > 0) {
      $max_caseId++;
    }
    else {
      $max_caseId = 0;
    }
    $name = "PES response-" . $max_caseId;
    $storage->case_id = $max_caseId;
    $storage->name = $name;

    // Explanation of how tables use data:
    // id parameter that is passed into this form is facility.pes_case_id??
    // facility.case_id_pes ====== pes.facility_id (storing facility)
    // Grab facility_state associated with facility_id and assign this to pes_state field.
    $query = \Drupal::database()->select('facility_entity', 'f');
    $query->addField('f', 'facility_state');
    // Id from get parameter.
    $query->condition('f.case_id_pes', $storage->facility_id->value);
    $result = $query->execute();
    $pesState = $result->fetchField();
    $storage->pes_state = $pesState;

    // Get Session Id for storage.
    $storage->session_id = session_id();
    $storage->date_submitted = date("Y-m-d");

    $storage->save();

    $form_state->setRebuild();
  }

}
