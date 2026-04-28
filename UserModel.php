<?php

require_once 'UserObserver.php';
require_once 'SortStrategy.php';

/**
 * Modèle UserModel
 * Gère la liste des utilisateurs et notifie les observateurs
 */
class UserModel {
    /** @var array Liste des utilisateurs */
    private array $users = [];

    /** @var UserObserver[] Liste des observateurs */
    private array $observers = [];

    /** @var SortStrategy|null Stratégie de tri courante */
    private ?SortStrategy $sortStrategy = null;

    /**
     * Ajoute un observateur
     */
    public function addObserver(UserObserver $observer): void {
        $this->observers[] = $observer;
    }

    /**
     * Notifie tous les observateurs
     */
    private function notifyObservers(): void {
        foreach ($this->observers as $observer) {
            $observer->update($this->users);
        }
    }

    /**
     * Définit la stratégie de tri
     */
    public function setSortStrategy(SortStrategy $strategy): void {
        $this->sortStrategy = $strategy;
    }

    /**
     * Ajoute un utilisateur
     * @param string $name Nom de l'utilisateur
     * @param int $age Âge de l'utilisateur
     */
    public function addUser(string $name, int $age): void {
        $this->users[] = ['name' => $name, 'age' => $age];
        $this->notifyObservers();
    }

    /**
     * Trie les utilisateurs avec la stratégie courante
     */
    public function sortUsers(): void {
        if ($this->sortStrategy !== null) {
            $this->users = $this->sortStrategy->sort($this->users);
            $this->notifyObservers();
        }
    }

    /**
     * Retourne la liste des utilisateurs
     */
    public function getUsers(): array {
        return $this->users;
    }
}
