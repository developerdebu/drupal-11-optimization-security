<?php

namespace Drupal\my_custom_module\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\node\Entity\Node;

/**
 * @Block(
 *   id = "content_list_block",
 *   admin_label = @Translation("Content List Block")
 * )
 */
class ContentListBlock extends BlockBase {
  public function build() {
    $nodes = Node::loadMultiple();
    $items = [];

    foreach ($nodes as $node) {
      $items[] = $node->label();
    }

    return [
      '#theme' => 'item_list',
      '#items' => $items,
    ];
  }
}
