# Search Data (JQuery AJAX)

Selanjutnya pada menu managemen article akan ditambahkan fitur pencarian data pada bagian kanan atas table dengan menerapkan JQuery AJAX. 

JQuery AJAX digunakan pada fitur pencarian data di tabel karena memungkinkan data ditampilkan secara real-time tanpa perlu me-reload halaman. Dengan AJAX, keyword yang diketik user dapat langsung diproses dalam query untuk mengambil data dari database, lalu hasilnya ditampilkan kembali ke tabel secara cepat dan responsif. 

Selain itu, jQuery AJAX lebih mudah digunakan, kodenya ringkas, dan mempermudah pengambilan serta pembaruan data pada halaman, sehingga memberikan pengalaman user yang lebih nyaman dan efisien.

Untuk membuat fitur pencarian data yang harus disiapkan adalah :

- CDN JQuery
- Elemen Input untuk user mengetikkan keyword pencarian
- Table untuk tampilkan hasil pencarian data
- Logic query pencarian ke database berdasarkan keyword yang diterima
- AJAX Request untuk mengirim keyword ke bagian logic
- Event sebagai penentu kapan melakukan AJAX Request

![image.png](Search%20Data%20(JQuery%20AJAX)/image.png)

1. Pertama, tambahkan CDN JQuery pada bagian head di file admin.php.
Menggunakan CDN supaya dapat memanggil library JQuery tanpa perlu menyimpan file JQuery pada direktori project.
    
    ```html
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    ```
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%201.png)
    
2. Kemudian siapkan dulu tempat untuk search box (input search). Buat sebuah baris (row) yang di dalamnya dibagi menjadi 2 kolom (col) yang lebarnya sama. Kolom sebelah kiri untuk tombol Tambah Article dan sebelah kanan untuk Search Box.
    
    ```html
    		<div class="row mb-2">
            <div class="col-md-6">
                button add
            </div>
            <div class="col-md-6">
                search box
            </div>
        </div>
    ```
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%202.png)
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%203.png)
    
3. Pindahkan tombol Tambah Article ke bagian kolom sebelah kiri yang disiapkan pada langkah sebelumnya.
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%204.png)
    
    Pada kolom sebelah kanan, isi dengan elemen untuk Search Box. Beri id="search" pada elemen input sebagai selector supaya lebih mudah digunakan dengan JQuery AJAX nanti.
    
    ```html
    						<div class="input-group">
                    <input type="text" id="search" class="form-control" placeholder="Cari Artikel...">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>
                </div>
    ```
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%205.png)
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%206.png)
    
4. Pindahkan code yang berada diantara <tbody> dan </tbody> ke sebuah file baru bernama article_search.php. File ini nantinya berisi logic query pencarian ke database berdasarkan keyword yang diterima dari AJAX Request.
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%207.png)
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%208.png)
    
    Setelah itu, tambahkan atribut id="result" pada elemen <tbody> sebagai selector agar bagian tersebut lebih mudah diakses saat menggunakan jQuery AJAX untuk menampilkan data hasil pencarian.
    
    ```html
    <tbody id="result">
                        
    </tbody>
    ```
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%209.png)
    
5. Pada file article_search.php, sesuaikan perintah query yang digunakan untuk menampilkan semua data article dengan perintah yang akan digunakan ketika pencarian data nanti. Yang diganti adalah bagian yg di highlight ini (baris 2 dan 3).
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2010.png)
    
    Gantinya adalah code untuk :
    
    - Memanggil file koneksi.
    - Mengambil keyword yang dikirim (post) dari Search Box.
    - Menjalankan perintah query untuk menampilkan article namun berdasarkan keyword pencarian yang diterima. Keyword digunakan untuk mencocokkan data yang tersimpan pada field judul, isi, tanggal, dan username.
    
    ```php
    include "koneksi.php";
    
    $keyword = $_POST['keyword'];
    
    $sql = "SELECT * FROM article 
            WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
            ORDER BY tanggal DESC";
    
    $stmt = $conn->prepare($sql);
    $search = "%" . $keyword . "%";
    $stmt->bind_param("ssss", $search, $search, $search, $search);
    $stmt->execute();
    
    $hasil = $stmt->get_result();
    ```
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2011.png)
    
    Hasilnya saat ini pada menu article tidak ada data yang tampil, karena belum ada keyword yang berhasil dikirim maupun diterima.
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2012.png)
    
    Keyword dari Search Box pada file article.php akan dikirimkan oleh AJAX Request ke file article_search.php ini dengan method POST. Kemudian akan dilakukan pencarian ke database pada kolom judul, isi, tanggal, dan username yang isinya mengandung keyword yang dikirimkan dari AJAX Request.
    
    Hasil dari pencariannya akan ditampilkan dalam baris table yang ada pada menu article.
    
