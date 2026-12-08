<?php include("header.php"); ?>
    
<div class="login">

<form class="form-signin" action="loginLogic.php" method="post">
    <h1 class="h3 mb-3 font-weight-normal">Please Log In</h1>

    <label for="username" class="sr-only">Username</label>
    <input type="text" id="username" class="form-control" placeholder="Username" name="username" required autofocus>

    <label for="password" class="sr-only">Password</label>
    <input type="password" id="password" class="form-control" placeholder="Password" name="password" required>


    <button class="btn btn-lg btn-primary bt-block" type="submit" name="submit">Log In</button>

    <small>Dont have an account? <a href="signup.php">Sign Up</a></small>

</form>




</div>
<?php include("footer.php"); ?>

