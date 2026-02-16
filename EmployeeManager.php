<?php
class EmployeeManager {
    private $conn;
    private $table_name = "employees";

    // Injection de dépendance (On passe la connexion au constructeur)
    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE
    public function create($name, $email, $position) {
        $query = "INSERT INTO " . $this->table_name . " (name, email, position) VALUES (:name, :email, :position)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['name' => $name, 'email' => $email, 'position' => $position]);
    }

    // READ (Tout)
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // READ (Un seul pour l'édition)
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE
    public function update($id, $name, $email, $position) {
        $query = "UPDATE " . $this->table_name . " SET name = :name, email = :email, position = :position WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['name' => $name, 'email' => $email, 'position' => $position, 'id' => $id]);
    }

    // DELETE
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['id' => $id]);
    }
}
?>