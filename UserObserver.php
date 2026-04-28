<?php

/**
 * Interface UserObserver
 * Modèle de conception Observateur
 */
interface UserObserver {
    /**
     * Méthode appelée lors d'une mise à jour
     * @param array $users Liste des utilisateurs
     */
    public function update(array $users): void;
}
