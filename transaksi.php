<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$query = "
    SELECT t.id_transaksi, b.nama_barang, t.peminjam, t.jenis, t.jumlah, t.catatan, t.tanggal
    FROM transaksi t
    JOIN barang b ON t.barang_id = b.id_barang
    ORDER BY t.tanggal DESC
";
$result = $mysqli->query($query);
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Riwayat Transaksi</title>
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
            max-width: 1200px; /* Lebih lebar untuk table */
            text-align: center;
            border: 2px solid #ffb3ba; /* Border pink */
            overflow-x: auto; /* Untuk table yang panjang */
        }

        /* Judul h1 dengan warna pink */
        h1 {
            color: #ff69b4; /* Pink cerah */
            margin-bottom: 20px;
            font-size: 2.5em;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        /* Paragraf dengan warna biru muda */
        p {
            color: #4fc3f7; /* Biru muda */
            margin-bottom: 20px;
            font-size: 1.2em;
        }

        /* Table styling dengan border pink */
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        th, td {
            border: 1px solid #ffb3ba; /* Border pink */
            padding: 12px;
            vertical-align: top;
            text-align: left;
        }

        th {
            background: linear-gradient(45deg, #ff69b4, #ffb3ba); /* Gradient pink untuk header */
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background: #fce4ec; /* Background pink muda untuk baris genap */
        }

        tr:hover {
            background: #e1f5fe; /* Background biru muda saat hover */
        }

        /* Kelas untuk jenis pinjam dan kembali */
        .pinjam {
            color: #4fc3f7; /* Biru muda untuk pinjam */
            font-weight: bold;
        }

        .kembali {
            color: #ff69b4; /* Pink untuk kembali */
            font-weight: bold;
        }

        /* Button styling dengan tema pink-biru */
        .button {
            padding: 10px 15px;
            margin: 5px;
            text-decoration: none;
            border-radius: 15px; /* Sudut bulat */
            color: white;
            font-weight: bold;
            transition: background 0.3s ease, transform 0.2s ease;
            display: inline-block;
            background: linear-gradient(45deg, #ff69b4, #ffb3ba); /* Pink */
        }

        .button:hover {
            background: linear-gradient(45deg, #d63384, #ff69b4); /* Pink gelap */
            transform: translateY(-2px);
        }

        /* Responsivitas untuk layar kecil */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 10px;
            }
            
            h1 {
                font-size: 2em;
            }
            
            th, td {
                padding: 8px;
                font-size: 0.9em;
            }
            
            .button {
                padding: 8px 12px;
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Riwayat Transaksi</h1>

    <p><a class="button" href="index.php">Kembali ke Inventaris</a></p>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Peminjam</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Catatan</th>
            <th>Tanggal</th>
        </tr>
        <?php
        $no = 1;
        while ($row = $result->fetch_assoc()):
            $jenisClass = $row['jenis'] === 'pinjam' ? 'pinjam' : 'kembali';
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
            <td><?= htmlspecialchars($row['peminjam']) ?></td>
            <td class="<?= $jenisClass ?>"><?= htmlspecialchars($row['jenis']) ?></td>
            <td><?= (int)$row['jumlah'] ?></td>
            <td><?= htmlspecialchars($row['catatan']) ?></td>
            <td><?= $row['tanggal'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>