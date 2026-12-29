<?php
   session_start();
   include_once __DIR__ . "/../../c31-Practical Database Queries/src/ch31.pgsql.class.php";
   // Retrieve the participant's primary key using some ficticious
   // class that refers to some sort of user session table,
   // mapping a session ID back to a specific user.
   $participant = new participant();
   $buyerid = $participant->getparticipantkey();
   // Give the POSTed item id a friendly variable name
   $itemid = $_POST['itemid'];
   // Retrieve the item seller and price
   // using some ficticious item class.
   $item = new item();
   $sellerid = $item->getitemowner($itemid);
   $price = $item->getprice($itemid);
   // Instantiate the pgsql class
   $pgsqldb = new pgsql("localhost","company","webuser","secret");
   // Connect to the PostgreSQL database
   $pgsqldb->connect();
   // Start by assuming the transaction operations will all succeed
   $transactionsuccess = true;
   // Start the transaction
   $pgsqldb->begintransaction();
   // Debit the buyer's account
   $result = $pgsqldb->query("UPDATE participant SET cash=cash-$1 WHERE participantid=$2", [$price, $buyerid]);
   if (!$result || $result->affectedrows() != 1) {
      $transactionsuccess = false;
   }
// Credit seller's account
$result = $pgsqldb->query("UPDATE participant SET cash=cash+$1 WHERE participantid=$2", [$price, $sellerid]);
if (!$result || $result->affectedrows() != 1) {
   $transactionsuccess = false;
}
   // Update the trunk item ownership
   $result = $pgsqldb->query("UPDATE trunk SET participantid=$1 WHERE trunkid=$2", [$buyerid, $itemid]);
   if (!$result || $result->affectedrows() != 1) {
      $transactionsuccess = false;
   }
   // If $transactionstatus is True, commit the transaction
   // Otherwise roll back the changes
   if ($transactionsuccess) {
      $pgsqldb->commit();
      echo "The swap took place! Congratulations!";
   } else {
      $pgsqldb->rollback();
      echo "There was a problem with the swap! :-(";
   }
