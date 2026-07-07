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
<H2> CUSTOMERS FEEDBACK </H2>
<br>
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
    $query="select*from feedback ";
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
</body>
</html>
