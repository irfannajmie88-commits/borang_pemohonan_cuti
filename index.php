<?php
session_start();

$papar = $_GET['papar'] ?? 'session';
$data = [];
$ralat = $_SESSION['ralat_borang'] ?? [];
$inputLama = $_SESSION['input_lama'] ?? [];
unset($_SESSION['ralat_borang'], $_SESSION['input_lama']);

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

if ($papar === 'session') {
    $data = $_SESSION['permohonan_cuti'] ?? [];
} elseif ($papar === 'cookies') {
    if (isset($_COOKIE['permohonan_cuti'])) {
        $data = json_decode($_COOKIE['permohonan_cuti'], true) ?: [];
    }
} elseif ($papar === 'mysql') {
    try {
        $pdo = sambungDB();
        $stmt = $pdo->query("SELECT * FROM permohonan_cuti WHERE id = 1");
        $data = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
    } catch (PDOException $e) {
        $ralat['db'] = 'Tidak dapat membaca data MySQL. Semak tetapan pangkalan data.';
    }
}

if ($inputLama) {
    $data = $inputLama;
}

function nilai(string $nama, array $data): string {
    return htmlspecialchars((string)($data[$nama] ?? ''), ENT_QUOTES, 'UTF-8');
}

function mesejRalat(string $nama, array $ralat): void {
    if (isset($ralat[$nama])) {
        echo '<div class="text-danger small mt-1">' .
             htmlspecialchars($ralat[$nama], ENT_QUOTES, 'UTF-8') .
             '</div>';
    }
}
?>
<!doctype html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borang Permohonan Cuti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-end gap-2 mb-4">
        <a href="index.php?papar=session" class="btn btn-outline-primary">Session</a>
        <a href="index.php?papar=cookies" class="btn btn-outline-primary">Cookies</a>
        <a href="index.php?papar=mysql" class="btn btn-outline-primary">MySQL</a>
    </div>

    <h2 class="text-center mb-4">Borang Permohonan Cuti</h2>

    <?php if (isset($ralat['db'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($ralat['db']) ?></div>
    <?php endif; ?>

    <form action="proses.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Penuh <span class="text-danger">*</span></label>
            <input type="text" name="nama" class="form-control"
                   value="<?= nilai('nama', $data) ?>">
            <?php mesejRalat('nama', $ralat); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Nombor Kad Pengenalan <span class="text-danger">*</span></label>
            <input type="text" name="no_kp" class="form-control"
                   value="<?= nilai('no_kp', $data) ?>" maxlength="12">
            <?php mesejRalat('no_kp', $ralat); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">E-mel <span class="text-danger">*</span></label>
            <input type="text" name="email" class="form-control"
                   value="<?= nilai('email', $data) ?>">
            <?php mesejRalat('email', $ralat); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Tarikh Mula Cuti <span class="text-danger">*</span></label>
            <input type="date" name="tarikh_mula" class="form-control"
                   value="<?= nilai('tarikh_mula', $data) ?>">
            <?php mesejRalat('tarikh_mula', $ralat); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Tarikh Akhir Cuti <span class="text-danger">*</span></label>
            <input type="date" name="tarikh_akhir" class="form-control"
                   value="<?= nilai('tarikh_akhir', $data) ?>">
            <?php mesejRalat('tarikh_akhir', $ralat); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Sebab Permohonan Cuti <span class="text-danger">*</span></label>
            <textarea name="sebab" class="form-control" rows="3"><?= nilai('sebab', $data) ?></textarea>
            <?php mesejRalat('sebab', $ralat); ?>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
</body>
</html>
