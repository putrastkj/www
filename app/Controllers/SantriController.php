<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Middleware\AuthMiddleware;

use App\Models\Setoran;

class SantriController extends Controller
{
    private $setoranModel;

    public function __construct()
    {
        AuthMiddleware::role('santri');
        $this->setoranModel = new Setoran();
    }

    public function dashboard()
    {
        $stats = $this->setoranModel->getStats($_SESSION['user_id']);
        $history = $this->setoranModel->getBySantri($_SESSION['user_id']);
        // Only show top 3 for dashboard
        $recent = array_slice($history, 0, 3);

        $this->view('santri/dashboard', [
            'title' => 'Dashboard Santri',
            'stats' => $stats,
            'recent' => $recent
        ], 'mobile');
    }

    public function portfolio()
    {
        $history = $this->setoranModel->getBySantri($_SESSION['user_id']);
        $stats = $this->setoranModel->getStats($_SESSION['user_id']);
        $this->view('santri/portfolio', [
            'title' => 'Portfolio Hafalan',
            'history' => $history,
            'stats' => $stats
        ], 'mobile');
    }

    public function setoran()
    {
        $this->view('santri/setoran', ['title' => 'Setoran Hafalan'], 'mobile');
    }

    public function submitSetoran()
    {
        $surah = $_POST['surah_number'];
        $from = $_POST['ayat_from'];
        $to = $_POST['ayat_to'];
        $audio = $_FILES['audio'];

        $filename = uniqid() . '.webm';
        $uploadPath = dirname(__DIR__, 2) . '/public/uploads/audio/' . $filename;

        if (move_uploaded_file($audio['tmp_name'], $uploadPath)) {
            $db = \App\Core\Database::getInstance()->getConnection();
            $sql = "INSERT INTO setoran (santri_id, surah_number, ayat_from, ayat_to, audio_path, mode, status) 
                    VALUES (?, ?, ?, ?, ?, 'online_audio', 'pending')";
            $stmt = $db->prepare($sql);
            $stmt->execute([$_SESSION['user_id'], $surah, $from, $to, $filename]);

            $this->redirect('/santri/dashboard?success=1');
        } else {
            die("Failed to upload audio.");
        }
    }
}
