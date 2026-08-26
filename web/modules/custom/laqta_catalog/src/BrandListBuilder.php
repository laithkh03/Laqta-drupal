<?php

namespace Drupal\laqta_catalog;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;

/**
 * Defines a list builder for brands.
 */
class BrandListBuilder extends EntityListBuilder {

  /**
   * {@inheritdoc}
   */
  public function buildHeader() {
    $header['name'] = $this->t('Name');
    $header['status'] = $this->t('Status');
    return $header + parent::buildHeader();
  }

  /**
   * {@inheritdoc}
   */
  public function buildRow(EntityInterface $entity) {
    /** @var \Drupal\laqta_catalog\BrandInterface $entity */
    $row['name'] = $entity->toLink();
    $row['status'] = $entity->get('status')->value;
    return $row + parent::buildRow($entity);
  }

}
