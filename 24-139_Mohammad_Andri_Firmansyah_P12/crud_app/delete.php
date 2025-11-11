<?php
require "db.php";

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $delete =mysqli_query($conn,"DELETE FROM fruits where id = $id");

    if ($delete) {
        header("Location: index.php");
        exit();
    } else {
        echo "Buah dengan ID = $id gagal dihapus: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
    exit();
}
?>
