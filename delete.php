<?php
include('dbconnection.php');
    if(isset($_GET['delid'])) {
        $id = $_GET['delid'];
        $sql = mysqli_query($con, "delete from crudoperation where id='$id'");
        if($sql) {
            echo "<script>alert('Successsfully Deleted Record')</script>";
            echo "<script type='text/javascript'> document.location = 'view.php'; </script>";
        } else {
            echo "<script>alert('There was an error')</script>";
        }
    }
?>