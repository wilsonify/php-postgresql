<?php

$somevar = 15;

function addit() {
    global $somevar;
    $somevar++;
    print "Somevar is $somevar";
}
addit();
