<?php

require_once 'SortStrategy.php';

/**
 * Stratégie de tri par âge
 */
class SortByAge implements SortStrategy {
    public function sort(array $users): array {
        usort($users, function($a, $b) {
            return $a['age'] - $b['age'];
        });
        return $users;
    }
}
