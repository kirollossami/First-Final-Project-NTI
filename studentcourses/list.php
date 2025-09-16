<?php 
    include "../database/db.php";
    include "../pages/functions.php";
    $QUERY = "SELECT student_courses.id, 
                     students.id AS student_id, students.name AS student_name, 
                     courses.id AS course_id, courses.name AS course_name
              FROM student_courses
              JOIN students ON student_courses.student_id = students.id
              JOIN courses ON student_courses.courses_id = courses.id";

    $RESULT = mysqli_query($connect, $QUERY);

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        $deleteQuery = "DELETE FROM student_courses WHERE id = $id";
        $deleteResult = mysqli_query($connect, $deleteQuery);

        if($deleteResult) {
            header("Location: list.php");
            exit;
        }
    }
?>
<?php auth(); ?>
<?php include "../pages/open.php"?>
<?php include "../pages/navbar.php"?>

<div class="container-fluid px-0">
    <h1 class="text-center py-4">List of Student Courses</h1>
    <div class="row justify-content-center">
        <div class="col-9">
            <div class="card">
                <div class="card-body">
                    <table class="table table-dark table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Student Name</th>
                                <th>Course Name</th>                  
                                <th>Actions</th>                      
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($RESULT as $obj) {  ?>
                            <tr>
                                <td><?php echo $obj['id']?></td>
                                <td><?php echo $obj['student_name']?></td>
                                <td><?php echo $obj['course_name']?></td>
                                <td>
                                    <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin') { ?>
                                            <a href="http://localhost/Task%205/studentcourses/list.php?delete=<?php echo $obj['id']?>" class="btn btn-danger btn-sm">Delete</a>
                                            <?php } ?>
                                            <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin') { ?>
                                            <a href="http://localhost/Task%205/studentcourses/edit.php?edit=<?php echo $obj['id']?>" class="btn btn-primary btn-sm">Edit</a>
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
