<?php

class Provinsi {
    private $data = [
        ['id' => 1, 'nama_provinsi' => 'Aceh'],
        ['id' => 2, 'nama_provinsi' => 'Sumatera Utara'],
        ['id' => 3, 'nama_provinsi' => 'Jawa Barat'],
        ['id' => 4, 'nama_provinsi' => 'Jawa Tengah'],
        ['id' => 5, 'nama_provinsi' => 'Jawa Timur'],
        ['id' => 6, 'nama_provinsi' => 'Bali'],
        ['id' => 7, 'nama_provinsi' => 'DKI Jakarta'],
    ];

    public function __construct($db = null) {}

    public function getAll() {
        return $this->data;
    }

    public function getById($id) {
        foreach ($this->data as $p) {
            if ($p['id'] == $id) return $p;
        }
        return null;
    }

    public function create($nama_provinsi) { return true; }
    public function update($id, $nama_provinsi) { return true; }
    public function delete($id) { return true; }
}
?>
