<?php
include_once __DIR__ . '/../config/Database.php';

class AuthController {
    private $db;
    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function login($email, $password) {
        if (!$this->db) return false;
        $query = "SELECT * FROM users WHERE email = :email AND password = :password LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function registerPatient($name, $email, $password, $phone) {
        if (!$this->db) return false;
        try {
            // إضافة للمرضى
            $q1 = "INSERT INTO patients (name, email, password, phone) VALUES (:name, :email, :password, :phone)";
            $stmt1 = $this->db->prepare($q1);
            $stmt1->execute([':name'=>$name, ':email'=>$email, ':password'=>$password, ':phone'=>$phone]);
            
            // إضافة لجدول المستخدمين ليتمكن من الدخول
            $q2 = "INSERT INTO users (email, password) VALUES (:email, :password)";
            $stmt2 = $this->db->prepare($q2);
            $stmt2->execute([':email'=>$email, ':password'=>$password]);
            
            return true;
        } catch (Exception $e) { return false; }
    }
}
?>