<?php

namespace App\Models;

use App\Core\Database;

class Setoran
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getBySantri($santriId)
    {
        $sql = "SELECT s.*, u.full_name as guru_name, qs.name_id as surah_name
                FROM setoran s
                LEFT JOIN users u ON s.guru_id = u.id
                LEFT JOIN quran_surahs qs ON s.surah_number = qs.id
                WHERE s.santri_id = :santri_id
                ORDER BY s.submitted_at DESC, s.offline_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['santri_id' => $santriId]);
        return $stmt->fetchAll();
    }

    public function getStats($santriId)
    {
        $sql = "SELECT 
                    COUNT(CASE WHEN status = 'reviewed_lulus' THEN 1 END) as total_lulus,
                    COUNT(CASE WHEN status = 'pending' THEN 1 END) as total_pending,
                    COUNT(CASE WHEN mode = 'online_audio' THEN 1 END) as total_online,
                    COUNT(CASE WHEN mode = 'offline_tatapmuka' THEN 1 END) as total_offline
                FROM setoran WHERE santri_id = :santri_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['santri_id' => $santriId]);
        $res = $stmt->fetch();

        // Calculate sisa target (example: target is 30 Juz = ~600 pages/setorans)
        // For simplicity, let's say target is 100 successful setorans
        $target = 100;
        $res['sisa_target'] = max(0, $target - $res['total_lulus']) . " Setoran";

        // Calculate badges (basic logic)
        $badges = 0;
        if ($res['total_lulus'] >= 1)
            $badges++;
        if ($res['total_lulus'] >= 10)
            $badges++;
        if ($res['total_lulus'] >= 50)
            $badges++;
        if ($res['total_online'] >= 5)
            $badges++;

        $res['badges_unlocked'] = $badges . " Unlocked";

        return $res;
    }
}
