    <?php
class Database
{
    protected $conn;

    public function __construct($database = 'users')
    {
        require __DIR__ . '/../config.php';

        $dbConfig = ($database === 'barang')
            ? $config_barang
            : $config;

        $this->conn = new mysqli(
            $dbConfig["host"],
            $dbConfig["username"],
            $dbConfig["password"],
            $dbConfig["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // =========================
    // USER
    // =========================

    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email FROM users"
        );

        if (!$result) {
            throw new RuntimeException("Gagal mengambil data user.");
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );

        if (!$stmt) {
            throw new RuntimeException("Gagal menyiapkan query.");
        }

        $stmt->bind_param("ss", $nama, $email);
        $berhasil = $stmt->execute();
        $stmt->close();

        return $berhasil;
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        if (!$stmt) {
            throw new RuntimeException("Gagal menyiapkan query.");
        }

        $stmt->bind_param("i", $id);
        $berhasil = $stmt->execute();
        $stmt->close();

        return $berhasil;
    }

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
            FROM users WHERE email = ? LIMIT 1"
        );

        if (!$stmt) {
            throw new RuntimeException("Gagal menyiapkan query.");
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        return $user ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
            VALUES (?, ?, ?, ?)"
        );

        if (!$stmt) {
            throw new RuntimeException("Gagal menyiapkan query.");
        }

        $stmt->bind_param(
            "ssss",
            $nama,
            $email,
            $passwordHash,
            $role
        );

        $berhasil = $stmt->execute();
        $stmt->close();

        return $berhasil;
    }

    // =========================
    // BARANG
    // =========================

    public function getAllBarang()
    {
        $result = $this->conn->query(
            "SELECT * FROM data_barang ORDER BY id_barang DESC"
        );

        if (!$result) {
            throw new RuntimeException("Gagal mengambil data barang.");
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getBarangById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM data_barang WHERE id_barang = ?"
        );

        if (!$stmt) {
            throw new RuntimeException("Gagal menyiapkan query.");
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $barang = $result->fetch_assoc();

        $stmt->close();

        return $barang;
    }

    public function updateBarang($id, $nama, $kategori, $gambar, $harga_beli, $harga_jual, $stok)
    {
        $stmt = $this->conn->prepare(
            "UPDATE data_barang
            SET nama = ?, kategori = ?, gambar = ?,
                harga_beli = ?, harga_jual = ?, stok = ?
            WHERE id_barang = ?"
        );

        if (!$stmt) {
            throw new RuntimeException("Gagal menyiapkan query.");
        }

        $stmt->bind_param(
            "sssddii",
            $nama,
            $kategori,
            $gambar,
            $harga_beli,
            $harga_jual,
            $stok,
            $id
        );

        $berhasil = $stmt->execute();
        $stmt->close();

        return $berhasil;
    }

    public function deleteBarang($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM data_barang WHERE id_barang = ?"
        );

        if (!$stmt) {
            throw new RuntimeException("Gagal menyiapkan query.");
        }

        $stmt->bind_param("i", $id);

        $berhasil = $stmt->execute();
        $stmt->close();

        return $berhasil;
    }

    public function insertBarang($nama, $kategori, $gambar, $harga_beli, $harga_jual, $stok)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang
            (nama, kategori, gambar, harga_beli, harga_jual, stok)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        if (!$stmt) {
            throw new RuntimeException("Gagal menyiapkan query.");
        }

        $stmt->bind_param(
            "sssddi",
            $nama,
            $kategori,
            $gambar,
            $harga_beli,
            $harga_jual,
            $stok
        );

        $berhasil = $stmt->execute();
        $stmt->close();

        return $berhasil;
    }

    public function insertBarangAPI($nama, $kategori, $harga_beli, $harga_jual, $stok)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO data_barang
            (nama, kategori, gambar, harga_beli, harga_jual, stok)
            VALUES (?, ?, '', ?, ?, ?)"
        );

        if (!$stmt) {
            throw new RuntimeException("Gagal menyiapkan query.");
        }

        $stmt->bind_param(
            "ssddi",
            $nama,
            $kategori,
            $harga_beli,
            $harga_jual,
            $stok
        );

        $berhasil = $stmt->execute();
        $stmt->close();

        return $berhasil;
    }


public function getBarangPagination($keyword, $limit, $offset)
{
    $stmt = $this->conn->prepare(
        "SELECT * FROM data_barang
         WHERE nama LIKE ? OR kategori LIKE ?
         ORDER BY id_barang DESC
         LIMIT ? OFFSET ?"
    );

    $search = "%" . $keyword . "%";

    $stmt->bind_param(
        "ssii",
        $search,
        $search,
        $limit,
        $offset
    );

    $stmt->execute();

    $result = $stmt->get_result();
    $data = $result->fetch_all(MYSQLI_ASSOC);

    $stmt->close();

    return $data;
}

public function countBarang($keyword)
{
    $stmt = $this->conn->prepare(
        "SELECT COUNT(*) AS total
         FROM data_barang
         WHERE nama LIKE ? OR kategori LIKE ?"
    );

    $search = "%" . $keyword . "%";

    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $stmt->close();

    return (int) $row['total'];
}

    // =========================
    // CLOSE CONNECTION
    // =========================

    public function close()
    {
        $this->conn->close();
    }
}
?>