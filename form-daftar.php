<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran Siswa Baru | Digital Talent</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateForm() {
            var nama = document.forms["daftarForm"]["nama"].value;
            var alamat = document.forms["daftarForm"]["alamat"].value;
            var jk = document.forms["daftarForm"]["jenis_kelamin"].value;
            var agama = document.forms["daftarForm"]["agama"].value;
            var sekolah = document.forms["daftarForm"]["sekolah_asal"].value;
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
            <h3>Formulir Pendaftaran Siswa Baru</h3>
        </header>

        <form name="daftarForm" action="proses-pendaftaran.php" onsubmit="return validateForm()" method="POST">
            <fieldset>
                <p>
                    <label for="nama">Nama: </label>
                    <input type="text" name="nama" placeholder="nama lengkap" />
                </p>
                <p>
                    <label for="alamat">Alamat: </label>
                    <textarea name="alamat"></textarea>
                </p>
                <p>
                    <label for="jenis_kelamin">Jenis Kelamin: </label>
                    <label><input type="radio" name="jenis_kelamin" value="Laki-laki"> Laki-laki</label>
                    <label><input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan</label>
                </p>
                <p>
                    <label for="agama">Agama: </label>
                    <select name="agama">
                        <option>Islam</option>
                        <option>Kristen</option>
                        <option>Hindu</option>
                        <option>Budha</option>
                        <option>Atheis</option>
                    </select>
                </p>
                <p>
                    <label for="sekolah_asal">Sekolah Asal: </label>
                    <input type="text" name="sekolah_asal" placeholder="nama sekolah" />
                </p>
                <p>
                    <input type="submit" value="Daftar" name="daftar" />
                </p>
            </fieldset>
        </form>
        <p><a href="index.php">Kembali ke Halaman Utama</a></p>
    </div>
</body>
</html>