<?php 
    include "../database/db.php";
    include "../pages/functions.php";
    $QUERY = "SELECT employees.id, employees.name, employees.manager_id, 
              (SELECT departments.name FROM departments WHERE departments.id = employees.department_id) as department_name FROM employees";
    $RESULT = mysqli_query($connect, $QUERY);

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        
        $deleteQuery = "DELETE FROM employees WHERE id = $id";
        $deleteResult = mysqli_query($connect, $deleteQuery);

        if($deleteResult) {
            header("location: list.php");
        }
    }
?>
<?php auth(); ?>
<?php include "../pages/open.php"?>

<?php include "../pages/navbar.php"?>

    <div class="container-fluid px-0">
        <h1 class="text-center py-4">List of Employees</h1>
            <div class="row justify-content-center">
                <div class="col-9">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-dark">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Name</th>
                                        <th>Manger_ID</th>                   
                                        <th>Department</th>                   
                                        <th>Actions</th>                      
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($RESULT as $obj) {  ?>
                                    <tr>
                                        <td> <?php echo $obj['id']?></td>
                                        <td> <?php echo $obj['name']?></td>
                                        <td> <?php echo $obj['manager_id']?></td>
                                        <td> <?php echo $obj['department_name']?></td>
                                        <td>
                                            <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin') { ?>
                                            <a href="http://localhost/Task%205/employees/list.php?delete=<?php echo $obj['id']?>" class="btn btn-danger btn-sm">Delete</a>
                                            <?php } ?>
                                            <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin') { ?>
                                            <a href="http://localhost/Task%205/employees/edit.php?edit=<?php echo $obj['id']?>" class="btn btn-primary btn-sm">Edit</a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div> 
            </div>
    </div>    


<?php include "../pages/close.php"?>