<?php
   $xml = simplexml_load_file("books.xml");
   foreach($xml->book[2]->cast->children() as $character) {
      echo "$character<br />";
   }
