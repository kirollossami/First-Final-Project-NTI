<?php 
include "../database/db.php";
include "../pages/functions.php";
$query_department = "SELECT id, name FROM departments";
$result_department = mysqli_query($connect, $query_department);

if(isset($_GET['edit'])){
    $id = $_GET['edit'];

    $selectQuery = "SELECT * FROM employees WHERE id=$id";
    $result = mysqli_query($connect, $selectQuery);

    if(mysqli_num_rows($result) > 0) {
        $employee = mysqli_fetch_assoc($result);
    }
}

if(isset($_POST['btn'])){
    $id = $_GET['edit'];
    $name = $_POST['name'];
    $manager_id = $_POST['manager_id'];
    $department_id = $_POST['department_id'];

    $updateQuery = "UPDATE employees 
                    SET name = '$name', manager_id = '$manager_id', department_id = '$department_id' 
                    WHERE id=$id";
    $updateResult = mysqli_query($connect, $updateQuery);

    if($updateResult){
        header("Location: list.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($connect);
    }
}
?>
<?php auth(); ?>
<?php include "../pages/open.php" ?>
<?php include "../pages/navbar.php" ?>

<div class="container-fluid px-0">
    <h1 class="text-center py-4">Edit Employee Information</h1>
    <div class="row justify-content-center">
        <div class="col-9">
            <div class="card">
                <div class="card-body shadow-lg">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo $employee['name']; ?>" >
                        </div>
                        <div class="mb-3">
                            <label for="manager_id" class="form-label">Manager_ID</label>
                            <input type="number" class="form-control" id="manager_id" name="manager_id" value="<?php echo $employee['manager_id']; ?>" >
                        </div>
                        <label for="department_id" class="form-label">Department</label>
                        <select class="form-select" id="department_id" name="department_id" required>
                            <option selected disabled>Select a department</option>
                            <?php foreach($result_department as $department){ ?>
                                <option value="<?php echo $department['id']; ?>" 
                                    <?php if($department['id'] == $employee['department_id']) echo "selected"; ?>>
                                    <?php echo $department['name']; ?>
                                </option>
                            <?php } ?>
                        </select>

                        <button type="submit" class="btn btn-outline-primary btn-lg mt-3" name='btn'>Edit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../pages/close.php" ?>
