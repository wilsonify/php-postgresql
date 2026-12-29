<?php
   include_once __DIR__ . "/ch31.pgsql.class.php";
   $pgsqldb = new pgsql("localhost","company","rob","secret");
   $pgsqldb->connect();
   // Set the number of entries per page
   $pagesize = 2;
   // What is our record offset?
   $recordstart = filter_input(INPUT_GET, 'recordstart', FILTER_VALIDATE_INT);
   if ($recordstart === false || $recordstart === null || $recordstart < 0) {
      $recordstart = 0;
   }
   $self = htmlspecialchars($_SERVER['PHP_SELF'] ?? '', ENT_QUOTES, 'UTF-8');
   // Execute the SELECT query, including the LIMIT and OFFSET clauses
   $pgsqldb->query("SELECT productid, name as \"Product\", price as \"Price\" FROM product ORDER BY name LIMIT $1 OFFSET $2", [$pagesize, $recordstart]);
   // Output the result set
   $actions = '<a href="viewdetail.php?productid=VALUE">View Detailed</a> | <a href="addtocart.php?productid=VALUE">Add To Cart</a>';
   echo $pgsqldb->getResultAsTable($actions);
   // Determine whether additional rows are available
   $pgsqldb->query("SELECT count(*) FROM product");
   $row = $pgsqldb->fetchObject();
   $totalrows = $row->count;
   // Create the 'previous' link
   if ($recordstart > 0) {
      $prev = $recordstart - $pagesize;
      $url = htmlspecialchars($self."?recordstart=".rawurlencode((string)$prev), ENT_QUOTES, 'UTF-8');
      echo "<a href=\"$url\">Previous Page</a> ";
   }
   // Create the 'next' link
   if ($totalrows > ($recordstart + $pagesize)) {
      $next = $recordstart + $pagesize;
      $url = htmlspecialchars($self."?recordstart=".rawurlencode((string)$next), ENT_QUOTES, 'UTF-8');
      echo "<a href=\"$url\">Next Page</a>";
   }

    $totalpages = (int) ceil($totalrows / $pagesize);
    $currentpage = (int) floor($recordstart / $pagesize) + 1;
    echo "<p>Pages: ".pageLinks($totalpages, $currentpage, $pagesize, "recordstart")."</p>";
