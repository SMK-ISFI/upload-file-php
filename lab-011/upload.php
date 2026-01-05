<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Ambil nilai yang terdapat pada input file
  $file = $_FILES["file_upload"];

  // Untuk mendapatkan ekstensi file yang diupload
  $ekstensiFile = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
  // Tentukan maksimal ukuran file (max 1 mb)
  $maxSize = 1 * 1024 * 1024;
  // Mengganti nama file (tanggal dan waktu dalam satuan milidetik)
  $nameFileBaru = uniqid() . "." . $file["name"];

  // var_dump($file);
  $folderTujuan = "upload/";

  if ($file["error"] === 0) {
    // Pengecekan ekstensi file
    if ($ekstensiFile !== "png") {
      echo "File bukan bertipe .png";
      exit();
    }
    // Pengecekan ukuran file
    if ($file["size"] > $maxSize) {
      echo "File lebih dari 1 mb";
      exit();
    }

    // Berhasil upload
    // Kirim file ke folder upload
    move_uploaded_file($file["tmp_name"], $folderTujuan . $nameFileBaru);
    echo "Upload Berhasil";
  } else {
    // gagal upload
    echo "Upload Gagal";
  }
}
?>