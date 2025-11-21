<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$error = '';

// Jika user tidak upload foto → pakai default.png
$foto = "default.png";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama_barang   = trim($_POST['nama_barang']);
    $jenis_barang  = trim($_POST['jenis_barang']);
    $kode_barang   = trim($_POST['kode_barang']);
    $jumlah        = (int)$_POST['jumlah'];
    $tanggal_masuk = $_POST['tanggal_masuk'];

    // Upload foto (jika ada)
    if (!empty($_FILES['foto']['name'])) {

        $upload_dir = __DIR__ . '/uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $foto = 'foto_' . time() . '_' . rand(1000,9999) . '.' . $ext;
        $target_file = $upload_dir . $foto;

        $allowed = ['jpg','jpeg','png','gif'];
        if (!in_array($ext, $allowed)) {
            $error = "Format foto harus JPG/PNG/GIF.";
        } else {
            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                $error = "Gagal upload foto.";
            }
        }
    }

    if ($error === '') {

        $stmt = $mysqli->prepare("INSERT INTO barang 
        (nama_barang, jenis_barang, kode_barang, jumlah, tanggal_masuk, foto, tersedia)
        VALUES (?, ?, ?, ?, ?, ?, ?)");

        if (!$stmt) die("Query error: ".$mysqli->error);

        // tersedia = jumlah awal
        $tersedia = $jumlah;

        $stmt->bind_param("sssissi",
            $nama_barang, 
            $jenis_barang, 
            $kode_barang,
            $jumlah, 
            $tanggal_masuk, 
            $foto,
            $tersedia
        );

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan: ".$stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tambah Barang</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(135deg, #ffb3ba 0%, #bae1ff 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        body > * {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            border: 2px solid #ffb3ba;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        h2 {
            font-size: 2em;
            color: #ff69b4;
            margin-bottom: 20px;
        }

        p.error {
            color: #d63384;
            background: #fce4ec;
            border: 1px solid #f8bbd9;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        form { display: flex; flex-direction: column; }

        label {
            text-align: left;
            font-weight: bold;
            color: #4fc3f7;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="file"] {
            padding: 12px;
            border: 2px solid #bae1ff;
            border-radius: 15px;
            margin-bottom: 15px;
            transition: .3s;
        }

        input:focus {
            border-color: #ff69b4;
            box-shadow: 0 0 10px rgba(255, 105, 180, .5);
        }

        button {
            background: linear-gradient(45deg, #ff69b4, #ffb3ba);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            margin: 5px 0;
            font-weight: bold;
            transition: .3s;
        }

        button:hover {
            background: linear-gradient(45deg, #4fc3f7, #bae1ff);
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

<h2>Tambah Barang</h2>

<?php if ($error) echo "<p class='error'>$error</p>"; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Nama Barang</label>
    <input type="text" name="nama_barang" required>

    <label>Jenis Barang</label>
    <input type="text" name="jenis_barang" required>

    <label>Kode Barang</label>
    <input type="text" name="kode_barang" required>

    <label>Jumlah</label>
    <input type="number" name="jumlah" required>

    <label>Tanggal Masuk</label>
    <input type="date" name="tanggal_masuk" required>

    <label>Foto Barang</label>
    <input type="file" name="foto" accept="image/*">

    <button type="submit">Simpan</button>
    <button type="button" onclick="window.location.href='index.php'">Kembali</button>
</form>

</body>
</html>