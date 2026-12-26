<?php
session_start();
echo "Before: " . session_id() . "<br>";

session_regenerate_id(true);

echo "After: " . session_id() . "<br>";
?>