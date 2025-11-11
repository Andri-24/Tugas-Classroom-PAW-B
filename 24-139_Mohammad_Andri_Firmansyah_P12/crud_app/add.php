<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $latin_name = $_POST['latin_name'];
    $vitamin = $_POST['vitamin'];
    $price = $_POST['price'];

    $image = $_FILES['image']['name'];
    $target = 'uploads/' . basename($image);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $sql = "INSERT INTO fruits (name, latin_name, vitamin, price, image) VALUES ('$name', '$latin_name', '$vitamin', '$price', '$image')";
        if (mysqli_query($conn, $sql)) {
            header('Location: index.php');
        } else {
            echo 'Error: ' . mysqli_error($conn);
        }
    } else {
        echo 'File upload failed!';
    }
}
?>

<form method='POST' enctype='multipart/form-data'>
  Name: <input type='text' name='name' required><br>
  Latin Name: <input type='text' name='latin_name' required><br>
  Vitamin: <input type='text' name='vitamin' required><br>
  Price: <input type='number' step='0.01' name='price' required><br>
  Image: <input type='file' name='image' required><br>
  <button type='submit' name='submit'>Save</button>
</form>
