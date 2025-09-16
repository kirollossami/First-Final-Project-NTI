<?php
include "../database/db.php";
include "../pages/functions.php";
$query_department = "SELECT id, name FROM departments";
$result_department = mysqli_query($connect, $query_department);

if (isset($_POST['btn'])) {
    $name       = $_POST['name'];
    $manager_id = $_POST['manager_id'];
    $department_id = $_POST['department_id'];

    if (empty($manager_id)) {
        $query = "INSERT INTO employees (name, manager_id, department_id) VALUES ('$name', NULL, '$department_id')";
    } else {

        $checkManager = mysqli_query($connect, "SELECT id FROM employees WHERE id = '$manager_id'");
        $count = mysqli_num_rows($checkManager);

        if ($count > 0) {
  
            $query = "INSERT INTO employees (name, manager_id, department_id) VALUES ('$name', '$manager_id', '$department_id')";
        } else {
    
            echo "<div class='alert alert-danger d-flex align-items-center w-50 mx-auto mt-3' role='alert'>
                    <svg class='bi flex-shrink-0 me-2' width='24' height='24' role='img' aria-label='Danger:'>
                        <use xlink:href='#exclamation-triangle-fill'/>
                    </svg>
                    <div>
                        Manager ID ($manager_id) not found!
                    </div>
                  </div>";
            exit;
        }
    }

    $insertResult = mysqli_query($connect, $query);

    if ($insertResult) {
        echo "<div class='alert alert-success d-flex align-items-center w-50 mx-auto mt-3' role='alert'>
                <svg class='bi flex-shrink-0 me-2' width='24' height='24' role='img' aria-label='Success:'>
                    <use xlink:href='#check-circle-fill'/>
                </svg>
                <div>
                    Data inserted successfully
                </div>
              </div>";
    } else {
        echo "<div class='alert alert-danger d-flex align-items-center w-50 mx-auto mt-3' role='alert'>
                <svg class='bi flex-shrink-0 me-2' width='24' height='24' role='img' aria-label='Danger:'>
                    <use xlink:href='#exclamation-triangle-fill'/>
                </svg>
                <div>
                    Error inserting data: " . mysqli_error($connect) . "
                </div>
              </div>";
    }
}

?>
<?php auth(); ?>
<?php  include "../pages/open.php"?>
<?php include "../pages/navbar.php"?>

<div class="container-fluid px-0">
        <h1 class="text-center py-4">Add new Employee</h1>
            <div class="row justify-content-center">
                <div class="col-8">
                    <div class="card">
                        <div class="card-body shadow-lg">
                            <form  method="POST">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name">
                                </div>
                                <div class="mb-3">
                                    <label for="manager_id" class="form-label">Manger_ID</label>
                                    <input type="number" class="form-control" id="manager_id" name="manager_id">
                                </div>
                                <label for="department_id" class="form-label">Department</label>
                                <select class="form-select" id="department_id" name="department_id" required>
                                <option selected disabled>Select a department</option>
                                <?php foreach($result_department as $department){ ?>
                                    <option value="<?php echo $department['id']; ?>"><?php echo $department['name']; ?></option>
                                    <?php } ?>
                                </select>

                                <button type="submit" class="btn btn-outline-primary btn-lg" name='btn'>Add</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </div>
<?php  include "../pages/close.php"?>