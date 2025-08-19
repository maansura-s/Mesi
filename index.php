<?php
// Ay 1: PHP-ə Giriş və Əsaslar
// Həftə 1: PHP-yə giriş və server
// 1.  PHP skript yaz: “Salam, dünya!” ekrana çıxsın (echo və print ilə).

echo "Salam Dunya <br>";
print "Salam Dunya <br>";

// 2.  PHP skripti yaradın ki, cari server tarixini və saatını göstərsin.
echo date ("Y-m-d ");
// 3.  PHP skripti yaradın ki, iki rəqəmi toplasın və nəticəni ekrana versin.
$x= 5;
$y = 15;
$sum =($x+$y);
echo "<br>";
echo ("$sum");
// Həftə 2: Dəyişənlər və şərtlər
// 4.  İki ədəd üçün şərt yazın: əgər a > b isə “Böyükdür”, yoxsa “Kiçikdir” çıxsın.
$a =5;
$b =6;
echo "<br>";
if ($a > $b){
  echo "$a > $b";
}else {
  echo "kicikdir";
}
// 5.  Verilmiş yaşa görə şərt yazın: 18 yaşdan böyükdürsə “Yetkin”, kiçikdirsə “Uşaq”.
$yas = 18;
echo "<br>";
if ($yas >=10){
  echo "Yetkin";
}else {
  echo "Usaq";
}
// 6. Switch istifadə edərək günlərin adını yazan skript yazın (1-dən 7-yə qədər).
$gun = "cume";
echo "<br>";
switch ($gun){
  case "bazar ertesi":
  echo "heftenin 1 -ci gunu";
  break;
  case "cersenbe axsami":
  echo "heftenin 2-ci gunu";
  break;
  case "cersenbe":
  echo "heftenin 3-cu gunu";
  break;
  case "cume axsami":
  echo "heftenin 4 -cu gunu";
  break;
  case "cume":
  echo "heftenin 5-ci gunu";
  break;
  case "senbe":
  echo "heftenin 6-ci gunu";
  break;
  case "bazar":
  echo "heftenin istirahet gunu";
  break;
  default:
  echo "bele bir gun yoxdur";

}
 // Həftə 3: Döngələr və Array-lər
 // 7.  1-dən 10-a qədər ədədləri for döngüsü ilə ekrana çıxarın.
  for ($i= 1; $i<=7;$i++){
  echo "<br>";
    echo "$i ";
 }
 //8.  1-dən 10-a qədər ədədlərin cəmini hesablayan skript yazın (while ilə).
$i = 1;
$sum = 0; 

while ($i <= 10) {
    $sum += $i; 
    $i++;
    echo "<br>";
  echo " $sum ";
   
}
// 9.  Verilmiş arraydəki bütün elementləri foreach ilə ekrana çıxarın.
$reqemler= [1,2,3,4,5,10,20,30];
foreach ($reqemler as $reqem){
 echo "<br>";
 echo "$reqem";
}
// 10.  Arraydəki ən böyük və ən kiçik ədədi tapın.
$reqemler = [1, 2, 3, 4, 5, 10];

$max = max($reqemler);
$min = min($reqemler);
echo "<br>";
echo "$max<br>";
echo " $min ";
// Həftə 4: Superqlobal dəyişənlər və formalar
// 11.  HTML form yaradın, istifadəçi adını daxil etsin və PHP-də $_POST ilə ekrana çıxarın.
// 12.  URL-də göndərilən $_GET parametri ilə salam mesajı göstərin.

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  
<form method="POST" action="demo_request.php">
  Name: <input type="text" name="fname">
  <input type="submit">
</form>
</body>

<html>
<body>

<?php
if (isset($_GET["name"])) {
    $name =($_GET["name"]);
} else {
    $name = "Mesi"; // default dəyər
}

echo "Salam " . $name;
?>

</body>
</html>

<?php
// 13.  $_SERVER istifadə edərək istifadəçinin IP ünvanını ekrana çıxarın.

