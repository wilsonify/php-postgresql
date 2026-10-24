<?php

    function sanitize_data(&$value) {
        $value = strip_tags($value);
    }

    array_walk($_POST['keyword'],"sanitize_data");
