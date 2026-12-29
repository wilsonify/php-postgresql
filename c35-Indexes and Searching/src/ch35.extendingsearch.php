<p>
Search the employee database:<br />
<form action="searchextended.php" method="post">
<label for="keyword">Keyword:
<input id="keyword" type="text" name="keyword" size="20" maxlength="40" value="" /></label><br />
<label for="field">Field:</label><br />
<select id="field" name="field">
   <option value="">Choose field:</option>
   <option value="lastname">Last Name</option>
   <option value="email">E-mail Address</option>
</select>
<input type="submit" value="Search!" />
</form>
</p>
<?php
   /* If the form has been submitted with a supplied keyword */
   if (isset($_POST['field'])){
      include_once __DIR__ . "/../../c31-Practical Database Queries/src/ch31.pgsql.class.php";
      /* Connect to server and select database */
      $pgsqldb = new pgsql("localhost","company","rob","secret");
      $pgsqldb->connect();
      /* Set the posted variables to a convenient name */
      $keyword = $_POST['keyword'] ?? '';
      $field = $_POST['field'];
      /* Create the query using bound parameters */
      if ($field == "lastname") {
         $pgsqldb->query("SELECT firstname, lastname, email FROM
 employee WHERE lastname = $1", [$keyword]);
      }
      elseif ($field == "email") {
         $pgsqldb->query("SELECT firstname, lastname, email FROM
 employee WHERE email = $1", [$keyword]);
      }
      /* If records are found, output the firstname, lastname, and
         email of each record */
      if ($pgsqldb->numrows() > 0){
         while ($row = $pgsqldb->fetchobject()) {
            echo "$row->lastname, $row->firstname, ($row->email)<br />";
          }
      }
      else {
         echo "No Results found.";
      }
   }
