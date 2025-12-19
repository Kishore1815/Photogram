<?php
$username=$_POST["email"]?? "";
$password=$_POST["password"]?? "";


$result = validating_Credentials($username ,$password);

if($result)
{
  
  ?>
  <main class="flex-shrink-0"> <div class="container"> <h1 class="mt-5">LOGIN SUCCESS</h1> </div> </main>
  <?

}
else
{

?>



<div class="d-flex align-items-center justify-content-center min-vh-100">
<main class="form-signin text-center" style="max-width: 330px; width: 100%;">


  <form method="post"       action=" login.php">

    <img
      class="mb-4"
      src="https://tse4.mm.bing.net/th/id/OIP.pKZD-6zv23RBVI-lR8FtaQAAAA?cb=ucfimg2&ucfimg=1&rs=1&pid=ImgDetMain&o=7&rm=3"
      alt=""
      width="100 "
      height="87"
    >

    <h1 class="h3 mb-3 fw-normal">
      Please sign in
    </h1>

    <div class="form-floating">
      <input
        type="email"
        class="form-control"
        id="floatingInput"
        name="email"
        placeholder="name@example.com"
      >
      <label for="floatingInput">Email address</label>
    </div>

    <div class="form-floating">
      <input
        type="password"
        class="form-control"
        id="floatingPassword"
        name="password"
        placeholder="Password"
      >
      <label for="floatingPassword">Password</label>
    </div>

    <div class="form-check text-start my-3">
      <input
        class="form-check-input"
        type="checkbox"
        name="remember"
        id="checkDefault"
      >
      <label class="form-check-label" for="checkDefault">
        Remember me
      </label>
    </div>

    <button class=  "btn btn-primary w-100 py-2 hvr-forward" type="submit">
      Sign in
    </button>

   
  </form>

</main>

<?
}

