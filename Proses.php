<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newData = [
        'nama'   => htmlspecialchars($_POST['nama']),
        'nim'    => htmlspecialchars($_POST['nim']),
        'matkul' => htmlspecialchars($_POST['matkul']),
        'sks'    => (int)$_POST['sks'],
        'nilai'  => (int)$_POST['nilai']
    ];

    $_SESSION['data'][] = $newData;
    header("Location: index.php?status=success");
    exit();
}