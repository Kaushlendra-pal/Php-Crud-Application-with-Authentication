<?php
include('connection.php'); ?>
<table border="2"  cellspacing="0" cellpadding="7" >
    <?php
$id = $_GET['id'];
$Query = "Select * from test1 where id='$id'";
    $data = mysqli_query($conn, $Query);
    // $result = mysqli_num_rows($data);
?>
   <tr>
        <th>Id</th>
        <th>Name</th>
        <th>E-maail</th>
        <th>Age</th>
        <th>Proffession</th>
        <th>Gender</th>
        <th>Course</th>
        <th>Comment</th>
   </tr>


<?php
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
            </tr>
    <?php
        }
    
    ?>
</table>

<a href="http://localhost/first-test/display.php"><button>Back</button></a>





