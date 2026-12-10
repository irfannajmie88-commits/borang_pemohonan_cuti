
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

    <!-- Butang pilihan paparan -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?papar=session"
           class="btn btn-outline-primary">
            Session
        </a>

        <a href="index.php?papar=cookies"
           class="btn btn-outline-primary">
            Cookies
        </a>

        <a href="index.php?papar=mysql"
           class="btn btn-outline-primary">
            MySQL
        </a>

    </div>

    <!-- Tajuk borang -->
    <h2 class="text-center mb-4">
        Borang Permohonan Cuti
    </h2>

    <!-- Paparan ralat database -->
    <?php if (isset($ralat['db'])): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($ralat['db']) ?>
        </div>

    <?php endif; ?>

    <!-- Borang permohonan cuti -->
    <form action="proses.php" method="POST">

        <!-- Nama penuh -->
        <div class="mb-3">

            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="nama"
                class="form-control"
                value="<?= nilai('nama', $data) ?>"
            >

            <?php mesejRalat('nama', $ralat); ?>

        </div>

        <!-- Nombor kad pengenalan -->
        <div class="mb-3">

            <label class="form-label">
                Nombor Kad Pengenalan
                <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="no_kp"
                class="form-control"
                value="<?= nilai('no_kp', $data) ?>"
                maxlength="12"
            >

            <?php mesejRalat('no_kp', $ralat); ?>

        </div>

        <!-- E-mel -->
        <div class="mb-3">

            <label class="form-label">
                E-mel <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="email"
                class="form-control"
                value="<?= nilai('email', $data) ?>"
            >

            <?php mesejRalat('email', $ralat); ?>

        </div>

        <!-- Tarikh mula cuti -->
        <div class="mb-3">

            <label class="form-label">
                Tarikh Mula Cuti
                <span class="text-danger">*</span>
            </label>

            <input
                type="date"
                name="tarikh_mula"
                class="form-control"
                value="<?= nilai('tarikh_mula', $data) ?>"
            >

            <?php mesejRalat('tarikh_mula', $ralat); ?>

        </div>

        <!-- Tarikh akhir cuti -->
        <div class="mb-3">

            <label class="form-label">
                Tarikh Akhir Cuti
                <span class="text-danger">*</span>
            </label>

            <input
                type="date"
                name="tarikh_akhir"
                class="form-control"
                value="<?= nilai('tarikh_akhir', $data) ?>"
            >

            <?php mesejRalat('tarikh_akhir', $ralat); ?>

        </div>

        <!-- Sebab permohonan cuti -->
        <div class="mb-3">

            <label class="form-label">
                Sebab Permohonan Cuti
                <span class="text-danger">*</span>
            </label>

            <textarea
                name="sebab"
                class="form-control"
                rows="3"
            ><?= nilai('sebab', $data) ?></textarea>

            <?php mesejRalat('sebab', $ralat); ?>

        </div>

        <!-- Butang submit -->
        <button type="submit" class="btn btn-primary">
            Submit
        </button>

    </form>

</div>

</body>
</html>
