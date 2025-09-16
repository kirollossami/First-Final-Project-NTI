<?php 
include "../database/db.php";
include "../pages/functions.php";
    if(isset($_POST['btn'])){
        $name    =  $_POST['name'];
        $cost     =  $_POST['cost'];
        $hourse =  $_POST['hourse'];

        $insertQuery ="INSERT INTO courses VALUE (NULL, '$name', $cost, '$hourse')";
        $insertResult = mysqli_query($connect, $insertQuery);
    
        if ($insertResult) {
            echo"<div class='alert alert-success d-flex align-items-center w-50 mx-auto mt-3' role='alert'>
                    <svg class='bi flex-shrink-0 me-2' width='24' height='24' role='img' aria-label='Success:'>
                        <use xlink:href='#check-circle-fill'/>
                    </svg>
                    <div>
                        Data inserted successfully
                    </div>
                </div>";
        } 
        else{
            echo"<div class='alert alert-danger d-flex align-items-center w-50 mx-auto mt-3' role='alert'>
                    <svg class='bi flex-shrink-0 me-2' width='24' height='24' role='img' aria-label='Danger:'>
                        <use xlink:href='#exclamation-triangle-fill'/>
                    </svg>
                    <div>
                        Duplicate entry! Please try again.
                    </div>
                </div>";
        }
    }    
 ?>
<?php auth(); ?>
<?php  include "../pages/open.php"?>
<?php include "../pages/navbar.php"?>

<div class="container-fluid px-0">
        <h1 class="text-center py-4">Add new course</h1>
            <div class="row justify-content-center">
                <div class="col-9">
                    <div class="card">
                        <div class="card-body shadow-lg">
                            <form action="add.php" method="POST">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name">
                                </div>
                                <div class="mb-3">
                                    <label for="cost" class="form-label">Cost</label>
                                    <input type="number" class="form-control" id="cost" name="cost">
                                </div>
                                <div class="mb-3">
                                    <label for="hourse" class="form-label">Hours</label>
                                    <input type="text" class="form-control" id="hourse" name="hourse">
                                </div>
                                
                                
                                <button type="submit" class="btn btn-outline-primary btn-lg" name='btn'>Add</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </div>
<?php  include "../pages/close.php"?>