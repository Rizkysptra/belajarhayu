
<?php
class Tugas {
    public $id;
    public $nama_tugas;
    public $status;

    public function __construct($id, $nama_tugas, $status) {
        $this->id = $id;
        $this->nama_tugas = $nama_tugas;
        $this->status = $status;
    }

    public function toggleStatus($conn) {
        $status_baru = ($this->status == 'belum') ? 'selesai' : 'belum';
        $sql = "UPDATE tugas SET status = '$status_baru' WHERE id_tugas = '$this->id'";
        return mysqli_query($conn, $sql);
    }

    // --- FITUR BARU: HAPUS ---
    public function hapusTugas($conn) {
        $sql = "DELETE FROM tugas WHERE id_tugas = '$this->id'";
        return mysqli_query($conn, $sql);
    }

    public function getStatusLabel() {
        return ($this->status == 'selesai') ? "Selesai" : "Belum Selesai";
    }
}
?>