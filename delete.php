<?php
include('connection.php');

$id =$_GET['id'];
 $query = "DELETE FROM `test1` WHERE id =$id";
$data =mysqli_query($conn,$query);
if($data){
  echo "<script>
                alert('Data deleted successfully');
                window.location.href = 'display.php';
              </script>";
    } 


?>