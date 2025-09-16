<?php 
include "../database/db.php";
include "../pages/functions.php";

if(isset($_POST['btn'])){
    $name       = $_POST['name'];
    $age        = $_POST['age'];
    $address    = $_POST['address'];
    $gender     = $_POST['gender'];
    $doctor_id  = $_POST['doctor_id']; 

    $insertQuery = "INSERT INTO students (id, name, age, address, gender, doctor_id)
                    VALUES (NULL, '$name', '$age', '$address', '$gender', '$doctor_id')";
    $insertResult = mysqli_query($connect, $insertQuery);
} 

$query_doctor = "SELECT id, name FROM doctors";
$result_query_docotr = mysqli_query($connect, $query_doctor);

?>
<?php auth(); ?>
<?php include "../pages/open.php"; ?>
<?php include "../pages/navbar.php"; ?>

<div class="container-fluid px-0">
    <?php 
        if(isset($_POST['btn'])){
            if ($insertResult) {
                echo "<div class='alert alert-success d-flex align-items-center w-50 mx-auto mt-3' role='alert'>
                        <svg class='bi flex-shrink-0 me-2' width='24' height='24' role='img' aria-label='Success:'>
                            <use xlink:href='#check-circle-fill'/>
                        </svg>
                        <div>Data inserted successfully</div>
                    </div>";
            } else {
                echo "<div class='alert alert-danger d-flex align-items-center w-50 mx-auto mt-3' role='alert'>
                        <svg class='bi flex-shrink-0 me-2' width='24' height='24' role='img' aria-label='Danger:'>
                            <use xlink:href='#exclamation-triangle-fill'/>
                        </svg>
                        <div>Error: ". mysqli_error($connect) ."</div>
                    </div>";
            }
        }
    ?>

    <h1 class="text-center py-4">Add new Student</h1>
    <div class="row justify-content-center">
        <div class="col-9">
            <div class="card">
                <div class="card-body shadow-lg">
                    <form action="add.php" method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" >
                        </div>
                        <div class="mb-3">
                            <label for="age" class="form-label">Age</label>
                            <input type="number" class="form-control" id="age" name="age" >
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" name="address" >
                        </div>
                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-select" id="gender" name="gender" >
                                <option selected disabled>Open this select menu</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="doctor" class="form-label">Doctor</label>
                            <select class="form-select" id="doctor" name="doctor_id" >
                                <option selected disabled>Select your doctor</option>
                                <?php foreach($result_query_docotr as $dr){ ?>
                                    <option value="<?php echo $dr['id']; ?>"><?php echo $dr['name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-outline-primary btn-lg" name='btn'>Add</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../pages/close.php"; ?>
