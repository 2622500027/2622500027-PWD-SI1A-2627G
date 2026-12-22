# Pertemuan-14
Identitas Pengembangan
Mata kuliah: Pemrograman Web Dasar
Pertemuan: 14 - Topik: CRUD – UPDATE II: Validasi dan Penyimpanan Perubahan Data
Direktori pengembangan: pertemuan-14/
Baseline: Kode final P13
Ruang Lingkup P14
Pengembangan P14 melanjutkan aplikasi P13 dengan menambahkan proses validasi dan penyimpanan perubahan data melalui operasi UPDATE pada tabel tbl_kontak_2622500033.

Ruang lingkup pengembangan meliputi:

Pemrosesan formulir edit menggunakan metode POST.
Validasi primary key dan data masukan di sisi peladen.
Normalisasi masukan sebelum penyimpanan.
Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
Penerapan PRG dan flash message berbasis session.
Pemertahanan nilai masukan ketika validasi atau UPDATE tidak berhasil.
Pengujian UPDATE dan verifikasi hasil melalui READ.
Dokumentasi dan pengelolaan perkembangan kode menggunakan Git/GitHub.
Operasi CREATE dan READ dari P13 tetap dipertahankan. Operasi DELETE tidak termasuk dalam pembahasan P14.

Catatan Tahapan Pengembangan
Tahap A – Pendahuluan

Posisi P14: Melanjutkan proses UPDATE dari pemilihan data dan formulir edit pada P13.
Fokus pengembangan: Validasi dan penyimpanan perubahan data.
Status: Ruang lingkup pengembangan telah dipahami.
Perubahan kode: Belum dilakukan pada tahap ini.
B.1 Pemeriksaan Artefak P13
Direktori sumber: pertemuan-13/
Status aplikasi: Dapat dijalankan
Tampilan profil dan navigasi: Berfungsi
Fitur READ: Data berhasil ditampilkan
Formulir edit: Data record berhasil ditampilkan
Fitur CREATE: Berhasil
Catatan hasil pemeriksaan: daftar : berhasil formulir edit : berhasil formulir tambah : berhasil

Status pemeriksaan: Berhasil

Catatan kendala: "Tidak ada".

B.2 Pemeriksaan Struktur Direktori dan Lingkungan Pengembangan
Lokasi direktori proyek: C: \laragon \www\pwd\[direktori-proyek] \pertemuan-14\

Hasil pemeriksaan struktur direktori:

index.php: Tersedia
fungsi.php: Tersedia
koneksi.php: Tersedia
script.js: Tersedia
style.css: Tersedia
README.md: Tersedia
database p13.sql: Tersedia
Direktori img/ dan berkas foto-profil.jpg: Tersedia
Hasil pemeriksaan layanan:

Apache: Berjalan
MySQL: Berjalan
Alamat aplikasi P14: http://localhost/pwb/2627g/SI1A/2622500027-PWD-SI1A-2627G/pertemuan-14/

Hasil pengujian aplikasi:

Halaman utama: Dapat diakses
Tampilan profil dan navigasi: Sesuai
Penyajian data kontak: Data berhasil ditampilkan
Catatan hasil pemeriksaan: berhasil

Status pemeriksaan: Berhasil

Catatan kendala: "Tidak ada".

B.3 Pemeriksaan Basis Data dan Tabel Kontak
Nama basis data: db_pwd_2622500027
Nama tabel: tbl_kontak__2622500027
Atribut primary key: id
Tipe data id: INT - AUTO_INCREMENT: Ya
Jumlah record saat pemeriksaan:9
Record yang tersedia untuk pengujian: 9
Hasil pemeriksaan:

Basis data tersedia: Ya
Tabel kontak tersedia: Ya
Struktur atribut sesuai: Ya
Primary key dan AUTO_INCREMENT sesuai: Ya
Record kontak tersedia : Ya
Catatan hasil pemeriksaan: Berhasil

Status pemeriksaan: Berhasil

Catatan kendala: "Tidak ada".

