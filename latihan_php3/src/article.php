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
    <div class="row mb-2">
        <div class="col-md-6">
            <!-- Button tambah data -->
            <button type="button" class="btn btn-secondary mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg"></i> Tambah Article
            </button>
        </div>
        <div class="col-md-6">
            <div class="input-group">
                <input type="text" id="search" class="form-control" placeholder="Ketikkan minimal 3 karakter untuk pencarian..">
                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th class="w-25">Judul</th>
                        <th class="w-75">Isi</th>
                        <th class="w-25">Gambar</th>
                        <th class="w-25">Aksi</th>
                    </tr>
                </thead>
                <tbody id="result">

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
                        <label for="judul" class="form-label">Judul</label>
                        <input type="text" class="form-control" id="judul" name="judul" placeholder="Tuliskan Judul Artikel" required>
                    </div>
                    <div class="mb-3">
                        <label for="isi">Isi</label>
                        <textarea class="form-control" id="isi" placeholder="Tuliskan Isi Artikel" name="isi" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="gambar" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="gambar" name="gambar">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function loadData(keyword = '') {
        $.ajax({
            url: "article_search.php",
            type: "POST",
            data: {
                keyword: keyword
            },
            success: function(data) {
                $("#result").html(data);
            }
        });
    }

    // panggil fungsi pada saat awal load halaman article
    loadData();

    // event pencarian
    $("#search").on("keyup", function() {
        let keyword = $(this).val();
        if (keyword.length >= 3 || keyword.length === 0) {
            loadData(keyword);
        }
    });
</script>
