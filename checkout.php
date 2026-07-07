<?php
error_reporting(0);
$product =$_GET['product'];
$price = $_GET['price'];
$img = $_GET['img'];

?>

<?php
session_start();  
$user = $_SESSION["user"];  

if(!$_SESSION["user"])
{

	echo "<script>alert('First Login , Then Order ');</script>";
	echo "<script>window.location='clogin.php'</script>";
	
  

}

?>

<?php
error_reporting(0);
session_start();  
$user = $_SESSION["user"];  
// if(!$_SESSION["user"])
// {
//   header("Location:clogin.php");

// }
$con = mysqli_connect("localhost","root","","laxmi");
          // $status = 0;
    $query="select*from customer  ";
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

<!-- 10.39 -->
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

<script type="text/javascript">
	function mul() {
        var value1 = parseFloat(document.getElementById("id_price").value)
        var value2 = parseFloat(document.getElementById("id_qnt").value)
        var total = value1 * value2 
        document.getElementById("id_total").value = total
        // var value3 = parseFloat(document.getElementById("id_discount").value)
        var value4 = parseFloat(document.getElementById("id_delivery").value)
        var var_final_total =  total  + value4 ;
        document.getElementById("id_final_total").value = var_final_total


    }
    
</script>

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




<?php include_once"user_pan.php"; ?>

  <div id="page-wrapper" >
            <div id="page-inner">





<div class="container" style="margin-top: -10px;">
<br><br>
<h2>Welcome - <?php  echo $user; ?></h2>



	<div class="row">
		<div class="col-md-8">
				<br><br>
				<h3 align="center">Checkout</h3>
				<form action="#" method="POST">
				<hr>
					<center>
					<img src="<?php echo  $img ?>" class="img-thumbanil" style="width: 250px;">
					</center>

					<input type="hidden" name="txt_img" value="<?php echo  $img ?>">

				<table class="table">

					<tr>
						<td>PRODUCT</td>
						<td>
							<input type="text" name="txt_product" value="<?php echo $product; ?>" class="form-control" readonly>
						</td>
					</tr>
					<tr>
						<td>PRICE</td>
						<td>
							<input type="text" name="txt_price" value="<?php echo $price; ?>" class="form-control" readonly id="id_price">
						</td>
					</tr>
					<tr>
						<td>QUANTITY</td>
						<td>
							<input type="number" min="0" name="txt_quantity" id="id_qnt" onchange="mul();" onkeypress="return (event.charCode !=8 && event.charCode ==0 || (event.charCode >= 48 && event.charCode <= 57))" class="form-control" required>
						</td>
					</tr>
					<tr>
						<td>TOTAL</td>
						<td>
							<input type="number" name="txt_total" value="" class="form-control"  id="id_total" readonly>
						</td>
					</tr>
					
					<tr>
						<td>DELIVARY CHARGE</td>
						<td>
							<input type="number" name="txt_delivery" value="300" class="form-control"  id="id_delivery" readonly>
						</td>
					</tr>



		

		
					<tr>
						<td>FINAL BILL AMOUNT</td>
						<td>
							<input type="number" name="txt_final_total" value="" class="form-control"  id="id_final_total" readonly="">
						</td>
					</tr>


					<tr>
						<td>CUSTOMER NAME</td>
						<td>
							<input type="text" name="txt_cname" value="<?php echo $cust_name;  ?>" class="form-control"  >
						</td>
					</tr>
					<tr>
						<td>MOBILE NUMBER</td>
						<td>
							<!-- <input type="text" name="txt_mobile" value="" class="form-control" > -->
							<input type="number" name="txt_mobile" value="<?php echo $cust_mobile;  ?>" class="form-control" maxlength="0" onchange="isValid_Mobile_Number();" id="id_mobile" required >
						</td>
					</tr>
					<tr>
						<td>ADDRESS</td>
						<td>
							<textarea class="form-control" name="txt_address"><?php echo $cust_address; ?>
							</textarea>
						</td>
					</tr>
					<tr>
						<td>PAYMENT MODE</td>
						<td>
							<select name="txt_mode" class="form-control">
								<option value="Online">Pay Online</option>
								<option value="Cash	">Cash on Delivery</option>
							</select>
						</td>
					</tr>
					<tr>
						<td></td>
						<td>
							<input type="submit" name="btn_checkout" value="CHECKOUT" class="btn btn-warning">
						</td>
					</tr>

				</table>
			
		</div>
	</div> <!-- row closed -->	
</div>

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
<?php

$conn = mysqli_connect("localhost","root","","laxmi");

$status =0;

date_default_timezone_set('Asia/Calcutta');

$date = date('m/d/Y h:i:s a', time());

$status = "P";

if(isset($_POST['btn_checkout']))
{

	mysqli_query($conn,"insert into orders (cdate,product,price,quantity,total,delivery,final_total,cname,username,mobile,address,mode,status) values ('".$date."','".$_POST['txt_product']."','".$_POST['txt_price']."','".$_POST['txt_quantity']."','".$_POST['txt_total']."','".$_POST['txt_delivery']."','".$_POST['txt_final_total']."','".$_POST['txt_cname']."','".$user."','".$_POST['txt_mobile']."','".$_POST['txt_address']."','".$_POST['txt_mode']."','".$status."')");

	echo "<script>alert('Order Placed Successfully - Please Visit Again');</script>";
	echo "<script>window.location='cust_orders.php'</script>";
}

?>
