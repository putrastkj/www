<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Quran;

class QuranController extends Controller
{
    private $quranModel;

    public function __construct()
    {
        $this->quranModel = new Quran();
    }

    public function surah($id)
    {
        $from = $_GET['from'] ?? null;
        $to = $_GET['to'] ?? null;

        $ayahs = $this->quranModel->getAyahs($id, $from, $to);
        $this->json(['data' => $ayahs]);
    }

    public function listSurah()
    {
        $surahs = $this->quranModel->getSurahs();
        if (empty($surahs)) {
            // Trigger a single surah fetch to populate surah list if empty (conceptual)
            // Or use a static list for the 114 surahs.
            $this->json(['data' => []]);
        } else {
            $this->json(['data' => $surahs]);
        }
    }
}
