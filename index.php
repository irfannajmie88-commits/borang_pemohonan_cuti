
<?php
session_start();

// Tentukan jenis paparan
$papar = $_GET['papar'] ?? 'session';

$data = [];

// Ambil mesej ralat dan input lama
$ralat = $_SESSION['ralat_borang'] ?? [];
$inputLama = $_SESSION['input_lama'] ?? [];

unset($_SESSION['ralat_borang'], $_SESSION['input_lama']);


// Fungsi sambungan database
function sambungDB(): PDO {

    $host = 'localhost';
    $dbname = 'borang_cuti';
    $username = 'root';
    $password = '';

    return new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}


// Proses mendapatkan data berdasarkan pilihan
if ($papar === 'session') {

    $data = $_SESSION['permohonan_cuti'] ?? [];

} elseif ($papar === 'cookies') {

    if (isset($_COOKIE['permohonan_cuti'])) {

        $data = json_decode(
            $_COOKIE['permohonan_cuti'],
            true
        ) ?: [];

    }

} elseif ($papar === 'mysql') {

    try {

        $pdo = sambungDB();

        $stmt = $pdo->query(
            "SELECT * FROM permohonan_cuti WHERE id = 1"
        );

        $data = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

    } catch (PDOException $e) {

        $ralat['db'] = 'Tidak dapat membaca data MySQL. Semak tetapan pangkalan data.';

    }
}


// Jika terdapat input lama, gunakan input tersebut
if ($inputLama) {

    $data = $inputLama;

}


// Fungsi memaparkan nilai input
function nilai(string $nama, array $data): string {

    return htmlspecialchars(
        (string)($data[$nama] ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );

}


// Fungsi memaparkan mesej ralat
function mesejRalat(string $nama, array $ralat): void {

    if (isset($ralat[$nama])) {

        echo '<div class="text-danger small mt-1">' .
             htmlspecialchars(
                 $ralat[$nama],
                 ENT_QUOTES,
                 'UTF-8'
             ) .
             '</div>';

    }

}


// Paparkan interface
require 'borang.view.php';
