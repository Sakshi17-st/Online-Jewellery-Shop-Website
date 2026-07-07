<?php
// session_start();
// $user=$_SESSION['user'];

// if(!isset($_SESSION['user'])) 
// {
//   header("Location: login.php");
//   exit;
// }
?>
<div id="wrapper">
        <nav class="navbar navbar-default navbar-cls-top " role="navigation" style="margin-bottom: 0">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="index.php">ADMIN</a> 
            </div>
  <div style="color: white;
padding: 15px 50px 5px 50px;
float: right;
font-size: 16px;"> Date <?php echo date("d/m/Y") ?> &nbsp; <a href="index.php" class="btn btn-danger square-btn-adjust">Logout</a> </div>
        </nav>   
           <!-- /. NAV TOP  -->
                <nav class="navbar-default navbar-side" role="navigation">
            <div class="sidebar-collapse">
                <ul class="nav" id="main-menu">
				<li class="text-center">
                    <!-- <img src="assets/img/find_user.png" class="user-image img-responsive"/> -->
                    <img src="photos/laxmi.png" class="user-image img-responsive"/>
					</li>
				
                     <li>
                        <a  href="show_products.php"><i class="fa fa-edit fa-3x"></i>PRODUCTS</a>
                    </li>
                    
					<li  >
                        <a   href="orders.php"><i class="fa fa-table fa-3x"></i> ORDERS</a>
                    </li>	
                    
                    <li>
                        <a  href="feedback.php"><i class="fa fa-table fa-3x"></i> FEEDBACK</a>
                    </li>
                    <li>
                        <a  href="person.php"><i class="fa fa-table fa-3x"></i>ADD DELIVERY PERSON</a>
                    </li>
                    
                </ul>
               
            </div>
            
        </nav>  
    