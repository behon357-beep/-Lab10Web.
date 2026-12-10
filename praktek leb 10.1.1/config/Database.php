<?php
/**
 * config/Database.php
 * Class OOP Database untuk mengelola koneksi dan operasi query MySQLi.
 * Menggantikan koneksi prosedural pada config/koneksi.php.
 */

class Database
{
    protected $host;
    protected $user;
    protected $password;
    protected $db_name;
    protected $conn;

    public function __construct()
    {
        $this->getConfig();
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->db_name);

        if ($this->conn->connect_error) {
            die('Koneksi database gagal: ' . $this->conn->connect_error);
        }

        $this->conn->set_charset('utf8mb4');
    }

    /**
     * Konfigurasi koneksi database (sesuai config/koneksi.php)
     */
    private function getConfig()
    {
        $this->host     = 'localhost';
        $this->user     = 'root';
        $this->password = '';
        $this->db_name  = 'latihan1';
    }

    /**
     * Mengembalikan objek koneksi mysqli
     */
    public function getConnection()
    {
        return $this->conn;
    }

    /**
     * Escape string untuk mencegah SQL Injection
     */
    public function escape($value)
    {
        return $this->conn->real_escape_string((string)$value);
    }

    /**
     * Eksekusi query SQL mentah
     */
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /**
     * Ambil banyak baris data dalam bentuk array asosiatif
     */
    public function fetchAll($sql)
    {
        $result = $this->query($sql);
        $rows   = [];

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }

        return $rows;
    }

    /**
     * Ambil satu baris data dalam bentuk array asosiatif
     */
    public function fetchOne($sql)
    {
        $result = $this->query($sql);

        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }

        return null;
    }

    /**
     * Ambil satu baris dari tabel berdasarkan kondisi WHERE
     */
    public function get($table, $where = null)
    {
        $table = $this->escape($table);
        $sql   = "SELECT * FROM `{$table}`";

        if ($where) {
            $sql .= " WHERE {$where}";
        }

        $sql .= " LIMIT 1";

        return $this->fetchOne($sql);
    }

    /**
     * Insert data array asosiatif ke dalam tabel
     */
    public function insert($table, array $data)
    {
        if (empty($data)) {
            return false;
        }

        $table   = $this->escape($table);
        $columns = [];
        $values  = [];

        foreach ($data as $key => $val) {
            $columns[] = "`" . $this->escape($key) . "`";
            if ($val === null) {
                $values[] = "NULL";
            } else {
                $values[] = "'" . $this->escape($val) . "'";
            }
        }

        $colStr = implode(', ', $columns);
        $valStr = implode(', ', $values);
        $sql    = "INSERT INTO `{$table}` ({$colStr}) VALUES ({$valStr})";

        return $this->query($sql);
    }

    /**
     * Update data pada tabel berdasarkan kondisi WHERE
     */
    public function update($table, array $data, $where)
    {
        if (empty($data) || empty($where)) {
            return false;
        }

        $table = $this->escape($table);
        $sets  = [];

        foreach ($data as $key => $val) {
            $col = "`" . $this->escape($key) . "`";
            if ($val === null) {
                $sets[] = "{$col} = NULL";
            } else {
                $sets[] = "{$col} = '" . $this->escape($val) . "'";
            }
        }

        $setStr = implode(', ', $sets);
        $sql    = "UPDATE `{$table}` SET {$setStr} WHERE {$where}";

        return $this->query($sql);
    }

    /**
     * Hapus data dari tabel berdasarkan kondisi WHERE
     */
    public function delete($table, $where)
    {
        if (empty($where)) {
            return false;
        }

        $table = $this->escape($table);
        $sql   = "DELETE FROM `{$table}` WHERE {$where}";

        return $this->query($sql);
    }

    /**
     * Hitung jumlah baris pada tabel
     */
    public function count($table, $where = '')
    {
        $table = $this->escape($table);
        $sql   = "SELECT COUNT(*) AS total FROM `{$table}`";

        if ($where !== '') {
            $sql .= " {$where}";
        }

        $row = $this->fetchOne($sql);
        return (int)($row['total'] ?? 0);
    }

    /**
     * Hitung total penjumlahan kolom atau ekspresi pada tabel
     */
    public function sum($table, $column, $where = '')
    {
        $table = $this->escape($table);
        $sql   = "SELECT SUM({$column}) AS total FROM `{$table}`";

        if ($where !== '') {
            $sql .= " {$where}";
        }

        $row = $this->fetchOne($sql);
        return (float)($row['total'] ?? 0);
    }

    // ===== TAMBAHAN PRAKTIKUM 11 (mulai dari sini) =====

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    /**
     * Ambil seluruh data user (tanpa password_hash) untuk halaman admin
     */
    public function getAllUsers()
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, role FROM users ORDER BY id ASC"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $rows   = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    // ===== TAMBAHAN PRAKTIKUM 11 (sampai sini) =====
}