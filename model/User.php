<?php

class User {
    private $users = [
        [
            'id' => 1,
            'nama' => 'Administrator',
            'username' => 'admin',
            'password' => 'admin123',
            'role' => 'admin',
            'created_at' => '2023-01-01 10:00:00'
        ],
        [
            'id' => 2,
            'nama' => 'Pegawai Satu',
            'username' => 'pegawai',
            'password' => 'user123',
            'role' => 'pegawai',
            'created_at' => '2023-01-02 11:00:00'
        ]
    ];

    public function __construct($db = null) {
        // DB tidak digunakan dalam mode dummy
    }

    public function login($username, $password) {
        foreach ($this->users as $user) {
            if ($user['username'] === $username && $user['password'] === $password) {
                return $user;
            }
        }
        return false;
    }

    public function getAll() {
        return $this->users;
    }

    public function getById($id) {
        foreach ($this->users as $user) {
            if ($user['id'] == $id) return $user;
        }
        return null;
    }

    public function create($nama, $username, $password, $role) {
        return true; // Mock success
    }

    public function update($id, $nama, $username, $role, $password = null) {
        return true; // Mock success
    }

    public function delete($id) {
        return true; // Mock success
    }
}
?>
