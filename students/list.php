<?php 
    include "../database/db.php";
    include "../pages/functions.php";
    $QUERY = "SELECT students.id, students.name, students.age, students.address, students.gender,
        (SELECT doctors.name FROM doctors WHERE doctors.id = students.doctor_id) AS doctor_name FROM students;";

    $RESULT = mysqli_query($connect, $QUERY);

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];

        mysqli_query($connect, "DELETE FROM student_courses WHERE student_id = $id");
        mysqli_query($connect, "DELETE FROM student_detailes WHERE student_id = $id");
        
        $deleteQuery = "DELETE FROM students WHERE id = $id";
        $deleteResult = mysqli_query($connect, $deleteQuery);

        if($deleteResult) {
            header("location: http://localhost/Task%205/students/list.php");
        }
    }
?>
<?php auth(); ?>
<?php include "../pages/open.php"?>

<?php include "../pages/navbar.php"?>

    <div class="container-fluid px-0">
        <h1 class="text-center py-4">List of Students</h1>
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
                                        <th>Doctor</th>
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
                                        <td> <?php echo $obj['doctor_name']?></td>
                                        <td>
                                            <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin') { ?>
                                            <a href="http://localhost/Task%205/students/list.php?delete=<?php echo $obj['id']?>" class="btn btn-danger btn-sm">Delete</a>
                                            <?php } ?>
                                            <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin') { ?>
                                            <a href="http://localhost/Task%205/students/edit.php?edit=<?php echo $obj['id']?>" class="btn btn-primary btn-sm">Edit</a>
                                            <?php } ?>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div> 
            </div>
    </div>    


<?php include "../pages/close.php"?>