<?php
require_once 'koneksi.php';
require_once 'tugas.php';
date_default_timezone_set('Asia/Jakarta');

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $res = mysqli_query($conn, "SELECT * FROM tugas WHERE id_tugas = '$id'");
    $data = mysqli_fetch_assoc($res);
    
    if ($data) {
        // Pastikan class Tugas di tugas.php sudah mendukung parameter deskripsi jika ingin ditampilkan via objek
        $obj = new Tugas($data['id_tugas'], $data['nama_tugas'], $data['status']);
        if ($_GET['action'] == 'toggle') {
            $obj->toggleStatus($conn);
        } elseif ($_GET['action'] == 'hapus') {
            $obj->hapusTugas($conn);
        }
    }
    header("Location: tugas2.php");
    exit;
}

// 2. AMBIL DATA
$daftarTugas = []; 
$result = mysqli_query($conn, "SELECT * FROM tugas ORDER BY id_tugas DESC");

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Kita tambahkan 'deskripsi' ke dalam array/objek
        $rowTugas = new stdClass();
        $rowTugas->id = $row['id_tugas'];
        $rowTugas->nama_tugas = $row['nama_tugas'];
        $rowTugas->deskripsi = $row['deskripsi']; // Kolom baru
        $rowTugas->status = $row['status'];
        $daftarTugas[] = $rowTugas;
    }
}

// 3. HITUNG PROGRES
$total = count($daftarTugas);
$selesai = count(array_filter($daftarTugas, fn($t) => $t->status == 'selesai'));
$persen = ($total > 0) ? round(($selesai / $total) * 100) : 0;

while ($row = mysqli_fetch_assoc($result)) {
    $rowTugas = new stdClass();
    $rowTugas->id = $row['id_tugas'];
    $rowTugas->nama_tugas = $row['nama_tugas'];
    $rowTugas->deskripsi = $row['deskripsi'];
    $rowTugas->status = $row['status'];
    $rowTugas->tgl_dibuat = $row['tgl_dibuat']; // Ambil tgl dibuat
    $rowTugas->deadline = $row['deadline'];     // Ambil deadline
    $daftarTugas[] = $rowTugas;
}

// 2. AMBIL DATA
$daftarTugas = []; 
$result = mysqli_query($conn, "SELECT * FROM tugas ORDER BY id_tugas DESC");

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $rowTugas = new stdClass();
        $rowTugas->id = $row['id_tugas'];
        $rowTugas->nama_tugas = $row['nama_tugas'];
        $rowTugas->deskripsi = $row['deskripsi'];
        $rowTugas->status = $row['status'];
        
        // TAMBAHKAN DUA BARIS INI:
        $rowTugas->tgl_dibuat = $row['tgl_dibuat']; 
        $rowTugas->deadline = $row['deadline'];     
        
        $daftarTugas[] = $rowTugas;
    }
}

