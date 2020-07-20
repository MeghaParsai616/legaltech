<?php

namespace Drupal\create_pes_entity\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\create_pes_entity\Entity\PesEntityInterface;

define ('DID_NOT_ANSWER', -7);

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
        if ($id)
            $returnValue = $id;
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

    $storage = \Drupal::entityTypeManager()->getStorage('pes')->create();;
    
    // Standard values for PES
    $storage->langcode = 'en';
    $storage->status = 0;
    $storage->publish_review = 0;
    $storage->text_review_edited = NULL;
    $storage->user_id = 0;
    
    // Values from Patient Survey Form
    $storage->facility_id = $form_state->getValue('facility_id');
    if($form_state->getValue('respondent_type') != NULL)
        $storage->respondent_type = $form_state->getValue('respondent_type');
    if($form_state->getValue('extent_helped') == NULL)
        $storage->extent_helped = DID_NOT_ANSWER;
    else
        $storage->extent_helped = $form_state->getValue('extent_helped');
    if($form_state->getValue('facility_rating') == NULL)
        $storage->facility_rating = DID_NOT_ANSWER;
    else
        $storage->facility_rating = $form_state->getValue('facility_rating');
    $storage->text_review_edited = NULL;
    if(trim($form_state->getValue('text_review_raw')) != NULL) {
        $storage->text_review_raw = trim($form_state->getValue('text_review_raw'));
        //making a variable to use more than once
        $editedReview = $this->getNLPresult($form_state->getValue('text_review_raw'));
        $storage->text_review_edited = $editedReview;
        if($editedReview === NULL)
            $storage->nlp_or_human_review = 0;
        else
            $storage->nlp_or_human_review = 1;
    }else{
      //they didn't do a narrative review
      $storage->nlp_or_human_review = -7;
    }
    if($form_state->getValue('ability_to_deal') == NULL)
        $storage->ability_to_deal = DID_NOT_ANSWER;
    else
        $storage->ability_to_deal = $form_state->getValue('ability_to_deal');
    if($form_state->getValue('talked_including_family') == NULL)
        $storage->talked_including_family = DID_NOT_ANSWER;
    else
        $storage->talked_including_family = $form_state->getValue('talked_including_family');
    if($form_state->getValue('treatment_right_away') == NULL)
        $storage->treatment_right_away = DID_NOT_ANSWER;
    else
        $storage->treatment_right_away = $form_state->getValue('treatment_right_away');
    if($form_state->getValue('staff_showed_respect') == NULL)
        $storage->staff_showed_respect = DID_NOT_ANSWER;
    else
        $storage->staff_showed_respect = $form_state->getValue('staff_showed_respect');
    if($form_state->getValue('info_on_services') == NULL)
        $storage->info_on_services = DID_NOT_ANSWER;
    else
        $storage->info_on_services = $form_state->getValue('info_on_services');
    if($form_state->getValue('length_of_treatment') == NULL)
        $storage->length_of_treatment = DID_NOT_ANSWER;
    else
        $storage->length_of_treatment = $form_state->getValue('length_of_treatment');
    
    // Determine Case Id and Name based on previous highest value in PES table
    $max_caseId = \Drupal::database()->query('SELECT MAX(case_id) FROM {pes}')->fetchField();
    if ($max_caseId > 0 ) {
        $max_caseId++;
    }
    else {
        $max_caseId = 0 ;
    }
    $name = "PES response-" . $max_caseId ;
    $storage->case_id = $max_caseId;
    $storage->name = $name ;
    
    // Explanation of how tables use data:
    // id parameter that is passed into this form is facility.pes_case_id??
    // facility.case_id_pes ====== pes.facility_id (storing facility)
    // Grab facility_state associated with facility_id and assign this to pes_state field
    $database = \Drupal::database();
    $query = $database->select('facility_entity','f');
    $query->addField('f','facility_state');
    $query->condition('f.case_id_pes',$form_state->getValue('facility_id')); // id from get parameter
    $result = $query->execute();
    $pesState = $result->fetchField();
    $storage->pes_state = $pesState;
    
    // Get Session Id for storage
    $storage->session_id = session_id();
    
    $storage->date_submitted = date("Y-m-d");

    $storage->save();
    
    $form_state->setRebuild();
  }

  /*
   * 
   *    P R I V A T E    F U N C T I O N S
   * 
   */
  
    /*
     * 
     * Query the Natural Language Processor server, passing in the raw text and getting back a wonderfully filtered
     * text result.
     * 
     */
    private function getNLPresult($raw_text) {
        
        // Please note, allow_url_fopen must be set to On in php.ini
        
        $returnValue = NULL;
        
        $url = "https://api.shatterproofnlp.org/parse-batch";
        $data  = '[{"id": 0,"text": "' . addslashes($raw_text) . '"}]';
        
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HEADER, false);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array("Content-type: application/json","Accept: application/json"));
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data );
        $json_response = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);
        if ( $status === 200) {
            echo "Got a response\n";
            $jsonData = json_decode($json_response, true);
            if(isset($jsonData[0]['parsed_text'])) {
                $returnValue = trim($jsonData[0]['parsed_text']);
            }
        }
        else echo "Did not get a response\n";
        return $returnValue;
    }
  
}