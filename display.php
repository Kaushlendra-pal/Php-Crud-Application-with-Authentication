<?php include('connection.php');
 session_start();
 echo "Welcome ".$_SESSION['user'];

 if(!isset($_SESSION['user'])){
  header('location:login.php');
 }

?>
<table align="center" border="2px" cellspacing="0" cellpadding="7px">
    <tr>
        <th>Id</th>
        <th>Name</th>
        <th>E-maail</th>
        <th>Age</th>
        <th>Proffession</th>
        <th>Gender</th>
        <th>Course</th>
        <th>Comment</th>
        <th>View</th>
        <th>Update</th>
        <th>Delete</th>
    </tr>
    <?php
    $Query = "Select * from test1";
    $data = mysqli_query($conn, $Query);
    $result = mysqli_num_rows($data);
    if ($result == 0) {
        echo ("NO Data Found");
    } else {
        while ($row = mysqli_fetch_assoc($data)) {
    ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['Name']; ?></td>
                <td><?php echo $row['Email']; ?></td>
                <td><?php echo $row['Age']; ?></td>
                <td><?php echo $row['Proffession']; ?></td>
                <td><?php echo $row['Gender']; ?></td>
                <td><?php echo $row['Course']; ?></td>
                <td><?php echo $row['Comment']; ?></td>
                <td><a href="view.php/?id=<?php echo $row['id'];  ?>"><button>View</button></a></td>
                <td><a href="update.php?id=<?php echo $row['id'];  ?>"><button>Update</button></a></td>
                <td><a href="delete.php?id=<?php echo $row['id'];  ?>"><button>Delete</button></a></td>
            </tr>
    <?php
        }
    }
    
    ?>
</table>

<a href="logout.php"><button>Logout</button></a>