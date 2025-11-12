<?php
header('Content-Type: application/json; charset=utf-8');

// ======= KONFIGURASI DATABASE =======
$host = "localhost";
$user = "root";
$pass = "";
$db   = "inventaris_sarpras";

// ======= KONEKSI =======
$koneksi = new mysqli($host, $user, $pass, $db);
if ($koneksi->connect_errno) {
    echo json_encode(["results" => [], "error" => "Koneksi gagal: " . $koneksi->connect_error]);
    exit();
}

// ======= AMBIL PARAMETER PENCARIAN =======
$keyword = isset($_GET['q']) ? $_GET['q'] : '';
$keyword_like = "%$keyword%";

// ======= QUERY KE DATABASE =======
$sql = "SELECT id, nama FROM guru WHERE nama LIKE ? ORDER BY nama ASC LIMIT 10";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("s", $keyword_like);
$stmt->execute();
$result = $stmt->get_result();

// ======= KONVERSI KE FORMAT SELECT2 =======
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        "id" => $row['id'],
        "text" => $row['nama']
    ];
}

// ======= KIRIMKAN HASIL =======
echo json_encode(["results" => $data]);

$stmt->close();
$koneksi->close();
?>
