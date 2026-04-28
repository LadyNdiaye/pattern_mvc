<?php

require_once 'SortStrategy.php';

/**
 * Stratégie de tri par nom
 */
class SortByName implements SortStrategy {
    public function sort(array $users): array {
        usort($users, function($a, $b) {
            return strcmp($a['name'], $b['name']);
        });
        return $users;
    }
}
