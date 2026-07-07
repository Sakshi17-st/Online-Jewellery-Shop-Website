<?php
session_start();
if(!isset($_SESSION['user']))
{
    echo "<script>window.location=clogin.php</script>";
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





	<div class="row" >
		<div class="col-md-1" >		 	
			<?php

$con = mysqli_connect("localhost","root","","laxmi");
          // $status = 0;
    $query="select*from customer where username = '".$_SESSION['user']."'  ";
    $read=mysqli_query($con,$query);


    $counter=0;
    while($row =mysqli_fetch_array($read))
    {
      $cust_name = $row['name'];
      $cust_mobile = $row['mobile'];
      $cust_address=$row['address'];    
      $cust_uname = $row['username'];
    }



			?>
		</div>
		<div class="col-md-8">			
		<form action="" method="POST">
			<div class="jumbotron" style="border:2px solid #cc3300;">
				<h2>CUSTOMER FEEDBACK </h2>

				<input type="text" name="txt_uname" class="form-control" placeholder="Enter Your Name" style="border-color: #cc3300;" value="<?php echo $cust_uname; ?>" readonly>
				<br>

				<input type="text" name="txt_name" class="form-control" placeholder="Enter Your Name" style="border-color: #cc3300;" value="<?php echo $cust_name; ?>">
				<br>

				<input type="text" name="txt_mobile" class="form-control" placeholder="Enter mobile number" style="border-color: #cc3300;" value="<?php echo $cust_mobile; ?>">
				<br>
				
				<textarea class="form-control" name="txt_feedback" style="border-color: #cc3300;"></textarea>
				<br>

				<br>
				<input type="submit" name="btn_submit" value="Submit Feedback" class="btn btn-info" style="background: #cc3300">
				<br><br>
			</form>
			</div>
		</div>
		

	</div> <!-- row closed -->	

	<div class="table-responsive">
 <table border="1" cellpadding="15" width="100%" class="table table-borderd">
 <tr>
   <td>SRNO</td>
   <TD>NAME</TD>
   <TD>MOBILE</TD>
   <TD>FEEDBACK</TD>
    </tr>
     
 <?php
 
    $con=mysqli_connect("localhost","root","","laxmi");
    $status = 0;
    $query="select*from feedback where username='".$_SESSION['user']."' ";
    $read=mysqli_query($con,$query);


    $counter=0;
    while($row =mysqli_fetch_array($read))

    {
    	$counter++;

    	 echo"
   <tr>
        <td>$counter</td>
       <td>$row[name]</td>
       <td>$row[mobile]</td>
       <td>$row[feedback]</td>   
   
 	</tr>

    ";
    }
          
     ?>
      
    
 </table>
</div>
</div>


</body>
</html>

<?php

error_reporting(0);
$con=mysqli_connect("localhost","root","","laxmi");

if(isset($_POST['btn_submit']))
{
  
  mysqli_query($con,"insert into feedback(username,name,mobile,feedback)values('".$_POST['txt_uname']."','".$_POST['txt_name']."','".$_POST['txt_mobile']."','".$_POST['txt_feedback']."')");

 
 echo "<script>alert('Feedback submitted successfully');</script>";
  echo "
<script>window.location='customer_feedback.php' </script>
  ";
}



?>