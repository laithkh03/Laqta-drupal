<?php

namespace Drupal\laqta_catalog;

use Drupal\Core\Entity\EntityInterface;
use Drupal\Core\Entity\EntityListBuilder;

/**
 * Defines a list builder for offers.
 */
class OfferListBuilder extends EntityListBuilder {

  /**
   * {@inheritdoc}
   */
  public function buildHeader() {
    $header['product'] = $this->t('Product');
    $header['retailer'] = $this->t('Retailer');
    $header['new_price'] = $this->t('New price');
    $header['status'] = $this->t('Status');
    return $header + parent::buildHeader();
  }

  /**
   * {@inheritdoc}
   */
  public function buildRow(EntityInterface $entity) {
    /** @var \Drupal\laqta_catalog\OfferInterface $entity */
    $row['product'] = $entity->getProduct() ? $entity->getProduct()->toLink() : '';
    $retailer = $entity->get('retailer')->entity;
    $row['retailer'] = $retailer ? $retailer->label() : '';
    $row['new_price'] = $entity->get('new_price')->value;
    $row['status'] = $entity->get('status')->value;
    return $row + parent::buildRow($entity);
  }

}
