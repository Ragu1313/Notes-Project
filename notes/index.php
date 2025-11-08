<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "notesdb";

$conn = mysqli_connect($servername, $username, $password, $dbname);

$regulation = $_SESSION['Select_regulation'];
$department = $_SESSION['Select_dept'];
$semester   = $_SESSION['Select_Sem'];
$subject    = $_SESSION['Select_Subject'];

if (isset($_POST['submit'])) {
    $targetDir = "uploads/";
    $targetFile = $targetDir . $regulation . '/' . $department . '/' . $semester . '/' . $subject . '/'
        . $_POST['Select_choice'] . '/' . $_FILES['files']['name'];

    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    if ($fileType != 'pdf' ) {
        echo "Error: Only PDF files less than 2 MB are allowed.<br><br>";
    } else {
        // Ensure the directory exists
        $dirPath = dirname($targetFile);
        if (!is_dir($dirPath)) {
            mkdir($dirPath, 0777, true);
        }

        if (move_uploaded_file($_FILES['files']['tmp_name'], $targetFile)) {
            $filename = $_FILES['files']['name'];
            $folder_path = $targetFile;
            $time_stamp = date("Y-m-d H:i:s");

            $sql = "INSERT INTO pdffiles (filename, folder_path, time_stamp)
                    VALUES ('$filename', '$folder_path', '$time_stamp')";

            if ($conn->query($sql) === TRUE) {
                header("Location: index.html");
                exit;
            } else {
                echo " SQL Error: " . $conn->error . "<br><br>";
            }
        } else {
            echo " Error: Failed to move uploaded file.<br><br>";
        }
    }
}

?>
