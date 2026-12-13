<?php
    $nameserver = "app_db";
    $username = "root";
    $password = "rootsecret";

    $db = "webdailyjurnal";

    $koneksi = new mysqli($nameserver,$username,$password,$db);

    if($koneksi->connect_error){
        die("koneksi pedot om".$koneksi->connection_error);
        echo "mati bos";
    }
    else{
        // echo "koneksi sukses";
    }


?>