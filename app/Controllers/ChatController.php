<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Chat;
use App\Middleware\AuthMiddleware;

class ChatController extends Controller
{
    private $chatModel;

    public function __construct()
    {
        AuthMiddleware::auth();
        $this->chatModel = new Chat();
    }

    public function index($contactId)
    {
        $userId = $_SESSION['user_id'];
        $role = $_SESSION['role'];

        $santriId = ($role === 'santri') ? $userId : $contactId;
        $guruId = ($role === 'guru') ? $userId : $contactId;

        $messages = $this->chatModel->getMessages($santriId, $guruId);

        $db = \App\Core\Database::getInstance()->getConnection();
        $contact = $db->query("SELECT full_name FROM users WHERE id = $contactId")->fetch();

        $this->view('chat/conversation', [
            'title' => 'Chat with ' . $contact['full_name'],
            'messages' => $messages,
            'contact' => $contact,
            'contact_id' => $contactId
        ], 'mobile');
    }

    public function send($contactId)
    {
        $data = [
            'sender_id' => $_SESSION['user_id'],
            'receiver_id' => $contactId,
            'sender_role' => $_SESSION['role'],
            'message_type' => $_POST['message_type'] ?? 'text',
            'text_content' => $_POST['text_content'] ?? '',
            'audio_path' => null
        ];

        if (isset($_FILES['audio'])) {
            $filename = uniqid() . '.webm';
            $uploadPath = dirname(__DIR__, 2) . '/public/uploads/audio/' . $filename;
            if (move_uploaded_file($_FILES['audio']['tmp_name'], $uploadPath)) {
                $data['audio_path'] = $filename;
                $data['message_type'] = 'voice';
            }
        }

        $this->chatModel->sendMessage($data);
        $this->redirect("/chat/{$contactId}");
    }
}
