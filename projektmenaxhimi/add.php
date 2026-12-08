<?php

	include_once('config.php');	


	if(isset($_POST['submit']))
	{
		$title = $_POST['title'];
		$length = $_POST['length'];
		$type = $_POST['type'];
		$ratings = $_POST['ratings'];
		$pricetickets = $_POST['price_for_tickets'];

		if(empty($title) || empty($length) || empty($type) || empty($ratings) || empty($pricetickets))
		{
			echo "You need to fill all the fields.";
		}
		else
		{
		
			$sql = "SELECT title FROM movies WHERE title=:title";

			$tempSQL = $conn->prepare($sql);
			$tempSQL->bindParam(':title', $title);
			$tempSQL->execute();

			if($tempSQL->rowCount() > 0)
			{
				echo "Title exists!";
				header( "refresh:2; url=signup.php" ); 
			}
			else
			{
				$sql = "insert into movies (title, length, type, ratings, pricetickets) values (:title, :length, :type, :ratings, :pricetickets)";
				$insertSql = $conn->prepare($sql);
			
				$insertSql->bindParam(':title', $title); 
				$insertSql->bindParam(':length', $length); 
				$insertSql->bindParam(':type', $type);
				$insertSql->bindParam(':ratings', $ratings);
				$insertSql->bindParam(':pricetickets', $pricetickets);

				$insertSql->execute();

				echo "Data saved successfully ...";
				header( "refresh:2; url=movie_dashboard.php" ); 
			}
		}
	}
?>