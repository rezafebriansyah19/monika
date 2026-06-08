<?php

class Capaian {
    public function __construct($db = null) {
        if (!isset($_SESSION['dummy_capaian'])) {
            $_SESSION['dummy_capaian'] = [
                [
                    'id' => 1,
                    'user_id' => 2,
                    'nama' => 'Pegawai Satu',
                    'provinsi_id' => 3,
                    'nama_provinsi' => 'Jawa Barat',
                    'kriteria1' => 80,
                    'kriteria2' => 75,
                    'kriteria3' => 90,
                    'created_at' => date('Y-m-d H:i:s')
                ]
            ];
        }
    }

    public function getAllWithDetails() {
        return $_SESSION['dummy_capaian'];
    }

    public function getByUserId($user_id) {
        $res = [];
        foreach ($_SESSION['dummy_capaian'] as $c) {
            if ($c['user_id'] == $user_id) $res[] = $c;
        }
        return $res;
    }

    public function getById($id) {
        foreach ($_SESSION['dummy_capaian'] as $c) {
            if ($c['id'] == $id) return $c;
        }
        return null;
    }

    public function create($user_id, $provinsi_id, $k1 = 0, $k2 = 0, $k3 = 0) {
        $id = count($_SESSION['dummy_capaian']) + 1;
        
        // Get Prov Name
        $provNames = [1 => 'Aceh', 2 => 'Sumatera Utara', 3 => 'Jawa Barat', 4 => 'Jawa Tengah', 5 => 'Jawa Timur', 6 => 'Bali', 7 => 'DKI Jakarta'];
        
        $new = [
            'id' => $id,
            'user_id' => $user_id,
            'nama' => $_SESSION['nama'] ?? 'User',
            'provinsi_id' => $provinsi_id,
            'nama_provinsi' => $provNames[$provinsi_id] ?? 'Provinsi',
            'kriteria1' => $k1,
            'kriteria2' => $k2,
            'kriteria3' => $k3,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $_SESSION['dummy_capaian'][] = $new;
        return $id;
    }

    public function updateKriteria($id, $field, $value) {
        foreach ($_SESSION['dummy_capaian'] as &$c) {
            if ($c['id'] == $id) {
                $c[$field] = $value;
                return true;
            }
        }
        return false;
    }

    public function updateAll($id, $k1, $k2, $k3) {
        foreach ($_SESSION['dummy_capaian'] as &$c) {
            if ($c['id'] == $id) {
                $c['kriteria1'] = $k1;
                $c['kriteria2'] = $k2;
                $c['kriteria3'] = $k3;
                return true;
            }
        }
        return false;
    }

    public function getNationalStats() {
        return ['avg_k1' => 75.5, 'avg_k2' => 82.0, 'avg_k3' => 78.5];
    }
}
?>
