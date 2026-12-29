<?php

$url = "Apress (https://www.apress.com)";
$url = ereg_replace("https://([a-zA-Z0-9./-]+)([a-zA-Z/]+)",
                    "<a href=\"\\0\">\\0</a>", $url);
print $url;
// Displays Apress (<a href="https://www.apress.com">https://www.apress.com</a>)
