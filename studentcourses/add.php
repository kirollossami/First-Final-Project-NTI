<?php 
include "../database/db.php";
include "../pages/functions.php";

$query_students = "SELECT id, name FROM students";
$result_students = mysqli_query($connect, $query_students);

$query_courses = "SELECT id, name FROM courses";
$result_courses = mysqli_query($connect, $query_courses);

if(isset($_POST['btn'])){
    $student_id = $_POST['student_id'];
    $course_id  = $_POST['course_id'];

    $insertQuery = "INSERT INTO student_courses (student_id, courses_id) VALUES ('$student_id', '$course_id')";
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
    <h1 class="text-center py-4">Add new student course</h1>
    <div class="row justify-content-center">
        <div class="col-9">
            <div class="card">
                <div class="card-body shadow-lg">
                    <form action="add.php" method="POST">
                        <div class="mb-3">
                            <label for="student_id" class="form-label">Student Name</label>
                            <select class="form-select" id="student_id" name="student_id" required>
                                <option selected disabled>Select a student</option>
                                <?php foreach($result_students as $student){ ?>
                                    <option value="<?php echo $student['id']; ?>"><?php echo $student['name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="course_id" class="form-label">Course Name</label>
                            <select class="form-select" id="course_id" name="course_id" required>
                                <option selected disabled>Select a course</option>
                                <?php foreach($result_courses as $course){ ?>
                                    <option value="<?php echo $course['id']; ?>"><?php echo $course['name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-outline-primary btn-lg" name="btn">Add</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../pages/close.php"?>