6. Pada file article.php tambahkan script JQuery AJAX untuk mengirimkan keyword ke file article_search.php menggunakan method POST. Hasilnya nanti akan ditampilkan pada elemen yang memiliki id=”result” yaitu <tbody>.
    
    Script tersebut dibungkus dalam sebuah fungsi yang bernama loadData().
    
    ```jsx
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
    </script>
    ```
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2013.png)
    
    Refresh halaman menu article lalu lihat pada tab console developer tools di browser (klik kanan pada jendela browser lalu pilih Inspect). 
    
    Pada saat pertama membuka halaman managemen article, fungsi load Data() akan dijalankan dan data article akan tampil semua karena keyword yang dikirimkan adalah kosong (””). Karena elemen input search masih kosong, user belum mengetik keyword apa-apa.
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2014.png)
    
    Jika tidak muncul request di tab console lihat settingnya, perhatikan bagian yang di kotak merah ini.
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2015.png)
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2016.png)
    
7. Supaya aplikasi bisa mengambil keyword yang diketikkan user pada Search Box, tambahkan script untuk mendeteksi event saat pengguna mengetik di Search Box (input dengan id=”search”). Sementara tampilkan dulu hasilnya dengan fungsi alert untuk cek hasilnya.
    
    ```jsx
    		// event pencarian
        $("#search").on("keyup", function() {
            let keyword = $(this).val();
            alert(keyword);
        });
    ```
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2017.png)
    
    Event yang digunakan adalah keyup, event pada JavaScript atau jQuery yang dijalankan ketika pengguna melepaskan tombol keyboard setelah menekannya.
    
    Event ini biasanya digunakan untuk mendeteksi perubahan input yang dilakukan pengguna pada elemen seperti input atau textarea.
    
    Yang diketik pada search box akan tampil dalam dialog box (alert).
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2018.png)
    
8. Setelah berhasil menangkap keyword yang diketikkan user, kirimkan keyword kepada fungsi loadData supaya bisa dikirimkan ke file article_search.php menggunakan JQuery AJAX.
    
    Ganti fungsi alert() dengan fungsi loadData().
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2019.png)
    
    Hasilnya, setiap user mengetik keyword pada search box akan muncul request POST ke file article_search.php. 
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2020.png)
    
    Lihat pada bagian Request terlihat keyword yang dikirimkan ke file article_search.php.
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2021.png)
    
    Kemudian lihat di bagian Response, terlihat code html hasil dari logic pencarian data dari file article_search.php yang akan ditampilkan pada elemen dengan id=”result”(tbody).
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2022.png)
    
    AJAX Request sudah berhasil dilakukan dan ditampilkan hasilnya. Namun, kalau seperti itu artinya request pencarian data akan selalu dilakukan setiap user mengetikkan karakter.
    
    Misalnya, ketika user mengetikkan keyword "taman" (5 karakter), request AJAX akan dikirimkan sebanyak 5 kali karena event keyup dijalankan setiap kali user melepaskan tombol keyboard. 
    
    Kondisi ini sebaiknya dihindari karena dapat menghasilkan request berulang yang tidak diperlukan dan berpotensi membebani server.
    
9. Tentukan aturan misalnya, request hanya dilakukan pada saat tidak ada keyword yang dikirimkan (menampilkan semua data) atau setelah user sudah mengetik minimal 3 karakter (menampilkan data sesuai keyword pencarian). 
    
    Untuk aturan seperti itu, tambahkan pengecekan kondisi menggunakan property length seperti ini.
    
    ```jsx
    if(keyword.length >= 3 || keyword.length === 0){
        loadData(keyword);
    }
    ```
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2023.png)
    
    Sehingga hasilnya, saat user ketik 2 huruf, belum ada request yang dikirim.
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2024.png)
    
    Saat user ketik 3 huruf, baru ada request yang dikirim.
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2025.png)
    
10. Berikan info keyword minimal 3 karakter pada atribut placeholder milik Search Box supaya user tahu aturan tersebut.
    
    ```html
    placeholder="Ketikkan minimal 3 karakter untuk pencarian.."
    ```
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2026.png)
    
    Lalu beri sedikit sentuhan style pada hasil pencarian supaya bisa men-highlight keyword yang user ketikkan. Manfaatkan fungsi str_ireplace() pada file article_search.php.
    ***Jika menggunakan PHP versi dibawah 8 maka gunakan fungsi str_replace() karena tidak support fungsi str_ireplace(). Namun fungsi str_replace() itu case-sensitif, jadi contohnya kata “php ≠ PHP ≠ Php”.**
    
    Fungsi ini akan mengganti (replace) data yang mengandung teks keyword dengan teks yang memiliki style dengan class bg-danger-subtle (warna background merah muda).
    
    ```php
    $judul = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($row["judul"]));
    $tanggal = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($row["tanggal"]));
    $username = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($row["username"]));
    $isi = str_ireplace($keyword, '<span class="bg-danger-subtle">' . $keyword . '</span>', htmlspecialchars($row["isi"]));
    ```
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2027.png)
    
    Hasilnya
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2028.png)
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2029.png)
    
    ![image.png](Search%20Data%20(JQuery%20AJAX)/image%2030.png)