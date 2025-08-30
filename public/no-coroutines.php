<?php

function noCoroutines(){

    sleep(5);
    echo "Função de Corrotina 1 finalizada! \n";

    sleep(5);
    echo "Função de Corrotina 2 finalizada! \n";

    sleep(5);
    echo "Função de Corrotina 3 finalizada! \n";

    sleep(5);
    echo "Função de Corrotina 4 finalizada! \n";

    sleep(5);
    echo "Função de Corrotina 5 finalizada! \n";

}

noCoroutines();