C. Pemahaman Alur Validasi dan Penyimpanan Perubahan Data
Materi yang telah dipelajari:

Alur UPDATE tahap kedua.
Pengiriman data formulir edit menggunakan POST.
Pemeriksaan metode permintaan dan aksi formulir.
Validasi primary key sebelum UPDATE.
Normalisasi dan validasi data masukan.
Penyimpanan perubahan menggunakan MySQLi Prepared Statement.
Pola Post-Redirect-Get (PRG) dan flash message.
Pemertahanan nilai masukan menggunakan session.
Verifikasi perubahan melalui operasi READ.
Hasil pemahaman:
Status pembelajaran: Selesai

Perubahan kode: Belum ada. Pembahasan bagian C berfokus pada pemahaman konsep dan alur pengembangan P14.

D.1 Pemeriksaan Struktur Formulir Edit
Berkas yang diperiksa: index.php
Elemen formulir: #contactForm
Metode formulir: POST
Tujuan pengiriman: index.php
Pencegahan pengiriman pada mode edit: Ditemukan
Data lama pada formulir edit: Ditampilkan
Tombol formulir tambah: Tersedia
Hasil pemeriksaan aktual: berhasil.

Status pemeriksaan: Selesai.

D.2 Mengaktifkan Pengiriman Formulir Edit
Berkas: index.php
Lokasi perubahan: Elemen pembuka #contactForm
Metode pengiriman: POST
Atribut onsubmit="return false;": Sudah dihapus
Hasil pemeriksaan aktual:
berhasil.

Status: Selesai

Catatan: Pengiriman formulir telah diaktifkan. Informasi aksi dan primary key akan ditambahkan pada tahap berikutnya.

D.3 Menambahkan Aksi Formulir dan Primary Key
Berkas: index.php
Lokasi penambahan: Setelah elemen pembuka <form> dan sebelum form-feedback.
Input tersembunyi aksi: Sudah ditambahkan
Input tersembunyi id pada mode edit: Sudah ditambahkan
Hasil pemeriksaan formulir edit:

Nilai aksi: update
Nilai id: 1
Hasil pemeriksaan formulir tambah:

Nilai aksi: tambah.
Status: Selesai.

Catatan kendala: "Tidak ada".

D.4 Pemisahan Tombol Formulir Tambah dan Edit
Hasil pemeriksaan formulir tambah:

Tombol Kirim: Ditampilkan
Tombol Batal: Ditampilkan
Hasil pemeriksaan formulir edit:

Tombol Simpan Perubahan: Ditampilkan
Tautan Batal: Ditampilkan
Tujuan tautan Batal: Sesuai
Hasil pemeriksaan record tidak ditemukan:

Tombol pengiriman formulir: Tidak ditampilkan
Catatan hasil pengujian: berhasil.

Status: Selesai

Catatan kendala: "Tidak ada".

E.1 Pemeriksaan Metode Permintaan
Berkas: index.php
Pemeriksaan: $_SERVER["REQUEST_METHOD"] === "POST"
Kondisi pemeriksaan: Tetap tersedia.
Posisi pemeriksaan: Sebelum pemrosesan data formulir.
Hasil pemeriksaan aktual:
berhasil.

Status: Selesai.

E.2 Pemeriksaan Aksi Formulir
Berkas: index.php
Variabel aksi: $aksiForm
Nilai yang diizinkan: tambah dan update
Pemeriksaan menggunakan: in_array()
Penanganan aksi tidak valid: Session, redirect, dan exit.
Hasil pemeriksaan aktual: berhasil

Status: Selesai

Catatan kendala: "Tidak ada".

E.3 Validasi Primary Key
Berkas: index.php
Variabel masukan: $idInput
Variabel hasil validasi: $idUpdate
Sumber nilai: $_POST["id"]
Fungsi validasi: FILTER_VALIDATE_INT
Batas minimum: 1
Penanganan primary key tidak valid: Session, redirect, dan exit.
Hasil pemeriksaan aktual: berhasil

