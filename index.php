<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

if ($_SESSION['role'] === 'akademik') {
    header("Location: akademik/index.php");
} elseif ($_SESSION['role'] === 'dosen') {
    header("Location: dosen/index.php");
} elseif ($_SESSION['role'] === 'mahasiswa') {
    header("Location: mahasiswa/index.php");
}
exit;
?>