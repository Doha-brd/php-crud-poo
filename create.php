<?php
require_once 'Database.php';
require_once 'EmployeeManager.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $database = new Database();
    $db = $database->getConnection();
    $manager = new EmployeeManager($db);

    // Appel de la méthode create()
    if ($manager->create($_POST['name'], $_POST['email'], $_POST['position'])) {
        header("Location: index.php");
        exit();
    } else {
        echo "Erreur lors de l'ajout.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Ajouter un Employé</h2>
    <form method="post">
        <div class="mb-3"><label>Nom</label><input type="text" name="name" class="form-control" required></div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
        <div class="mb-3"><label>Poste</label><input type="text" name="position" class="form-control" required></div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</body>
</html>