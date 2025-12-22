<pre>
  <?php



error_reporting(E_ALL);
ini_set('display_errors', 1);

  // print_r($_SERVER);
  // print_r($_GET);
  // print_r($_POST);
include'libs/load.php';
$result=signup("sibi", "sibi", "sibi@12", "1998");

 if ($result== true )
 {
   echo"suceess";
 }else
 {
 echo "fail";
 }

?>
</pre>