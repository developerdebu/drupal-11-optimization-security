<?php

namespace Drupal\my_custom_module\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;

class UserController {
  public function getUsers() {
    $users = \Drupal::entityTypeManager()
      ->getStorage('user')
      ->loadMultiple();

    $data = [];
    foreach ($users as $user) {
      $data[] = [
        'id' => $user->id(),
        'name' => $user->getAccountName(),
        'mail' => $user->getEmail(),
      ];
    }

    return new JsonResponse($data);
  }
}
