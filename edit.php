<?php
require_once 'Database.php';
require_once 'EmployeeManager.php';

// 1. Initialisation de la connexion et du Manager
$database = new Database();
$db = $database->getConnection();
$manager = new EmployeeManager($db);

$employee = null;

// 2. ÉTAPE "READ" : Récupérer les données actuelles de l'employé
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $employee = $manager->getById($id);

    // Si l'employé n'existe pas, on redirige
    if (!$employee) {
        header("Location: index.php");
        exit();
    }
}

// 3. ÉTAPE "UPDATE" : Traiter la soumission du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $position = $_POST['position'];

    if ($manager->update($id, $name, $email, $position)) {
        header("Location: index.php?status=updated");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Erreur lors de la mise à jour.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier l'employé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h3 class="mb-0">Modifier l'Employé</h3>
                </div>
                <div class="card-body">
                    <?php if ($employee): ?>
                    <form method="POST" action="edit.php">
                        <input type="hidden" name="id" value="<?= $employee['id'] ?>">

                        <div class="mb-3">
                            <label class="form-label">Nom complet</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($employee['name']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($employee['email']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Poste / Fonction</label>
                            <input type="text" name="position" class="form-control" value="<?= htmlspecialchars($employee['position']) ?>" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">Retour</a>
                            <button type="submit" class="btn btn-warning">Mettre à jour</button>
                        </div>
                    </form>
                    <?php else: ?>
                        <p class="text-danger">Employé introuvable.</p>
                        <a href="index.php" class="btn btn-primary">Retour à la liste</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>