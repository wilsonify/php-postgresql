<?php

function salestax($price,$tax) {
   function convertPound($dollars, $conversion=1.6) {
      return $dollars * $conversion;
   }
   $total = $price + ($price * $tax);
   echo "Total cost in dollars: $total. Cost in British pounds: "
        .convertPound($total);
}

salestax(15.00,.075);
echo convertPound(15);
