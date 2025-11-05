
<?php
include "koneksi.php";
if(isset ($_POST['registrasi'])){
    
    $username=$_POST['username'];
    $password=password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama=$_POST['nama_lengkap'];
    $query ="INSERT INTO users(username,password,nama_lengkap) VALUES ( $username,$password,$nama)";
    $result= mysqli_query($koneksi, $query);
    if($result){
        echo "<scrip>alert ('Registrasi berhasil!');
        window.location='login.php';</script>";

    } else{
        echo "gagal mendaftar";
    }


}
?>









<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel= "stylesheet" href="style.css">

</head>
<body>
    <div class="conlog"> 
    <h2>Form Registrasi</h2>
    <form method="POST">
        <fieldset>
        <table>
            <tr>
            <td>
                <label for="username"> Masukkan Username</label>
            </td>
            <td>
                <input type="text" name="username" placeholder="Username" required><br>
            </td>
            </tr>
            <tr>
                <td>
                    <label for="password">Masukkan Password </label>
                </td>
                <td>
                <input type="password" name="password" placeholder="Password" required><br>
                </td>
            </tr>
            <tr>
            <td>
                <label for="nama_lengkap"> Nama Lengkap</label>
            </td>
            <td>
                <input type="text" name="nama_lengkap" placeholder="Nama" required><br>
            </td>
            </tr>

            
    
                   

        </table> 
        <tr>
            <td colspan="2" style="text-align: center;">
            <button type="submit" name="login"> Login</button>
            </td>
        </tr>  
        </fieldset>  
    </form>
   
    <p >Create Account <a href="register.php">Daftar di sini</a></p>   
    </div>
</body>
</html>