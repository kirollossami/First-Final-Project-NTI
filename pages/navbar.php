
    <div class="container-fluid px-0">
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="http://localhost/Task%205/index.php">ProCourse</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
               <?php if(isset($_SESSION['username'])) {?> 
               
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Doctors
                    </a>
                    <ul class="dropdown-menu">
                        <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin') { ?>
                        <li><a class="dropdown-item" href="http://localhost/Task%205/doctors/add.php">Add</a></li>
                         <?php } ?>
                        <li><a class="dropdown-item" href="http://localhost/Task%205/doctors/list.php">List</a></li>
                        
                        
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Students
                    </a>
                    <ul class="dropdown-menu">
                        <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin') { ?>
                        <li><a class="dropdown-item" href="http://localhost/Task%205/students/add.php">Add</a></li>
                         <?php } ?>
                        <li><a class="dropdown-item" href="http://localhost/Task%205/students/list.php">List</a></li>
                        
                        
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Courses
                    </a>
                    <ul class="dropdown-menu">
                        <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin') { ?>
                        <li><a class="dropdown-item" href="http://localhost/Task%205/courses/add.php">Add</a></li>
                         <?php } ?>
                        <li><a class="dropdown-item" href="http://localhost/Task%205/courses/list.php">List</a></li>
                        
                        
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Student_Courses
                    </a>
                    <ul class="dropdown-menu">
                        <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin') { ?>
                        <li><a class="dropdown-item" href="http://localhost/Task%205/studentcourses/add.php">Add</a></li>
                         <?php } ?>
                        <li><a class="dropdown-item" href="http://localhost/Task%205/studentcourses/list.php">List</a></li>

                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Student_Details
                    </a>
                    <ul class="dropdown-menu">
                        <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin') { ?>
                        <li><a class="dropdown-item" href="http://localhost/Task%205/studentdetails/add.php">Add</a></li>
                         <?php } ?>
                        <li><a class="dropdown-item" href="http://localhost/Task%205/studentdetails/list.php">List</a></li>
                        
                        
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Employees
                    </a>
                    <ul class="dropdown-menu">
                        <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin') { ?>
                        <li><a class="dropdown-item" href="http://localhost/Task%205/employees/add.php">Add</a></li>
                         <?php } ?>
                        <li><a class="dropdown-item" href="http://localhost/Task%205/employees/list.php">List</a></li>
                        
                        
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Departments
                    </a>
                    <ul class="dropdown-menu">
                        <?php if(isset($_SESSION['username']) && $_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin') { ?>
                        <li><a class="dropdown-item" href="http://localhost/Task%205/departments/add.php">Add</a></li>
                         <?php } ?>
                        <li><a class="dropdown-item" href="http://localhost/Task%205/departments/list.php">List</a></li>
                        
                        
                    </ul>
                </li>
                <?php }?>
            </ul>
            <div class="d-flex">
                <?php if(!isset($_SESSION['username'])) {?>
                <a  href="http://localhost/Task%205/auth/login.php" class="btn btn-outline-success mx-3" type="submit">Login</a>
                <?php }else {?>
                <form action="http://localhost/Task%205/auth/logout.php" method="POST">
                    <button name="logout" class="btn btn-outline-danger" type="submit">Log Out</button>
                </form>
                <?php }?>
            </div>
            
            </div>
        </div>
    </nav>
    </div>