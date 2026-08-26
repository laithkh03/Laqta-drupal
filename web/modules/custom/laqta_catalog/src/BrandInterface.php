<?php

namespace Drupal\laqta_catalog;

use Drupal\Core\Entity\ContentEntityInterface;

/**
 * Provides an interface for Laqta brand entities.
 */
interface BrandInterface extends ContentEntityInterface {

  /**
   * Gets the brand name.
   */
  public function getName(): string;

  /**
   * Sets the brand name.
   */
  public function setName(string $name): self;

  /**
   * Gets the lifecycle status.
   */
  public function getStatus(): string;

}
