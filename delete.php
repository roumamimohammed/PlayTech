<?php
session_start();
if (empty($_SESSION["admin"])) {
    header("location: index.php");
    exit;
}
include "connection.php";
$ID=(int)$_GET['id-product'];
$sql="DELETE FROM `products` WHERE `id-product`=$ID";
$resultat = mysqli_query($conn,$sql);
if ($resultat) {
    header("Location:dh.php?msg=deleted id: $ID");
  }
?>