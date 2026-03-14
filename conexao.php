<?php
    $server="localhost";
    $user = "root";
    $pass = "123456";
    $bd = "praticacrud";


    if( $conn = mysqli_connect($server,$user,$pass,$bd) ){
       // echo "Conectado";
    }
    else{
    }


    function mensagem ($texto, $tipo){
        echo "  <div class='alert alert-$tipo' role='alert'>
                    $texto
                </div>";
    }
?>