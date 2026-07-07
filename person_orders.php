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


<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.7/css/responsive.dataTables.min.css"> <script src="https://cdn.datatables.net/responsive/2.2.7/js/dataTables.responsive.js"></script>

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
<?php include_once "person_pan.php";?>
  <div id="page-wrapper" >
              

<H2>ORDERS</H2>
<hr>


<table class="table table-borderd">
   <tr>
     <th style="background: red;color: white;font-weight: bolder;">Pending Order</th>
     <th style="background: skyblue;color: white;font-weight: bolder;">Order Picked Up</th>
     <th style="background: green;color: white;font-weight: bolder;">Order Received</th>
   </tr>
 </table>
 
  <div class="row"> 
    <div class="col-md-12">
      
      <div style="overflow-x:auto;">
  <table  class="table table-borderd" id="tblUser">
<thead>
   <td>SRNO</td>
   <td>Track</td>
   <td>DATETIME</td>
   <td>PRODUCT</td>
   <td>PRICE</td>
   <td>QUNT</td>
   <TD>TOTAL</TD>
   <TD>DELIVERY</TD>
   <TD>NET TOTAL</TD>
   <TD>CUSTOMER</TD>
   <TD>MOBILE</TD>
   <TD>ADDRESS</TD>
   <TD>PAY MODE</TD>
   
   <!-- <TD>OPTION</TD> -->
  </thead>
      
 <?php


    $con=mysqli_connect("localhost","root","","laxmi");
    $status = 0;
    $query="select*from orders  ";
    $read=mysqli_query($con,$query);

    $ostatus ="";

    $counter=0;
    while($row =mysqli_fetch_array($read))

    {
      $counter++;
     
      if($row['status']=='P')
      {
        $row_style='red;';
        
        $string = "<a href='up.php?id=$row[id]&status=R' class='btn btn-success'>Pickup Order</a>";
      }
      if($row['status']=='R')
      {
        $row_style='skyblue;';
        // $string = "Give to Customer";
        $string = "<a href='up.php?id=$row[id]&status=D' class='btn btn-danger'>Give to Customer</a>";
      }
      if($row['status']=='D')
      {
        $row_style='green;';
        $string = "Order Done";
      }


      $counter++;

       echo"
       <tr style='background:$row_style;color:white;font-weight:bolder;'>
        <td>$counter</td>
        <td> 
          $string
        </td>
    <td>$row[cdate]</td>
   <td>$row[product]</td>
   <td>$row[price]</td>
   <td>$row[quantity]</td>
   <td>$row[total]</td>
   
   <td>$row[delivery]</td>
   <td>$row[final_total]</td>
   <td>$row[cname]</td>
   <td>$row[mobile]</td>
   <td>$row[address]</td>
   <td>$row[mode]</td>
   
   
   
  </tr>

    ";
    }
          
     ?>
      
    
 </tbody>
</table>
  </table>
</div>

     
    </div>
   </div> <!-- row closed -->
  </div> <!-- wrappe closed  -->
 


 <script>
$(document).ready(function($) {
    $('#tblUser').DataTable();

} );
</script>


</body>
</html>
