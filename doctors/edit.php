<?php 
include "../database/db.php";
include "../pages/functions.php";

if(isset($_GET['edit'])){
        $id = $_GET['edit'];

        $selectQuery = "SELECT * FROM doctors WHERE id=$id";
        $result = mysqli_query($connect, $selectQuery);

        $count  = mysqli_num_rows($result);

        if($count > 0) {
            $doctor = mysqli_fetch_assoc($result);
        }

        


    }

     if(isset($_POST['btn'])){
        $id = $_GET['edit'];
        $name    =  $_POST['name'];
        $age     =  $_POST['age'];
        $address =  $_POST['address'];
        $gender  =  $_POST['gender'];
        $salary  =  $_POST['salary'];

        $updateQuery ="UPDATE doctors set name = '$name', age = '$age', address='$address', gender='$gender', salary='$salary' WHERE id = '$id'";
        $updateResult = mysqli_query($connect, $updateQuery);
    
        if($updateResult){
            header("Location: http://localhost/Task%205/doctors/list.php");
            exit;

        }
    } 
 ?>
<?php auth(); ?>
<?php  include "../pages/open.php"?>
<?php include "../pages/navbar.php"?>

<div class="container-fluid px-0">
        <h1 class="text-center py-4">Edit Doctor information</h1>
            <div class="row justify-content-center">
                <div class="col-9">
                    <div class="card">
                        <div class="card-body shadow-lg">
                            <form method="POST">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo $doctor['name'];?>" >
                                </div>
                                <div class="mb-3">
                                    <label for="age" class="form-label">Age</label>
                                    <input type="number" class="form-control" id="age" name="age" value="<?php echo $doctor['age'];?>" >
                                </div>
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address</label>
                                    <input type="text" class="form-control" id="address" name="address" value="<?php  echo $doctor['address'];?>" >
                                </div>
                                <div class="mb-3">
                                    <label for="gender" class="form-label">Gender</label>
                                    <select class="form-select"  id="gender" name="gender">
                                        <option selected>Open this select menu</option>
                                        <option value="male" <?php ($doctor['gender'] == 'male') ? print"selected":""; ?>>Male</option>
                                        <option value="female" <?php ($doctor['gender'] == 'female') ? print"selected":""; ?>>Female</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="salary" class="form-label">Salary</label>
                                    <input type="number" class="form-control" id="salary" name="salary" value="<?php echo $doctor['salary'];?>" >
                                </div>
                                
                                <button type="submit" class="btn btn-outline-primary btn-lg" name='btn'>Edit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </div>
<?php  include "../pages/close.php"?>