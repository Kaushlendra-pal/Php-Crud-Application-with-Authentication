<?php

$n_error =$na_error = "";
$e_error =$em_error = "";
$a_error = "";$ag_error = "";
$g_error =$p_error =$i_error = "";
$c_error = "";
$gender=$pro="";
$inp=[];

include('connection.php');

if(isset($_POST['submit'])){
    $name =mysqli_real_escape_string($conn,$_POST['u_name']);
    $email =mysqli_real_escape_string($conn,$_POST['email']);
    $age =mysqli_real_escape_string($conn,$_POST['age']);
    $pro =($_POST['pro']??'');
    $gender =($_POST['gender']??'');

    $inp = ($_POST['inp']??[]);
    $lang = implode(',',$inp);

    $comment =mysqli_real_escape_string($conn,$_POST['comment']);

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
   if(empty($age)){
    $a_error = "Age Filled is required";
   }
   elseif($age<=0){
    $ag_error ="Age Only in Positive digit ";
   }
    if(empty($gender)){
    $g_error = "Gender Filled is required";
   }
    if(empty($pro)){
    $p_error = "Proffession Filled is required";
   }
    if(empty($inp)){
    $i_error = "Course Filled is required";
   }
   if(empty($comment)){
    $c_error = "Write description";
   }
   else{
     $sql = "Select * from `test1` where Email = '$email'";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result)!=0) {
                echo "<script>alert('User already exist');
            window.location.href='registration.php';</script>";
            }
            else{
             $Query = "Insert into `test1` (id,Name,Email,Age,Proffession,Gender,Course,Comment)
                    Values('','$name','$email','$age','$pro','$gender','$lang','$comment')";
             $data = mysqli_query($conn,$Query);
             echo header('location:login.php') ;
            }

    $name ="";
    $email ="";
    $age ="";
    $pro ="";
    $gender ="";
    $inp ="";
    $comment ="";

      if(!$data){
        echo "<script>alert('Data Submittion Failed')</script>";
      }else{
         echo "<script>alert('Data Submit Successfully')</script>";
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
            <label>Name</label>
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
        <div class="form-control">
            <label>Age</label>
            <input name="age" type="text" placeholder="Enter your age" />
            <span style="color: red;" ><?php echo $a_error; ?></span>
            <span style="color: red;" ><?php echo $ag_error; ?></span>
        </div>
        <div class="form-control">
            <label>Proffession</label>
           
            <select name="pro">
                <option  value="student" <?php if ($pro=="student") echo "selected"; ?> >Student</option>
                <option  value="intern">Intern</option>
                <option  value="professional">Professional</option>
                <option  value="other">Other</option>
            </select>
            <span style="color: red;" ><?php echo $p_error; ?></span>
        </div>
        <div class="form-control">
            <label>Gender</label>
            
                <input type="radio" name="gender" value="Male" <?php if ($gender=="Male") echo "checked"; ?>> Male
           
                <input type="radio" name="gender" value="Female">Female
          
                <input type="radio" name="gender" value="Other">Other
                <span style="color: red;" ><?php echo $g_error; ?></span>
        </div>
        <div class="form-control">
            <label>Languages and Frameworks known</label>
           
                <input type="checkbox" name="inp[]" value="C" <?php if (in_array("C", $inp)) echo "checked"; ?> >C
           
                <input type="checkbox" name="inp[]" value="C++" <?php if (in_array("C++", $inp)) echo "checked"; ?> >C++
           
                <input type="checkbox" name="inp[]" value="C#" <?php if (in_array("C#", $inp)) echo "checked"; ?> >C#
         
                <input type="checkbox" name="inp[]" value="Java" <?php if (in_array("Java", $inp)) echo "checked"; ?> >Java
           
                <input type="checkbox" name="inp[]" value="Python" <?php if (in_array("Python", $inp)) echo "checked"; ?> >Python
           
                <input type="checkbox" name="inp[]" value="JavaScript" <?php if (in_array("JavaScript", $inp)) echo "checked"; ?> >JavaScript
                <span style="color: red;" ><?php echo $i_error; ?></span>
        </div>

        <div class="form-control">
            <label>Any comments or suggestions</label>
            <textarea name="comment" placeholder="Enter your comment here"></textarea>
            <span style="color: red;" ><?php echo $c_error; ?></span>
        </div>
       <input type="submit" name="submit" value="Submit" >
       <a href="http://localhost/first-test/login.php"><button type="button" >Back</button> </a>
    </form>
</body>
</html>