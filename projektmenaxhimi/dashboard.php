<?php include("header.php"); ?>

<?php 

include_once('config.php');


$sql = "SELECT * from users";
$selectUsers = $conn->prepare($sql);
$selectUsers->execute();


$users_data = $selectUsers->fetchAll();

?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Menaxhimi i Produkteve</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
		
  table
  {
    border: 1px solid black;
  }

  tr,td,th
  {
    border: 1px solid black;
    
  }
  table,tr,td
  {
    border-collapse: collapse;
  }
  td
  {
    padding: 10px;
  }

</style>

<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-5 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard</h1>
      </div>

      <div class="container-fluid">
  <!-- <div class="row">
    <nav class="col-md-2 d-none d-md-block bg-light sidebar">
      <div class="sidebar-sticky">
        <ul class="nav flex-column">
          <li class="nav-item">
            <a class="nav-link active" href="dashboard.php">
              <span data-feather="home"></span>
              <a href="movie_dashboard.php">Go To Movies</a>
            </a>
          </li>
        </ul>
      </div> -->
    </nav>


        <nav class="navbar navbar-dark fixed-top bg-dark flex-md-nowrap p-0 shadow">
            <ul class="navbar-nav px-3">
                <li class="nav-item text-nowrap">
                <a class="nav-link" href="signup.php">Sign up!</a>
                </li>
            </ul>
        </nav>


	  <div>
		  <?php
		  include_once('config.php');
		  

		  $getUsers = $conn->prepare("SELECT * FROM users");
  
		  $getUsers->execute();
  
		  $users = $getUsers->fetchAll();
  
		  ?>
 <a class="nav-link active" href="dashboard.php">
              <span data-feather="home"></span>
              <a href="movie_dashboard.php">Go To Movies</a>
            </a>
<table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Username</th>
              <th>Surname</th>
              <th>Email</th>
            </tr>
          </thead>
          <?php
            foreach ($users as $user ) {
          ?>
          <tbody>
            <tr> 
              <td> <?= $user['id'] ?> </td>
              <td> <?= $user['name']  ?> </td>
              <td> <?= $user['username']  ?> </td>  
              <td> <?= $user['surname']  ?> </td>
              <td> <?= $user['email']  ?> </td>
              <td> <?= "<a href='delete.php?id=$user[id]'> Delete</a>| <a href='update.php?id=$user[id]'> Update </a>"?></td>
            </tr>
          
            <?php 
              }
            ?>
          </tbody>
        </table>
      </div>
    </main>
  </div>
</div>
<body>
</body>
</html>
