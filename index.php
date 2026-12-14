<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "pinjaman_db");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Available equipment
$senarai_peralatan = [
    'Laptop',
    'Projector',
    'LCD Screen',
    'Speaker',
    'Microphone'
];

// Determine data source
$sumber = $_GET['sumber'] ?? 'session';

$data = [
    'nama' => '',
    'no_matrik' => '',
    'emel' => '',
    'peralatan' => '',
    'tarikh_pinjam' => '',
    'tarikh_pulang' => '',
    'tujuan' => ''
];

// Get errors and previous input
$errors = $_SESSION['errors'] ?? [];

if (!empty($errors) && isset($_SESSION['input_ralat'])) {

    $data = $_SESSION['input_ralat'];

} else {

    // Display data based on selected source
    if ($sumber === 'session' && isset($_SESSION['permohonan_pinjaman'])) {

        $data = $_SESSION['permohonan_pinjaman'];

    } elseif ($sumber === 'cookies' && isset($_COOKIE['permohonan_pinjaman'])) {

        $data = json_decode($_COOKIE['permohonan_pinjaman'], true) ?? $data;

    } elseif ($sumber === 'mysql') {

    $no_matrik = $_SESSION['last_no_matrik'] ?? '';

    if ($no_matrik != '') {

        $stmt = mysqli_prepare($conn,
            "SELECT * FROM permohonan_pinjaman WHERE no_matrik = ? LIMIT 1"
        );

        mysqli_stmt_bind_param($stmt, "s", $no_matrik);
        mysqli_stmt_execute($stmt);

        $res = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($res)) {
            $data = $row;
        }

        mysqli_stmt_close($stmt);

    } else {

        $res = mysqli_query($conn,
            "SELECT * FROM permohonan_pinjaman ORDER BY id DESC LIMIT 1"
        );

        if ($row = mysqli_fetch_assoc($res)) {
            $data = $row;
        }
    }
}
}

// Clear errors after reading
unset($_SESSION['errors'], $_SESSION['input_ralat']);

// Load interface
require 'borang.view.php';
?>