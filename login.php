<?php
session_start();
$n_error =$na_error = "";
$e_error =$em_error = "";

include('connection.php');

if(isset($_POST['Login'])){
    $name =mysqli_real_escape_string($conn,$_POST['u_name']);
    $email =mysqli_real_escape_string($conn,$_POST['email']);
   
       //     Validation
   if(empty($name)){
    $n_error = "Name Filled is required";
   }
   elseif(!preg_match("/^[a-zA-Z ]*$/", $name)){
    $na_error ="Name contain only letter ";
   } 
   if(empty($email)){
    $e_error = "Email Filled is required";
   }
   elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $em_error ="Invalid email ";
   } 
   else{
     $sql = "Select * from `test1` where Email = '$email' && Name='$name'";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result)==1) {

                 $_SESSION['user'] = $name;
                header("location:display.php");
              
            }else{
                echo "<script>alert('Invalid UserName & Email')</script>";
            }

        }




}


?>


<!--                 Form Code -->

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <form method="post" action="" >
        <div class="form-control">
            <label>UserName</label>
            <input name="u_name" type="text" placeholder="Enter your name" />
            <span style="color: red;" ><?php echo $n_error ?></span>
            <span style="color: red;" ><?php echo $na_error ?></span>
        </div>
        <div class="form-control">
            <label>Email</label>
            <input name="email" type="text" placeholder="Enter your email" />
            <span style="color: red;" ><?php echo $e_error; ?></span>
             <span style="color: red;" ><?php echo $em_error; ?></span>
        </div>
       
       <input type="submit" name="Login" value="Login" >
       <a href="registration.php"> Registration here </a>
    </form>
</body>
</html>