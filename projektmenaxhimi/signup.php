<?php include("header.php"); ?>
    
<div class="signup">

<form class="form-signin" action="register.php" method="post">
    <h1 class="h3 mb-3 font-weight-normal">Please Sign Up</h1>

    <label for="inputEmail" class="sr-only">Name</label>
    <input type="text" id="name" class="form-control" placeholder="Name" name="name" required>

    <label for="inputPassword" class="sr-only">Surname</label>
    <input type="text" id="surname" class="form-control" placeholder="Surname" name="surname" required>

    <label for="inputName" class="sr-only">Username</label>
    <input type="text" id="name" class="form-control" placeholder="Username" name="username" required>

    <label for="inputEmail" class="sr-only">Email</label>
    <input type="text" id="inputEmail" class="form-control" placeholder="Email" name="email" required>

    <label for="inputPassword" class="sr-only">Password</label>
    <input type="password" id="inputPassword" class="form-control" placeholder="Password" name="password" required>
    
    
    <button class="btn btn-lg btn-primary bt-block" type="submit" name="submit">Sign In</button>

    <small>Alredy have an account? <a href="login.php">Login</a></small>

</form>




</div>