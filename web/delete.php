<?php include'config.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM tp WHERE id = $id");
header("Location: index.php")

?>