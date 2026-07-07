<nav class="navbar navbar-expand-md " style="background: #cc3300;">
  <!-- Brand -->
  <a class="navbar-brand" href="#" style="color: white;">LAXMI JEWELLERS</a>

  <!-- Toggler/collapsibe Button -->
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
  </button>

  <!-- Navbar links -->
  <div class="collapse navbar-collapse" id="collapsibleNavbar">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="index.php">PRODUCTS</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="customer_feedback.php">FEEDBACK</a>
      </li>
      <?php 
      session_start();
if(isset($_SESSION['user']))
{
    echo "<li class='nav-item'>
        <a class='nav-link' href='cust_orders.php' style='background:black;color:white;'>My Account</a>
      </li>
    ";
}
else {
echo "
      <li class='nav-item'>
        <a class='nav-link' href='clogin.php'>CUSTOMER LOGIN</a>
      </li>
    ";
  }
    ?>

      <li class="nav-item">
        <a class="nav-link" href="alogin.php">ADMIN LOGIN</a>
      </li>

      <li class="nav-item" style="background: black;color: white;">
        <a class="nav-link" href="dlogin.php">DELIVERY PERSON </a>
      </li>
      
        

      
    </ul>
  </div>
</nav> <!-- nav bar closed -->

