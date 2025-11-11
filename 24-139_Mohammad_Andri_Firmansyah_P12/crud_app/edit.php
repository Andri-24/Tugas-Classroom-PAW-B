<?php

require "db.php";

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int) $_GET['id'];

$hasil = mysqli_query($conn, "SELECT * FROM fruits WHERE id = $id");
$buah = mysqli_fetch_assoc($hasil);


if (!$buah) {
    echo "Data buah tidak ditemukan!";
    exit;
}

if(isset($_POST['submit']) && $_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST['name'];
    $latin_name = $_POST['latin_name'];
    $vitamin = $_POST['vitamin'];
    $price = $_POST['price'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        $target = 'uploads/' . basename($image);

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            $sql = "UPDATE fruits SET 
                        `name`='$name', 
                        `latin_name`='$latin_name', 
                        `vitamin`='$vitamin', 
                        `price`='$price', 
                        `image`='$image' 
                    WHERE id=$id";
        } else {
            echo 'File upload failed!';
            exit;
        }
    } else {
        $sql = "UPDATE fruits SET 
                    `name`='$name', 
                    `latin_name`='$latin_name', 
                    `vitamin`='$vitamin', 
                    `price`='$price' 
                WHERE id=$id";
    }
    if (mysqli_query($conn, $sql)) {
        header('Location: index.php');
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}


?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Buah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <div class="container">
        <h2>Edit Buah</h2>
        <form action="edit.php?id=<?= $id ?>" method="post" enctype='multipart/form-data'>
            <label for="name">Name: </label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($_POST['name'] ?? $buah['name']); ?>" required>
            <br>
            <label for="latin_name">Latin Name: </label>
            <input type="text" name="latin_name" id="latin_name" value="<?= htmlspecialchars($_POST['latin_name'] ?? $buah['latin_name']); ?>" required>
            <br>
            <label for="vitamin">Vitamin: </label>
            <input type="text" name="vitamin" id="vitamin" value="<?= htmlspecialchars($_POST['vitamin'] ?? $buah['vitamin']); ?>" required>
            <br>
            <label for="price">Price: </label>
            <input type="text" name="price" id="price" value="<?= htmlspecialchars($_POST['price'] ?? $buah['price']); ?>" required>
            <br>
            <label for="image">Image:</label><br>
            
            <?php if (!empty($buah['image'])): ?>
                <img src="uploads/<?= htmlspecialchars($buah['image']); ?>" alt="Gambar Buah" width="100"><br>
            <?php endif; ?>

            <input type="file" name="image" accept="image/*"><br>
            <br>
            <input type="submit" name="submit" value="Edit Buah">
            <br>
            <button type="button" onclick="location.href='index.php'">Kembali</button>

        </form>
    </div>
</body>
</html>