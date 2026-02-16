<?php
require_once 'Database.php';
require_once 'EmployeeManager.php';

// Instanciation
$database = new Database();
$db = $database->getConnection();
$manager = new EmployeeManager($db);

// Récupération des données via la méthode de la classe
$employees = $manager->getAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Employés POO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Liste des Employés CRUD</h2>
    <a href="create.php" class="btn btn-success mb-3">Ajouter</a>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Poste</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($employees as $emp): ?>
            <tr>
                <td><?= htmlspecialchars($emp['name']) ?></td>
                <td><?= htmlspecialchars($emp['email']) ?></td>
                <td><?= htmlspecialchars($emp['position']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $emp['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="delete.php?id=<?= $emp['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Sûr ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>