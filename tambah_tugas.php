<?php
require_once 'koneksi.php';
date_default_timezone_set('Asia/Jakarta');

// Logika Simpan Data
if (isset($_POST['btn_simpan'])) {
    // Trim dan escape input
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama_tugas']));
    $deskripsi = mysqli_real_escape_string($conn, trim($_POST['deskripsi']));
    $deadline = mysqli_real_escape_string($conn, $_POST['deadline']);
    
    if (!empty($nama)) {
        // Menambahkan kolom deskripsi ke dalam query INSERT
        $sql = "INSERT INTO tugas (nama_tugas, deskripsi, status) VALUES ('$nama', '$deskripsi', 'belum')";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: tugas2.php");
            exit;
        } else {
            echo "<script>alert('Gagal Simpan: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('Nama tugas tidak boleh kosong!');</script>";
    }
}

if (!empty($nama)) {
    // Tambahkan kolom deadline ke query
    $sql = "INSERT INTO tugas (nama_tugas, deskripsi, deadline, status) 
            VALUES ('$nama', '$deskripsi', '$deadline', 'belum')";
    // ... sisa kode lainnya tetap sama
}



?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Tugas - SMK Wikrama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('WhatsApp Image 2026-05-11 at 13.47.49.jpeg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            overflow-x: hidden;
        }
        .background-blur { position:fixed; top:0; left:0; width:100%; height:100%; background:url('pendidikan.jpg') no-repeat center; background-size:cover; filter:blur(4px); transform:scale(1.1); z-index:-2; }
        .bg-logo { position: fixed; top:20px; left:20px; width:90px; height:90px; background:url('belom.png') no-repeat center; background-size:contain; z-index:-1; opacity:0.9; }

        .main-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.49);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            width: 95%; 
            max-width: 1000px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.49);
        }
        .header-title { 
            color: #007bff; 
            font-weight: 800; 
            border-bottom: 3px solid #007bff;
            display: inline-block;
            margin-bottom: 30px;
            text-transform: uppercase;
        }
        .btn-simpan {
            background: #00d2ff;
            color: white;
            font-weight: bold;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            transition: 0.3s;
        }
        .btn-simpan:hover {
            background: #0099cc;
            transform: translateY(-2px);
            color: white;
        }
        .form-control:focus {
            border-color: #00d2ff;
            box-shadow: 0 0 0 0.25 mil rem rgba(0, 210, 255, 0.25);
        }
    </style>
</head>
<body>

<div class="background-blur"></div>
<div class="bg-logo"></div>

<div class="main-wrapper">
    <div class="glass-card">
        <h1 class="header-title">INPUT DATA TUGAS</h1>
        
        <form action="" method="POST">
            <div class="row g-4">
                <div class="col-md-8">
                    <label class="form-label fw-bold">Nama Tugas Utama</label>
                    <input type="text" name="nama_tugas" class="form-control form-control-lg" 
                           placeholder="Masukkan nama tugas di sini..." required autofocus>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label fw-bold">Status Awal</label>
                    <input type="text" class="form-control form-control-lg bg-light" value="BELUM SELESAI" readonly>
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold">Deskripsi Tugas</label>
                    <textarea name="deskripsi" class="form-control" rows="4" 
                              placeholder="Tambahkan detail atau instruksi tugas..."></textarea>
                </div>

                <div class="col-12 mt-4">
                    <div class="d-flex gap-3">
                        <button type="submit" name="btn_simpan" class="btn btn-simpan shadow">
                            SIMPAN KE DATABASE
                        </button>
                        <a href="tugas2.php" class="btn btn-outline-secondary d-flex align-items-center px-4" style="border-radius: 10px;">
                            Tidak Jadi
                        </a>

                        <div class="col-md-6 mt-3">
    <label class="form-label fw-bold">Batas Waktu (Deadline)</label>
    <input type="date" name="deadline" class="form-control form-control-lg" required>
</div>

                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

</body>
</html>