Status: Selesai

E.4 Pemeriksaan Penanganan Permintaan Tidak Valid
Hasil pemeriksaan kode:

Aksi formulir tidak valid: Ditangani
Primary key tidak valid: Ditangani
Pesan kesalahan disimpan melalui session: Ya
Redirect dilakukan: Ya
Pemrosesan dihentikan menggunakan exit: Ya
Urutan pemeriksaan: Sesuai
Catatan hasil pemeriksaan:
berhasil

Status: Selesai

Catatan kendala: "Tidak ada".

F.1 Pengambilan Data Masukan Formulir
Berkas: index.php
Sumber data: $_POST
Data teks: nama, email, semester, tanggal, jenis pesan, program studi, dan pesan.
Data checkbox: minat
Pemeriksaan tipe data: is_string() dan is_array()
Pembatasan pilihan checkbox: HTML dan CSS
Penghapusan pilihan ganda: array_unique()
Hasil pemeriksaan aktual: berhasil

Status: Selesai

Catatan kendala: "Tidak ada".

F.2 Normalisasi Data Masukan
Normalisasi teks: trim()
Pembatasan checkbox: in_array() dengan nilai HTML dan CSS
Penghapusan duplikasi: array_unique()
Penyusunan ulang indeks: array_values()
Hasil pemeriksaan aktual: berhasil

Status: Selesai

Catatan kendala: "Tidak ada".

F.3 Validasi Data Masukan
Validasi sisi peladen telah disesuaikan untuk memeriksa nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan.

Hasil pemeriksaan aktual:

Nama: Sesuai
Email: Sesuai
Semester: Sesuai
Tanggal: Sesuai
Jenis pesan: Sesuai
Minat: Sesuai
Program studi: Sesuai
Pesan: Sesuai
Status: Selesai

Catatan kendala: "Tidak ada".

F.4 Penyusunan Nilai Masukan
Nama larik: $oldInput
Jumlah elemen: 8
Data yang disimpan: nama, email, semester, tanggal, jenis pesan, minat, program studi, dan pesan.
Hasil pemeriksaan aktual: elemen larik $oldInput berjumlah 8

Status: Selesai

Catatan kendala: "Tidak ada".

F.5 Penanganan Kesalahan Validasi -
Pemeriksaan kesalahan: count($errors) > 0 - Session pesan kesalahan: $_SESSION["form_errors"] - Session nilai masukan: $_SESSION["old_input"] - Penghapusan pesan keberhasilan sebelumnya: unset($_SESSION["status_validasi"]) - Proses penyimpanan hanya dilanjutkan jika tidak terdapat kesalahan.

Hasil pemeriksaan aktual: berhasil

Status: Selesai

Catatan kendala: "Tidak ada".

G.1 Pemeriksaan Keberadaan Record
Berkas: index.php
Variabel kueri: $sqlCek
Tabel: tbl_kontak_nim
Kondisi pencarian: WHERE id = ?
Variabel statement: $stmtCek
Variabel hasil pemeriksaan: $recordAda
Parameter: $idUpdate
Tipe parameter: i
Hasil pemeriksaan aktual: berhasil

Status: Selesai

Catatan kendala: "Tidak ada".

G.2 Penyusunan Kueri UPDATE
Nama tabel: tbl_kontak_nim
Variabel kueri: $sqlUpdate
Jumlah atribut yang diperbarui: 8
Kondisi record: WHERE id = ?
Penggabungan pilihan minat: implode(", ", $minatValid)
Hasil pemeriksaan aktual: berhasil

Status: Selesai

G.3 Persiapan Kueri UPDATE
Fungsi: mysqli_prepare()
Koneksi: $koneksi
Kueri: $sqlUpdate
Variabel statement: $stmtUpdate
Hasil pemeriksaan aktual: berhasil

Status: Selesai

G.4 Pengikatan Parameter UPDATE
Fungsi: mysqli_stmt_bind_param()
Statement: $stmtUpdate
String tipe: ssisssssi
Jumlah parameter: 9
Primary key: $idUpdate
Hasil pemeriksaan aktual: berhasil

