<?php 
include "../database/db.php";
include "../pages/functions.php";

$query_doctor = "SELECT id, name FROM doctors";
$result_query_docotr = mysqli_query($connect, $query_doctor);

if(isset($_GET['edit'])){
    $id = $_GET['edit'];
}



$selectQuery = "SELECT * FROM students WHERE id = $id";
$selectResult = mysqli_query($connect, $selectQuery); 

 $count = mysqli_num_rows($selectResult);
if( $count> 0){
    $student = mysqli_fetch_assoc($selectResult);   
} else {
    echo "Student not found!";
    exit;
}

if(isset($_POST['btn'])){
    $name      = $_POST['name'];
    $age       = $_POST['age'];
    $address   = $_POST['address'];
    $gender    = $_POST['gender'];
    $doctor_id = $_POST['doctor_id'];

    $updateQuery = "UPDATE students SET name='$name', age='$age', address='$address', gender='$gender', doctor_id='$doctor_id' WHERE id=$id";
    $updateResult = mysqli_query($connect, $updateQuery);

    if($updateResult){
        header("Location: list.php");
        exit;
    } else {
        echo "Error updating student: " . mysqli_error($connect);
    }
}
?>
<?php auth(); ?>
<?php include "../pages/open.php"?>
<?php include "../pages/navbar.php"?>

<div class="container-fluid px-0">
    <h1 class="text-center py-4">Edit Student Information</h1>
    <div class="row justify-content-center">
        <div class="col-9">
            <div class="card">
                <div class="card-body shadow-lg">
                    <form action="edit.php?edit=<?php echo $id; ?>" method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo $student['name']; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="age" class="form-label">Age</label>
                            <input type="number" class="form-control" id="age" name="age" value="<?php echo $student['age']; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" name="address" value="<?php echo $student['address'];?>">
                        </div>
                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-select" id="gender" name="gender">
                                <option disabled>Open this select menu</option>
                                <option value="male" <?php echo ($student['gender'] == 'male') ? "selected" : ""; ?>>Male</option>
                                <option value="female" <?php echo ($student['gender'] == 'female') ? "selected" : ""; ?>>Female</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="doctor" class="form-label">Doctor</label>
                            <select class="form-select" id="doctor" name="doctor_id">
                                <option selected disabled>Select your doctor</option>
                                <?php foreach($result_query_docotr as $dr){ ?>
                                    <option value="<?php echo $dr['id']; ?>" <?php echo ($student['doctor_id']==$dr['id'])?'selected':''; ?>>
                                        <?php echo $dr['name']; ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-outline-primary btn-lg" name="btn">Edit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../pages/close.php"?>
