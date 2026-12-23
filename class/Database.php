<?php

class Database
{
    protected $conn;

    public function __construct($dbName = null)
    {
        require __DIR__ . '/../config.php';
        $targetDb = $dbName ?? $config["db_name"];

        try {
            $this->conn = new mysqli(
                $config["host"],
                $config["username"],
                $config["password"],
                $targetDb
            );
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function getConnection()
    {
        return $this->conn;
    }

    public function prepare($sql)
    {
        return $this->conn->prepare($sql);
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users ORDER BY id DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // === METHOD PENGAYAAN: ARTIKEL ===
    public function getAllArtikel()
    {
        $result = $this->conn->query("SELECT * FROM artikel ORDER BY id_artikel DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM artikel WHERE id_artikel = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data;
    }

    public function insertArtikel($judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $judul, $kategori, $status, $tag, $isi);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function updateArtikel($id, $judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, kategori = ?, status = ?, tag = ?, isi = ? WHERE id_artikel = ?");
        $stmt->bind_param("sssssi", $judul, $kategori, $status, $tag, $isi, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id_artikel = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // === METHOD PENGAYAAN: KATEGORI ===
    public function getAllKategori()
    {
        $result = $this->conn->query("SELECT * FROM kategori ORDER BY id_kategori DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getKategoriById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM kategori WHERE id_kategori = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $data;
    }

    public function insertKategori($namaKategori, $keterangan)
    {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama_kategori, keterangan) VALUES (?, ?)");
        $stmt->bind_param("ss", $namaKategori, $keterangan);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function updateKategori($id, $namaKategori, $keterangan)
    {
        $stmt = $this->conn->prepare("UPDATE kategori SET nama_kategori = ?, keterangan = ? WHERE id_kategori = ?");
        $stmt->bind_param("ssi", $namaKategori, $keterangan, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
    // === METHOD PRAKTIKUM 11: AUTENTIKASI ===
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc() ?: null;
        $stmt->close();
        return $user;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // === METHOD PRAKTIKUM 12: REST API ARTIKEL ===
    public function getAllArticles()
    {
        $sql = "SELECT id_artikel AS id, judul, kategori, status, isi, created_at 
                FROM artikel ORDER BY id_artikel DESC";
        $result = $this->conn->query($sql);
        $data = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function articleExists($id)
    {
        $stmt = $this->conn->prepare("SELECT id_artikel FROM artikel WHERE id_artikel = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $exists = (bool) $res->fetch_assoc();
        $stmt->close();
        return $exists;
    }

    public function createArticle($judul, $isi, $kategori = 'Umum', $status = 'Publish', $tag = '')
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssss", $judul, $kategori, $status, $tag, $isi);
        if ($stmt->execute()) {
            $insertId = $stmt->insert_id;
            $stmt->close();
            return $insertId;
        }
        $stmt->close();
        return false;
    }

    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id_artikel = ?"
        );
        $stmt->bind_param("ssi", $judul, $isi, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id_artikel = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // === METHOD PRAKTIKUM 13: PAGINATION & PENCARIAN ARTIKEL AJAX ===
    public function getArticlesPaginated($keyword = '', $page = 1, $perPage = 10)
    {
        $page = max(1, (int) $page);
        $perPage = max(1, min(50, (int) $perPage));
        $offset = ($page - 1) * $perPage;
        $like = '%' . $keyword . '%';

        // 1. Hitung total data yang cocok
        $countSql = "SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ?";
        $countStmt = $this->conn->prepare($countSql);
        $countStmt->bind_param("s", $like);
        $countStmt->execute();
        $countResult = $countStmt->get_result();
        $total = (int) ($countResult->fetch_assoc()['total'] ?? 0);
        $countStmt->close();

        // 2. Ambil data sesuai halaman (LIMIT & OFFSET)
        $dataSql = "SELECT id_artikel AS id, judul, kategori, status, isi, created_at
                    FROM artikel
                    WHERE judul LIKE ?
                    ORDER BY id_artikel DESC
                    LIMIT ? OFFSET ?";
        $dataStmt = $this->conn->prepare($dataSql);
        $dataStmt->bind_param("sii", $like, $perPage, $offset);
        $dataStmt->execute();
        $result = $dataStmt->get_result();

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        $dataStmt->close();

        $totalPages = (int) ceil($total / $perPage);

        return [
            'items' => $items,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => $totalPages
            ]
        ];
    }
    public function close()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}