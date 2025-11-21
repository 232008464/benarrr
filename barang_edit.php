<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

// Ambil data barang
$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id_barang = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$data = $res->fetch_assoc()) {
    die("Barang tidak ditemukan.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama_barang   = trim($_POST['nama_barang']);
    $jenis_barang  = trim($_POST['jenis_barang']);
    $kode_barang   = trim($_POST['kode_barang']);
    $jumlah        = (int)$_POST['jumlah'];
    $tanggal_masuk = $_POST['tanggal_masuk'];

    $foto = $data['foto']; // default tetap foto lama

    // Upload foto baru jika ada
    if (!empty($_FILES['foto']['name'])) {
        $upload_dir = __DIR__ . '/uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $new_foto = 'foto_' . time() . '_' . rand(1000,9999) . '.' . $ext;
        $target_file = $upload_dir . $new_foto;

        $allowed = ['jpg','jpeg','png','gif'];
        if (!in_array($ext, $allowed)) {
            $error = "Format foto harus JPG/PNG/GIF.";
        } else {
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                // hapus foto lama jika ada
                if (!empty($foto) && file_exists($upload_dir.$foto)) {
                    unlink($upload_dir.$foto);
                }
                $foto = $new_foto;
            } else {
                $error = "Gagal upload foto.";
            }
        }
    }

    if ($error === '') {
        $stmt = $mysqli->prepare("UPDATE barang SET 
            nama_barang = ?, 
            Jenis_barang = ?, 
            kode_barang = ?, 
            jumlah = ?, 
            tanggal_masuk = ?, 
            foto = ?
            WHERE id_barang = ?");
        $stmt->bind_param(
            "sssissi",
            $nama_barang,
            $jenis_barang,
            $kode_barang,
            $jumlah,
            $tanggal_masuk,
            $foto,
            $id
        );

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal update: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Barang</title>
    <style>
        /* Reset dasar untuk konsistensi */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body dengan background pink muda yang lembut */
        body {
            font-family: 'Comic Sans MS', cursive, sans-serif; /* Font cute dan gemes */
            background: linear-gradient(135deg, #ffb3ba 0%, #bae1ff 100%); /* Gradient pink ke biru muda */
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        /* Container utama dengan desain bulat dan shadow */
        body > * {
            background: rgba(255, 255, 255, 0.9); /* Background putih transparan */
            border-radius: 20px; /* Sudut bulat untuk kesan gemes */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); /* Shadow lembut */
            padding: 40px;
            width: 100%;
            max-width: 500px;
            text-align: center;
            border: 2px solid #ffb3ba; /* Border pink */
        }

        /* Judul h2 dengan warna pink */
        h2 {
            color: #ff69b4; /* Pink cerah */
            margin-bottom: 20px;
            font-size: 2em;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        /* Pesan error dengan warna pink gelap */
        p[style*="color:red"] {
            color: #d63384; /* Pink gelap */
            background: #fce4ec; /* Background pink muda */
            border: 1px solid #f8bbd9;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* Form styling */
        form {
            display: flex;
            flex-direction: column;
        }

        /* Label dengan warna biru muda */
        label {
            color: #4fc3f7; /* Biru muda */
            margin-bottom: 5px;
            font-weight: bold;
            text-align: left;
        }

        /* Input fields dengan border biru muda dan efek focus pink */
        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="file"] {
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #bae1ff; /* Border biru muda */
            border-radius: 15px; /* Sudut bulat */
            font-size: 1em;
            outline: none;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus,
        input[type="file"]:focus {
            border-color: #ff69b4; /* Focus ke pink */
            box-shadow: 0 0 10px rgba(255, 105, 180, 0.5); /* Glow pink */
        }

        /* Gambar preview dengan border pink */
        img {
            width: 100px;
            height: auto;
            border-radius: 10px;
            border: 2px solid #ffb3ba; /* Border pink */
            margin-bottom: 10px;
        }

        /* Span untuk tidak ada foto */
        span {
            color: gray;
            font-style: italic;
            margin-bottom: 10px;
            display: block;
        }

        /* Button dengan background pink dan hover biru muda */
        button[type="submit"],
        button[type="button"] {
            background: linear-gradient(45deg, #ff69b4, #ffb3ba); /* Gradient pink */
            color: white;
            border: none;
            border-radius: 25px; /* Sudut bulat */
            padding: 12px 20px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            box-shadow: 0 5px 15px rgba(255, 105, 180, 0.3);
            margin: 5px;
        }

        button[type="submit"]:hover,
        button[type="button"]:hover {
            background: linear-gradient(45deg, #4fc3f7, #bae1ff); /* Hover ke biru muda */
            transform: translateY(-2px); /* Efek lift */
            box-shadow: 0 7px 20px rgba(79, 195, 247, 0.4);
        }

        button[type="submit"]:active,
        button[type="button"]:active {
            transform: translateY(0);
        }

        /* Responsivitas untuk layar kecil */
        @media (max-width: 480px) {
            body > * {
                padding: 20px;
                margin: 20px;
            }
            
            h2 {
                font-size: 1.5em;
            }
            
            input[type="text"],
            input[type="number"],
            input[type="date"],
            input[type="file"] {
                padding: 10px;
            }
            
            img {
                width: 80px;
            }
            
            button[type="submit"],
            button[type="button"] {
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>
<h2>Edit Barang</h2>

<?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST" enctype="multipart/form-data">
    <label>Nama Barang</label><br>
    <input type="text" name="nama_barang" value="<?= htmlspecialchars($data['nama_barang']) ?>" required><br><br>

    <label>Jenis Barang</label><br>
    <input type="text" name="jenis_barang" value="<?= htmlspecialchars($data['jenis_barang']) ?>" required><br><br>

    <label>Kode Barang</label><br>
    <input type="text" name="kode_barang" value="<?= htmlspecialchars($data['kode_barang']) ?>" required><br><br>

    <label>Jumlah</label><br>
    <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" required><br><br>

    <label>Tanggal Masuk</label><br>
    <input type="date" name="tanggal_masuk" value="<?= $data['tanggal_masuk'] ?>" required><br><br>

    <label>Foto Barang</label><br>
    <?php if (!empty($data['foto']) && file_exists(__DIR__.'/uploads/'.$data['foto'])): ?>
        <img src="uploads/<?= htmlspecialchars($data['foto']) ?>" style="width:100px;"><br>
    <?php else: ?>
        <span>(Tidak ada foto)</span><br>
    <?php endif; ?>
    <input type="file" name="foto" accept="image/*"><br><br>

    <button type="submit">Update</button>
    <button type="button" onclick="window.location.href='index.php'">Kembali</button>
</form>
</body>
</html>