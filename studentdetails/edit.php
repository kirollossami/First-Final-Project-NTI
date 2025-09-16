<?php 
include "../database/db.php";
include "../pages/functions.php";
if(isset($_GET['edit'])){
    $id = $_GET['edit'];

    
    $selectQuery = "SELECT * FROM student_detailes WHERE id=$id";
    $result = mysqli_query($connect, $selectQuery);
    $student_details = mysqli_fetch_assoc($result);
}

if(isset($_POST['btn'])){
    $id = $_GET['edit'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $student_id = $_POST['student_id'];

    $updateQuery ="UPDATE student_detailes 
                   SET email='$email', phone= '$phone', student_id='$student_id' WHERE id = $id";
    $updateResult = mysqli_query($connect, $updateQuery);

    if($updateResult){
        header("Location: list.php");
        exit;
    }
} 
?>
<?php auth(); ?>
<?php include "../pages/open.php"?>
<?php include "../pages/navbar.php"?>

<div class="container-fluid px-0">
    <h1 class="text-center py-4">Edit Student Details Information</h1>
    <div class="row justify-content-center">
        <div class="col-9">
            <div class="card">
                <div class="card-body shadow-lg">
                    <form action="edit.php?edit=<?php echo $student_details['id']; ?>" method="POST">
                         
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo $student_details['email'];?>">
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="number" class="form-control" id="phone" name="phone" value="<?php echo $student_details['phone'];?>">
                        </div>
                        <div class="mb-3">
                            <label for="student_id" class="form-label">Student_id</label>
                            <input type="number" class="form-control" id="student_id" name="student_id" value="<?php echo $student_details['student_id'];?>">
                        </div>

                        <button type="submit" class="btn btn-outline-primary btn-lg" name='btn'>Edit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../pages/close.php"?>
