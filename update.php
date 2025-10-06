<?php include('connection.php');

$id = $_GET['id'];
$query = " Select * from `test1` where id=$id";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
$language = $data['Course'];
$lang1 = explode(",", $language);

$n_error = $na_error = "";
$e_error = $em_error = "";
$a_error = "";
$ag_error = "";
$g_error = $p_error = $i_error = "";
$c_error = "";
$gender = $pro = "";
$inp = [];
?>
<!--                 Form Code -->


<?php

if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['u_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $pro = ($_POST['pro'] ?? '');
    $gender = ($_POST['gender'] ?? '');

    $inp = ($_POST['inp'] ?? []);
    $lang = implode(',', $inp);

    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    // echo $name."<br>";
    // echo $email."<br>";
    // echo $age."<br>";
    // echo $pro."<br>";
    // echo $gender."<br>";
    // echo $lang."<br>";
    // echo $comment."<br>";
    //     Validation
    if (empty($name)) {
        $n_error = "Name Filled is required";
    } elseif (!preg_match("/^[a-zA-Z ]*$/", $name)) {
        $na_error = "Name contain only letter ";
    }
    if (empty($email)) {
        $e_error = "Email Filled is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $em_error = "Invalid email ";
    }
    if (empty($age)) {
        $a_error = "Age Filled is required";
    } elseif ($age <= 0) {
        $ag_error = "Age Only in Positive digit ";
    }
    if (empty($gender)) {
        $g_error = "Gender Filled is required";
    }
    if (empty($pro)) {
        $p_error = "Proffession Filled is required";
    }
    if (empty($inp)) {
        $i_error = "Course Filled is required";
    }
    if (empty($comment)) {
        $c_error = "Write description";
    } else {

        $Query = "Update `test1` set Name='$name',Email='$email',Age='$age',Proffession='$pro',Gender='$gender',Course='$lang',Comment='$comment' WHERE id=$id";
        $data = mysqli_query($conn, $Query);
        if (!$data) {
            echo "<script>alert('Data Submittion Failed')</script>";
        } else {
            echo "<script>alert('Data Submit Successfully');
         window.location.href='display.php';
         </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <form method="post" action="">
        <div class="form-control">
            <label>Name</label>
            <input name="u_name" value="<?php echo $data['Name']; ?>" type="text" placeholder="Enter your name" />
            <span style="color: red;"><?php echo $n_error ?></span>
            <span style="color: red;"><?php echo $na_error ?></span>
        </div>
        <div class="form-control">
            <label>Email</label>
            <input name="email" value="<?php echo $data['Email']; ?>" type="text" placeholder="Enter your email" />
            <span style="color: red;"><?php echo $e_error; ?></span>
            <span style="color: red;"><?php echo $em_error; ?></span>
        </div>
        <div class="form-control">
            <label>Age</label>
            <input name="age" value="<?php echo $data['Age']; ?>" type="text" placeholder="Enter your age" />
            <span style="color: red;"><?php echo $a_error; ?></span>
            <span style="color: red;"><?php echo $ag_error; ?></span>
        </div>
        <div class="form-control">
            <label>Proffession</label>

            <select name="pro">
                <option value="student" <?php if ($data['Proffession'] == "student") echo "selected"; ?>>Student</option>
                <option value="intern" <?php if ($data['Proffession'] == "intern") echo "selected"; ?>>Intern</option>
                <option value="professional" <?php if ($data['Proffession'] == "professional") echo "selected"; ?>>Professional</option>
                <option value="other" <?php if ($data['Proffession'] == "other") echo "selected"; ?>>Other</option>
            </select>
            <span style="color: red;"><?php echo $p_error; ?></span>
        </div>
        <div class="form-control">
            <label>Gender</label>

            <input type="radio" name="gender" value="Male" <?php if ($data['Gender'] == "Male") echo "checked"; ?>> Male

            <input type="radio" name="gender" value="Female" <?php if ($data['Gender'] == "Female") echo "checked"; ?>>Female

            <input type="radio" name="gender" value="Other" <?php if ($data['Gender'] == "Other") echo "checked"; ?>>Other
            <span style="color: red;"><?php echo $g_error; ?></span>
        </div>
        <div class="form-control">
            <label>Languages and Frameworks known</label>

            <input type="checkbox" name="inp[]" value="C" <?php if (in_array("C", $lang1)) echo "checked"; ?>>C

            <input type="checkbox" name="inp[]" value="C++" <?php if (in_array("C++", $lang1)) echo "checked"; ?>>C++

            <input type="checkbox" name="inp[]" value="C#" <?php if (in_array("C#", $lang1)) echo "checked"; ?>>C#

            <input type="checkbox" name="inp[]" value="Java" <?php if (in_array("Java", $lang1)) echo "checked"; ?>>Java

            <input type="checkbox" name="inp[]" value="Python" <?php if (in_array("Python", $lang1)) echo "checked"; ?>>Python

            <input type="checkbox" name="inp[]" value="JavaScript" <?php if (in_array("JavaScript", $lang1)) echo "checked"; ?>>JavaScript
            <span style="color: red;"><?php echo $i_error; ?></span>
        </div>

        <div class="form-control">
            <label>Any comments or suggestions</label>
            <textarea name="comment" placeholder="Enter your comment here"></textarea>
            <span style="color: red;"><?php echo $c_error; ?></span>
        </div>
        <input type="submit" name="update" value="Update">
    </form>
</body>

</html>