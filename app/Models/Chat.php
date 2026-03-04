<?php

namespace App\Models;

use App\Core\Database;

class Chat
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getMessages($santriId, $guruId)
    {
        $sql = "SELECT * FROM chat_messages 
                WHERE (sender_role = 'santri' AND receiver_id = :guru_id AND sender_id = :santri_id)
                   OR (sender_role = 'guru' AND receiver_id = :santri_id AND sender_id = :guru_id)
                ORDER BY created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['santri_id' => $santriId, 'guru_id' => $guruId]);
        return $stmt->fetchAll();
    }

    public function sendMessage($data)
    {
        $sql = "INSERT INTO chat_messages (sender_id, receiver_id, sender_role, message_type, text_content, audio_path) 
                VALUES (:sender_id, :receiver_id, :sender_role, :message_type, :text_content, :audio_path)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
}
