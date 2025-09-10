
<?php

@include 'config.php';

session_start();

if(isset($_POST['submit'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = md5($_POST['password']);
   $cpass = md5($_POST['cpassword']);
   $user_type = $_POST['user_type'];

   $select = " SELECT * FROM user_form WHERE email = '$email' && password = '$password' ";

   $result = mysqli_query($conn, $select);

   if(mysqli_num_rows($result) > 0){

      $row = mysqli_fetch_array($result);

      if($row['user_type'] == 'admin'){

         $_SESSION['admin_name'] = $row['name'];
         header('location:admin_page.php');

      }elseif($row['user_type'] == 'user'){

         $_SESSION['user_name'] = $row['name'];
         header('location:user_page.php');

      }
     
   }else{
      $error[] = 'incorrect email or password!';
   }

};
?>
<!DOCTYPE html>

<html>

<head>

<title>Slide Navbar</title>

<link rel="stylesheet" type="text/css" href="Slide style.css">

<link href="https://fonts.googleapis.com/css?family=Jost:wght@500&display=swap" rel="stylesheet">

</head>


<body>

<div class="main">

<input type="checkbox" id="chk" aria-hidden="true">

<div class="signup">

<form  action="">


<label for="chk" aria-hidden="true">Sign up</label>

<input type="text" name="name" placeholder="User name" required="">
 <input type="email" name="email" placeholder="Email" required="">

<input type="Password" name="Password" placeholder="Password" required="">


<button>Sign up</button>

</form>

</div>
<div class="login">

<form action="" method="post">
    
    <label for="chk" aria-hidden="true">Login</label>
    <?php
      if(isset($error)){
         foreach($error as $error){
            echo '<span class="error-msg">'.$error.'</span>';
         };
      };;
      ?>
    
    <input type="email" name="email" placeholder="Email " required="">
    
    <input type="Password" name="pswd" placeholder="Password" required="">
    
    <a href="index.php"><button>Login</button></a>
    
    </form>
    
    </div>
    </div>
</body>
</html>