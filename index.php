<!DOCTYPE html>
<html>
<head>
    <title>Pendaftaran Siswa Baru | Digital Talent</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h3>Pendaftaran Siswa Baru</h3>
            <h1>SMP BINA NUSANTARA</h1>
        </header>

        <?php if(isset($_GET['status'])): ?>
        <div class="notifikasi <?php echo ($_GET['status'] == 'sukses') ? 'sukses' : 'gagal'; ?>">
            <p>
                <?php
                    if($_GET['status'] == 'sukses'){
                        echo "Pendaftaran siswa baru berhasil!";
                    } else {
                        echo "Pendaftaran gagal!";
                    }
                ?>
            </p>
        </div>
        <?php endif; ?>

        <nav>
            <ul>
                <li><a href="form-daftar.php">Daftar Baru</a></li>
                <li><a href="list-siswa.php">Pendaftar</a></li>
            </ul>
        </nav>
    </div>
</body>
</html>