<?php

if(!extension_loaded('swoole')){
    die('swoole extension not loaded');
}

Co\run(function(){

    go(function(){
        Co::sleep(5);
        echo "Função de Corrotina 1 finalizada! \n";
    });

    go(function(){
        Co::sleep(5);
        echo "Função de Corrotina 2 finalizada! \n";
    });

    go(function(){
        Co::sleep(5);
        echo "Função de Corrotina 3 finalizada! \n";
    });

    go(function(){
        Co::sleep(5);
        echo "Função de Corrotina 4 finalizada! \n";
    });

    go(function(){
        Co::sleep(5);
        echo "Função de Corrotina 5 finalizada! \n";
    });

});

?>