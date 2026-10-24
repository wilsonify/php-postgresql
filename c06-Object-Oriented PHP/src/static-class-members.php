<?php
    class visitors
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
    $visits = new visitors();

    echo visitors::getVisitors()."<br />";
    /* Instantiate another visitors class. */
    $visits2 = new visitors();

    echo visitors::getVisitors()."<br />";
