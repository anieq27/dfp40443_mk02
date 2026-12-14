<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "pinjaman_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Get form information
$nama = trim($_POST['nama'] ?? '');
$no_matrik = trim($_POST['no_matrik'] ?? '');
$emel = trim($_POST['emel'] ?? '');
$peralatan = $_POST['peralatan'] ?? '';
$tarikh_pinjam = $_POST['tarikh_pinjam'] ?? '';
$tarikh_pulang = $_POST['tarikh_pulang'] ?? '';
$tujuan = trim($_POST['tujuan'] ?? '');

// Store information in an array
$data = [
    'nama' => $nama,
    'no_matrik' => $no_matrik,
    'emel' => $emel,
    'peralatan' => $peralatan,
    'tarikh_pinjam' => $tarikh_pinjam,
    'tarikh_pulang' => $tarikh_pulang,
    'tujuan' => $tujuan
];

// Validate form
$errors = [];

if ($nama == '') {
    $errors['nama'] = "Student name is required.";
}

if ($no_matrik == '') {
    $errors['no_matrik'] = "Matric number is required.";
}

if ($emel == '' || !filter_var($emel, FILTER_VALIDATE_EMAIL)) {
    $errors['emel'] = "Please enter a valid email.";
}

if ($peralatan == '') {
    $errors['peralatan'] = "Please select equipment.";
}

if ($tarikh_pinjam == '') {
    $errors['tarikh_pinjam'] = "Borrowing date is required.";
}

if ($tarikh_pulang == '') {
    $errors['tarikh_pulang'] = "Return date is required.";
}

if ($tarikh_pinjam != '' && $tarikh_pulang != '' && $tarikh_pulang < $tarikh_pinjam) {
    $errors['tarikh_pulang'] = "Return date must be after borrowing date.";
}

if ($tujuan == '') {
    $errors['tujuan'] = "Purpose is required.";
}

// If validation fails
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['input_ralat'] = $data;

    header("Location: index.php");
    exit();
}

// Save data into Session
$_SESSION['permohonan_pinjaman'] = $data;

// Save data into Cookies (maximum 5 minutes)
setcookie(
    'permohonan_pinjaman',
    json_encode($data),
    time() + 300,
    '/'
);

// Check whether any record already exists (only ONE record allowed)
$result = mysqli_query($conn,
    "SELECT id FROM permohonan_pinjaman ORDER BY id ASC LIMIT 1"
);
$row = mysqli_fetch_assoc($result);

if ($row) {

    // UPDATE the single existing record (including matric number)
    $stmt = mysqli_prepare($conn,
        "UPDATE permohonan_pinjaman
        SET nama = ?, no_matrik = ?, emel = ?, peralatan = ?,
        tarikh_pinjam = ?, tarikh_pulang = ?, tujuan = ?
        WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssssssi",
        $nama,
        $no_matrik,
        $emel,
        $peralatan,
        $tarikh_pinjam,
        $tarikh_pulang,
        $tujuan,
        $row['id']
    );

} else {

    // No record yet, INSERT the first one
    $stmt = mysqli_prepare($conn,
        "INSERT INTO permohonan_pinjaman
        (nama, no_matrik, emel, peralatan, tarikh_pinjam, tarikh_pulang, tujuan)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $nama,
        $no_matrik,
        $emel,
        $peralatan,
        $tarikh_pinjam,
        $tarikh_pulang,
        $tujuan
    );
}

// Execute MySQL query
mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);
mysqli_close($conn);

// Redirect to success page
header("Location: index.php?sumber=session&success=1");
exit();
?>