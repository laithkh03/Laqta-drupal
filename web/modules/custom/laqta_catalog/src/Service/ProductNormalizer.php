<?php

namespace Drupal\laqta_catalog\Service;

use Drupal\laqta_catalog\ProductInterface;

/**
 * Normalizes product names for search and de-duplication.
 */
class ProductNormalizer {

  /**
   * Recomputes the normalized name from the product display name.
   */
  public function normalize(ProductInterface $product): void {
    $name = trim($product->getName());
    if ($name === '') {
      $product->setNormalizedName('');
      return;
    }

    $lowered = mb_strtolower($this->stripDiacritics($name));
    $no_punctuation = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $lowered);
    $collapsed = preg_replace('/\s+/u', ' ', $no_punctuation);
    $product->setNormalizedName(trim($collapsed ?? ''));
  }

  /**
   * Strips combining diacritic marks from a UTF-8 string.
   */
  protected function stripDiacritics(string $input): string {
    if (class_exists(\Normalizer::class)) {
      $decomposed = \Normalizer::normalize($input, \Normalizer::FORM_D);
      if ($decomposed !== FALSE) {
        $stripped = preg_replace('/\p{Mn}/u', '', $decomposed);
        if ($stripped !== NULL) {
          return \Normalizer::normalize($stripped, \Normalizer::FORM_C) ?: $stripped;
        }
      }
    }
    return $input;
  }

}
