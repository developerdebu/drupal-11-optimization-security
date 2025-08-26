<?php

namespace Drupal\my_custom_module\Service;

use Drupal\Core\Database\Connection;

class UserService {
  protected $database;

  public function __construct(Connection $database) {
    $this->database = $database;
  }

  public function saveUser($username, $email) {
    return $this->database->insert('custom_users')
      ->fields([
        'username' => $username,
        'email' => $email,
      ])
      ->execute();
  }
}
