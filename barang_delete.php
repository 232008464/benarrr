<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

// Ambil data barang untuk konfirmasi
$stmt = $mysqli->prepare("SELECT nama_barang, foto FROM barang WHERE id_barang = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$data = $res->fetch_assoc()) {
    die("Barang tidak ditemukan.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $foto = $data['foto'];

    // Hapus file foto jika ada
    if (!empty($foto) && file_exists(__DIR__ . '/uploads/' . $foto)) {
        unlink(__DIR__ . '/uploads/' . $foto);
    }

    // Hapus data barang
    $stmt = $mysqli->prepare("DELETE FROM barang WHERE id_barang = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        header('Location: index.php');
        exit;
    } else {
        $error = "Gagal menghapus barang: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hapus Barang</title>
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
        .container {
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
        .error {
            color: #d63384; /* Pink gelap */
            background: #fce4ec; /* Background pink muda */
            border: 1px solid #f8bbd9;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* Paragraf konfirmasi dengan warna biru muda */
        p {
            color: #4fc3f7; /* Biru muda */
            margin-bottom: 20px;
            font-size: 1.2em;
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
        .muted {
            color: gray;
            font-style: italic;
            margin-bottom: 10px;
            display: block;
        }

        /* Form styling */
        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Button dengan background pink dan hover biru muda */
        button[type="submit"] {
            background: linear-gradient(45deg, #f44336, #e57373); /* Merah untuk delete, tapi dengan tema */
            color: white;
            border: none;
            border-radius: 25px; /* Sudut bulat */
            padding: 12px 20px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            box-shadow: 0 5px 15px rgba(244, 67, 54, 0.3);
            margin: 5px;
        }

        button[type="submit"]:hover {
            background: linear-gradient(45deg, #d32f2f, #f44336);
            transform: translateY(-2px); /* Efek lift */
            box-shadow: 0 7px 20px rgba(211, 47, 47, 0.4);
        }

        button[type="submit"]:active {
            transform: translateY(0);
        }

        /* Button kembali dengan background biru muda */
        .btn-kembali {
            background: linear-gradient(45deg, #4fc3f7, #bae1ff); /* Biru muda */
            color: white;
            border: none;
            border-radius: 25px; /* Sudut bulat */
            padding: 12px 20px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            box-shadow: 0 5px 15px rgba(79, 195, 247, 0.3);
            margin: 5px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-kembali:hover {
            background: linear-gradient(45deg, #29b6f6, #4fc3f7);
            transform: translateY(-2px); /* Efek lift */
            box-shadow: 0 7px 20px rgba(41, 182, 246, 0.4);
        }

        .btn-kembali:active {
            transform: translateY(0);
        }

        /* Responsivitas untuk layar kecil */
        @media (max-width: 480px) {
            .container {
                padding: 20px;
                margin: 20px;
            }
            
            h2 {
                font-size: 1.5em;
            }
            
            p {
                font-size: 1em;
            }
            
            img {
                width: 80px;
            }
            
            button[type="submit"],
            .btn-kembali {
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Hapus Barang</h2>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p>Apakah Anda yakin ingin menghapus barang "<strong><?= htmlspecialchars($data['nama_barang']) ?></strong>"?</p>

    <?php if (!empty($data['foto']) && file_exists(__DIR__.'/uploads/'.$data['foto'])): ?>
        <img src="uploads/<?= htmlspecialchars($data['foto']) ?>" alt="Foto Barang"><br>
    <?php else: ?>
        <span class="muted">(Tidak ada foto)</span>
    <?php endif; ?>

    <form method="POST">
        <button type="submit" name="confirm_delete">Ya, Hapus</button>
        <a href="index.php" class="btn-kembali">Kembali</a>
    </form>
</div>
</body>
</html>