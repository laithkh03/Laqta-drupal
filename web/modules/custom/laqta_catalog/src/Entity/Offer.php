<?php

namespace Drupal\laqta_catalog\Entity;

use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityChangedTrait;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\laqta_catalog\OfferInterface;
use Drupal\laqta_catalog\ProductInterface;

/**
 * Defines the Laqta offer entity.
 *
 * @ContentEntityType(
 *   id = "laqta_offer",
 *   label = @Translation("Offer"),
 *   label_collection = @Translation("Offers"),
 *   label_singular = @Translation("offer"),
 *   label_plural = @Translation("offers"),
 *   label_count = @PluralTranslation(
 *     singular = "@count offer",
 *     plural = "@count offers"
 *   ),
 *   handlers = {
 *     "access" = "Drupal\laqta_catalog\OfferAccessControlHandler",
 *     "list_builder" = "Drupal\laqta_catalog\OfferListBuilder",
 *     "form" = {
 *       "add" = "Drupal\laqta_catalog\Form\OfferForm",
 *       "edit" = "Drupal\laqta_catalog\Form\OfferForm",
 *       "delete" = "Drupal\Core\Entity\ContentEntityDeleteForm"
 *     },
 *     "route_provider" = {
 *       "html" = "Drupal\Core\Entity\Routing\AdminHtmlRouteProvider"
 *     },
 *     "views_data" = "Drupal\views\EntityViewsData"
 *   },
 *   base_table = "laqta_offer",
 *   admin_permission = "administer laqta catalog",
 *   indexes = {
 *     "laqta_offer_status" = {"status"},
 *     "laqta_offer_product" = {"product"},
 *     "laqta_offer_retailer" = {"retailer"},
 *   },
 *   entity_keys = {
 *     "id" = "id",
 *     "uuid" = "uuid",
 *     "label" = "title",
 *     "langcode" = "langcode"
 *   },
 *   links = {
 *     "canonical" = "/admin/laqta/offers/{laqta_offer}",
 *     "add-form" = "/admin/laqta/offers/add",
 *     "edit-form" = "/admin/laqta/offers/{laqta_offer}/edit",
 *     "delete-form" = "/admin/laqta/offers/{laqta_offer}/delete",
 *     "collection" = "/admin/laqta/offers"
 *   }
 * )
 */
class Offer extends ContentEntityBase implements OfferInterface {

  use EntityChangedTrait;

  /**
   * {@inheritdoc}
   */
  public function label() {
    $title = $this->get('title')->value;
    if ($title) {
      return $title;
    }
    $product = $this->getProduct();
    if ($product) {
      return $this->t('@product offer', ['@product' => $product->label()]);
    }
    return $this->t('Offer @id', ['@id' => $this->id() ?? 'new']);
  }

