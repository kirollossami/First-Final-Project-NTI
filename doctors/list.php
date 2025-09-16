<?php 
    include "../database/db.php";
    include "../pages/functions.php";

    $QUERY = "SELECT * FROM doctors";
    $RESULT = mysqli_query($connect, $QUERY);

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];

        mysqli_query($connect, "DELETE FROM students WHERE doctor_id = $id");

        $deleteQuery = "DELETE FROM doctors WHERE id = $id";
        $deleteResult = mysqli_query($connect, $deleteQuery);

        $delete_from_students = "DELETE FROM students WHERE id = $id";

        if($deleteResult) {
            header("location: http://localhost/Task%205/doctors/list.php");
        }
    }
?>
<?php auth(); ?>
<?php include "../pages/open.php"?>

<?php include "../pages/navbar.php"?>

    <div class="container-fluid px-0">
        <h1 class="text-center py-4">List of Doctors</h1>
            <div class="row justify-content-center">
                <div class="col-9">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-dark">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Age</th>
                                        <th>Address</th>
                                        <th>Gender</th>
                                        <th>Salary</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($RESULT as $obj) {  ?>
                                    <tr>
                                        <td> <?php echo $obj['id']?></td>
                                        <td> <?php echo $obj['name']?></td>
                                        <td> <?php echo $obj['age']?></td>
                                        <td> <?php echo $obj['address']?></td>
                                        <td> <?php echo $obj['gender']?></td>
                                        <td> <?php echo $obj['salary']?></td>
                                        <td>
                                            <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin') { ?>
                                            <a href="http://localhost/Task%205/doctors/list.php?delete=<?php echo $obj['id']?>" class="btn btn-danger btn-sm">Delete</a>
                                            <?php } ?>
                                            <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin') { ?>
                                            <a href="http://localhost/Task%205/doctors/edit.php?edit=<?php echo $obj['id']?>" class="btn btn-primary btn-sm">Edit</a>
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