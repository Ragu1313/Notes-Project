<?php
$servername ="localhost";
$username = "root";
$password = "root";
$dbname = "notesdb";

$conn =   mysqli_connect('localhost','root',$password,$dbname);

//admin table
$sql_admin = "CREATE TABLE admintable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email_id VARCHAR(255) NOT NULL UNIQUE,
    psw VARCHAR(255) NOT NULL
);";

if (mysqli_query($conn, $sql_admin)) {
    echo "Table 'admintable' created successfully!<br>";
} else {
    echo "Error creating admintable: " . mysqli_error($conn) . "<br>";
}

// //student table
$sql_student = "CREATE TABLE studenttable (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email_id VARCHAR(255) NOT NULL UNIQUE,
    psw VARCHAR(255) NOT NULL
);";

if (mysqli_query($conn, $sql_student)) {
    echo "Table 'studenttable' created successfully!<br>";
} else {
    echo "Error creating studenttable: " . mysqli_error($conn) . "<br>";
}

// content (feedback user)
$sql_content = "CREATE TABLE contact (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(20),
    problem VARCHAR(200),
    sub VARCHAR(200),
    url VARCHAR(200)
);";



if (mysqli_query($conn, $sql_content)) {
    echo "Table 'contact' created successfully.";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}


//notestable
$SQL="CREATE TABLE pdffiles(
    id int AUTO_INCREMENT PRIMARY KEY,
    filename varchar(250) NOT NULL,
    folder_path varchar(250) NOT NULL,
    time_stamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP);";
$sqltable = mysqli_query($conn,$SQL);
if($sqltable){
    echo"table created";
}
else{
    echo"Error to create a table";
}
?>



