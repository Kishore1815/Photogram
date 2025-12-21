<pre>
  <?php
  // print_r($_SERVER);
  // print_r($_GET);
  // print_r($_POST);
include'libs/load.php';
if (signup("ki","pass@123","kis@1998.c0m","1234444"))
{
  echo"suceess";

}else
{
echo "fail";
}

?>
</pre>