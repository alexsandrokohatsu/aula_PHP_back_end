<h1>pg02_1 - 12/03/26</h1>
<?php
$idade = 34;
echo "idade = $idade<br>";
$cep = "01012123";
echo "cep = $cep<br>";


/*
bases 
decimal 0123456789 10
binaria 01 10 
octal 01234567 10
hexadecimal 0123456789ABCDEF 10
*/

$preco = 5247.543;
echo "preco = R$ <br>";
echo number_format($preco,2,",",".");
echo "<hr>";
$cor= "purple";
echo "cor = $cor<br>";
echo 'cor = $cor<br>';
echo "<h2 style='color:$cor;'>outro titulo 2</h2>";
$ativo=true;
echo "esta ativo? $ativo <br>";
echo"<hr>";
echo "aquela era: ".$cor;
echo"<hr>";
$nota=7.8;
echo "nota = " .$nota;
echo"<hr>";
$nota=7.8;
echo "nota = " .(int)$nota;
echo"<hr>";
$nota=7.8;// 7.8 - 7 = 0.8
echo "nota = " .$nota - (int)$nota;

?>
<h2 style="color:blue;">titulo 2</h2>





