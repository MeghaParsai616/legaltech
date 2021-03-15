<?php

namespace Drupal\atlas_salesforce\Service;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\salesforce\Rest\RestException;

class FacilityToSalesforceActions extends SalesforceActions implements SalesforceActionsInterface {

  public function push(ContentEntityInterface $entity, $options) {
    $account = NULL;
    $sf_object = 'Account';
    $sf_sync_field = 'Id';
    $sf_sync_value = $entity->salesforce_id->value ?? '';
    // $sf_sync_value = '001f4000019aLd8AAE';

    if (!empty($sf_sync_value)) {
      $private_insurance_accepted = $this->getTermNames($entity->private_insurance_accepted);

      try {
        $sf_values = $this->valueConvert($sf_object, [
          'Name' => $entity->name->value ?? '',
          'Attested__c' => $entity->attested->value ?? FALSE,
          'ATLAS_Case_ID__c' => $entity->case_id->value ?? 0,
          'Facility_Hours_Inpatient_Residential__c' => $entity->facility_hours_ip->value ?? '',
          'Facility_Hours_Outpatient__c' => $entity->facility_hours_op->value ?? '',
          'Phone' => $entity->facility_phone->value ?? '',
          'Mission_Statement__c' => $entity->facility_mission->value ?? '',
          'Website' => $entity->webpage->value ?? '',
          'Private_Insurance_Accepted__c' => $private_insurance_accepted,
          'Parent_Organization__c' => $entity->facility_parent_organization->entity->name->value ?? '',
          'Offers_Sliding_Fee_Scale__c' => $entity->offers_sliding_fee_scale->value ?? NULL ,
          'Email__c' => $entity->facility_email->value ?? '',
        ]);
      } catch (RestException $e) {
        // throw $e;
      }
    }

    if (!empty($sf_values)) {
      try {
        $account = $this->client->objectUpsert(
          $sf_object,
          $sf_sync_field,
          $sf_sync_value,
          $sf_values
        );
      } catch (RestException $e) {
        throw $e;
      }
    }

    return $account;
  }

  public function pull(ContentEntityInterface $entity, $options) {
    $account = NULL;
    $sf_object = 'Account';
    $sf_sync_value = $entity->salesforce_id->value ?? '';

    $account = $this->client()->objectRead(
      $sf_object,
      $sf_sync_value
    );

    dump($account);

    // TODO: Update facility entity.

    // if (!empty($sf_sync_value)) {
    //   $private_insurance_accepted = $this->getTermNames($entity->private_insurance_accepted);

    //   try {
    //     $sf_values = $this->valueConvert($sf_object, [
    //       'Name' => $entity->name->value ?? '',
    //       'Attested__c' => $entity->attested->value ?? FALSE,
    //       'ATLAS_Case_ID__c' => $entity->case_id->value ?? 0,
    //       'Facility_Hours_Inpatient_Residential__c' => $entity->facility_hours_ip->value ?? '',
    //       'Facility_Hours_Outpatient__c' => $entity->facility_hours_op->value ?? '',
    //       'Phone' => $entity->facility_phone->value ?? '',
    //       'Mission_Statement__c' => $entity->facility_mission->value ?? '',
    //       'Website' => $entity->webpage->value ?? '',
    //       'Private_Insurance_Accepted__c' => $private_insurance_accepted,
    //       'Parent_Organization__c' => $entity->facility_parent_organization->entity->name->value ?? '',
    //       'Offers_Sliding_Fee_Scale__c' => $entity->offers_sliding_fee_scale->value ?? NULL ,
    //       'Email__c' => $entity->facility_email->value ?? '',
    //     ]);
    //   } catch (RestException $e) {
    //     // throw $e;
    //   }
    // }

  }

  public function supportsAction(ContentEntityInterface $entity, $action) {
    $supported_actions = [
      'push',
      'pull',
    ];
    if ($entity->bundle() === 'facility_entity' && in_array($action, $supported_actions)) {
      return TRUE;
    }
    return FALSE;
  }

}
