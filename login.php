<?php
session_start();
require_once 'koneksi.php';
require_once 'helpers.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT id, password FROM user WHERE username = ?");
    
    if ($stmt === false) {
        die("Gagal prepare query: " . $mysqli->error);
    }

    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {

        // ❗ Kalau password kamu di database TIDAK DI-HASH, ubah ke:
        if ($password === $row['password']) {

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $username;

            header('Location: index.php');
            exit;
        }

    }

    $error = "Username atau password salah.";

    $stmt->close();
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login - Inventaris</title>
    <style>
        /* assets/style.css - Digabungkan langsung */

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
            height: 100vh;
            overflow: hidden;
        }

        /* Container utama dengan desain bulat dan shadow */
        .container {
            background: rgba(255, 255, 255, 0.9); /* Background putih transparan */
            border-radius: 20px; /* Sudut bulat untuk kesan gemes */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); /* Shadow lembut */
            padding: 40px;
            width: 100%;
            max-width: 400px;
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
        input[type="password"] {
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #bae1ff; /* Border biru muda */
            border-radius: 15px; /* Sudut bulat */
            font-size: 1em;
            outline: none;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #ff69b4; /* Focus ke pink */
            box-shadow: 0 0 10px rgba(255, 105, 180, 0.5); /* Glow pink */
        }

        /* Button dengan background pink dan hover biru muda */
        button[type="submit"] {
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
        }

        button[type="submit"]:hover {
            background: linear-gradient(45deg, #4fc3f7, #bae1ff); /* Hover ke biru muda */
            transform: translateY(-2px); /* Efek lift */
            box-shadow: 0 7px 20px rgba(79, 195, 247, 0.4);
        }

        button[type="submit"]:active {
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
            
            input[type="text"],
            input[type="password"] {
                padding: 10px;
            }
            
            button[type="submit"] {
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Username</label><br>
        <input type="text" name="username" required><br>
        
        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>