<?php

header("Content-Type: application/json");

$conn = mysqli_connect("localhost","root","","tokogrosir");

if(!$conn){
    die("Koneksi database gagal");
}


// ================= TAMBAH PRODUK =================

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $input = json_decode(file_get_contents("php://input"), true);

    $nama = $input['nama'];
    $harga = $input['harga'];
    $stok = $input['stok'];

    $query = "INSERT INTO produk(nama_produk,harga,stok)
              VALUES('$nama','$harga','$stok')";

    mysqli_query($conn,$query);

    echo json_encode([
        "pesan"=>"Produk berhasil ditambahkan"
    ]);
}


// ================= EDIT PRODUK =================

else if($_SERVER['REQUEST_METHOD'] == 'PUT'){

    $input = json_decode(file_get_contents("php://input"), true);

    $id = $input['id'];
    $nama = $input['nama'];
    $harga = $input['harga'];
    $stok = $input['stok'];

    $query = "UPDATE produk 
              SET nama_produk='$nama',
                  harga='$harga',
                  stok='$stok'
              WHERE id='$id'";

    mysqli_query($conn,$query);

    echo json_encode([
        "pesan"=>"Produk berhasil diupdate"
    ]);
}


// ================= HAPUS PRODUK =================

else if($_SERVER['REQUEST_METHOD'] == 'DELETE'){

    $input = json_decode(file_get_contents("php://input"), true);

    $id = $input['id'];

    $query = "DELETE FROM produk WHERE id='$id'";

    mysqli_query($conn,$query);

    echo json_encode([
        "pesan"=>"Produk berhasil dihapus"
    ]);
}


// ================= TAMPILKAN PRODUK =================

else {

    $data = [];

    $query = mysqli_query($conn,"SELECT * FROM produk");

    while($row = mysqli_fetch_assoc($query)){

        $data[] = [
            "id"=>$row['id'],
            "nama"=>$row['nama_produk'],
            "harga"=>$row['harga'],
            "stok"=>$row['stok']
        ];
    }

    echo json_encode($data);
}

?>