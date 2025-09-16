<?php 
    session_start();
?>
<?php include "./pages/open.php"; ?>
<?php include "./pages/navbar.php"; ?>

<img src="./img/proCourse.jpg" class="img-fluid mx-auto d-block" alt="Company Logo" height="50px">


<div class="d-flex flex-column justify-content-center align-items-center text-center p-5 bg-light w-100 vh-50">
    <h2 class="mb-3 animated-text">Welcome to Our Company ProCourse</h2>
    <p class="lead text-muted animated-text">
        Our company specializes in providing high-quality courses for both students. 
        We aim to enhance knowledge and skills through practical and interactive learning experiences.
    </p>
</div>

<div class="container py-5">
    <div class="row text-center g-4">

        <div class="col-md-4">
            <div class="card h-100 shadow-sm p-3">
                <div class="card-body">
                    <h4 class="card-title mb-3">Vision</h4>
                    <p class="card-text">
                        -To become the leading platform for professional education, empowering students and doctors worldwide with practical skills and knowledge.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 shadow-sm p-3">
                <div class="card-body">
                    <h4 class="card-title mb-3">Mission</h4>
                    <p class="card-text">
                        -To provide high-quality, interactive courses that enhance learning experiences and professional development for all our learners.
                    </p>
                </div>
            </div>
        </div>

  
        <div class="col-md-4">
            <div class="card h-100 shadow-sm p-3">
                <div class="card-body">
                    <h4 class="card-title mb-3">Objectives</h4>
                    <ul class="list-unstyled">
                        <li> -Deliver practical and updated courses.</li>
                        <li> -Support professional growth for doctors and students.</li>
                        <li> -Foster an engaging and interactive learning environment.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div> 
</div> 


<style>
@keyframes fadeInUp {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}

.animated-text {
    animation: fadeInUp 2s ease-in-out;
}
</style>

<?php include "./pages/close.php"; ?>
