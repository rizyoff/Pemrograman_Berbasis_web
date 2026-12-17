<?php
include "koneksi.php";

$keyword = $_POST['keyword'] ?? '';

$sql = "SELECT * FROM article 
        WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
        ORDER BY tanggal DESC";

$stmt = $conn->prepare($sql);
$search = "%" . $keyword . "%";
$stmt->bind_param("ssss", $search, $search, $search, $search);
$stmt->execute();

$hasil = $stmt->get_result();

$no = 1;
while ($row = $hasil->fetch_assoc()) {
    $rowId = (int) $row["id"];
    $rowJudul = htmlspecialchars($row["judul"]);
    $rowTanggal = htmlspecialchars($row["tanggal"]);
    $rowUsername = htmlspecialchars($row["username"] ?? '');
    $rowIsi = htmlspecialchars($row["isi"]);

    if ($keyword !== '') {
        $highlight = '<span class="bg-danger-subtle">' . htmlspecialchars($keyword) . '</span>';
        $judul = str_ireplace($keyword, $highlight, $rowJudul);
        $tanggal = str_ireplace($keyword, $highlight, $rowTanggal);
        $username = str_ireplace($keyword, $highlight, $rowUsername);
        $isi = str_ireplace($keyword, $highlight, $rowIsi);
    } else {
        $judul = $rowJudul;
        $tanggal = $rowTanggal;
        $username = $rowUsername;
        $isi = $rowIsi;
    }

    $gambar = $row["gambar"] ?? '';
?>
    <tr>
        <td><?= $no++ ?></td>
        <td>
            <strong><?= $judul ?></strong>
            <br>pada : <?= $tanggal ?>
            <br>oleh : <?= $username ?>
        </td>
        <td><?= $isi ?></td>
        <td>
            <?php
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
                                <div class="mb-3">
                                    <label for="judul<?= $rowId ?>" class="form-label">Judul</label>
                                    <input type="hidden" name="id" value="<?= $rowId ?>">
                                    <input type="text" class="form-control" id="judul<?= $rowId ?>" name="judul"
                                        value="<?= htmlspecialchars($row["judul"]) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="isi<?= $rowId ?>">Isi</label>
                                    <textarea class="form-control" id="isi<?= $rowId ?>" name="isi" required><?= htmlspecialchars($row["isi"]) ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="gambar<?= $rowId ?>" class="form-label">Ganti Gambar</label>
                                    <input type="file" class="form-control" id="gambar<?= $rowId ?>" name="gambar">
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
                                <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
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
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">batal</button>
                                <input type="submit" value="hapus" name="hapus" class="btn btn-primary">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </td>
    </tr>
<?php } ?>