// 2. AMBIL DATA
$daftarTugas = []; 
$result = mysqli_query($conn, "SELECT * FROM tugas ORDER BY id_tugas DESC");

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $rowTugas = new stdClass();
        $rowTugas->id = $row['id_tugas'];
        $rowTugas->nama_tugas = $row['nama_tugas'];
        $rowTugas->deskripsi = $row['deskripsi'];
        $rowTugas->status = $row['status'];
        
        // --- TAMBAHKAN DUA BARIS DI BAWAH INI ---
        $rowTugas->tgl_dibuat = isset($row['tgl_dibuat']) ? $row['tgl_dibuat'] : null;
        $rowTugas->deadline = isset($row['deadline']) ? $row['deadline'] : null;
        // ----------------------------------------
        
        $daftarTugas[] = $rowTugas;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Manajemen Tugas - SMK Wikrama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: url('pendidikan.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }
        .main-wrapper {
            min-height: 100vh;
            padding: 140px 0 50px 0; 
            position: relative;
        }
        .container-full { width: 95%; margin: 0 auto; }
        .glass-card {
            background: rgba(255, 255, 255, 0.49);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.63);
            border: 1px solid rgba(255, 255, 255, 0.33);
        }
        .header-title { color: #007bff; font-weight: 800; }
        .btn-tambah { background: #00d2ff; color: white; font-weight: bold; border-radius: 12px; }
        .tugas-selesai { text-decoration: line-through; color: #aaa !important; }
        .text-deskripsi { font-size: 0.9rem; color: #666; display: block; margin-top: 4px; font-weight: normal; }
       
        .background-blur { position:fixed; top:0; left:0; width:100%; height:100%; background:url('pendidikan.jpg') no-repeat center; background-size:cover; filter:blur(4px); transform:scale(1.1); z-index:-2; }
        .bg-logo { position: fixed; top:20px; left:20px; width:90px; height:90px; background:url('belom.png') no-repeat center; background-size:contain; z-index:-1; opacity:0.9; }
        
    </style>
</head>
<body>

<div class="background-blur"></div>
<div class="bg-logo"></div>

<div class="main-wrapper">
    <div class="container-full">
        <div class="glass-card">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <div>
                    <h1 class="display-5 header-title mb-0">SISTEM MANAJEMEN TUGAS</h1>
                    <p class="text-muted">Dashboard Kelompok 5 • Terhubung ke Database</p>
                </div>
                <div class="text-end">
                    <a href="tambah_tugas.php" class="btn btn-tambah btn-lg px-4 shadow-sm">+ TUGAS BARU</a>
                    <h5 class="mt-2 text-dark fw-bold"><?= date('l, d F Y') ?></h5>
                </div>
            </div>

            <div class="mb-5">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-bold">Progres Penyelesaian</span>
                    <span class="fw-bold text-primary"><?= $persen ?>% Selesai</span>
                </div>
                <div class="progress" style="height: 15px; border-radius: 10px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: <?= $persen ?>%; background: #007bff;"></div>
                </div>
            </div>

            <div class="table-responsive shadow-sm" style="border-radius: 15px; overflow: hidden;">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th style="width: 55%; padding-left: 20px;">DETAIL TUGAS</th>
                <th class="text-center" style="width: 15%;">STATUS</th>
                <th class="text-center" style="width: 30%;">AKSI</th>
                <th class="text-center" style="width: 45%">DEADLINE</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($daftarTugas)): ?>
                <tr>
                    <td colspan="4" class="text-center py-5 text-muted">
                        <i class="bi bi-clipboard-x d-block mb-2" style="font-size: 2rem;"></i>
                        Data tidak ditemukan di database.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($daftarTugas as $t): 
                    $isSelesai = ($t->status == 'selesai');
                    $statusClass = $isSelesai ? 'tugas-selesai text-muted' : 'fw-bold text-dark';
                    $badgeClass = $isSelesai ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis';
                ?>
                <tr>
                    <td class="ps-4">
                        <span class="<?= $statusClass ?> d-block mb-1" style="font-size: 1.05rem;">
                            <?= htmlspecialchars($t->nama_tugas) ?>
                        </span>
                        <small class="text-muted">
                            <?= !empty($t->deskripsi) ? htmlspecialchars($t->deskripsi) : '<em class="opacity-50">Tidak ada deskripsi.</em>' ?>
                        </small>
                    </td>
                    <td class="text-center">
                        <span class="badge <?= $badgeClass ?> rounded-pill px-3 py-2 border">
                            <?= strtoupper($t->status) ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <a href="?action=toggle&id=<?= $t->id ?>" 
                               class="btn btn-sm <?= $isSelesai ? 'btn-light' : 'btn-primary' ?> rounded-pill px-3">
                                <i class="bi <?= $isSelesai ? 'bi-arrow-counterclockwise' : 'bi-check2' ?> me-1"></i>
                                <?= $isSelesai ? 'Batal' : 'Selesai' ?>
                            </a>
                            <a href="?action=hapus&id=<?= $t->id ?>" 
                               class="btn btn-sm btn-outline-danger rounded-pill px-3" 
                               onclick="return confirm('Hapus tugas ini?')">
                                <i class="bi bi-trash3 me-1"></i> Hapus
                            </a>
                        </div>

                        <div class="d-flex gap-3 mt-2" style="font-size: 0.8rem;">
    <span class="text-secondary">
        <i class="bi bi-calendar-plus"></i> Dibuat: 
        <?= (!empty($t->tgl_dibuat)) ? date('d/m/Y', strtotime($t->tgl_dibuat)) : '-' ?>
    </span>
    <span class="text-primary">
        <i class="bi bi-alarm"></i> Deadline: 
        <?= (!empty($t->deadline)) ? date('d/m/Y', strtotime($t->deadline)) : '-' ?>
    </span>
</div>

                        <td class="ps-4">
        <span class="<?= (strtotime($t->deadline) < time() && $t->status != 'selesai') ? 'text-danger fw-bold' : 'text-primary' ?>">
            <i class="bi bi-alarm"></i> <?= date('d/m/Y', strtotime($t->deadline)) ?>
        </span>
    </div>
</td>
    </div>
</td>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
    </div>
</div>
</body>
</html>