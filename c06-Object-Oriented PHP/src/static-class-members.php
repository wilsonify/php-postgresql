<?php
    class Visitors
    {
        private static $visitors = 0;

        public function __construct()
        {
            self::$visitors++;
        }
            public static function getVisitors()
        {
            return self::$visitors;
        }

    }
    /* Instantiate the visitors class. */
    $visits = new Visitors();

    echo Visitors::getVisitors()."<br />";
    /* Instantiate another visitors class. */
    $visits2 = new Visitors();

    echo Visitors::getVisitors()."<br />";
