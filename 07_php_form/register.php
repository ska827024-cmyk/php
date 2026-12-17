<form action="" method="POST"></form>
   <h1>Register Form</h1>
   <input type="text" placeholder="Enter username" name="username">
   <br><br>
   <input type="email" placeholder="Enter Email" name="email">
   <br><br>
   <input type="password" placeholder="Enter Password" name="password">
   <br><br>
   <button type="submit"> Register </button>

   <?php
   if($_SERVER['REQUEST_METHOD'] === "POST"){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(strlen($password)>= 8){
        echo"Register successfuly";
    }else{
        echo"Password should be more than 8 charaters"; 
    }
   }
   
   ?>


