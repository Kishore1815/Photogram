<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include'libs/load.php';



?>
<!doctype html>
<html lang="en" data-bs-theme="auto">
 
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST')
  {
$username=$_POST['Username'];
$password=$_POST['Password'];
$email=$_POST['email'];
$phone=$_POST['Phone'];
$result= signup($username ,$password ,$email ,$phone);


if ($result ==true)
  {
   echo "<h3>Signup success </h3>";
    echo "<p>You will be redirected to the login page shortly...</p>";

    echo '<meta http-equiv="refresh" content="3;url=login.php">';
exit ;
}
else {
echo (" try again ");

}
}

?>

<?php load_template('head');?> 
  
<?php load_template('body');?> 

<?php load_template('_headers');?> 

</header>
   


   <div class="d-flex align-items-center justify-content-center min-vh-100">
<main class="form-signin text-center" style="max-width: 330px; width: 100%;">


  <form method="post"       action="signup.php">

    <img
      class="mb-4"
      src="https://tse4.mm.bing.net/th/id/OIP.pKZD-6zv23RBVI-lR8FtaQAAAA?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3"
      alt=""
      width="100 "
      height="87"
    >

    <h1 class="h3 mb-3 fw-normal">
      Please sign up
    </h1>

    <div class="form-floating mb-2">
      <input
        type="email"
        class="form-control"
        id="email"
        name="email"
        placeholder="name@example.com"
      >
      <label for="email">Email address</label>
    </div>

    <div class="form-floating mb-2">
      <input
        type="Password"
        class="form-control"
        id="Password"
        name="Password"
        placeholder="Password"
      >
      <label for="Password">Password</label>
    </div>



<div class="form-floating">
      <input
        type="text"
        class="form-control"
        id="floatingInput"
        name="Username"
        placeholder="Username"
      >
      <label for="floatingInput">Username</label>
    </div>



     <div class="form-floating">
      <input
        type="text"
        class="form-control"
        id="floatingInput"
        name="Phone"
        placeholder="phone"
      >
      <label for="Phone">Phone</label>
    </div>




  

    <button class=  "btn btn-primary w-100 py-2 hvr-forward" type="submit">
      Sign up
    </button>

   
  </form>
     





<?php load_template('footer');?>
    </main>



<script
      src="/practicephp/app/assets/dist/js/bootstrap.bundle.min.js"
      class="astro-vvvwv3sm"
    ></script>
  </body>
</html>

