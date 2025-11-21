<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id_barang = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) die("Barang tidak ditemukan.");

// Tambahan: bersihkan nama barang dari "www" di awal dan hapus ":"
$nama_barang = preg_replace('/^www\.?/i', '', trim($data['nama_barang']));
$nama_barang = str_replace(':', '', $nama_barang);

$tersedia = (int)$data['tersedia'];
$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peminjam = trim($_POST['peminjam']);
    $jumlah   = (int)$_POST['jumlah'];
    $catatan  = trim($_POST['catatan']);
    $tanggal  = trim($_POST['tanggal']); // ambil tanggal dari input

    if ($peminjam === '' || $jumlah <= 0 || $tanggal === '') {
        $error = "Isi semua data dengan benar.";
    } elseif ($jumlah > $tersedia) {
        $error = "Jumlah melebihi stok tersedia.";
    } else {
        $stmt = $mysqli->prepare("
            INSERT INTO transaksi (barang_id, peminjam, jenis, jumlah, catatan, tanggal)
            VALUES (?, ?, 'pinjam', ?, ?, ?)
        ");
        $stmt->bind_param('isiss', $id, $peminjam, $jumlah, $catatan, $tanggal);

        if ($stmt->execute()) {
            $stmt2 = $mysqli->prepare("UPDATE barang SET tersedia = tersedia - ? WHERE id_barang = ?");
            $stmt2->bind_param('ii', $jumlah, $id);
            $stmt2->execute();
            $success = "Barang berhasil dipinjam.";
            $tersedia -= $jumlah;
        } else {
            $error = "Gagal menyimpan transaksi: " . $mysqli->error;
        }
    }
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pinjam Barang</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* CSS tetap persis seperti kode awalmu */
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

        /* Pesan success dengan warna biru muda */
        p[style*="color:green"] {
            color: #4fc3f7; /* Biru muda */
            background: #e1f5fe; /* Background biru muda */
            border: 1px solid #bae1ff;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* Paragraf dengan warna biru muda */
        p {
            color: #4fc3f7; /* Biru muda */
            margin-bottom: 20px;
            font-size: 1.2em;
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
        input[type="date"] {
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
        input[type="date"]:focus {
            border-color: #ff69b4; /* Focus ke pink */
            box-shadow: 0 0 10px rgba(255, 105, 180, 0.5); /* Glow pink */
        }

        /* Textarea dengan border biru muda */
        textarea {
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #bae1ff; /* Border biru muda */
            border-radius: 15px; /* Sudut bulat */
            font-size: 1em;
            outline: none;
            resize: vertical;
            min-height: 80px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        textarea:focus {
            border-color: #ff69b4; /* Focus ke pink */
            box-shadow: 0 0 10px rgba(255, 105, 180, 0.5); /* Glow pink */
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
            textarea {
                padding: 10px;
            }
            
            button[type="submit"],
            button[type="button"] {
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>
<h2>Pinjam Barang <?= htmlspecialchars($nama_barang) ?></h2>

<?php if ($error) echo "<p style='color:red'>$error</p>"; ?>
<?php if ($success) echo "<p style='color:green'>$success</p>"; ?>

<p>Stok tersedia: <?= $tersedia ?></p>

<form method="post">
    <label>Nama Peminjam</label><br>
    <input type="text" name="peminjam" value="<?= htmlspecialchars($_POST['peminjam'] ?? '') ?>" required><br>

    <label>Jumlah</label><br>
    <input type="number" name="jumlah" value="<?= htmlspecialchars($_POST['jumlah'] ?? 1) ?>" min="1" <?= $tersedia>0?"max='$tersedia'":"" ?> required><br>

    <label>Catatan</label><br>
    <textarea name="catatan"><?= htmlspecialchars($_POST['catatan'] ?? '') ?></textarea><br>

    <label>Tanggal Pinjam</label><br>
    <input type="date" name="tanggal" value="<?= htmlspecialchars($_POST['tanggal'] ?? date('Y-m-d')) ?>" required><br><br>

    <button type="submit">Pinjam</button>
    <button type="button" onclick="window.location.href='index.php'">Kembali</button>
</form>
</body>
</html>