<?php
include 'controls/config.php';
?>

<?php
    $i = $_REQUEST['id'];
    $n = "delete FROM course WHERE id='$i'";
    mysqli_query($link,$n);
    header('location:Course.php');
?>