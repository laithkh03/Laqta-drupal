<?php

namespace Drupal\laqta_catalog;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;

/**
 * Defines a list builder for products.
 */
class ProductListBuilder extends EntityListBuilder {

  /**
   * {@inheritdoc}
   */
  public function buildHeader() {
    $header['name'] = $this->t('Name');
    $header['category'] = $this->t('Category');
    $header['brand'] = $this->t('Brand');
    $header['status'] = $this->t('Status');
    return $header + parent::buildHeader();
  }

  /**
   * {@inheritdoc}
   */
  public function buildRow(EntityInterface $entity) {
    /** @var \Drupal\laqta_catalog\ProductInterface $entity */
    $row['name'] = $entity->toLink();
    $row['category'] = $entity->getCategory() ? $entity->getCategory()->label() : '';
    $row['brand'] = $entity->getBrand() ? $entity->getBrand()->label() : '';
    $row['status'] = $entity->get('status')->value;
    return $row + parent::buildRow($entity);
  }

}
