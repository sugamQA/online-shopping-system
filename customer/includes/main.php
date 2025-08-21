</head>
<body>

  <header class="page-header">
    <!-- topline -->
    <div class="page-header__topline">
      <div class="container clearfix">

        <div class="currency">
          <a class="currency__change" href="my_account.php?my_orders">
          <?php
          if(!isset($_SESSION['customer_email'])){
          echo "Welcome :Guest"; 
         } 
          else
          { 
              echo "Welcome : " . $_SESSION['customer_email'] . "";
            }
?>
          </a>
        </div>

        <div class="basket">
          <a href="../cart.php" class="btn btn--basket">
            <i class="icon-basket"></i>
            <?php items(); ?> items
          </a>
        </div>
        
        
        <ul class="login">

          <li class="login__item">
          <?php
          if(!isset($_SESSION['customer_email'])){
            echo '<a href="../customer_register.php" class="login__link">Register</a>';
          } 
            else
            { 
                echo '<a href="my_account.php?my_orders" class="login__link">My Account</a>';
            }   
?>  
          </li>


          <li class="login__item">
          <?php
          if(!isset($_SESSION['customer_email'])){
            echo '<a href="../checkout.php" class="login__link">Sign In</a>';
          } 
            else
            { 
                echo '<a href="../logout.php" class="login__link">Log out</a>';
            }   
?>  
            
          </li>
        </ul>
      
      
      </div>
    </div>
    <!-- bottomline -->
    <div class="page-header__bottomline">
      <div class="container clearfix">

        <div class="logo">
          <a class="logo__link" href="../index.php">
            <h1>online shopping system</h1>
          </a>
        </div>

        <nav class="main-nav">
          <ul class="categories">

       <li class="categories__item">
              <a class="categories__link" href="http://localhost/onlineshoppingsystem/index.php">
                Mens and womens
               
              </a>
              </li>
            
              </a>
            </li>

            <li class="categories__item">
              <a class="categories__link categories__link--active" href="shop.php">
                Shop
              </a>
            </li>
   <li class="categories__item">
              <a class="categories__link categories__link--active" href="http://localhost/onlineshoppingsystem/12pro">
                Electronics
	   </a>
			  </li>
            <li class="categories__item">
              <a class="categories__link" href="../about.php">
                About us
              </a>
            </li>

          <li class="categories__item">
              <a class="categories__link" href="C:\xampp\htdocs\onlineshoppingsystem\customer\edit_account.php">
                My Account
                <i class="icon-down-open-5"></i>
              </a>
           
            </li>

          </ul>
        </nav>
      </div>
    </div>
  </header>