Status: Selesai

G.5 Eksekusi Kueri UPDATE
Fungsi eksekusi: mysqli_stmt_execute()
Statement: $stmtUpdate
Pesan keberhasilan: $_SESSION["status_validasi"]
Pesan kegagalan: $_SESSION["form_errors"]
Pemertahanan nilai masukan: $_SESSION["old_input"]
Penutupan statement: mysqli_stmt_close()
Hasil pemeriksaan aktual: berhasil

Status: Selesai

G.6 Penanganan Hasil dan Kegagalan UPDATE
Hasil pemeriksaan kode:

Record tidak ditemukan atau tidak dapat diperiksa: Ditangani
Kueri UPDATE gagal disiapkan: Ditangani
Eksekusi UPDATE gagal: Ditangani
Eksekusi UPDATE berhasil: Ditangani
Nilai masukan dipertahankan ketika gagal: Ya
Statement ditutup: Ya
Kode CREATE P13 tetap dipertahankan: Ya
Catatan hasil pemeriksaan: berhasil

Status: Selesai

Catatan kendala: "Tidak ada".

H.1 Memahami Pola PRG
Metode pengiriman formulir: POST
Metode setelah redirect: GET
Fungsi redirect: header()
Penghentian pemrosesan: exit
Penyimpanan pesan sementara: Session
Hasil pemeriksaan aktual: berhasil

Status: Selesai.

H.2 Penentuan Tujuan Redirect
Variabel pemeriksaan: $updateGagal
Kondisi: Aksi update dan terdapat pesan kesalahan.
Tujuan ketika UPDATE gagal: index.php?id={id}#contact
Tujuan ketika UPDATE berhasil: index.php#contact
Fungsi redirect: header()
Penghentian pemrosesan: exit
Hasil pemeriksaan aktual: berhasil

Status: Selesai

Catatan kendala: "Tidak ada".

H.3 Pemertahanan Konteks Edit
Hasil pemeriksaan kode:

Kondisi kegagalan UPDATE: Sesuai
Primary key disertakan pada tujuan redirect ketika gagal: Ya
Tujuan redirect ketika gagal: index.php?id={id}#contact
Tujuan redirect ketika berhasil: index.php#contact
Catatan hasil pemeriksaan: berhasil

Status: Selesai.

H.4 Penampilan Flash Message
Variabel pesan kesalahan: $errors
Variabel pesan keberhasilan: $statusValidasi
Tampilan pesan kesalahan: `form-feedback-error'
Tampilan pesan keberhasilan: `form-feedback-success'
Fungsi penanganan keluaran: bersihkan()
Hasil pemeriksaan aktual:

Pesan kesalahan: Tersedia
Pesan keberhasilan: Tersedia
Posisi pesan: Sebelum formulir
Status: Selesai.

H.5 Pengelolaan Flash Message dan Session
Hasil pemeriksaan aktual:

Pengambilan form_errors: Sesuai
Pengambilan status_validasi: Sesuai
Pengambilan old_input: Sesuai
Pemeriksaan hasOldInput: Sesuai
Pengambilan blokir_form: Sesuai
Penghapusan session setelah diambil: Sesuai
Status: Selesai/Belum selesai

Catatan kendala: "Tidak ada".

I.1 Penyimpanan Nilai Masukan ke Session
Hasil pemeriksaan kode:

Validasi gagal: Tersedia
Record tidak ditemukan: Tersedia
Kueri UPDATE gagal disiapkan: Tersedia
Eksekusi UPDATE gagal: Tersedia
Catatan hasil pemeriksaan: berhasil

Status pemeriksaan: Sesuai

Catatan kendala: "Tidak ada".

I.2 Pengambilan Nilai Masukan dari Session
Hasil pemeriksaan kode:

Pengambilan $oldInput: Sesuai
Deklarasi $hasOldInput: Sesuai
Penghapusan $_SESSION["old_input"]: Sesuai
Urutan penempatan kode: Sesuai
Catatan hasil pemeriksaan: berhasil

