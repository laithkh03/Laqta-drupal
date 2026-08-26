<?php

namespace Drupal\laqta_catalog\Entity;

use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityChangedTrait;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\laqta_catalog\BrandInterface;

/**
 * Defines the Laqta brand entity.
 *
 * @ContentEntityType(
 *   id = "laqta_brand",
 *   label = @Translation("Brand"),
 *   label_collection = @Translation("Brands"),
 *   label_singular = @Translation("brand"),
 *   label_plural = @Translation("brands"),
 *   label_count = @PluralTranslation(
 *     singular = "@count brand",
 *     plural = "@count brands"
 *   ),
 *   handlers = {
 *     "access" = "Drupal\laqta_catalog\BrandAccessControlHandler",
 *     "list_builder" = "Drupal\laqta_catalog\BrandListBuilder",
 *     "form" = {
 *       "add" = "Drupal\laqta_catalog\Form\BrandForm",
 *       "edit" = "Drupal\laqta_catalog\Form\BrandForm",
 *       "delete" = "Drupal\Core\Entity\ContentEntityDeleteForm"
 *     },
 *     "route_provider" = {
 *       "html" = "Drupal\Core\Entity\Routing\AdminHtmlRouteProvider"
 *     },
 *     "views_data" = "Drupal\views\EntityViewsData"
 *   },
 *   base_table = "laqta_brand",
 *   admin_permission = "administer laqta catalog",
 *   entity_keys = {
 *     "id" = "id",
 *     "uuid" = "uuid",
 *     "label" = "name",
 *     "langcode" = "langcode"
 *   },
 *   links = {
 *     "canonical" = "/admin/laqta/brands/{laqta_brand}",
 *     "add-form" = "/admin/laqta/brands/add",
 *     "edit-form" = "/admin/laqta/brands/{laqta_brand}/edit",
 *     "delete-form" = "/admin/laqta/brands/{laqta_brand}/delete",
 *     "collection" = "/admin/laqta/brands"
 *   }
 * )
 */
class Brand extends ContentEntityBase implements BrandInterface {

  use EntityChangedTrait;

  /**
   * {@inheritdoc}
   */
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type) {
    $fields = parent::baseFieldDefinitions($entity_type);

    $fields['name'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Name'))
      ->setRequired(TRUE)
      ->setSetting('max_length', 255)
      ->setDisplayOptions('form', [
        'type' => 'string_textfield',
        'weight' => 0,
      ])
      ->setDisplayOptions('view', [
        'label' => 'inline',
        'type' => 'string',
        'weight' => 0,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['name_ar'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Arabic name'))
      ->setSetting('max_length', 255)
      ->setDisplayOptions('form', [
        'type' => 'string_textfield',
        'weight' => 1,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['logo'] = BaseFieldDefinition::create('uri')
      ->setLabel(t('Logo URL'))
      ->setDisplayOptions('form', [
        'type' => 'uri',
        'weight' => 2,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['status'] = BaseFieldDefinition::create('list_string')
      ->setLabel(t('Status'))
      ->setRequired(TRUE)
      ->setDefaultValue('active')
      ->setSetting('allowed_values', [
        'active' => 'Active',
        'inactive' => 'Inactive',
      ])
      ->setDisplayOptions('form', [
        'type' => 'options_select',
        'weight' => 3,
      ])
      ->setDisplayOptions('view', [
        'label' => 'inline',
        'type' => 'list_default',
        'weight' => 3,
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
   * {@inheritdoc}
   */
  public function getName(): string {
    return $this->get('name')->value ?? '';
  }

  /**
   * {@inheritdoc}
   */
  public function setName(string $name): BrandInterface {
    $this->set('name', $name);
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function getStatus(): string {
    return $this->get('status')->value ?? 'inactive';
  }

}
