<?php 
include "../database/db.php";
include "../pages/functions.php";

if(isset($_POST['btn'])){
    $email = $_POST['email'];
    $phone  = $_POST['phone'];
    $student_id  = $_POST['student_id'];

    $insertQuery = "INSERT INTO student_detailes (email, phone, student_id) VALUES ('$email', '$phone', '$student_id')";
    $insertResult = mysqli_query($connect, $insertQuery);

    if ($insertResult) {
        echo "<div class='alert alert-success d-flex align-items-center w-50 mx-auto mt-3' role='alert'>
                <div>Data inserted successfully</div>
              </div>";
    } else {
        echo "<div class='alert alert-danger d-flex align-items-center w-50 mx-auto mt-3' role='alert'>
                <div>Error: ".mysqli_error($connect)."</div>
              </div>";
    }
}    
?>
<?php auth(); ?>
<?php include "../pages/open.php"?>
<?php include "../pages/navbar.php"?>

<div class="container-fluid px-0">
    <h1 class="text-center py-4">Add New Student Details</h1>
    <div class="row justify-content-center">
        <div class="col-9">
            <div class="card">
                <div class="card-body shadow-lg">
                    <form action="add.php" method="POST">
                        <div class="mb-3">
                            <label for="student_id" class="form-label">Select Student</label>
                            <select class="form-control" id="student_id" name="student_id" required>
                                <option value="">-- Select Student --</option>
                                <?php
                                $studentsQuery = "SELECT id, name FROM students";
                                $studentsResult = mysqli_query($connect, $studentsQuery);
                                while ($row = mysqli_fetch_assoc($studentsResult)) {
                                    echo "<option value='".$row['id']."'>".$row['name']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="number" class="form-control" id="phone" name="phone">
                        </div>
                        


                            <button type="submit" class="btn btn-outline-primary btn-lg" name="btn">Add</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../pages/close.php"?>
