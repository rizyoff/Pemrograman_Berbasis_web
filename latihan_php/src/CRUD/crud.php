<?php
// ==================================
// KONEKSI DATABASE
// ==================================
$koneksi = mysqli_connect("app_db", "root", "rootsecret", "webdailyjurnal");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}  


// ==================================
// TAMPILKAN DATA ARTIKEL
// ==================================
$articles = mysqli_query($koneksi,
    "SELECT * FROM article ORDER BY id DESC"
);

// ==================================
// AMBIL DATA UNTUK EDIT
// ==================================
$edit = null;

if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];

    $stmt = mysqli_prepare($koneksi,
        "SELECT * FROM article WHERE id=?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $edit = mysqli_fetch_assoc($result);
}

// ==================================
// PROSES UPDATE DATA
// ==================================
if (isset($_POST['update'])) {
    $id = (int) $_POST['id'];
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date('Y-m-d H:i:s');

    $query = mysqli_prepare($koneksi,
        "UPDATE article SET judul=?, isi=?, tanggal=? WHERE id=?"
    );

    mysqli_stmt_bind_param($query, "sssi", $judul, $isi, $tanggal, $id);
    mysqli_stmt_execute($query);

    header("Location: crud.php");
    exit;
}

// ==================================
// PROSES TAMBAH DATA
// ==================================
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date('Y-m-d H:i:s');

    $query = mysqli_prepare($koneksi,
        "INSERT INTO article (judul, isi, tanggal) VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param($query, "sss", $judul, $isi, $tanggal);
    mysqli_stmt_execute($query);

    header("Location: crud.php");
    exit;
} 


// ==================================
// PROSES HAPUS DATA
// ==================================
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $query = mysqli_prepare($koneksi,
        "DELETE FROM article WHERE id=?"
    );

    mysqli_stmt_bind_param($query, "i", $id);
    mysqli_stmt_execute($query);

    header("Location: crud.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Article</title> 
</head>
<body>
<div>  
    <h1>CRUD Data Article</h1>
    
    <!-- GANTI NO 3 -->
     <!-- FORM TAMBAH / EDIT -->
<div>
    <h2><?= $edit ? 'Edit Artikel' : 'Tambah Artikel'; ?></h2>

    <div>
        <form method="POST">
            <input type="hidden" name="id" value="<?= $edit ? $edit['id'] : ''; ?>">
            <div>
                <label>Judul</label><br>
                <input type="text" name="judul" value="<?= htmlspecialchars($edit['judul'] ?? ''); ?>" required>
            </div>

            <div>
                <label>Isi Artikel</label><br>
                <textarea name="isi" rows="4" required><?= htmlspecialchars($edit['isi'] ?? ''); ?></textarea>
            </div> 

            <?php if ($edit) { ?>
                <button type="submit" name="update">Update</button> 
            <?php } else { ?>
                <button type="submit" name="simpan">Simpan</button>
            <?php } ?>
        </form>
    </div>
</div>
    
    <hr>
    <!-- TABEL DATA ARTIKEL -->
    <div>
        <h2>Daftar Artikel</h2>

        <div>
            <table border=1 cellpadding=5>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Isi</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;

                    while ($data = mysqli_fetch_assoc($articles)) {    
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($data['judul']); ?></td>
                        <td><?= htmlspecialchars($data['isi']); ?></td>
                        <td><?= htmlspecialchars($data['tanggal']); ?></td>
                        <td>
                        
			                <a href="crud.php?edit=<?= $data['id']; ?>">Edit</a> | 
                            <a href="crud.php?hapus=<?= $data['id']; ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
			                      
                        </td>
                    </tr>
                    <?php } ?>

                    <?php if (mysqli_num_rows($articles) == 0) { ?>
                    <tr>
                        <td colspan="5">Belum ada artikel</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
       
    </div>
</div>



</body>
</html>
