<?php
   include_once __DIR__ . "/ch31.pgsql.class.php";
   $pgsqldb = new pgsql("localhost","company","rob","secret");
   $pgsqldb->connect();
   // Determine what kind of sort request has been submitted
   // By default this is set to sort name
   $allowedSorts = ['name', 'price'];
   $requestedSort = $_GET['sort'] ?? 'name';
   $sort = in_array($requestedSort, $allowedSorts, true) ? $requestedSort : 'name';
   // Query the database
   $pgsqldb->query("SELECT productid, name as \"Product\", price as \"Price\" FROM product ORDER BY $sort ASC");
   $actions = '<a href="viewdetail.php?productid=VALUE">View Detailed</a> | <a href="addtocart.php?productid=VALUE">Add To Cart</a>';
   echo $pgsqldb->getResultAsTable($actions);
