<?php

    function sanitizeData(&$value) {
        $value = strip_tags($value);
    }

    array_walk($_POST['keyword'],"sanitizeData");
