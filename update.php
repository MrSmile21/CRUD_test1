<?php
    include('dbconnection.php');
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_GET['id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $address = $_POST['address'];

        //use prepare statements to prevent SQL Injection
        $stmt = $con->prepare("UPDATE crudoperation SET name=?, email=?, address=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $address, $id);
        $query = $stmt->execute();

        if($query) {
            echo "<script>alert('Update Successsfully')</script>";
            echo "<script type='text/javascript'> document.location = 'view.php'; </script>";
        } else {
            echo "<script>alert('There was an error')</script>";
        }
    } 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <title>Update User</title>
</head>
<body>
    <div class="bg-dark d-flex justify-content-center align-items-center w-100 vh-100">
        <div class="bg-white w-25 rounded p-3">
            <h2>Update</h2>
            <form method="post">
                <?php
                include("dbconnection.php");

                if(isset($_GET['id'])) {
                $id = $_GET['id'];
                $query = mysqli_query($con, "select * from crudoperation where id = '$id'");
                while($row = mysqli_fetch_array($query)) {
                ?>
                <div class="mb-2">
                    <input type="text" class="form-control" value="<?php echo $row['name'] ?>" name="name" placeholder="enter name"/>
                </div>
                <div class="mb-2">
                    <input type="text" class="form-control" value="<?php echo $row['email'] ?>" name="email" placeholder="enter email"/>
                </div>
                <div class="mb-2">
                    <input type="text" class="form-control" value="<?php echo $row['address'] ?>" name="address" placeholder="enter address"/>
                </div>
                <?php }
                } else {
                    echo "<h3>No User ID provided.</h3>";
                } ?>
                <button class="btn btn-success" type="submit">Update</button>
            </form>
        </div>
    </div>
</body>
</html>