<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'contactapp');



function connect_to_DB() {
    $connexion = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (mysqli_connect_error()) {
        die("erreur de connexion a la base de données:" . mysqli_connect_error());
    }
    mysqli_set_charset($connexion, "utf8");
    return $connexion;
}
?>