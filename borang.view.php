<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Equipment Borrowing Form</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Student Equipment Borrowing Form</h3>

            <div>
                <a href="index.php?sumber=session" class="btn btn-light btn-sm">Session</a>
                <a href="index.php?sumber=cookies" class="btn btn-success btn-sm">Cookies</a>
                <a href="index.php?sumber=mysql" class="btn btn-dark btn-sm">MySQL</a>
            </div>
        </div>

        <div class="card-body">

            <form action="proses.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Student Name <span class="text-danger">*</span></label>

                    <input type="text" name="nama" class="form-control"
                    value="<?= htmlspecialchars($data['nama'] ?? '') ?>">

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['nama'] ?? '') ?>
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Matric Number <span class="text-danger">*</span></label>

                    <input type="text" name="no_matrik" class="form-control"
                    value="<?= htmlspecialchars($data['no_matrik'] ?? '') ?>">

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['no_matrik'] ?? '') ?>
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>

                    <input type="email" name="emel" class="form-control"
                    value="<?= htmlspecialchars($data['emel'] ?? '') ?>">

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['emel'] ?? '') ?>
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Equipment <span class="text-danger">*</span></label>

                    <select name="peralatan" class="form-select">

                        <option value="">-- Select Equipment --</option>

                        <?php foreach ($senarai_peralatan as $item): ?>

                            <option value="<?= htmlspecialchars($item) ?>"
                            <?= ($data['peralatan'] ?? '') == $item ? 'selected' : '' ?>>

                                <?= htmlspecialchars($item) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['peralatan'] ?? '') ?>
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Borrowing Date <span class="text-danger">*</span></label>

                    <input type="date" name="tarikh_pinjam" class="form-control"
                    value="<?= htmlspecialchars($data['tarikh_pinjam'] ?? '') ?>">

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['tarikh_pinjam'] ?? '') ?>
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Return Date <span class="text-danger">*</span></label>

                    <input type="date" name="tarikh_pulang" class="form-control"
                    value="<?= htmlspecialchars($data['tarikh_pulang'] ?? '') ?>">

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['tarikh_pulang'] ?? '') ?>
                    </small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Purpose of Borrowing <span class="text-danger">*</span></label>

                    <textarea name="tujuan" class="form-control" rows="3"><?= htmlspecialchars($data['tujuan'] ?? '') ?></textarea>

                    <small class="text-danger">
                        <?= htmlspecialchars($errors['tujuan'] ?? '') ?>
                    </small>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Submit Application
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>