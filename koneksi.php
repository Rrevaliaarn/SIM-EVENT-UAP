<?php

define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "db_uap_simevent");

const NAMA_EVENT = "SIM-EVENT";
const DESKRIPSI_EVENT = "Seminar dan Workshop Teknologi";

$daftarInstansi = [
    "Universitas Lampung",
    "Institut Teknologi Sumatera",
    "Universitas Teknokrat Indonesia",
    "Universitas Bandar Lampung",
    "Universitas Mitra Indonesia",
    "Lainnya"
];

$daftarSesi = [
    "08:00 - 11:00",
    "13:00 - 16:00"
];

$namaEvent = NAMA_EVENT;

function tampilkanNamaEvent() {
    global $namaEvent;
    return $namaEvent;
}

function nomorUrut() {
    static $nomor = 0;
    $nomor++;
    return $nomor;
}

$conn = new mysqli(
    DB_HOST,
    DB_USER,
    DB_PASS,
    DB_NAME
);

$conn->set_charset("utf8mb4");

?>