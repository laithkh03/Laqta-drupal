<?php

namespace Drupal\laqta_retailer;

use Drupal\Core\Entity\ContentEntityInterface;

/**
 * Provides an interface for Laqta retailer entities.
 */
interface RetailerInterface extends ContentEntityInterface {

  /**
   * Gets the retailer display name.
   */
  public function getName(): string;

  /**
   * Sets the retailer display name.
   */
  public function setName(string $name): self;

  /**
   * Gets the lifecycle status.
   */
  public function getStatus(): string;

  /**
   * Gets the staff approval status.
   */
  public function getApprovalStatus(): string;

  /**
   * Whether the retailer is approved for publishing offers.
   */
  public function isApproved(): bool;

}
