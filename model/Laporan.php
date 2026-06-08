<?php

class Laporan {
    public function __construct($db = null) {}

    public function logAktivitas($user_id, $aktivitas) {
        if (!isset($_SESSION['dummy_logs'])) $_SESSION['dummy_logs'] = [];
        $_SESSION['dummy_logs'][] = [
            'nama' => $_SESSION['nama'] ?? 'User',
            'aktivitas' => $aktivitas,
            'waktu' => date('Y-m-d H:i:s')
        ];
        return true;
    }

    public function getLogs() {
        $logs = $_SESSION['dummy_logs'] ?? [];
        return array_reverse($logs);
    }

    public function getStats() {
        return [
            'users' => 2,
            'provinsi' => 7,
            'capaian' => count($_SESSION['dummy_capaian'] ?? [])
        ];
    }
}
?>
