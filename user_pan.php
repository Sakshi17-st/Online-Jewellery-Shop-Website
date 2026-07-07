<?php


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
                <a class="navbar-brand" href="index.php">CUSTOMER</a> 
            </div>





        </nav>   
           <!-- /. NAV TOP  -->
                <nav class="navbar-default navbar-side" role="navigation">
            <div class="sidebar-collapse">
                <ul class="nav" id="main-menu">
                <li class="text-center">
                    <!-- <img src="assets/img/find_user.png" class="user-image img-responsive"/> -->
                    <img src="photos/laxmi.png" class="user-image img-responsive"/>
                    </li>
                
                    
                    <!-- <li>
                        <a class="active-menu"  href="index.php"><i class="fa fa-dashboard fa-3x"></i> Dashboard</a>
                    </li> -->
                     <li>
                        <a  href="index.php"><i class="fa fa-edit fa-3x"></i>PRODUCTS</a>
                    </li>

<?php

if(!isset($_SESSION['user']))
{
    echo "";
}
else {


echo "

                    <li>
                        <a  href='cust_orders.php'><i class='fa fa-edit fa-3x'></i>MY ORDERS</a>
                    </li>
                    <li>
                        <a  href='customer_feedback.php'><i class='fa fa-table fa-3x'></i> My FEEDBACK</a>
                    </li>

                    <li>
                        <a  href='logout.php'><i class='fa fa-table fa-3x'></i> LOGOUT</a>
                    </li>


                    ";
}
?>


                   
                    
                </ul>
               
            </div>
            
        </nav>  
    