<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="php">

    <form class="form-signin" action="add.php" method="post">
        <h1 class="h3 mb-3 font-weight-normal">Register Movies</h1>

        <label for="title" class="sr-only">Title</label>
        <input type="text" id="title" class="form-control" placeholder="Title" name="title"  required autofocus>

        <label for="length" class="sr-only">Length</label>
        <input type="text" id="length" class="form-control" placeholder="Length" name="length"  required autofocus>

        <label for="type" class="sr-only">Type</label>
        <input type="text" id="type" class="form-control" placeholder="Type" name="type"  required autofocus>

        <label for="ratings" class="sr-only">Ratings</label>
        <input type="text" id="ratings" class="form-control" placeholder="Ratings" name="ratings"  required autofocus>

        <label for="pricetickets" class="sr-only">Price for Tickets</label>
        <input type="text" id="pricetickets" class="form-control" placeholder="Price for Tickets" name="price for tickets"  required autofocus>

         <button class="btn btn-lg btn-primary bt-block" type="submit" name="submit">Register></a></button>

        <small>Back to dashboard<a href="movie_dashboard.php">Dashboard</a></small>

    </form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>