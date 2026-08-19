<?php
include "config/koneksi.php";
include "app/models/AbsensiModel.php";
$model = new AbsensiModel($conn);
if (isset($_POST['simpan'])) {
    $id_guru = 1;
    $id_mapel = 1;
    $bulan = $_POST['bulan'];
    foreach ($_POST['status'] as $id_murid => $tanggalData) {
        foreach ($tanggalData as $tanggal => $status) {
            $model->simpanAbsensi(
                $id_murid,
                $id_guru,
                $id_mapel,
                $bulan,
                $tanggal,
                $status
            );
        }
    }
    echo "<script>
        alert('Absensi berhasil disimpan!');
        window.location='index.php';
    </script>";
    exit;
}
$dataMurid = $model->getMurid();
include "app/views/absensi.php";
?>