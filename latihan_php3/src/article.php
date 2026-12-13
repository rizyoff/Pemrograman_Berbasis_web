<?php
include "upload_foto.php";

function show_article_alert($message)
{
    echo "<script>
        alert('" . addslashes($message) . "');
        document.location='admin.php?page=article';
    </script>";
    exit;
}

if (isset($_POST['simpan']) || isset($_POST['hapus'])) {
    if (isset($_POST['hapus'])) {
        $id = (int) $_POST['id'];
        $gambar = $_POST['gambar'] ?? '';

        if ($gambar !== '' && file_exists('img/' . $gambar)) {
            unlink('img/' . $gambar);
        }

        $stmt = $conn->prepare("DELETE FROM article WHERE id = ?");
        $stmt->bind_param("i", $id);
        $hapus = $stmt->execute();
        $stmt->close();

        show_article_alert($hapus ? 'Hapus data sukses' : 'Hapus data gagal');
    }

    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $nama_gambar = $_FILES['gambar']['name'] ?? '';

    if ($nama_gambar !== '') {
        $cek_upload = upload_foto($_FILES['gambar']);
        if (!$cek_upload['status']) {
            show_article_alert($cek_upload['message']);
        }
        $gambar = $cek_upload['message'];
    } else {
        $gambar = '';
    }

    if (isset($_POST['id']) && $_POST['id'] !== '') {
        $id = (int) $_POST['id'];
        $gambar_lama = $_POST['gambar_lama'] ?? '';

        if ($nama_gambar === '') {
            $gambar = $gambar_lama;
        } elseif ($gambar_lama !== '' && file_exists('img/' . $gambar_lama)) {
            unlink('img/' . $gambar_lama);
        }

        $stmt = $conn->prepare("UPDATE article
                                SET judul=?, isi=?, gambar=?, tanggal=?, username=?
                                WHERE id=?");
        $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
        $simpan = $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO article (judul, isi, gambar, tanggal, username)
                                VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
        $simpan = $stmt->execute();
    }

    $stmt->close();
    show_article_alert($simpan ? 'Simpan data sukses' : 'Simpan data gagal');
}
?>

<div class="container px-0">
    <div class="row">
        <button type="button" class="btn btn-secondary mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i> Tambah Article
        </button>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th class="w-25">Judul</th>
                        <th class="w-50">Isi</th>
                        <th class="w-25">Gambar</th>
                        <th class="w-25">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM article ORDER BY tanggal DESC";
                    $hasil = $conn->query($sql);
                    $no = 1;
                    while ($row = $hasil->fetch_assoc()) {
                        $rowId = (int) $row["id"];
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row["judul"]) ?></strong>
                                <br>pada : <?= htmlspecialchars($row["tanggal"]) ?>
                                <br>oleh : <?= htmlspecialchars($row["username"] ?? '') ?>
                            </td>
                            <td><?= htmlspecialchars($row["isi"]) ?></td>
                            <td>
                                <?php
                                $gambar = $row["gambar"] ?? '';
                                if ($gambar !== '' && file_exists('img/' . $gambar)) {
                                    echo '<img src="img/' . htmlspecialchars($gambar) . '" class="img-fluid" alt="Gambar Artikel">';
                                }
                                ?>
                            </td>
                            <td>
                                <a href="#" title="edit" class="badge rounded-pill text-bg-success"
                                    data-bs-toggle="modal" data-bs-target="#modalEdit<?= $rowId ?>">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" title="delete" class="badge rounded-pill text-bg-danger"
                                    data-bs-toggle="modal" data-bs-target="#modalHapus<?= $rowId ?>">
                                    <i class="bi bi-x-circle"></i>
                                </a>

                                <!-- Awal Modal Edit -->
                                <div class="modal fade" id="modalEdit<?= $rowId ?>" data-bs-backdrop="static"
                                    data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5">Edit Article</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="post" action="" enctype="multipart/form-data">
                                                <div class="modal-body">
                                                    <input type="hidden" name="id" value="<?= $rowId ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label">Judul</label>
                                                        <input type="text" class="form-control" name="judul"
                                                            value="<?= htmlspecialchars($row["judul"]) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Isi</label>
                                                        <textarea class="form-control" name="isi" required><?= htmlspecialchars($row["isi"]) ?></textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Ganti Gambar</label>
                                                        <input type="file" class="form-control" name="gambar">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Gambar Lama</label>
                                                        <?php if ($gambar !== '' && file_exists('img/' . $gambar)) { ?>
                                                            <br><img src="img/<?= htmlspecialchars($gambar) ?>" class="img-fluid" alt="Gambar Artikel">
                                                        <?php } ?>
                                                        <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($gambar) ?>">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <input type="submit" value="Simpan" name="simpan" class="btn btn-primary">
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- Awal Modal Hapus -->
                                <div class="modal fade" id="modalHapus<?= $rowId ?>" data-bs-backdrop="static"
                                    data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5">Konfirmasi Hapus Article</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="post" action="" enctype="multipart/form-data">
                                                <div class="modal-body">
                                                    Yakin akan menghapus artikel "<strong><?= htmlspecialchars($row["judul"]) ?></strong>"?
                                                    <input type="hidden" name="id" value="<?= $rowId ?>">
                                                    <input type="hidden" name="gambar" value="<?= htmlspecialchars($gambar) ?>">
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <input type="submit" value="Hapus" name="hapus" class="btn btn-danger">
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Article -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="modalTambahLabel">Tambah Article</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" class="form-control" name="judul" placeholder="Tuliskan Judul Artikel" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Isi</label>
                        <textarea class="form-control" placeholder="Tuliskan Isi Artikel" name="isi" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        <input type="file" class="form-control" name="gambar">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <input type="submit" value="Simpan" name="simpan" class="btn btn-primary">
                </div>
            </form>
        </div>
    </div>
</div>
