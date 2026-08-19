<!DOCTYPE html>
<html>
<head>
    <title>Daftar Hadir Murid</title>
    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>
<h2 align="center">DAFTAR HADIR MURID</h2>
<form method="POST" action="">
<table border="0">
<tr>
<td>Mata Pelajaran</td>
<td>:</td>
<td>
<input type="text" name="mapel">
</td>
</tr>

<tr>
<td>Kelas</td>
<td>:</td>
<td>
<input type="text" name="kelas">
</td>
</tr>

<tr>
<td>Nama Guru</td>
<td>:</td>
<td>
<input type="text" name="guru">
</td>
</tr>

<tr>
<td>Bulan</td>
<td>:</td>
<td>
<input type="text" name="bulan">
</td>
</tr>

</table>
<br>

<table>
    <tr>
        <th>No</th>
        <th>Nama Murid</th>
    
    <?php
    for($i=1;$i<=30;$i++)
    {
    ?>

    <th><?= $i ?></th>
    <?php
    }
    ?>
    </tr>

<?php
$no = 1;
while($row=mysqli_fetch_assoc($dataMurid))
{
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nama_murid'] ?></td>
        <?php
        for($i=1;$i<=30;$i++)
        {
        ?>
            <td>  
                <select name="status[<?= $row['id_murid'] ?>][<?= $i ?>]">
                    <option value="Hadir">H</option>
                    <option value="Izin">I</option>
                    <option value="Sakit">S</option>
                    <option value="Alpha">A</option>
            </select>
            </td>    
            <?php
        }
        ?>
    </tr>
<?php
}
?>
</table>
<br><br>
<input type="submit" name="simpan" value="Simpan Absensi">

</form>
</body>
</html>
