<?php

namespace Drupal\laqta_catalog\Service;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\laqta_catalog\OfferInterface;
use Drupal\laqta_retailer\RetailerInterface;
use Symfony\Component\Validator\Exception\ValidatorException;

/**
 * Validates offer business rules before persistence.
 */
class OfferValidator {

  /**
   * Constructs the validator.
   */
  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
  ) {}

  /**
   * Validates an offer entity.
   *
   * @throws \Symfony\Component\Validator\Exception\ValidatorException
   */
  public function validate(OfferInterface $offer): void {
    $new_price = $offer->getNewPrice();
    if ($new_price === NULL || $new_price <= 0) {
      throw new ValidatorException('An offer new price must be greater than zero.');
    }

    $old_price = $offer->getOldPrice();
    if ($old_price !== NULL && $new_price >= $old_price) {
      throw new ValidatorException('When an old price is set, the new price must be less than the old price.');
    }

    if ($offer->getEndDate() && $offer->getStartDate() && $offer->getEndDate() < $offer->getStartDate()) {
      throw new ValidatorException('The offer end date must be on or after the start date.');
    }

    $product = $offer->getProduct();
    if ($product === NULL) {
      throw new ValidatorException('An offer must reference a product.');
    }
    if ($product->getStatus() !== 'active') {
      throw new ValidatorException('Offers can only be created for active products.');
    }

    $retailer_id = $offer->getRetailerId();
    if ($retailer_id === NULL) {
      throw new ValidatorException('An offer must reference a retailer.');
    }

    /** @var \Drupal\laqta_retailer\RetailerInterface|null $retailer */
    $retailer = $this->entityTypeManager->getStorage('laqta_retailer')->load($retailer_id);
    if ($retailer === NULL) {
      throw new ValidatorException('The selected retailer does not exist.');
    }
    if ($retailer->getStatus() !== 'active') {
      throw new ValidatorException('Offers can only be created for active retailers.');
    }

    if ($offer->getStatus() === 'published' && !$retailer->isApproved()) {
      throw new ValidatorException('Offers cannot be published for retailers that are not approved.');
    }

    if ($offer->getStatus() === 'published' && !$offer->canAutoPublish()) {
      throw new ValidatorException('Low-confidence offers cannot be published automatically.');
    }
  }

}