$ip = $_SERVER['REMOTE_ADDR'];
echo "<br>";
echo "$ip";

// 14.  Sadə kalkulyator formu yaradın: iki ədəd daxil ediləcək, toplama nəticəsini göstərin.
?>
<html>
<body>

<form method="get">
  Birinci ədəd: <input type="number" name="a"><br>
  İkinci ədəd: <input type="number" name="b"><br>
  <input type="submit" value="Hesabla">
</form>
<?php
if (isset($_GET["a"]) && isset($_GET["b"])) {
    $a = (int)$_GET["5"];
    $b = (int)$_GET["7"];
    $cem = $a + $b;

    echo "Nəticə: $a + $b = $cem";
}
// Ay 2: Funksiyalar və Fayllar Həftə 1: Funksiyalar
// 15.  Funksiya yaradın: iki ədəd qəbul etsin və onların hasilini qaytarsın.
function hasil($x, $y) {
  $z = $x * $y;
  return $z;
}

echo "5 *10 = " . hasil(5, 10) . "<br>";

// 16.  Funksiya yaradın: daxil edilən ədədin cüt və ya tək olduğunu qaytarsın.
function ededYoxla($eded) {
    if ($eded % 2 == 0) {
        return "Cüt ədəd";
    } else {
        return "Tək ədəd";
    }
}
echo ededYoxla(4) . "<br>"; 
echo ededYoxla(7) . "<br>"

?>
<html>
<body>

<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>PHP Test</title>
</head>
<body>
    <?php
    
    // // 17.  Funksiya yaradın: array qəbul etsin və ən böyük elementi qaytarsın.
    function enBoyuk($arr) {
        return max($arr); 
    }

    $reqemler = [3, 8, 15, 2, 99, 42];
    echo "Ən böyük ədəd: " . enBoyuk($reqemler);
    
    ?>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <?PHP
  // Həftə 2: Daxili funksiyalar və fayllar
// 18.  PHP strlen və strtoupper funksiyalarını istifadə edərək istifadəçinin daxil etdiyi sözü böyük hərflərə çevirin və uzunluğunu göstərin.
  $a = "Mensure";
  echo "<br>";
  echo strtoupper ($a);
  echo "<br>";
  echo strlen ($a) ;
  ?>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <form method="post">
    <input type="text" name="metn" placeholder="Məlumat daxil et">
    <button type="submit">Yaz və Oxu</button>
</form>
  
  <?php
  // 19.  PHP fayl yaradın (data.txt) və fwrite ilə istifadəçidən daxil edilmiş məlumatı ora yazın, sonra fread ilə ekrana çıxarın
  
 if (isset($_POST["metn"])) {
    $melumat = $_POST["metn"];

    // Faylı yazmaq üçün açırıq (w = write)
    $f = fopen("data.txt", "w");
    fwrite($f, $melumat);
    fclose($f);

    // Faylı oxumaq üçün açırıq
    $f = fopen("data.txt", "r");
    $icerik = fread($f, filesize("data.txt"));
    fclose($f);

    echo "<h3>Fayldan oxunan mətn:</h3>";
    echo $icerik;
}
  
  ?>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
<form method="post">
  İstifadəçi adı: <input type="text" name="username"><br><br>
  Şifrə: <input type="password" name="password"><br><br>
  <input type="submit" value="Daxil ol">
</form>
  <?php
  // Həftə 3 və 4: Daxiletmə, errorlar, session və cookies
// 20.  Sadə login sistemi yaradın:
// •  HTML form istifadəçi adı və şifrə alır.
$dogru_username = "admin";
$dogru_password = "12345";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username === $dogru_username && $password === $dogru_password) {
        echo "<h3>✅ Xoş gəldiniz, $username!</h3>";
    } else {
        echo "<h3>❌ Login uğursuz! Yenidən cəhd edin.</h3>";
    }
}
?>
  
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  





 




