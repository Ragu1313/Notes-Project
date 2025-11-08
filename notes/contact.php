<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "notesdb";
$conn = new mysqli($servername, $username, $password, $dbname);

if(isset($_POST['submit'])){

    $username = $_POST['username'];
    $problem = $_POST['feedback'];
    // $subject = $_POST['subject'];

    // $regulation = $_SESSION['Select_regulation'];
    // $department = $_SESSION['Select_dept'];
    // $semester   = $_SESSION['Select_Sem'];
    // $subject    = $_SESSION['Select_Subject'];

    // $target_path =  $regulation . '' . $department . '' . $semester . '' . $subject . ''
    $target = $_SESSION['Select_Subject'];

    $qry = "insert into contact(username,problem,sub) values('$username','$problem','$target');";

    if($conn->query($qry)===true){
    echo 'Thank You for Contact Us';

    header("Location: link.php");
    exit();
}

}
// // Redirect user to a thank you page
// 
?>