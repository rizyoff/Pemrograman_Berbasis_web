<?php
    $nameserver = "app_db";
    $username = "root";
    $password = "rootsecret";

    $db = "webdailyjurnal";

    $koneksi = new mysqli($nameserver,$username,$password,$db);

    if($koneksi->connect_error){
        die("koneksi terputus".$koneksi->connection_error);
        echo "mati bos";
    }
    else{
        // echo "koneksi sukses";
    }


?>