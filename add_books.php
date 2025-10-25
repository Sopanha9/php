<?php
session_start();
include "../../config/db.php";

$success =$error ="";

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    // $categoryId = (int)$_POST['category_id'];
    $bookType = $_POST['book_type'];
    $publisher = trim($_POST['publisher']);
    $isbn = trim($_POST['isbn']);
    $price = (float)$_POST['price'];
    $quantity = max(0, (int)$_POST['quantity']); // Ensure > 0

    // simple validation
    if($title == "" || $author == "" || $quantity <0){
        $error = "Please fill in all required fields.";
    }else {
        // initialize available copies to quantity
        $availble = $quantity;

        $sql = "INSERT INTO books(Title, Author, bookType ,Publisher, ISBN, Price,Quantity, AvailableQty) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssdii", $title, $author, $bookType, $publisher, $isbn, $price, $quantity, $availble);
        // $stmt->execute();
        if($stmt->execute()){
            $success = "Book added successfully.";
            /*how to clear the input after succes */
            $title = $author = $publisher = $isbn = $bookType ="";
        }else{
            $error = "Error adding book: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADD BOOK</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
@import url('https://fonts.googleapis.com/css2?family=BBH+Sans+Bogle&family=Comfortaa:wght@300..700&family=Instrument+Serif:ital@0;1&family=Khmer&family=Koulen&family=Licorice&family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Permanent+Marker&family=Playwrite+AU+TAS:wght@100..400&family=Playwrite+HU:wght@100..400&family=Satisfy&display=swap');
</style>
<style>
    <?php include"css/addBook.css"; ?>
</style>
</head>

<body class="p-4">

    <div class="container" style="max-width: 800px;">
        <h1>Add Book</h1>
        <!--Handle Error if the var error has value-->

       <?php if ($error): ?>
            <div class="alert altert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif ?> 

        <form method="post">
            <div class="mb-2">
                <label for="form-label-title">Title*</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Author*</label>
                <input name="author" class="form-control" require>
            </div>

            <!-- <div class="mb-2">
                <label class="form-label">Category ID</label>
                <input name="category_id" type="number" class="form-control" value="1">
                <small class="form-text text-muted">Use the numeric CategoryID from Categories table.</small>
            </div> -->

            <div class="mb-2">
                <label class="form-label">Book Type</label>
                <input name="book_type" type="text" class="form-control">
            </div>

            <div class="mb-2">
                <label class="form-label">Publisher</label>
                <input name="publisher" class="form-control">
            </div>

            <div class="mb-2">
                <label class="form-label">ISBN</label>
                <input name="isbn" class="form-control">
            </div>

            <div class="mb-2">
                <label class="form-label">Price</label>
                <input name="price" type="number" step="0.01" class="form-control" value="0.00">
            </div>

            <div class="mb-2">
                <label class="form-label">Quantity *</label>
                <input name="quantity" type="number" class="form-control" value="1" required>
            </div>

            <button class="btn btn-primary" type="submit">Add Book</button>
            <a href="list_books.php" class="btn btn-secondary">View Books</a>
        </form>
        
    </div>

</body>

</html>