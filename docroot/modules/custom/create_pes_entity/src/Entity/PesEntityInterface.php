<?php

namespace Drupal\create_pes_entity\Entity;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\Core\Entity\RevisionLogInterface;
use Drupal\Core\Entity\EntityChangedInterface;
use Drupal\Core\Entity\EntityPublishedInterface;
use Drupal\user\EntityOwnerInterface;

/**
 * Provides an interface for defining PES entity entities.
 *
 * @ingroup create_pes_entity
 */
interface PesEntityInterface extends ContentEntityInterface, RevisionLogInterface, EntityChangedInterface, EntityPublishedInterface, EntityOwnerInterface {

  /**
   * Add get/set methods for your configuration properties here.
   */

  /**
   * Gets the PES entity name.
   *
   * @return string
   *   Name of the PES entity.
   */
  public function getName();

  /**
   * Sets the PES entity name.
   *
   * @param string $name
   *   The PES entity name.
   *
   * @return \Drupal\create_pes_entity\Entity\PesEntityInterface
   *   The called PES entity entity.
   */
  public function setName($name);

  /**
   * Gets the PES entity creation timestamp.
   *
   * @return int
   *   Creation timestamp of the PES entity.
   */
  public function getCreatedTime();

  /**
   * Sets the PES entity creation timestamp.
   *
   * @param int $timestamp
   *   The PES entity creation timestamp.
   *
   * @return \Drupal\create_pes_entity\Entity\PesEntityInterface
   *   The called PES entity entity.
   */
  public function setCreatedTime($timestamp);

  /**
   * Gets the PES entity revision creation timestamp.
   *
   * @return int
   *   The UNIX timestamp of when this revision was created.
   */
  public function getRevisionCreationTime();

  /**
   * Sets the PES entity revision creation timestamp.
   *
   * @param int $timestamp
   *   The UNIX timestamp of when this revision was created.
   *
   * @return \Drupal\create_pes_entity\Entity\PesEntityInterface
   *   The called PES entity entity.
   */
  public function setRevisionCreationTime($timestamp);

  /**
   * Gets the PES entity revision author.
   *
   * @return \Drupal\user\UserInterface
   *   The user entity for the revision author.
   */
  public function getRevisionUser();

  /**
   * Sets the PES entity revision author.
   *
   * @param int $uid
   *   The user ID of the revision author.
   *
   * @return \Drupal\create_pes_entity\Entity\PesEntityInterface
   *   The called PES entity entity.
   */
  public function setRevisionUserId($uid);

}
