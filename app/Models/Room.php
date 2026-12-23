<?php
namespace App\Models;

use App\Config\Database;

class Room {
    private $conn;
    private $table_name = "rooms";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAllRooms() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY block, floor, room_number";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    
    public function getRoomById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function createRoom($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (block, floor, room_number, capacity, type, price_per_month, status) 
                  VALUES (:block, :floor, :room_number, :capacity, :type, :price_per_month, :status)";
                  
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":block", $data['block']);
        $stmt->bindParam(":floor", $data['floor']);
        $stmt->bindParam(":room_number", $data['room_number']);
        $stmt->bindParam(":capacity", $data['capacity']);
        $stmt->bindParam(":type", $data['type']);
        $stmt->bindParam(":price_per_month", $data['price_per_month']);
        $stmt->bindParam(":status", $data['status']);

        try {
            return $stmt->execute();
        } catch (\PDOException $e) {
            return false;
        }
    }
    
    public function deleteRoom($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
?>
