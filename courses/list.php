<?php 
    include "../database/db.php";
    include "../pages/functions.php";
    $QUERY = "SELECT * FROM courses";
    $RESULT = mysqli_query($connect, $QUERY);

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        
        mysqli_query($connect, "DELETE FROM student_courses WHERE courses_id = $id");


        $deleteQuery = "DELETE FROM courses WHERE id = $id";
        $deleteResult = mysqli_query($connect, $deleteQuery);

        if($deleteResult) {
            header("location: http://localhost/Task%205/courses/list.php");
        }
    }
?>
<?php auth(); ?>
<?php include "../pages/open.php"?>

<?php include "../pages/navbar.php"?>

    <div class="container-fluid px-0">
        <h1 class="text-center py-4">List of Courses</h1>
            <div class="row justify-content-center">
                <div class="col-9">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-dark">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Name</th>
                                        <th>Cost</th>
                                        <th>Hourse</th>                      
                                        <th>Actions</th>                      
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($RESULT as $obj) {  ?>
                                    <tr>
                                        <td> <?php echo $obj['id']?></td>
                                        <td> <?php echo $obj['name']?></td>
                                        <td> <?php echo $obj['cost']?></td>
                                        <td> <?php echo $obj['hourse']?></td>
                                        <td>
                                            <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin') { ?>
                                            <a href="http://localhost/Task%205/courses/list.php?delete=<?php echo $obj['id']?>" class="btn btn-danger btn-sm">Delete</a>
                                            <?php } ?>
                                            <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin') { ?>
                                            <a href="http://localhost/Task%205/courses/edit.php?edit=<?php echo $obj['id']?>" class="btn btn-primary btn-sm">Edit</a>
                                            </td>
                                            <?php } ?>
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