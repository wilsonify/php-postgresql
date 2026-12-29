<?php
   $url = "https://www.apress.com";

   // break $url down into three distinct pieces:
   // "https://www", "apress", and "com"
   $parts = ereg("^(https://www)\.([[:alnum:]]+)\.([[:alnum:]]+)", $url, $regs);

   echo $regs[0];     // outputs the entire string "https://www.apress.com"
   echo "<br>";
   echo $regs[1];     // outputs "https://www"
   echo "<br>";
   echo $regs[2];     // outputs "apress"
   echo "<br>";
   echo $regs[3];     // outputs "com"
