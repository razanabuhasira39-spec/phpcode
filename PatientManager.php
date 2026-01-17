<?php
include_once __DIR__ . '/../config/Database.php';

class PatientManager {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function addPatient($patient) {
        $query = "INSERT INTO patients (name, email, password, phone) 
                  VALUES (:name, :email, :password, :phone)";
        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':name', $patient->name);
        $stmt->bindParam(':email', $patient->email);
        $stmt->bindParam(':password', $patient->password);
        $stmt->bindParam(':phone', $patient->phone);

        return $stmt->execute();
    }
}
?>