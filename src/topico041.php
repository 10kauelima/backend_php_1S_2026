<?php
$a=10;
$b=2;
echo "Adição:".($a + $b);// adição :12
echo "<br>Subtração:".($a - $b); // 8
echo "<br>Multiplicação:".($a * $b); // 20
echo "<br>Divisão:".($a / $b); //5
echo "<br>Módulo:".($a % $b); 
echo "<br>Exponenciação:".($a ** $b);
?>
<hr>
<?php
$a=10;
$b=2;
$a+=$b; //$a=12 
$b-=5;//-3
echo "a = ".$a;// 12
echo "<br>b = ".$b; // -3
$c=11;
$d=6;
$c%=$d; //5
$d+=$a; //16
echo "<br>c = ".$c; //5 
echo "<br>d = ".$d;//18
$n= "cinco";
$n.=$c; //$n cinco5
echo "<br>n= ".$n; // cinco5
?>
<hr>
<?php
$x = 100;
echo "x = ".++$x; //101
echo "<br>x final = ".$x; //101

echo "<hr)" ;
$i=10;
echo "<br>i = $i"; //10
$i++;//11
$i++; //12
++$i; //13
echo "<br>i = $i" //13
$i--; // 12
--$i; //11
echo "<br>i = $i"; //11
?>

