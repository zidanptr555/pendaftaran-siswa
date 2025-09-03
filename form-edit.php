<?php

include("config.php");

if( !isset($_GET['id']) ){
    header('Location: list-siswa.php');
}

$id = $_GET['id'];
$sql = "SELECT * FROM calon_siswa WHERE id=$id";
$query = mysqli_query($db, $sql);
$siswa = mysqli_fetch_assoc($query);

if( mysqli_num_rows($query) < 1 ){
    die("data tidak ditemukan...");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Formulir Edit Siswa | Digital Talent</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateEditForm() {
            var nama = document.forms["editForm"]["nama"].value;
            var alamat = document.forms["editForm"]["alamat"].value;
            var jk = document.forms["editForm"]["jenis_kelamin"].value;
            var agama = document.forms["editForm"]["agama"].value;
            var sekolah = document.forms["editForm"]["sekolah_asal"].value;
            if (nama == "" || alamat == "" || jk == "" || agama == "" || sekolah == "") {
                alert("Semua kolom harus diisi!");
                return false;
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <header>
            <h3>Formulir Edit Siswa</h3>
        </header>

        <form name="editForm" action="proses-edit.php" onsubmit="return validateEditForm()" method="POST">
            <fieldset>
                <input type="hidden" name="id" value="<?php echo $siswa['id'] ?>" />
                <p>
                    <label for="nama">Nama: </label>
                    <input type="text" name="nama" placeholder="nama lengkap" value="<?php echo $siswa['Nama'] ?>" />
                </p>
                <p>
                    <label for="alamat">Alamat: </label>
                    <textarea name="alamat"><?php echo $siswa['Alamat'] ?></textarea>
                </p>
                <p>
                    <label for="jenis_kelamin">Jenis Kelamin: </label>
                    <?php $jk = $siswa['Jenis_kelamin']; ?>
                    <label><input type="radio" name="jenis_kelamin" value="Laki-laki" <?php echo ($jk == 'Laki-laki') ? "checked": "" ?>> Laki-laki</label>
                    <label><input type="radio" name="jenis_kelamin" value="Perempuan" <?php echo ($jk == 'Perempuan') ? "checked": "" ?>> Perempuan</label>
                </p>
                <p>
                    <label for="agama">Agama: </label>
                    <?php $agama = $siswa['Agama']; ?>
                    <select name="agama">
                        <option <?php echo ($agama == 'Islam') ? "selected": "" ?>>Islam</option>
                        <option <?php echo ($agama == 'Kristen') ? "selected": "" ?>>Kristen</option>
                        <option <?php echo ($agama == 'Hindu') ? "selected": "" ?>>Hindu</option>
                        <option <?php echo ($agama == 'Budha') ? "selected": "" ?>>Budha</option>
                        <option <?php echo ($agama == 'Atheis') ? "selected": "" ?>>Atheis</option>
                    </select>
                </p>
                <p>
                    <label for="sekolah_asal">Sekolah Asal: </label>
                    <input type="text" name="sekolah_asal" placeholder="nama sekolah" value="<?php echo $siswa['Sekolah_asal'] ?>" />
                </p>
                <p>
                    <input type="submit" value="Simpan" name="simpan" />
                </p>
            </fieldset>
        </form>
        <p><a href="list-siswa.php">Kembali ke Daftar Siswa</a></p>
    </div>
</body>
</html>