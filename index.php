<?php

$n1 = readline("Digite a primeiro nota: ");
$n2 = readline("Digite a segunda nota: ");
$n3 = readline("Digite a terceira nota: ");
$n4 = readline("Digite a quarta nota: ");
$frequencia = readline("Qual é sua frequência em porcentagem(0 a 100)");

$media = ($n1+$n2+$n3+$n4)/4;
echo "A média das quatro notas é ".$media;

if($frequencia < 75){
    echo "Reprovado por falta falta";
}
else{
    if($media>=6){
        echo "Aprovado!";
    }
    else{
        $rec = readline("Digite a nota da recuperação: ");
        $mediafinal = ($media+$rec)/2;

        if($mediafinal >= 5){
            echo "Aprovado na recuperação";
        }
        else{
            echo "Reprovado, nos vemos ano que vem";
        }
    }
    
}

    


?>

