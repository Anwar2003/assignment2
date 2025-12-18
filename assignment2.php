<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'];
    
    if(isset($_POST['hashing'])){
        $hashed_password = password_hash($password,PASSWORD_BCRYPT);
        $_SESSION['hashed_password'] = $hashed_password;
        echo "hashed password = " , $hashed_password;




    



}}

if(isset($_POST['check'])){
    if(isset($_SESSION['hashed_password'])){
        $verify = password_verify($password, $_SESSION['hashed_password']);
        
        if($verify) {
            echo "Match!";
        } else {
            echo "No match";
        }
    } }






?>


<form method="POST">
    
    <input type="text" name="password" required>  
</br>
</br>
    <button type="submit" name= "hashing">hashing</button>
    <button type="submit" name= "check">check</button>

</form>