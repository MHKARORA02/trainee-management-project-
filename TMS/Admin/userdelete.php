<?php
include 'controls/config.php';
?>

<?php
    $i = $_REQUEST['id'];
     $n = "delete FROM login WHERE id='$i'";
    mysqli_query($link,$n);
    header('location:userdetail.php');
?>