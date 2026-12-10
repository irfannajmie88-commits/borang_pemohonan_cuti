<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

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

$data = [
    'nama' => trim($_POST['nama'] ?? ''),
    'no_kp' => trim($_POST['no_kp'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'tarikh_mula' => trim($_POST['tarikh_mula'] ?? ''),
    'tarikh_akhir' => trim($_POST['tarikh_akhir'] ?? ''),
    'sebab' => trim($_POST['sebab'] ?? '')
];

$ralat = [];

if ($data['nama'] === '') {
    $ralat['nama'] = 'Sila isi nama penuh.';
}

if ($data['no_kp'] === '') {
    $ralat['no_kp'] = 'Sila isi nombor kad pengenalan.';
} elseif (!ctype_digit($data['no_kp'])) {
    $ralat['no_kp'] = 'Nombor kad pengenalan mestilah angka semata-mata.';
} elseif (strlen($data['no_kp']) !== 12) {
    $ralat['no_kp'] = 'Nombor kad pengenalan mestilah 12 digit.';
}

if ($data['email'] === '') {
    $ralat['email'] = 'Sila isi alamat e-mel.';
} elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $ralat['email'] = 'E-mel anda tidak lengkap atau tidak sah.';
}

if ($data['tarikh_mula'] === '') {
    $ralat['tarikh_mula'] = 'Sila pilih tarikh mula cuti.';
}

if ($data['tarikh_akhir'] === '') {
    $ralat['tarikh_akhir'] = 'Sila pilih tarikh akhir cuti.';
}

if ($data['tarikh_mula'] !== '' && $data['tarikh_akhir'] !== ''
    && $data['tarikh_akhir'] < $data['tarikh_mula']) {
    $ralat['tarikh_akhir'] = 'Tarikh akhir tidak boleh lebih awal daripada tarikh mula.';
}

if ($data['sebab'] === '') {
    $ralat['sebab'] = 'Sila nyatakan sebab permohonan cuti.';
}

if ($ralat) {
    $_SESSION['ralat_borang'] = $ralat;
    $_SESSION['input_lama'] = $data;
    header('Location: index.php?papar=session');
    exit;
}

try {
    // Simpan data dalam Session
    $_SESSION['permohonan_cuti'] = $data;

    // Simpan data dalam Cookies selama 2 minit
    setcookie(
        'permohonan_cuti',
        json_encode($data, JSON_UNESCAPED_UNICODE),
        [
            'expires' => time() + 120,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]
    );

    // Simpan satu rekod sahaja dalam MySQL:
    // INSERT jika belum ada, UPDATE jika id=1 sudah wujud.
    $pdo = sambungDB();

    $sql = "INSERT INTO permohonan_cuti
            (id, nama, no_kp, email, tarikh_mula, tarikh_akhir, sebab)
            VALUES (1, :nama, :no_kp, :email, :tarikh_mula, :tarikh_akhir, :sebab)
            ON DUPLICATE KEY UPDATE
            nama = VALUES(nama),
            no_kp = VALUES(no_kp),
            email = VALUES(email),
            tarikh_mula = VALUES(tarikh_mula),
            tarikh_akhir = VALUES(tarikh_akhir),
            sebab = VALUES(sebab)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);

    header('Location: index.php?papar=session');
    exit;
} catch (PDOException $e) {
    $_SESSION['ralat_borang'] = [
        'db' => 'Data tidak dapat disimpan ke MySQL. Semak nama pangkalan data dan tetapan sambungan.'
    ];
    $_SESSION['input_lama'] = $data;
    header('Location: index.php?papar=session');
    exit;
}