  /**
   * {@inheritdoc}
   */
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type) {
    $fields = parent::baseFieldDefinitions($entity_type);

    $fields['product'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Product'))
      ->setRequired(TRUE)
      ->setSetting('target_type', 'laqta_product')
      ->setSetting('handler', 'default:laqta_product')
      ->setDisplayOptions('form', [
        'type' => 'entity_reference_autocomplete',
        'weight' => 0,
        'settings' => [
          'match_operator' => 'CONTAINS',
          'size' => 60,
          'placeholder' => '',
        ],
      ])
      ->setDisplayOptions('view', [
        'label' => 'inline',
        'type' => 'entity_reference_label',
        'weight' => 0,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['retailer'] = BaseFieldDefinition::create('entity_reference')
      ->setLabel(t('Retailer'))
      ->setRequired(TRUE)
      ->setSetting('target_type', 'laqta_retailer')
      ->setSetting('handler', 'default:laqta_retailer')
      ->setDisplayOptions('form', [
        'type' => 'entity_reference_autocomplete',
        'weight' => 1,
        'settings' => [
          'match_operator' => 'CONTAINS',
          'size' => 60,
          'placeholder' => '',
        ],
      ])
      ->setDisplayOptions('view', [
        'label' => 'inline',
        'type' => 'entity_reference_label',
        'weight' => 1,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['title'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Title'))
      ->setDescription(t('Optional display title for this offer.'))
      ->setSetting('max_length', 255)
      ->setDisplayOptions('form', [
        'type' => 'string_textfield',
        'weight' => 2,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['old_price'] = BaseFieldDefinition::create('decimal')
      ->setLabel(t('Old price'))
      ->setSetting('precision', 12)
      ->setSetting('scale', 2)
      ->setDisplayOptions('form', [
        'type' => 'number',
        'weight' => 3,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['new_price'] = BaseFieldDefinition::create('decimal')
      ->setLabel(t('New price'))
      ->setRequired(TRUE)
      ->setSetting('precision', 12)
      ->setSetting('scale', 2)
      ->setDisplayOptions('form', [
        'type' => 'number',
        'weight' => 4,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['start_date'] = BaseFieldDefinition::create('timestamp')
      ->setLabel(t('Start date'))
      ->setRequired(TRUE)
      ->setDefaultValueCallback(static::class . '::getCurrentTimeDefault')
      ->setDisplayOptions('form', [
        'type' => 'datetime_timestamp',
        'weight' => 5,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['end_date'] = BaseFieldDefinition::create('timestamp')
      ->setLabel(t('End date'))
      ->setDisplayOptions('form', [
        'type' => 'datetime_timestamp',
        'weight' => 6,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['source_type'] = BaseFieldDefinition::create('list_string')
      ->setLabel(t('Source type'))
      ->setRequired(TRUE)
      ->setDefaultValue('admin_entry')
      ->setSetting('allowed_values', [
        'admin_entry' => 'Admin entry',
        'user_submission' => 'User submission',
        'import' => 'Import',
        'ocr' => 'OCR',
        'scraper' => 'Scraper',
        'ai_matching' => 'AI matching',
        'retailer_api' => 'Retailer API',
        'retailer_portal' => 'Retailer portal',
      ])
      ->setDisplayOptions('form', [
        'type' => 'options_select',
        'weight' => 7,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['status'] = BaseFieldDefinition::create('list_string')
      ->setLabel(t('Publication status'))
      ->setRequired(TRUE)
      ->setDefaultValue('draft')
      ->setSetting('allowed_values', [
        'draft' => 'Draft',
        'published' => 'Published',
        'rejected' => 'Rejected',
      ])
      ->setDisplayOptions('form', [
        'type' => 'options_select',
        'weight' => 8,
      ])
      ->setDisplayOptions('view', [
        'label' => 'inline',
        'type' => 'list_default',
        'weight' => 8,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['confidence_score'] = BaseFieldDefinition::create('decimal')
      ->setLabel(t('Confidence score'))
      ->setDescription(t('Value between 0 and 1.'))
      ->setDefaultValue('1.00')
      ->setSetting('precision', 4)
      ->setSetting('scale', 2)
      ->setDisplayOptions('form', [
        'type' => 'number',
        'weight' => 9,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['confidence_level'] = BaseFieldDefinition::create('list_string')
      ->setLabel(t('Confidence level'))
      ->setRequired(TRUE)
      ->setDefaultValue('high')
      ->setSetting('allowed_values', [
        'high' => 'High',
        'medium' => 'Medium',
        'low' => 'Low',
      ])
      ->setDisplayOptions('form', [
        'type' => 'options_select',
        'weight' => 10,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['data_quality_status'] = BaseFieldDefinition::create('list_string')
      ->setLabel(t('Data quality status'))
      ->setRequired(TRUE)
      ->setDefaultValue('unverified')
      ->setSetting('allowed_values', [
        'unverified' => 'Unverified',
        'verified' => 'Verified',
        'disputed' => 'Disputed',
      ])
      ->setDisplayOptions('form', [
        'type' => 'options_select',
        'weight' => 11,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['created'] = BaseFieldDefinition::create('created')
      ->setLabel(t('Created'));

    $fields['changed'] = BaseFieldDefinition::create('changed')
      ->setLabel(t('Changed'));

    return $fields;
  }

  /**
   * Default value callback for start_date.
   */
  public static function getCurrentTimeDefault(): array {
    return [\Drupal::time()->getRequestTime()];
  }

  /**
   * {@inheritdoc}
   */
  public function getProduct(): ?ProductInterface {
    $product = $this->get('product')->entity;
    return $product instanceof ProductInterface ? $product : NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function getRetailerId(): ?int {
    $value = $this->get('retailer')->target_id;
    return $value !== NULL ? (int) $value : NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function getOldPrice(): ?float {
    $value = $this->get('old_price')->value;
    return $value !== NULL && $value !== '' ? (float) $value : NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function getNewPrice(): ?float {
    $value = $this->get('new_price')->value;
    return $value !== NULL && $value !== '' ? (float) $value : NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function getStatus(): string {
    return $this->get('status')->value ?? 'draft';
  }

  /**
   * {@inheritdoc}
   */
  public function getConfidenceLevel(): string {
    return $this->get('confidence_level')->value ?? 'medium';
  }

  /**
   * {@inheritdoc}
   */
  public function getStartDate(): ?int {
    $value = $this->get('start_date')->value;
    return $value !== NULL ? (int) $value : NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function getEndDate(): ?int {
    $value = $this->get('end_date')->value;
    return $value !== NULL ? (int) $value : NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function canAutoPublish(): bool {
    return $this->getConfidenceLevel() === 'high' && $this->getStatus() !== 'rejected';
  }

  /**
   * {@inheritdoc}
   */
  public function isPubliclyVisible(): bool {
    if ($this->getStatus() !== 'published') {
      return FALSE;
    }
    $now = \Drupal::time()->getRequestTime();
    if ($this->getStartDate() && $this->getStartDate() > $now) {
      return FALSE;
    }
    if ($this->getEndDate() && $this->getEndDate() < $now) {
      return FALSE;
    }
    return TRUE;
  }

}
