<?php
namespace App\Controllers;

require_once __DIR__ . '/../Config/Database.php';

class ApiController {
    private $db;

    public function __construct() {
        $this->db = (new \App\Config\Database())->getConnection();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function getNotifications() {
        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['superadmin', 'warden'])) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }

        $stmt_count = $this->db->query("SELECT COUNT(*) as count, MAX(id) as max_id FROM leaves WHERE status = 'pending'");
        $row = $stmt_count->fetch(\PDO::FETCH_ASSOC);
        $pending_count = $row['count'];
        $max_id = $row['max_id'] ? $row['max_id'] : 0;

        $stmt_leaves = $this->db->query("SELECT l.id, l.created_at, s.first_name, s.last_name FROM leaves l JOIN students s ON l.student_id = s.id WHERE l.status = 'pending' ORDER BY l.created_at DESC LIMIT 5");
        $pending_leaves = $stmt_leaves->fetchAll(\PDO::FETCH_ASSOC);

        // Format the dates
        foreach ($pending_leaves as &$leave) {
            $leave['formatted_date'] = date('d M Y, h:i A', strtotime($leave['created_at']));
        }

        header('Content-Type: application/json');
        echo json_encode([
            'count' => $pending_count,
            'latest_id' => $max_id,
            'leaves' => $pending_leaves
        ]);
    }
}
