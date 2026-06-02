<?php

$id=$_GET['id'];

$status=$_GET['status'];

mysqli_query(
$conn,
"UPDATE manuscripts
SET status='$status'
WHERE id='$id'"
);

header("Location: manuscripts.php");

?>