<?php 

$name = 'root';

$name = password_hash($name, PASSWORD_DEFAULT);

var_dump($name);

$password = '@_admin_@123456789//bvb';

$password = password_hash($password, PASSWORD_DEFAULT);
var_dump($password);

?>