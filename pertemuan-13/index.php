<?php foreach ($dataKontak as $data): ?>
<section>
<!-- Data kontak disini. -->
 <p><strong>ID:</strong> <?= bersihkan($data["id"]); ?></p>
<p><strong>Nama:</strong> <?= bersihkan($data["nama"]); ?></p>
<p><strong>Email:</strong> <?= bersihkan($data["email"]); ?></p>
 …
</section>
<?php endforeach; ?>
<-- P13-- >
<p><a href="index.php?id=<?= bersihkan($data["id"]); ?>#contact">Edit</a></p>    
// P13: Menerima dan memvalidasi ID record melalui GET.
$pesanEdit = "";
$dataEdit = null;
if (isset($_GET["id"])) {
// Memastikan parameter ID berupa teks.
$idInput = is_string($_GET["id"]) ? trim($_GET["id"]) : "";
}
// Memvalidasi ID sebagai bilangan bulat positif.
$idValid = filter_var(
$idInput,
FILTER_VALIDATE_INT,
["options" => ["min_range" => 1]]
);
if ($idValid === false) {
$pesanEdit = "ID data tidak valid.";
} else {
// proses pemngambilan satu record berdasarkan ID.
}
<?php if (isset($_GET["id"])): ?>
<p><?= bersihkan($pesanEdit); ?></p>
<?php endif; ?>       
// P13:Menerima dan memvalidasi ID record melalui GET
$pesanEdit = "";
$dataEdit = null;
if (isset($_GET["id"])) {
// Mewmastikan parameter ID berupa teks.
$idInput = is_string($_GET["id"]) ? trim($_GET["id"]) : "";
}
// Memvalidasi ID sebagai bilangan bulat positif
$idValid = filter_var(
$idInput,
FILTER_VALIDATE_INT,
["options" => ["min_range" => 1]]
);
if ($idValid === false) {
$pesanEdit = "ID data tidak valid.";
} else {
// proses pengambilan satu record berdasarkan ID.
}
<?php if (isset($_GET["id"])): ?>
<p><?= bersihkan($pesanEdit); ?></p>
<?php endif; ?>
if ($idValid === false) {
$pesanEdit = "ID data tidak valid.";
} else {
// proses pengambilan satu record berdasarkan iD.
}
// P13: Mengambil satu record berupa ID.
$sqlEdit = "SELECT * FROM tbl_kontak_nim WHERE id = ?";
$stmtEdit = mysqli_prepare($koneksi, $sqlEdit);
if (!$stmtEdit) {
$pesanEdit = "Kueri pengambilan data gagal disiapkan.";
} else {
    
