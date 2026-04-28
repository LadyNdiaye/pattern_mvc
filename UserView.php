<?php

require_once 'UserObserver.php';

/**
 * Vue UserView
 * Affiche les utilisateurs et implémente UserObserver
 */
class UserView implements UserObserver {
    /** @var array Liste des utilisateurs à afficher */
    private array $users = [];

    /**
     * Mise à jour via le pattern Observateur
     */
    public function update(array $users): void {
        $this->users = $users;
    }

    /**
     * Affiche le formulaire d'ajout d'utilisateur
     */
    public function renderForm(): void {
        ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="name" class="form-label">Nom</label>
                <input type="text" class="form-control" id="name" name="name" required placeholder="Entrez un nom">
            </div>
            <div class="mb-3">
                <label for="age" class="form-label">Âge</label>
                <input type="number" class="form-control" id="age" name="age" required min="1" max="150" placeholder="Entrez un âge">
            </div>
            <button type="submit" name="action" value="add" class="btn btn-primary">
                Ajouter l'utilisateur
            </button>
        </form>
        <?php
    }

    /**
     * Affiche les boutons de tri
     */
    public function renderSortButtons(): void {
        ?>
        <div class="mb-3">
            <button type="submit" name="action" value="sort_name" class="btn btn-outline-secondary me-2">
                Trier par nom
            </button>
            <button type="submit" name="action" value="sort_age" class="btn btn-outline-secondary">
                Trier par âge
            </button>
        </div>
        <?php
    }

    /**
     * Affiche la liste des utilisateurs
     */
    public function renderUsers(): void {
        if (empty($this->users)) {
            echo '<p class="text-muted">Aucun utilisateur pour le moment.</p>';
            return;
        }
        ?>
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Âge</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($this->users as $index => $user): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['age']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
    }

    /**
     * Affiche la page complète
     */
    public function render(): void {
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Gestion des utilisateurs</title>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
        </head>
        <body class="bg-light">
            <div class="container mt-5">
                <h1 class="mb-4">Gestion des utilisateurs</h1>

                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Ajouter un utilisateur</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <?php $this->renderForm(); ?>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0">Liste des utilisateurs</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <?php $this->renderSortButtons(); ?>
                        </form>
                        <?php $this->renderUsers(); ?>
                    </div>
                </div>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        </body>
        </html>
        <?php
    }
}
