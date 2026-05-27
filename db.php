<?php
    $bd_access = array(
        'host' => '127.0.0.1' ,
        'login' => 'root',
        'pass' => '',
        'bd' => 'circle_array'
    );


    $connection = mysqli_connect(
        $bd_access['host'],
        $bd_access['login'],
        $bd_access['pass'],
        $bd_access['bd']
    );

    if ( $connection == false) {
        echo "False connect to BD. Error! 500";
        echo mysqli_connect_error();
        exit();
    };

    function get_circle_position($connection){
        $query = "SELECT * FROM coordinates WHERE id = 1;";
        $result = mysqli_query($connection, $query);
        return mysqli_fetch_assoc($result);
    }
?>
