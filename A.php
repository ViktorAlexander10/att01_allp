 <?php

// aula ALLP 


$peso=19;
$altura=1.80;
$imc= $peso / ($altura * $altura);

if ($imc < 16) {
    echo "magreza grau 3";
} 
else if ($imc >= 16 && $imc <= 16.9) {
    echo "magreza grau 2";
}
else if ($imc >= 17 && $imc <= 18.4) {
    echo "magreza grau 1";
}
else if ($imc >= 18.5 && $imc <= 24.9) {
    echo "eutrofia"; 
}
    else if ($imc >= 25 && $imc <= 29.9) {
echo "pre-obesidade";
    }
    else if ($imc >= 30&& $imc <= 34.9) {
        echo "obesidade moderada (grau 1)";
        }
else if ($imc >= 35&& $imc <= 39.9) {
    echo "obesidade severa(grau 2)";
    }
else if ($imc >= 40) {
echo "obesidade muito severa(grau 3)";
}











?>