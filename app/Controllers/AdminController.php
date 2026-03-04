<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Middleware\AuthMiddleware;

class AdminController extends Controller
{
    private $userModel;

    public function __construct()
    {
        AuthMiddleware::role('admin');
        $this->userModel = new User();
    }

    public function dashboard()
    {
        $this->view('admin/dashboard', ['title' => 'Admin Dashboard']);
    }

    public function users()
    {
        // Simple user listing
        $db = \App\Core\Database::getInstance()->getConnection();
        $users = $db->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
        $this->view('admin/users', ['title' => 'Manajemen User', 'users' => $users]);
    }

    public function approveUser($id)
    {
        $this->userModel->update($id, ['is_active' => 1, 'approved_at' => date('Y-m-d H:i:s')]);
        $this->redirect('/admin/users');
    }

    public function halaqah()
    {
        $db = \App\Core\Database::getInstance()->getConnection();
        $halaqah = $db->query("SELECT h.*, u.full_name as guru_name FROM halaqah h JOIN users u ON h.guru_id = u.id")->fetchAll();
        $gurus = $db->query("SELECT id, full_name FROM users WHERE role = 'guru'")->fetchAll();
        $this->view('admin/halaqah', ['title' => 'Mapping Halaqah', 'halaqah' => $halaqah, 'gurus' => $gurus]);
    }

    public function cms()
    {
        $db = \App\Core\Database::getInstance()->getConnection();
        $testimonials = $db->query("SELECT * FROM testimonials")->fetchAll();
        $faqs = $db->query("SELECT * FROM faqs")->fetchAll();
        $sliders = $db->query("SELECT * FROM sliders")->fetchAll();
        $this->view('admin/cms', ['title' => 'CMS Landing Page', 'testimonials' => $testimonials, 'faqs' => $faqs, 'sliders' => $sliders]);
    }

    public function addHalaqah()
    {
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO halaqah (name, guru_id) VALUES (?, ?)");
        $stmt->execute([$_POST['name'], $_POST['guru_id']]);
        $this->redirect('/admin/halaqah?success=1');
    }

    public function exportUsers()
    {
        $users = $this->userModel->all();

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="users_hafalan_ku_' . date('Y-m-d') . '.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Username', 'Full Name', 'Role', 'Status', 'Approved At']);

        foreach ($users as $user) {
            fputcsv($output, [
                $user['id'],
                $user['username'],
                $user['full_name'],
                $user['role'],
                $user['is_active'] ? 'Active' : 'Pending',
                $user['approved_at']
            ]);
        }
        fclose($output);
        exit;
    }
}
