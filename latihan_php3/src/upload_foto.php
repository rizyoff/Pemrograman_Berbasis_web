<?php
function upload_foto($file)
{
    $hasil = [
        'status' => false,
        'message' => ''
    ];

    $fileName = $file['name'] ?? '';
    $tmpLocation = $file['tmp_name'] ?? '';
    $fileSize = $file['size'] ?? 0;

    if ($fileName === '' || $tmpLocation === '') {
        $hasil['message'] = 'Sorry, no file was uploaded.';
        return $hasil;
    }

    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'png', 'gif', 'jpeg'];

    if ($fileSize > 500000) {
        $hasil['message'] .= 'Sorry, your file is too large, max 500KB. ';
    }

    if (!in_array($fileExt, $allowed, true)) {
        $hasil['message'] .= 'Sorry, only JPG, JPEG, PNG & GIF files are allowed. ';
    }

    if ($hasil['message'] !== '') {
        $hasil['message'] .= 'Sorry, your file was not uploaded.';
        return $hasil;
    }

    $newName = date('YmdHis') . '.' . $fileExt;
    $uploadDestination = 'img/' . $newName;

    if (!is_dir('img')) {
        mkdir('img', 0777, true);
    }

    if (move_uploaded_file($tmpLocation, $uploadDestination)) {
        $hasil['status'] = true;
        $hasil['message'] = $newName;
    } else {
        $hasil['message'] = 'Sorry, there was an error uploading your file.';
    }

    return $hasil;
}
