
<?php 

$koneksi = mysqli_connect ("localhost","root","mysql","data");
echo "YAY BERHASIL";
if(mysqli_connect_error()){
    echo "koneksi database gagal", mysql_connect_error();
}

?>
