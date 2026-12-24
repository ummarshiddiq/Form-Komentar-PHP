<?php

header("Content-Type: application/json; charset=UTF-8");

require_once "koneksi.php";

// Memastikan request menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([
        "status" => "error",
        "message" => "Metode request tidak diizinkan."
    ]);

    exit;
}

// Mengambil data dari form
$nama = trim($_POST["nama"] ?? "");
$isi_komentar = trim($_POST["isi_komentar"] ?? "");

// Validasi data
if ($nama === "" || $isi_komentar === "") {

    http_response_code(422);

    echo json_encode([
        "status" => "error",
        "message" => "Nama dan komentar tidak boleh kosong."
    ]);

    exit;
}

// Validasi panjang nama
if (mb_strlen($nama) > 100) {

    http_response_code(422);

    echo json_encode([
        "status" => "error",
        "message" => "Nama maksimal 100 karakter."
    ]);

    exit;
}

try {

    // Menyiapkan query SQL
    $sql = "INSERT INTO komentar (nama, isi_komentar)
            VALUES (?, ?)";

    $stmt = $koneksi->prepare($sql);

    // Mengikat parameter
    $stmt->bind_param("ss", $nama, $isi_komentar);

    // Menjalankan query
    $stmt->execute();

    // Mengirim hasil ke AJAX
    echo json_encode([
        "status" => "success",
        "message" => "Komentar berhasil disimpan!",
        "data" => [
            "id" => $stmt->insert_id,
            "nama" => $nama,
            "isi_komentar" => $isi_komentar
        ]
    ], JSON_UNESCAPED_UNICODE);

    $stmt->close();

} catch (mysqli_sql_exception $e) {

    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Gagal menyimpan komentar ke database."
    ]);

}

$koneksi->close();

?>