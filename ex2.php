<html>
<body>
<?php
$primes=array();
for($i=2;$i<100;$i++)
{
$is_prime_no=true;
for($j=2;$j<($i/2);$j++)
{
if($i%$j==0)
{
$is_prime_no=false;
break;
}
}
if($is_prime_no)
{
array_push($primes,$i);
}
}
echo "The sum of 1 to 100 is:";
echo array_sum($primes)."<br>";
?>
</body>
</html>

