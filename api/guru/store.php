<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');

include('helper.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include("../../connect.php");

    $form_guru = json_decode(file_get_contents("php://input"));
    if($form_guru != NULL){
        $name = $form_guru->name;
        $username = $form_guru->username;
        $password = $form_guru->password;
        $gender = $form_guru->gender;
        $pengajar_mapel = $form_guru->pengajar_mapel;

        if($name == "" || $username == "" || $password == "" || $gender == "" || $pengajar_mapel == "") {

            $array_api = response_json(400, 'Data kurang, harus diisi');
        }
        else {

        if($gender != "L" && $gender != "P"){

            $array_api = response_json(400, 'Gender hanya boleh L atau P');
          
        }
        else{
             $store = $connect->query("INSERT INTO users (name, username, password, gender, pengajar_mapel) VALUES ('$name', '$username', '$password', '$gender', '$pengajar_mapel')");
             $array_api = response_json(200, 'Berhasil menambah data Guru');
        } 
        }

    }
    else{
            $array_api = response_json(400, 'Data tidak boleh kosong');
    }

}
else{
    $array_api = response_json(405, 'Metode tidak diizinkan');
}

echo json_encode($array_api);

?>