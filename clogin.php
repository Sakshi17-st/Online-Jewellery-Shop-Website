<?php
session_start();  

error_reporting(0);


$con = mysqli_connect("localhost","root","","laxmi");

if(isset($_POST['btn_login']))
{

// $_SESSION["user"] = "Pankaj";
$_SESSION["user"] = $_POST['txt_luname'];  

$uname = $_POST['txt_luname'];
$password = $_POST['txt_lpassword'];

          // $status = 0;
    $query="select*from customer where username ='".$uname."' and password ='".$password."' ";
    
    $read=mysqli_query($con,$query);

    $row =mysqli_fetch_array($read);
  	

    if($row > 0)
    {
  		

		$_SESSION["user"] = $uname;  
    		header("Location:cust_orders.php");
    		exit();

    	echo "<script>window.location='cust_orders.php';</script>";
    }
    else
    {
    	echo "<script>alert('Wrong Credentials');</script>";
    }


}


?>

<!-- 10.39 -->
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title> LAXMI JEWELLERS</title>
  <!-- BOOTSTRAP STYLES-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
     <!-- FONTAWESOME STYLES-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
     <!-- MORRIS CHART STYLES-->
    <link href="assets/js/morris/morris-0.4.3.min.css" rel="stylesheet" />
        <!-- CUSTOM STYLES-->
    <link href="assets/css/custom.css" rel="stylesheet" />
     <!-- GOOGLE FONTS-->
   <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />

     <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.js"></script>


<style type="text/css">
  a
  {
    color: black;
    font-weight: bold;
  }
  img
  {
    height: 220px;
  }


  .card
  {
    border:2px solid pink;
    margin-top: 15px;

  }
  .btn-primary
  {
    background: pink;
    color: blue;
    font-weight: bolder;
  }
</style>
</head>
<body>
<?php include_once "user_pan.php";?>



  <div id="page-wrapper" >
            <div id="page-inner">


<br><br>
	

	<div class="row">
		<div class="col-md-2">			
			
		</div>
		<div class="col-md-8">			
			<div class="jumbotron" style="border:2px solid red;">
				<h3 >
Customer Login
  </h3>
				<form action="#" method="POST">
				<input type="text" name="txt_luname" class="form-control" placeholder="Enter Username">
				<br>
				<input type="password" name="txt_lpassword" class="form-control" placeholder="Enter Password">
				<br>
				<input type="submit" name="btn_login" value="LOGIN" class="btn btn-primary">
				<a href="cust_acc.php" >Create Account Here</a>
				<br><br>
				</form>
			</div>
		</div>
		

	</div> <!-- row closed -->	
</div>



</body>
</html>

