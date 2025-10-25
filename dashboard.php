<?php
include '../config/db.php';
session_start();

if (empty($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Include your database connection


// You can later replace these with SQL counts

$totalBooks = 120;
$totalMembers = 56;
$issuedBooks = 30;
$overdueBooks = 5;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=BBH+Sans+Bogle&family=Comfortaa:wght@300..700&family=Instrument+Serif:ital@0;1&family=Khmer&family=Koulen&family=Licorice&family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Permanent+Marker&family=Playwrite+AU+TAS:wght@100..400&family=Playwrite+HU:wght@100..400&family=Satisfy&display=swap" rel="stylesheet">

    <style>
        <?php include"../public/css/dash.css"; ?>
    </style>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet">
</head>

<body>

    <div class="sidebar">
        <h4 class="text-center mb-4" id="dashboardTitle"><i class="fa-solid fa-book"></i> Library</h4>
        <a href="dashboard.php" id="dash"> 🏠 Dashboard</a>
        <a href="./book/add_books.php">📖 Books</a>
        <a href="members.php">👤 Members</a>
        <a href="issue_book.php">🔄 Issue/Return</a>
        <a href="fines.php">💰 Fines</a>
        <a href="reports.php">📊 Reports</a>
        <hr>
        <a href="../auth/logout.php">🚪 Logout</a>
    </div>

    <div class="content">
        <h2 class="mb-4" id="dashBot">Dashboard</h2>

        <div class="row">
            <div class="col-md-3">
                <div class="card text-bg-primary mb-3">
                    <div class="card-body text-center">
                        <h5>Total Books</h5>
                        <h2><?= $totalBooks ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-success mb-3">
                    <div class="card-body text-center">
                        <h5>Members</h5>
                        <h2><?= $totalMembers ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-warning mb-3">
                    <div class="card-body text-center">
                        <h5>Issued Books</h5>
                        <h2><?= $issuedBooks ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-danger mb-3">
                    <div class="card-body text-center">
                        <h5>Overdue</h5>
                        <h2><?= $overdueBooks ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <hr>
        <p style="text-align: center; ">Welcome to your library management dashboard. Use the sidebar to manage books, members, and reports.</p>
    </div>

</body>

</html>