<?php

function keepTrack() {
   static $count  = 0;
   $count++;
   print $count;
   print "<br>";
}

keepTrack();
keepTrack();
keepTrack();
