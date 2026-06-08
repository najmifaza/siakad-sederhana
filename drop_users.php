<?php
$mysqli = new mysqli('localhost', 'root', '', 'db_siakad');
$mysqli->query('DROP TABLE IF EXISTS users');
$mysqli->query('DROP TABLE IF EXISTS migrations');
echo "Dropped.";
