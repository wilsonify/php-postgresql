<?php
   $text = "This is a link to https://www.wjgilmore.com/.";
   echo ereg_replace("https://([a-zA-Z0-9./-]+)$", "<a href=\"\\0\">\\0</a>",
                     $text);