Status pemeriksaan: Sesuai

Catatan kendala: "Tidak ada".

I.3 Penentuan Sumber Nilai Formulir
Hasil pemeriksaan kode:

$nilaiForm menggunakan $dataEdit ketika record ditemukan dan tidak terdapat old input: Sesuai
$nilaiForm menggunakan $oldInput ketika old input tersedia: Sesuai
$minatForm menggunakan sumber nilai yang sesuai: Sesuai
Catatan hasil pemeriksaan: berhasil

Status pemeriksaan: Sesuai

Catatan kendala: "Tidak ada".

Catat hasil pengujian aktual pada pertemuan 14
README.md.

I.4 Pengujian Pemertahanan Nilai Formulir
Data record yang diuji:

ID record: 9
Nama: Risva Auvira
Hasil pengujian:

Elemen formulir	Hasil tampilan
Nama	Sesuai
Email	Sesuai
Semester	tidak sesuai
Tanggal	Sesuai
Radio jenis pesan	Sesuai
Checkbox minat	Sesuai
Select program studi	Sesuai
Pesan	Sesuai
Catatan hasil pengujian: gagal berhasil ditampilkan kembali.

Status pengujian: Berhasil

Catatan kendala: "Tidak ada".

I.5 Pengujian Primary Key dan Record Tidak Ditemukan
Hasil pengujian primary key tidak valid:

ID yang diuji:-90, 0
Pesan kesalahan: Ditampilkan
Formulir: Diblokir
Hasil pengujian record tidak ditemukan:

ID yang diuji: 6
Pesan kesalahan: Ditampilkan
Formulir edit: Ditampilkan
Tombol Simpan Perubahan: Tidak ditampilkan
Catatan hasil pengujian: berhasil

Status pengujian: Berhasil

Catatan kendala: "Tidak ada".

J.1 Memastikan Pemisahan Aksi Formulir
Hasil pemeriksaan formulir tambah:

Nilai aksi: tambah
Primary key: Tidak dikirimkan
Hasil pemeriksaan formulir edit:

Nilai aksi: update
Primary key: 1
Hasil pemeriksaan record tidak ditemukan:

Aksi UPDATE: Tidak dikirimkan
Primary key UPDATE: Tidak dikirimkan
Catatan hasil pemeriksaan: berhasil

Status: Selesai.

J.2 Memastikan Formulir Edit Berdasarkan Record
Hasil pemeriksaan record ditemukan:

Data awal formulir: Ditampilkan
Tombol Simpan Perubahan: Ditampilkan
Tautan Batal: Ditampilkan
Hasil pemeriksaan record tidak ditemukan:

Pesan data tidak ditemukan: Ditampilkan
Tombol pengiriman formulir: Tidak ditampilkan
Hasil pemeriksaan mode tambah:

Tombol Kirim: Ditampilkan
Tombol Batal: Ditampilkan
Catatan hasil pengujian: berhasil

Status: Selesai.

J.3 Menerapkan dan Menguji Kondisi Penampilan Formulir -
Kondisi penampilan: if (!$blokirForm)

Pengujian kondisi normal: Formulir ditampilkan
Pengujian sementara $blokirForm = true: Formulir disembunyikan
Setelah perintah sementara dihapus: Formulir ditampilkan
Perintah pengujian sementara: Sudah dihapus
Catatan hasil pengujian: berhasil

Status: Selesai.

J.4 Memverifikasi Hasil UPDATE melalui READ
Data record yang diuji:

ID record: 5
Nama sebelum UPDATE: ojan
Nama setelah UPDATE: ojan
Hasil pengujian:

Proses UPDATE: Berhasil
Pesan keberhasilan: Ditampilkan
Data terbaru pada READ: Ditampilkan
Kesesuaian data hasil READ: Sesuai
Catatan hasil pengujian: berhasil

Status: Berhasil

Catatan kendala: "Tidak ada".