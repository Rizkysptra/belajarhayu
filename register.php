<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Register berhasil! Silakan login.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Register gagal');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - Aplikasi Tugas</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif; }
        
        body { 
            height:100vh; 
            display:flex; 
            justify-content:center; 
            align-items:center; 
            position:relative; 
            overflow:hidden; 
        }

        /* BACKGROUND IMAGE */
        .background-blur { 
            position:fixed; 
            top:0; 
            left:0; 
            width:100%; 
            height:100%; 
            background: url('pendidikan.jpg') no-repeat center center; 
            background-size:cover; 
            filter:blur(4px); 
            transform:scale(1.1); 
            z-index:-2; 
        }

        /* LOGO POJOK */
        .bg-logo { 
            position: fixed; 
            top:20px; 
            left:20px; 
            width:90px; 
            height:90px; 
            background:url('belom.png') no-repeat center; 
            background-size:contain; 
            z-index:-1; 
            opacity:0.9; 
        }

        /* JUDUL ATAS */
        .atas { 
            position:absolute; 
            top:40px; 
            text-align:center; 
            width:100%; 
            color:white; 
        }
        .judul-atas { font-size:50px; }
        .subjudul { font-size:20px; opacity:.9; }

        .container { 
            width:400px; 
            background:rgba(247, 245, 245, 0.3); 
            border-radius:25px; 
            padding:30px; 
            box-shadow:0 20px 60px rgba(0,0,0,0.3); 
            z-index:1; 
        }

        h2 { margin-bottom:20px; text-align:center; }
        .input-group { margin-bottom:15px;
     }
        input { width:100%; padding:12px; border-radius:10px; border:1px solid #efecec; }
        
        .input-password { position:relative; }
        .input-password span { 
            position:absolute; 
            right:10px; 
            top:50%; 
            transform:translateY(-50%); 
            cursor:pointer; 
        }

        button { 
            width:100%; 
            padding:12px; 
            border:none; 
            border-radius:10px; 
            background:linear-gradient(135deg,#4facfe,#00c6ff); 
            color:white; 
            font-weight:bold; 
            cursor:pointer; 
        }

        .toggle { margin-top:15px; text-align:center; font-size:14px; }
       .toggle a { 
  color: #4facfe; 
  text-decoration: none; 
  font-weight: bold;
  /* Corrected text-shadow: requires offset values */
  text-shadow: 1px 1px 2px rgba(85, 84, 84, 0.5); 
  transition: color 0.3s ease, text-shadow 0.3s ease;
  text-decoration: none !important; 
  border-bottom: none !important; /* Terkadang garis bawah dibuat dengan border */
}

.toggle a:hover {
  color: #4facfe; /* A lighter shade for the hover state */
  text-shadow: 1px 1px 5px rgba(102, 100, 100, 0.7);
  text-decoration: underline;
}
        .strength { font-size:12px; margin-top:5px; }
    </style>
</head>
<body>
    <div class="background-blur"></div>
    <div class="bg-logo"></div>

    <div class="atas">
        <h1 class="judul-atas">Selamat Datang</h1>
        <p class="subjudul">Di aplikasi tugas</p>
    </div>

    <div class="container">
        <h2>Daftar Akun</h2>
        <form method="POST">
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="input-group">
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div class="input-group input-password">
                <input type="password" id="registerPass" name="password" placeholder="Password" required onkeyup="checkStrength(this.value)">
                <span onclick="togglePassword('registerPass', this)">🙈</span>
                <div class="strength" id="strengthText"></div>
            </div>
            <button name="register">Daftar</button>
        </form>
        <div class="toggle">
            Sudah punya akun? <a href="login.php">Masuk</a>
        </div>
    </div>

    <script>
        function togglePassword(id,el){
            const input=document.getElementById(id);
            input.type=input.type==="password"?"text":"password";
            el.innerText=input.type==="text"?"🙈":"👁️";
        }
        function checkStrength(pass){
            const text=document.getElementById("strengthText");
            if(pass.length < 5){ 
                text.innerText="Lemah ❌"; 
                text.style.color="red"; 
            } else if(pass.length < 8){ 
                text.innerText="Sedang ⚠️"; 
                text.style.color="orange"; 
            } else { 
                text.innerText="Kuat ✅"; 
                text.style.color="green"; 
            }
        }
    </script>
</body>
</html>