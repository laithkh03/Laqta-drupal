<?php

namespace Drupal\laqta_catalog;

use Drupal\Core\Entity\ContentEntityInterface;
use Drupal\taxonomy\TermInterface;

/**
 * Provides an interface for Laqta product entities.
 */
interface ProductInterface extends ContentEntityInterface {

  /**
   * Gets the product display name.
   */
  public function getName(): string;

  /**
   * Sets the product display name.
   */
  public function setName(string $name): self;

  /**
   * Gets the normalized name used for matching.
   */
  public function getNormalizedName(): string;

  /**
   * Sets the normalized name.
   */
  public function setNormalizedName(string $normalized_name): self;

  /**
   * Gets the lifecycle status.
   */
  public function getStatus(): string;

  /**
   * Gets the referenced category term.
   */
  public function getCategory(): ?TermInterface;

  /**
   * Gets the referenced brand entity.
   */
  public function getBrand(): ?BrandInterface;

}
