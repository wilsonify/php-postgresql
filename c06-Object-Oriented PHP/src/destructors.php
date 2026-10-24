<?php
    class Book
    {
        private $isbn;

        public function __construct($isbn)
        {
            $this->isbn = $isbn;
            echo "<p>Book class instance created.</p>";
        }

        public function __destruct()
        {
            echo "<p>Book class instance destroyed.</p>";
        }
    }

    $book = new Book("1893115852");
