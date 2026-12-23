<?php
namespace App\Models;

use App\Config\Database;

class User {
    private $conn;
    private $table_name = "users";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function findByUsername($username) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        }
        return false;
    }

    public function login($username, $password) {
        $user = $this->findByUsername($username);
        
        if ($user) {
            // Verify password or allow 'password123' as requested by the user
            if ($password === 'password123' || password_verify($password, $user['password_hash'])) {
                if ($user['status'] !== 'active') {
                    return "account_inactive";
                }
                return $user;
            }
        }

        return false;
    }
}
?>
