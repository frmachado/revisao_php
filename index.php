<?php
echo "revisao de PHP";
echo "<br>";

$nome = "Ana";
$nota = 7;

if ($nota >= 6){
    echo "Aprovado";
} else {
    echo "Reprovado";
    echo "<br>";
};
echo "<br>";

for ($i = 1; $i <= 3; $i++) {
    echo " Rodada $i";
    echo "<br>";
};  

$i = 0;
while($i <= 10){
    echo "fabricio $i";
    echo "<br>";
    $i++;
}