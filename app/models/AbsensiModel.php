<?php
class AbsensiModel
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    // Menampilkan data murid
    public function getMurid()
    {
        return mysqli_query($this->conn, "SELECT * FROM murid");
    }
    // Menyimpan absensi
    public function simpanAbsensi($id_murid, $id_guru, $id_mapel, $bulan, $tanggal, $status)
    {
        $sql = "INSERT INTO absensi
                (id_murid, id_guru, id_mapel, bulan, tanggal, status)
                VALUES
                ('$id_murid','$id_guru','$id_mapel','$bulan','$tanggal','$status')";
        if (!mysqli_query($this->conn, $sql)) {
            die("Error MySQL : " . mysqli_error($this->conn));
        }
    }
}
?>