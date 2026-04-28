<?php

/**
 * Interface SortStrategy
 * Modèle de conception Stratégie
 */
interface SortStrategy {
    /**
     * Trie la liste des utilisateurs
     * @param array $users Liste des utilisateurs
     * @return array Liste triée
     */
    public function sort(array $users): array;
}
