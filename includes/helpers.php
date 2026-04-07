<?php
function clean_input($value)
{
    return trim((string)$value);
}

function full_name($f, $m, $l)
{
    $mid = trim((string)$m);
    if ($mid === "") {
        return trim($f . " " . $l);
    }
    return trim($f . " " . $mid . " " . $l);
}
?>
