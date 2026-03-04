<?php

namespace App\Models;

use App\Core\Database;

class Quran
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getSurahs()
    {
        $sql = "SELECT * FROM quran_surahs ORDER BY id ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function getAyahs($surahId, $from = null, $to = null)
    {
        // First check if we have ayahs locally
        $sql = "SELECT * FROM quran_ayahs WHERE surah_id = :surah_id";
        $params = ['surah_id' => $surahId];

        if ($from && $to) {
            $sql .= " AND ayah_number BETWEEN :from AND :to";
            $params['from'] = $from;
            $params['to'] = $to;
        }

        $sql .= " ORDER BY ayah_number ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $ayahs = $stmt->fetchAll();

        if (empty($ayahs)) {
            // Fetch from external API and cache if not found locally
            return $this->fetchAndCacheSurah($surahId, $from, $to);
        }

        return $ayahs;
    }

    private function fetchAndCacheSurah($surahId, $from = null, $to = null)
    {
        // Using equran.id for Indonesian translation and Arabic text
        $url = "https://equran.id/api/v2/surat/{$surahId}";
        $response = @file_get_contents($url);

        if (!$response)
            return [];

        $data = json_decode($response, true);
        if (!isset($data['data']['ayat']))
            return [];

        $surahData = $data['data'];

        // Cache Surah Info if not exists
        $stmt = $this->db->prepare("INSERT IGNORE INTO quran_surahs (id, name_ar, name_id, total_ayah) VALUES (?, ?, ?, ?)");
        $stmt->execute([$surahId, $surahData['nama'], $surahData['namaLatin'], $surahData['jumlahAyat']]);

        // Cache Ayahs
        $stmt = $this->db->prepare("INSERT IGNORE INTO quran_ayahs (surah_id, ayah_number, text_ar, text_id) VALUES (?, ?, ?, ?)");
        foreach ($surahData['ayat'] as $ayat) {
            $stmt->execute([
                $surahId,
                $ayat['nomorAyat'],
                $ayat['teksArab'],
                $ayat['teksIndonesia']
            ]);
        }

        // Return filtered ayahs from database after caching
        return $this->getAyahs($surahId, $from, $to);
    }
}
