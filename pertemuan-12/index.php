<?php
session_start(); # P12
require_once("fungsi.php");
require_once("koneksi.php"); # P11 
// P12: menggambil dan memvalidasi data formulir.
$errors = [];
if ($_SERVER["REQUEST_MENTHOD"] === "POST") {
    // pemerosesan data formulir dilakukan didalam blok ini.
}    
// Mengambil data teks dari formulir.
$nama = is_string($_POST["nama"] ?? null)
? trim($_POST["nama"])
: "";
$email = is_string($_POST["email"] ?? null)
? trim($_POST["email"])
: "";
$semesterForm = is_string($_POST["semester"] ?? null)
? trim($_POST["semester"])
: "";
$tanggal = is_string($_POST["tanggal"] ?? null)
? trim($_POST["tanggal"])
: "";
$jenisPesan = is_string($_POST["jenis_pesan"] ?? null)
? trim($_POST["jenis_pesan"])
: "";
$prodi = is_string($_POST["prodi"] ?? null)
? trim($_POST["prodi"])
: "";
$pesan = is_string($_POST["pesan"] ?? null)
? trim($_POST["pesan"])
: "";
// Validasi nama.
if (strlen($nama) < 3 || strlen($nama) > 50) {
$errors[] = "Nama harus diisi 3 sampai 50 karakter.";
}
// Validasi email.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
$errors[] = "Alamat email tidak valid.";
}
// Validasi email.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
$errors[] = "Alamat email tidak valid.";
}
// Validasi semester.
$semesterValid = filter_var($semesterForm, FILTER_VALIDATE_INT);
if ($semesterValid === false || $semesterValid < 1 || $semesterValid > 14) {
$errors[] = "Semester harus berupa angka 1 sampai 14.";
}
// Validasi tanggal.
$tanggalValid = false;
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
$bagianTanggal = explode("-", $tanggal);
$tanggalValid = checkdate(
(int) $bagianTanggal[1],
(int) $bagianTanggal[2],
(int) $bagianTanggal[0]
);
}
if (!$tanggalValid) {
$errors[] = "Tanggal kunjungan tidak valid.";
}
// Validasi jenis pesan.
if (!in_array($jenisPesan, ["pertanyaan", "saran"], true)) {
$errors[] = "Jenis pesan tidak valid.";
}
// Validasi progran studi.
if (!in_array($prodi, ["SI", "TI"], true)) {
$errors[] = "Program studi tidak valid.";
}
if (!in_array($prodi, ["SI", "TI"], true)) {
$errors[] = "Program studi tidak valid.";
}
// Validasi pesan
if ($pesan === "" || strlen($pesan) > 300) {
$errors[] = "Pesan harus diisi dan maksimal 300 karakter.";
}
// Mengangmbil data checkbox.
$minatInput = $_POST["minat"] ?? [];
$minatValid = [];
if (is_array($minatInput)) {
foreach ($minatInput as $pilihan) {
if (is_string($pilihan) && in_array($pilihan, ["HTML", "CSS"], true)) {
$minatValid[] = $pilihan;
}
}
}
// Validasi topik yang diminati.
if (count($minatValid) === 0) {
$errors[] = "Pilih minimal satu topik yang diminati.";
}
// Menggabungkan pilihan minat menjadi satu teks.
$minat = implode(", ", $minatValid);
// Menyiapkan kueru INSERT.
$sqlInsert = "INSERT INTO tbl_kontak_nim
(nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
if ($stmt) {
// Peningkatan parameter dan eksekusi statement.
} else {
$_SESSION["form_errors"] = [
"Kueri penyimpanan data gagal disiapkan."
];
$_SESSION["old_input"] = $oldInput;
unset($_SESSION["status_validasi"]);
}
// mengikat nilai parameter kueri. 
mysqli_stmt_bind_param(
$stmt,
"ssisssss",
$nama,
$email,
$semesterValid,
$tanggal,
$jenisPesan,
$minat,
$prodi,
$pesan
);
// Menjalankan kueri INSERT.
if (mysqli_stmt_execute($stmt)) {
$_SESSION["status_validasi"] =
"Data berhasil disimpan ke database.";
unset($_SESSION["form_errors"]);
unset($_SESSION["old_input"]);
} else {
$_SESSION["form_errors"] = [
"Data gagal disimpan ke database."
];
$_SESSION["old_input"] = $oldInput;
unset($_SESSION["status_validasi"]);
}
