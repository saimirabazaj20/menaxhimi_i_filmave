<?php 

include_once('config.php');

if(empty($_SESSION['username']))
{
	header('Location: login.php');
}

$sql = "SELECT * from movies";
$selectUsers = $conn->prepare($sql);
$selectUsers->execute();


$users_data = $selectUsers->fetchAll();

?>
<?php include("header.php"); ?>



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

<nav class="navbar navbar-dark fixed-top bg-dark flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-sm-3 col-md-2 mr-0" href="#">Welcome, <i> <?php echo $_SESSION['username']; ?> </i></a>
  <ul class="navbar-nav px-3">
    <li class="nav-item text-nowrap">
      <a class="nav-link" href="signout.php">Sign out</a>
    </li>
  </ul>
</nav>

    
           <li class="nav-item">
            <a class="nav-link active" href="dashboard.php">
              <span data-feather="home"></span>
              Return to Dashboard <span class="sr-only">(current)</span>
            </a>
          </li>
        </ul>
      </div>
    </nav>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard</h1>
      </div>  

	  <div>
		  <?php
		  include_once('config.php');
		  

		  $getMovies = $conn->prepare("SELECT * FROM movies");
  
		  $getMovies->execute();
  
		  $movies = $getMovies->fetchAll();
  
		  ?>
<a href="register1.php">Add </a>


        <table class="table thead-dark {
">
   <thead>
            <tr>
              <th class="thead-dark">Title</th> 
              <th class="theme-success">Length</th>
              <th>Type</th>
              <th>Ratings</th>
              <th>Price for Tickets</th>
            </tr>
          </thead>
          <?php
            foreach ($movies as $movie ) {
          ?>
          <tbody>
            <tr> 
              <td class="theme-success"> <?= $movie['title']  ?> </td> 
              <td> <?= $movie['length']  ?> </td>
              <td> <?= $movie['type']  ?> </td>
              <td> <?= $movie['ratings']  ?> </td>
              <td> <?= $movie['pricetickets']  ?> </td>
              <td> <?= "<a href='delete_products.php?id=$movie[id]'> Delete</a>| <a href='update_movies.php?id=$movie[id]'> Update </a>"?></td>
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

<?php include("footer.php"); ?>