<?php
// Database Information
$dbhostName = "localhost";
$dbuserName = "ajjgz";
$dbpassWord = "t3ph56#";
$dbDatabaseName = "tajja";

// PHP 8.3.21 compatible database connection using MySQLi
mysqli_report(MYSQLI_REPORT_OFF);

$connect = mysqli_connect($dbhostName, $dbuserName, $dbpassWord, $dbDatabaseName);

if (!$connect) {
    die("Could not connect to Server or Database: " . mysqli_connect_error());
}

mysqli_set_charset($connect, "utf8mb4");

// Do not modify or touch the below code to avoid errors
$identified_table = "admin";
$ch_adm = "select * from `$identified_table`";

// Compatibility helpers for old files that used mysql_* style variable functions
$mysqlQuery_function = function ($query) use ($connect) {
    return mysqli_query($connect, $query);
};

$mysqlRows_function = function ($result) {
    return ($result instanceof mysqli_result) ? mysqli_num_rows($result) : 0;
};

$specialStrings = function ($value) use ($connect) {
    return mysqli_real_escape_string($connect, (string) $value);
};

$e_get = function ($result) {
    return ($result instanceof mysqli_result) ? mysqli_fetch_array($result, MYSQLI_ASSOC) : null;
};

$usr_username = strip_tags($_POST['username'] ?? '');
$usr_password = strip_tags($_POST['password'] ?? '');
$encrypted = md5($usr_password);

?>
