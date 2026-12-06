    <!--  Author Name: MH RONY.
                        GigHub Link: https://github.com/dev-mhrony
                        Facebook Link:https://www.facebook.com/dev.mhrony
                        Youtube Link: https://www.youtube.com/channel/UChYhUxkwDNialcxj-OFRcDw
                        for any PHP, Laravel, Python, Dart, Flutter work contact me at developer.mhrony@gmail.com  
                        Visit My Website : developerrony.com --><?php
include("connection/connect.php"); //connection to db
error_reporting(0);
session_start();


// sending query
$order_id = intval($_GET['order_del']);
if(!empty($_SESSION["adm_id"]))
{
mysqli_query($db,"DELETE FROM users_orders WHERE o_id = '".$order_id."'");
}
elseif(!empty($_SESSION["user_id"]))
{
mysqli_query($db,"DELETE FROM users_orders WHERE o_id = '".$order_id."' AND u_id = '".intval($_SESSION["user_id"])."'");
}
else
{
header("location:login.php");
exit;
}
header("location:your_orders.php"); 

?>
    <!--  Author Name: MH RONY.
                        GigHub Link: https://github.com/dev-mhrony
                        Facebook Link:https://www.facebook.com/dev.mhrony
                        Youtube Link: https://www.youtube.com/channel/UChYhUxkwDNialcxj-OFRcDw
                        for any PHP, Laravel, Python, Dart, Flutter work contact me at developer.mhrony@gmail.com  
                        Visit My Website : developerrony.com -->