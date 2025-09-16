<?php 

// Connect with database

$host = "localhost";
$username = "root";
$password = "";
$db = "testfromengisalm";


$connect = mysqli_connect($host, $username, $password, $db);

// select 
// $selectQuery = "SELECT * FROM doctors";
// $selectResult = mysqli_query($connect, $selectQuery);

// foreach($selectResult as $doctor){
//     echo "<pre>";
//     print_r($doctor);
//     echo "</pre>";
// }


// // insert
// $insertQuery = "INSERT INTO doctors Values (null, 'Ali', 36, 'Giza', 'Male', 18000)";
// $insertResult = mysqli_query($connect , $insertQuery);

// if($insertResult){
//     echo "yes";
// }else{
//     echo "no";
// }

// // Delete
// $deleteQuery = "DELETE FROM doctors WHERE id = 2";
// $deleteResult = mysqli_query($connect, $deleteResult);

// if($deleteResult){
//     echo "yes";
// }else{
//     echo "no";
// }

// update 
// $updateQuery = "UPDATE doctors SET name = 'Amira', age=30 WHERE id= 3";
// $updateResult = mysqli_query($connect, $updateResult);

// if($updateResult){
//     echo "yes";
// }else{
//     echo "no";
// }





// Connect php with external database ex sql server
// using PDO

$host = "localhost"




?>