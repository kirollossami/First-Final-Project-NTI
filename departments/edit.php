<?php 
    include "../database/db.php";
    include "../pages/functions.php";
    if(isset($_GET['edit'])){
        $id = $_GET['edit'];
        

        $selectQuery = "SELECT * FROM departments WHERE id = $id";
        $selectResult = mysqli_query($connect, $selectQuery);
        $count = mysqli_num_rows($selectResult);

        if($count > 0){
            $department = mysqli_fetch_assoc($selectResult);
        }
    }

    if(isset($_POST['btn'])){
        $id =$_GET['edit'];
        $name = $_POST['name'];

        $updateQuery = "UPDATE departments SET name='$name' WHERE id = '$id'";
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
        <h1 class="text-center py-4">Edit Department</h1>
            <div class="row justify-content-center">
                <div class="col-9">
                    <div class="card">
                        <div class="card-body shadow-lg">
                            <form method="POST">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo $department['name'];?>" >
                                </div>
                                <button type="submit" class="btn btn-outline-primary btn-lg" name='btn'>Edit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </div>
<?php  include "../pages/close.php"?>