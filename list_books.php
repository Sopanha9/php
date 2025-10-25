<?php
session_start();
include "../../config/db.php";

$q = trim($_GET['q'] ?? ''); 

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LIST BOOKS</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left
        }

        form {
            margin-bottom: 12px
        }
    </style>
</head>

<body>

    <form method="get" action="">
        <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search by title or author" />
        <button type="submit">Search</button>
        <?php if ($q !== ''): ?>
            <a href="list_books.php">Clear</a>
        <?php endif; ?>
    </form>

    <table>
        <thead>
            <tr>
                <th>BookID</th>
                <th>Title</th>
                <th>Author</th>
                <th>bookType</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($q !== '') {
                // use prepared statement with LIKE
                $like = "%{$q}%";
                $stmt = mysqli_prepare($conn, "SELECT BookID, Title, Author, CategoryID, Quantity FROM books WHERE Title LIKE ? OR Author LIKE ? ORDER BY Title");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                } else {
                    // fallback to safe-escaped query if prepare fails
                    $esc = mysqli_real_escape_string($conn, $q);
                    $sql = "SELECT BookID, Title, Author, bookType, Quantity FROM books WHERE Title LIKE '%$esc%' OR Author LIKE '%$esc%' ORDER BY Title";
                    $result = mysqli_query($conn, $sql);
                }
            } else {
                // no search, list all (consider adding LIMIT/pagination)
                $result = mysqli_query($conn, "SELECT BookID, Title, Author, bookType, Quantity FROM books ORDER BY Title");
            }

            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>" . htmlspecialchars($row['BookID']) . "</td>
                            <td>" . htmlspecialchars($row['Title']) . "</td>
                            <td>" . htmlspecialchars($row['Author']) . "</td>
                            <td>" . htmlspecialchars($row['bookType']) . "</td>
                            <td>" . htmlspecialchars($row['Quantity']) . "</td>
                            <td> <a href='edit_books.php?id=" . htmlspecialchars($row['BookID']) . "'>Edit</a> | <a href='delete_books.php?id=" . htmlspecialchars($row['BookID']) . "'>Delete</a></td>
                          </tr>";
                }
            } else {
                echo '<tr><td colspan="5">No books found.</td></tr>';
            }
            ?>
        </tbody>
    </table>

</body>

</html>