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

	echo "<script>alert('First Login');</script>";
	echo "<script>window.location='clogin.php'</script>";
	
  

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
				<h3>Reviews & Ratings</h3>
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
					
						<td>PRICE</td>
						<td>
							<input type="text" name="txt_price" value="<?php echo $price; ?>" class="form-control" readonly id="id_price">
						</td>

						<td>DELIVARY CHARGE</td>
						<td>
							<input type="number" name="txt_delivery" value="300" class="form-control"  id="id_delivery" readonly>
						</td>
					</tr>
				</table>
		</form>
    </div>
   
	</div> <!-- row closed -->	


<div class="row">
<div class="col-md-8">

<h2>Reviews </h2>
<?php
    $con=mysqli_connect("localhost","root","","laxmi");
    
    $query="select*from reviews where pid = ".$_GET['pid']." ORDER BY id desc ";

    $read=mysqli_query($con,$query);

    while($row =mysqli_fetch_array($read))
    {
          
    

?>

<table class="table table-striped">
  <tr>

    <th>
   <span class="glyphicon glyphicon-user"></span>   USER : <?php echo  $row['username'] ?>
    </th>
  </tr>
  <tr>
    <td>
   <span class="glyphicon glyphicon-comment"></span>   Review : <?php echo  $row['reviews'] ?>
    </td>
  </tr>

  <tr>
    <td>
      <span class="fa fa-star-o" style="background-color: yellow;" ></span>
      Rating : <?php 

      if($row['star'] == 0)
      {
        echo "0";
      }
      else
      {
        echo $row['star'];
      }
      


       ?>
    </td>
  </tr>
</table>

<?php

}
?>
  </div>
</div>
  
<div>
   <label>Give Ratings</label>
        <br> 
        <button class="fa fa-star-o" id="rate1" onclick="rate1();"></button>
        <button class="fa fa-star-o" id="rate2" onclick="rate2();"></button>
        <button class="fa fa-star-o" id="rate3" onclick="rate3();"></button>
        <button class="fa fa-star-o" id="rate4" onclick="rate4();"></button>
        <button class="fa fa-star-o" id="rate5" onclick="rate5();"></button>
        


</div>
<br>
  <div class="row">
    <div class="col-md-8">
    <form method="POST" action="#" >
      <div class="jumbotron">
      <div>
        <h2>Add Your Reviews</h2>
      </div>
      <label>Product ID</label>
      <input type="text" name="txt_pid" value="<?php echo $_GET['pid'];?>" class='form-control' readonly>
      <label>Username</label>
        <input type="text" class="form-control" name="txt_username" value="<?php echo $_SESSION['user'] ?>" readonly >

        <br>

       <label>Rating value</label>
       <input type="text" name="txt_rating" value="" class="form-control" id="myrating" readonly > 
        
        
        <br>
        <label>Add Reviews</label>
        <textarea class="form-control" rows="10" name="txt_review" ></textarea>
        <br>
        <input type="submit" name="btn_reviews" class="btn btn-danger" value="Add Reviews">
      </div>
    </form>
    </div>

  </div>


</div>

 <script type="text/javascript">
   
   function rate1()
   {
    var x =1;
    // document.getElementById('txt_rating').innerHTML = x.val;
    document.getElementById("myrating").value = x;
    document.getElementById('rate1').style.background="yellow";
    // alert(x);

   }
    function rate2()
   {
    var x =2;
    // document.getElementById('txt_rating').innerHTML = x.val;
    document.getElementById("myrating").value = x;
    document.getElementById('rate1').style.background="yellow";
    document.getElementById('rate2').style.background="yellow";
    // alert(x);

   }
    function rate3()
   {
    var x =3;
    // document.getElementById('txt_rating').innerHTML = x.val;
    document.getElementById("myrating").value = x;
    document.getElementById('rate1').style.background="yellow";
    document.getElementById('rate2').style.background="yellow";
    document.getElementById('rate3').style.background="yellow";
    // alert(x);

   }
    function rate4()
   {
    var x =4;
    // document.getElementById('txt_rating').innerHTML = x.val;
    document.getElementById("myrating").value = x;
    document.getElementById('rate1').style.background="yellow";
    document.getElementById('rate2').style.background="yellow";
    document.getElementById('rate3').style.background="yellow";
    document.getElementById('rate4').style.background="yellow";
    // alert(x);

   }
    function rate5()
   {
    var x =5;
    // document.getElementById('txt_rating').innerHTML = x.val;
    document.getElementById("myrating").value = x;
    document.getElementById('rate1').style.background="yellow";
    document.getElementById('rate2').style.background="yellow";
    document.getElementById('rate3').style.background="yellow";
    document.getElementById('rate4').style.background="yellow";
    document.getElementById('rate5').style.background="yellow";
    // alert(x);

   }

 </script>


</body>
</html>
<?php

$conn = mysqli_connect("localhost","root","","laxmi");

if(isset($_POST['btn_reviews']))
{

   mysqli_query($conn ,"insert into reviews(pid,username,star,reviews)values(".$_POST['txt_pid'].",'".$_POST['txt_username']."','".$_POST['txt_rating']."','".$_POST['txt_review']."')");

 
 echo "<script>alert('Reviews submitted successfully');</script>";
  echo "<script>window.location='index.php' </script>
  ";

}

?>
