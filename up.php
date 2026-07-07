<?php

$id =$_GET['id'];
$status =$_GET['status'];
$con=mysqli_connect("localhost","root","","laxmi");

mysqli_query($con,"update orders set status = '".$status."' where id=".$id."  ");
echo "<script>window.location='person_orders.php'</script>";


?>