<?php

namespace Drupal\laqta_catalog;

use Drupal\Core\Entity\ContentEntityInterface;

/**
 * Provides an interface for Laqta offer entities.
 */
interface OfferInterface extends ContentEntityInterface {

  /**
   * Gets the referenced product.
   */
  public function getProduct(): ?ProductInterface;

  /**
   * Gets the retailer entity ID.
   */
  public function getRetailerId(): ?int;

  /**
   * Gets the old price.
   */
  public function getOldPrice(): ?float;

  /**
   * Gets the new price.
   */
  public function getNewPrice(): ?float;

  /**
   * Gets the offer publication status.
   */
  public function getStatus(): string;

  /**
   * Gets the confidence level.
   */
  public function getConfidenceLevel(): string;

  /**
   * Gets the offer start date as a timestamp.
   */
  public function getStartDate(): ?int;

  /**
   * Gets the offer end date as a timestamp.
   */
  public function getEndDate(): ?int;

  /**
   * Whether the offer can be auto-published.
   */
  public function canAutoPublish(): bool;

  /**
   * Whether the offer is valid for public display right now.
   */
  public function isPubliclyVisible(): bool;

}
