<?php

namespace Drupal\laqta_retailer\Entity;

use Drupal\Core\Entity\ContentEntityBase;
use Drupal\Core\Entity\EntityChangedTrait;
use Drupal\Core\Entity\EntityTypeInterface;
use Drupal\Core\Field\BaseFieldDefinition;
use Drupal\laqta_retailer\RetailerInterface;

/**
 * Defines the Laqta retailer entity.
 *
 * @ContentEntityType(
 *   id = "laqta_retailer",
 *   label = @Translation("Retailer"),
 *   label_collection = @Translation("Retailers"),
 *   label_singular = @Translation("retailer"),
 *   label_plural = @Translation("retailers"),
 *   label_count = @PluralTranslation(
 *     singular = "@count retailer",
 *     plural = "@count retailers"
 *   ),
 *   handlers = {
 *     "access" = "Drupal\laqta_retailer\RetailerAccessControlHandler",
 *     "list_builder" = "Drupal\laqta_retailer\RetailerListBuilder",
 *     "form" = {
 *       "add" = "Drupal\laqta_retailer\Form\RetailerForm",
 *       "edit" = "Drupal\laqta_retailer\Form\RetailerForm",
 *       "delete" = "Drupal\Core\Entity\ContentEntityDeleteForm"
 *     },
 *     "route_provider" = {
 *       "html" = "Drupal\Core\Entity\Routing\AdminHtmlRouteProvider"
 *     },
 *     "views_data" = "Drupal\views\EntityViewsData"
 *   },
 *   base_table = "laqta_retailer",
 *   admin_permission = "administer laqta retailers",
 *   entity_keys = {
 *     "id" = "id",
 *     "uuid" = "uuid",
 *     "label" = "name",
 *     "langcode" = "langcode"
 *   },
 *   links = {
 *     "canonical" = "/admin/laqta/retailers/{laqta_retailer}",
 *     "add-form" = "/admin/laqta/retailers/add",
 *     "edit-form" = "/admin/laqta/retailers/{laqta_retailer}/edit",
 *     "delete-form" = "/admin/laqta/retailers/{laqta_retailer}/delete",
 *     "collection" = "/admin/laqta/retailers"
 *   }
 * )
 */
class Retailer extends ContentEntityBase implements RetailerInterface {

  use EntityChangedTrait;

  /**
   * {@inheritdoc}
   */
  public static function baseFieldDefinitions(EntityTypeInterface $entity_type) {
    $fields = parent::baseFieldDefinitions($entity_type);

    $fields['name'] = BaseFieldDefinition::create('string')
      ->setLabel(t('Name'))
      ->setDescription(t('The retailer storefront name.'))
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
        'weight' => 2,
      ])
      ->setDisplayOptions('view', [
        'label' => 'inline',
        'type' => 'list_default',
        'weight' => 2,
      ])
      ->setDisplayConfigurable('form', TRUE)
      ->setDisplayConfigurable('view', TRUE);

    $fields['approval_status'] = BaseFieldDefinition::create('list_string')
      ->setLabel(t('Approval status'))
      ->setRequired(TRUE)
      ->setDefaultValue('pending')
      ->setSetting('allowed_values', [
        'pending' => 'Pending approval',
        'approved' => 'Approved',
        'suspended' => 'Suspended',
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
      ->setLabel(t('Created'))
      ->setDescription(t('The time the retailer was created.'));

    $fields['changed'] = BaseFieldDefinition::create('changed')
      ->setLabel(t('Changed'))
      ->setDescription(t('The time the retailer was last edited.'));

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
  public function setName(string $name): RetailerInterface {
    $this->set('name', $name);
    return $this;
  }

  /**
   * {@inheritdoc}
   */
  public function getStatus(): string {
    return $this->get('status')->value ?? 'inactive';
  }

  /**
   * {@inheritdoc}
   */
  public function getApprovalStatus(): string {
    return $this->get('approval_status')->value ?? 'pending';
  }

  /**
   * {@inheritdoc}
   */
  public function isApproved(): bool {
    return $this->getApprovalStatus() === 'approved' && $this->getStatus() === 'active';
  }

}
