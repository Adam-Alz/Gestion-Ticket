<?php
define('HOST', 'localhost');
define('DBNAME', 'gestion_tickets');
define('USER', 'ticket_user');
define('PW', 'ticket_user');
 
function connect()
{
    try {
        $con = new PDO('mysql:host=' . HOST . ';dbname=' . DBNAME, USER, PW, array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"));
        return $con;
    } catch (PDOException $e) {
        echo "Problème de connexion <br>" . $e->getMessage();
    }
    return false;
}
