<?php
    include('dbconnection.php');
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $address = $_POST['address'];

        $query = mysqli_query($con, "insert into crudoperation (name, email, address) values ('$name', '$email', '$address')");
        if($query) {
            echo "<script>alert('successfully created record')</script>";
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
    <title>Create User</title>
</head>
<body>
    <div class="bg-dark d-flex justify-content-center align-items-center w-100 vh-100">
        <div class="bg-white w-25 rounded p-3">
            <h2>Fill Form</h2>
            <form method="post">
                <div class="mb-2">
                    <input type="text" class="form-control" name="name" placeholder="enter name"/>
                </div>
                <div class="mb-2">
                    <input type="text" class="form-control" name="email" placeholder="enter email"/>
                </div>
                <div class="mb-2">
                    <input type="text" class="form-control" name="address" placeholder="enter address"/>
                </div>
                <button class="btn btn-success" type="submit">Create</button>
            </form>
        </div>
    </div>
</body>
</html>