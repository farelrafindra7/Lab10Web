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

    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email FROM users"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    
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

        public function close()
    {
        $this->conn->close();
    }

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

    $stmt->bind_param(
        "ssss",
        $nama,
        $email,
        $passwordHash,
        $role
    );

    return $stmt->execute();
}

}
?>