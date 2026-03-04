<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Middleware\AuthMiddleware;
use App\Core\Database;

class GuruController extends Controller
{
    protected $db;

    public function __construct()
    {
        AuthMiddleware::role('guru');
        $this->db = Database::getInstance()->getConnection();
    }

    public function worklist()
    {
        $sql = "SELECT s.*, u.full_name as santri_name 
                FROM setoran s 
                JOIN users u ON s.santri_id = u.id 
                WHERE s.status = 'pending' AND s.mode = 'online_audio'
                ORDER BY s.submitted_at ASC";
        $worklist = $this->db->query($sql)->fetchAll();

        $this->view('guru/worklist', ['title' => 'Antrian Setoran', 'worklist' => $worklist], 'mobile');
    }

    public function review($id)
    {
        $sql = "SELECT s.*, u.full_name as santri_name 
                FROM setoran s 
                JOIN users u ON s.santri_id = u.id 
                WHERE s.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $setoran = $stmt->fetch();

        $this->view('guru/review', ['title' => 'Review Setoran', 'setoran' => $setoran], 'mobile');
    }

    public function submitReview($id)
    {
        $decision = $_POST['decision']; // reviewed_lulus or reviewed_ulang
        $summary = $_POST['summary_text'] ?? '';

        // Start transaction
        $this->db->beginTransaction();
        try {
            // Update setoran status
            $stmt = $this->db->prepare("UPDATE setoran SET status = :status WHERE id = :id");
            $stmt->execute(['status' => $decision, 'id' => $id]);

            // Save feedback
            $stmt = $this->db->prepare("INSERT INTO setoran_feedback (setoran_id, guru_id, summary_text, decision) VALUES (?, ?, ?, ?)");
            $stmt->execute([$id, $_SESSION['user_id'], $summary, $decision]);

            // Marks logic would go here if implemented in the form

            $this->db->commit();
            $this->redirect('/guru/worklist?success=1');
        } catch (\Exception $e) {
            $this->db->rollBack();
            die("Error: " . $e->getMessage());
        }
    }

    public function offline()
    {
        // Fetch santris for the halaqah
        $sql = "SELECT u.id, u.full_name FROM users u WHERE u.role = 'santri' AND u.is_active = 1";
        $santris = $this->db->query($sql)->fetchAll();
        $this->view('guru/offline', ['title' => 'Setoran Offline', 'santris' => $santris], 'mobile');
    }

    public function submitOffline()
    {
        $data = [
            'santri_id' => $_POST['santri_id'],
            'guru_id' => $_SESSION['user_id'],
            'surah_number' => $_POST['surah_number'],
            'ayat_from' => $_POST['ayat_from'],
            'ayat_to' => $_POST['ayat_to'],
            'mode' => 'offline_tatapmuka',
            'status' => $_POST['status'], // reviewed_lulus or reviewed_ulang
            'offline_at' => date('Y-m-d H:i:s'),
            'created_by_guru_id' => $_SESSION['user_id']
        ];

        $sql = "INSERT INTO setoran (santri_id, guru_id, surah_number, ayat_from, ayat_to, mode, status, offline_at, created_by_guru_id) 
                VALUES (:santri_id, :guru_id, :surah_number, :ayat_from, :ayat_to, :mode, :status, :offline_at, :created_by_guru_id)";
        $stmt = $this->db->prepare($sql);
        if ($stmt->execute($data)) {
            $this->redirect('/guru/worklist?offline_success=1');
        } else {
            die("Failed to save offline setoran.");
        }
    }
}
