<?php 
include "../database/db.php";
include "../pages/functions.php";
if(isset($_GET['edit'])){
    $id = $_GET['edit'];

    
    $selectQuery = "SELECT student_courses.id, student_courses.student_id, student_courses.courses_id
                    FROM student_courses
                    WHERE student_courses.id = $id";
    $result = mysqli_query($connect, $selectQuery);
    $student_course = mysqli_fetch_assoc($result);
}

if(isset($_POST['btn'])){
    $id = $_GET['edit'];
    $student_id = $_POST['student_id'];
    $course_id  = $_POST['course_id'];

    $updateQuery ="UPDATE student_courses 
                   SET student_id = '$student_id', courses_id = '$course_id' 
                   WHERE id = $id";
    $updateResult = mysqli_query($connect, $updateQuery);

    if($updateResult){
        header("Location: http://localhost/Task%205/studentcourses/list.php");
        exit;
    }
} 
?>
<?php auth(); ?>
<?php include "../pages/open.php"?>
<?php include "../pages/navbar.php"?>

<div class="container-fluid px-0">
    <h1 class="text-center py-4">Edit student Courses information</h1>
    <div class="row justify-content-center">
        <div class="col-9">
            <div class="card">
                <div class="card-body shadow-lg">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="student_id" class="form-label">Student Name</label>
                            <select name="student_id" id="student_id" class="form-select">
                                <?php
                                $students = mysqli_query($connect, "SELECT id, name FROM students");
                                while($s = mysqli_fetch_assoc($students)){
                                    $selected = ($s['id'] == $student_course['student_id']) ? "selected" : "";
                                    echo "<option value='{$s['id']}' $selected>{$s['name']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="course_id" class="form-label">Course Name</label>
                            <select name="course_id" id="course_id" class="form-select">
                                <?php
                                $courses = mysqli_query($connect, "SELECT id, name FROM courses");
                                while($c = mysqli_fetch_assoc($courses)){
                                    $selected = ($c['id'] == $student_course['courses_id']) ? "selected" : "";
                                    echo "<option value='{$c['id']}' $selected>{$c['name']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-outline-primary btn-lg" name='btn'>Edit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "../pages/close.php"?>
