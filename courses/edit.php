<?php 
include "../database/db.php";
include "../pages/functions.php";
    if(isset($_GET['edit'])){
        $id = $_GET['edit'];

        $selectQuery = "SELECT * FROM courses WHERE id=$id";
        $result = mysqli_query($connect, $selectQuery);

        $count  = mysqli_num_rows($result);

        if($count > 0) {
            $course = mysqli_fetch_assoc($result);
        }

        


    }

     if(isset($_POST['btn'])){
        $id = $_GET['edit'];
        $name    =  $_POST['name'];
        $cost     =  $_POST['cost'];
        $hourse =  $_POST['hourse'];

        $updateQuery ="UPDATE courses set name = '$name', cost = '$cost', hourse=$hourse WHERE id=$id";
        $updateResult = mysqli_query($connect, $updateQuery);
    
        if($updateResult){
            header("Location: list.php");
            exit;

        }
    } 
 ?>
<?php auth(); ?>
<?php  include "../pages/open.php"?>
<?php include "../pages/navbar.php"?>

<div class="container-fluid px-0">
        <h1 class="text-center py-4">Edit Courses information</h1>
            <div class="row justify-content-center">
                <div class="col-9">
                    <div class="card">
                        <div class="card-body shadow-lg">
                            <form method="POST">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo $course['name'];?>" >
                                </div>
                                <div class="mb-3">
                                    <label for="cost" class="form-label">Cost</label>
                                    <input type="number" class="form-control" id="cost" name="cost" value="<?php echo $course['cost'];?>" >
                                </div>
                                <div class="mb-3">
                                    <label for="hourse" class="form-label">Hours</label>
                                    <input type="number" class="form-control" id="hourse" name="hourse" value="<?php echo $course['hourse']; ?>" >
                                </div>

                                
                                <button type="submit" class="btn btn-outline-primary btn-lg" name='btn'>Edit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </div>
<?php  include "../pages/close.php"?>