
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
<?php include_once "left_pan.php";?>



  <div id="page-wrapper" >
            <div id="page-inner">


<br><br>
	

	<div class="row">
		<div class="col-md-2">			
			
		</div>
		<div class="col-md-8">			
			<div class="jumbotron" style="border:2px solid red;">
				<h3 >
Add Delivery Person
  </h3>
				
        <form action="#" method="POST">
        <input type="text" name="txt_name" placeholder="Enter Name" class="form-control">
        <br>
        <input type="number" name="txt_mobile" placeholder="Enter Mobile" class="form-control" onchange="isValid_Mobile_Number();" id="id_mobile" required>
        <br>
        
        <input type="text" name="txt_username" placeholder="Enter Username" class="form-control">
        <br>
        <input type="Password" name="txt_password" placeholder="Enter Password" class="form-control">
        <br> 
        <input type="submit" name="btn_save" class="btn btn-info" value="Create Customer Account">
      

			</div>
		</div>
		

	</div> <!-- row closed -->

  <div class="row">
    <div class="col-md-12">
      <table class="table table-bordered">
        <tr>
          <th>Srno</th><th>Name</th><th>Mobile</th><th>Username</th><th>Password</th>
        </tr>
        
    <?php
    $con=mysqli_connect("localhost","root","","laxmi");
    $query="select*from person ORDER BY pid desc ";
    $read=mysqli_query($con,$query);
    $counter=0;
    while($row =mysqli_fetch_array($read))
    {
      echo "
      <tr>
        <td>$counter</td>
        <td>$row[name]</td>
        <td>$row[mobile]</td>
        <td>$row[username]</td>
        <td>$row[password]</td>
      </tr>

      ";
    }

          ?>
        
      </table>
    </div>  
  </div>


</div>



<?php

$conn = mysqli_connect("localhost","root","","laxmi");

// $status =0;

date_default_timezone_set('Asia/Calcutta');

$date = date('m/d/Y h:i:s a', time());


if(isset($_POST['btn_save']))
{

  mysqli_query($conn,"insert into person (name,mobile,username,password) values ('".$_POST['txt_name']."','".$_POST['txt_mobile']."','".$_POST['txt_username']."','".$_POST['txt_password']."')");

  echo "<script>alert('Account Create Successfully');</script>";
  echo "<script>window.location='orders.php'</script>";
}

?>


<script type="text/javascript">

	function isValid_Mobile_Number(mobile_number) {
    // Regex to check valid
    // mobile_number 
    let regex = new RegExp(/(0|91)?[6-9][0-9]{9}/);
 
 	var mobile_number = document.getElementById('id_mobile').value
    
    if(regex.test(mobile_number) == true) 
    {
    	Count();
    			return "true";        	
    
        

    }
    else {
        alert('Enter Valid Number');
        document.getElementById("id_mobile").focus();


    }
}
 
 function Count() {  
  
            var i = document.getElementById("id_mobile").value.length; 
            if(i > 10)
            {
            	alert('Only 10 Number');
            	document.getElementById("id_mobile").focus();

            } 
            // document.getElementById("span_error").innerHTML = 10 - i;  

        }  
</script>


</body>
</html>

