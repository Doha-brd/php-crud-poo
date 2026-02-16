<?php
require_once 'Database.php';
require_once 'EmployeeManager.php';

if (isset($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    $manager = new EmployeeManager($db);

    $manager->delete($_GET['id']);
}

header("Location: index.php");
exit();
?>