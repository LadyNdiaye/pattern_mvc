<?php

require_once 'UserModel.php';
require_once 'UserView.php';
require_once 'SortByName.php';
require_once 'SortByAge.php';

/**
 * Contrôleur UserController
 * Gère les interactions entre la vue et le modèle
 */
class UserController {
    private UserModel $model;
    private UserView $view;

    public function __construct(UserModel $model, UserView $view) {
        $this->model = $model;
        $this->view  = $view;

        // Enregistre la vue comme observateur du modèle
        $this->model->addObserver($this->view);
    }

    /**
     * Traite les actions POST
     */
    public function handleRequest(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'add') {
                $name = trim($_POST['name'] ?? '');
                $age  = (int)($_POST['age'] ?? 0);
                if ($name !== '' && $age > 0) {
                    $this->model->addUser($name, $age);
                }
            } elseif ($action === 'sort_name') {
                $this->model->setSortStrategy(new SortByName());
                $this->model->sortUsers();
            } elseif ($action === 'sort_age') {
                $this->model->setSortStrategy(new SortByAge());
                $this->model->sortUsers();
            }
        }

        // Synchronise la vue avec l'état courant du modèle
        $this->view->update($this->model->getUsers());
    }

    /**
     * Affiche la vue
     */
    public function render(): void {
        $this->view->render();
    }
}
