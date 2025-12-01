<?php

if (str_contains($_SERVER['HTTP_USER_AGENT'], 'Chrome')) {
    echo 'You are using Chrome.';
} else {
    echo 'You are not using Chrome.';
}

?>