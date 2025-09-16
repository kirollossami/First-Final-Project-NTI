<?php
    include_once "../database/db.php";

    if(isset($_POST['btn'])){
        $username = $_POST['username'];
        $password = $_POST['password'];

        $selectQuery = " SELECT * FROM admins WHERE username='$username' AND password='$password'";
        $selectResult = mysqli_query($connect, $selectQuery);

        $count = mysqli_num_rows($selectResult);

        if($count > 0){

            $user = mysqli_fetch_assoc($selectResult);
            
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            
            header("Location: http://localhost/Task%205/index.php");
        }

    }
?>

<?php include_once "../pages/open.php";?>

<div class="container-fluid px-0">
        <?php if(isset($_POST['btn'])){
                    if($count == 0){
                        echo"<div class='alert alert-danger d-flex align-items-center w-50 mx-auto mt-3' role='alert'>
                                <svg class='bi flex-shrink-0 me-2' width='24' height='24' role='img' aria-label='Danger:'>
                                    <use xlink:href='#exclamation-triangle-fill'/>
                                </svg>
                                <div>
                                    Please, enter a valid username and password 
                                </div>
                            </div>";
                    }

        }?>
        <h1 class="text-center py-4">Log In Page</h1>
            <div class="row justify-content-center">
                <div class="col-5">
                    <div class="card">
                        <div class="card-body shadow-lg">
                            <form  method="POST">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" class="form-control" id="username" name="username">
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password">
                                </div>

                                <button type="submit" class="btn btn-outline-primary btn-lg" name='btn'>Add</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
    </div>
<?php include_once "../pages/close.php";?>