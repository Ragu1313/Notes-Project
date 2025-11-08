<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "notesdb";
$conn =   mysqli_connect('localhost', 'root', $password, $dbname);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetDir = "uploads/";
    $targetFile = $targetDir . $_POST['Select_regulation'] . $_POST['Select_dept'] . '/' . $_POST['Select_Sem'] . '/' . $_POST['Select_Subject'] . '/';
    $_SESSION['Select_regulation']=$_POST['Select_regulation'] ;
    $_SESSION['Select_dept']=$_POST['Select_dept'] ;
    $_SESSION['Select_Sem']=$_POST['Select_Sem'] ;
    $_SESSION['Select_Subject'] =$_POST['Select_Subject'] ;
    // echo "Setting subject to: " . $_SESSION['Select_Subject'];
    // session_write_close();
    header("Location:admindelete.php");
exit;
}

?>
