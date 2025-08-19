<?php
header('Content-Type: application/json');

include("helper.php");

if ($_SERVER["REQUEST_METHOD"] == 'PUT') {
    include("../../connect.php");


    if (isset($_GET['id'])) {
        if ($_GET['id'] != "") {
            $id = $_GET['id'];

            $search_id = $connect->query("SELECT * FROM users WHERE id = '$id'");
            $guru = $search_id->fetch_assoc();

            if ($guru == null) {
                $array_api = response_json(404, "ID tidak ditemukan");
            } else {
                $form_guru = json_decode(file_get_contents("php://input"));
                $name = $form_guru->name;
                $username = $form_guru->username;
                $password = $form_guru->password;
                $gender = $form_guru->gender;
                $pengajar_mapel = $form_guru->pengajar_mapel;

                if ($name == "" || $username == "" || $password == "" || $gender == "" || $pengajar_mapel == "") {
                    $array_api = response_json(400, "content not null");
                } else {
                    $update = $connect->query("UPDATE users SET name = '$name', username = '$username', password = '$password', gender = '$gender', pengajar_mapel = '$pengajar_mapel' WHERE id  = '$id'");
                    $array_api = response_json(200, " update Berhasil");
                }
            }
        } else {
            $array_api = response_json(400, "id not null");
        }
    } else {
        $array_api = response_json(400, "id not inputted yet");
    }
} else {
    $array_api = response_json(405, "method not allowed");
}

echo json_encode($array_api);