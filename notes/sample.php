<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "notesdb";
$conn = new mysqli($servername, $username, $password, $dbname);

if(isset($_POST['deletepath'])){
    $path = $_POST['deletepath'];
    $qry = "DELETE FROM contact WHERE problem='$path';";
    $conn->query($qry);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 60%;
            border-radius: 10px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.3);
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover, .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .top-btn {
            position: sticky;
            top: 0;
            background-color: #fff;
            padding: 10px;
            z-index: 1000;
        }
    </style>
</head>
<body class="bg-light">

<!-- 🔙 Go Back Button (Top) -->
<div class="top-btn text-end pe-3">
    <a href="javascript:history.back()" class="btn btn-outline-danger">
        <i class="bi bi-arrow-left"></i> Go Back
    </a>
</div>

<div class="container mt-4">
    <h2 class="text-center mb-4">Contact Records</h2>
    <table class="table table-striped table-bordered shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>S.No</th>
                <th>Subject</th>
                <th>Action</th>
                <th>View</th>
            </tr>
        </thead>
        <tbody>
            <?php
            session_start();
            $target =  trim($_SESSION['Select_Subject']) ;
            echo "$target";
            $sql = "SELECT * FROM contact where TRIM(sub) = '$target';";
            $result = $conn->query($sql);
            $count = 1;
            if ($result !== false && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $count . "</td>";
                    echo "<td>" . htmlspecialchars($row['sub']) . "</td>";
                    echo '<td>
                            <form action="sample.php" method="post">
                                <input type="hidden" name="deletepath" value="'.htmlspecialchars($row['problem']).'">
                                <input type="submit" class="btn btn-danger btn-sm" value="Delete">
                            </form>
                          </td>';
                    echo '<td><button class="btn btn-primary btn-sm openModalBtn" data-modal-id="modal'.$count.'">Open</button></td>';
                    echo "</tr>";

                    // Modal
                    echo "
                        <div id='modal{$count}' class='modal'>
                            <div class='modal-content'>
                                <span class='close'>&times;</span>
                                <h5 class='fw-bold mb-2'>User: ".htmlspecialchars($row['username'])."</h5>
                                <p>".nl2br(htmlspecialchars($row['problem']))."</p>
                            </div>
                        </div>";
                    $count++;
                }
            } else {
                echo "<tr><td colspan='4' class='text-center text-muted'>No Records Found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- 🔙 Go Back Button (Bottom) -->
    <div class="text-center mt-4 mb-5">
        <a href="javascript:history.back()" class="btn btn-outline-danger">
            <i class="bi bi-arrow-left"></i> Go Back
        </a>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.openModalBtn').forEach(function(button) {
            button.addEventListener('click', function() {
                var modalId = this.getAttribute('data-modal-id');
                var modal = document.getElementById(modalId);
                if (modal) modal.style.display = "block";
            });
        });

        document.querySelectorAll('.close').forEach(function(closeButton) {
            closeButton.addEventListener('click', function() {
                var modal = this.closest('.modal');
                if (modal) modal.style.display = "none";
            });
        });

        window.addEventListener('click', function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = "none";
            }
        });
    });
</script>
</body>
</html>
