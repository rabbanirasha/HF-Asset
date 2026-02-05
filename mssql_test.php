<?php
$server = '172.17.0.3:1433';
$dbName = 'master';
$uid = 'sa';
$pwd = 'Bhul@dena10q';
$conn = new PDO("sqlsrv:server=$server; database = $dbName", $uid, $pwd);
$conn->setAttribute( PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION );
try {
  $result = $conn->query('SELECT TOP 10 * FROM [master].[INFORMATION_SCHEMA].[TABLES]');
  foreach ($result as $row)
    {
      print_r( $row );
    }
  } catch (Exception $e) {
  echo $e->getMessage();
  }
?>