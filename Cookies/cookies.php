<?php
$flag = 0;
error_reporting(0);
$thong_tin = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (
        !empty(trim($_POST["ho_ten"] ?? "")) &&
        !empty(trim($_POST["email"] ?? "")) &&
        !empty(trim($_POST["dia_chi"] ?? ""))
    ) {
        $ho_ten = trim($_POST["ho_ten"]);
        $email = trim($_POST["email"]);
        $dia_chi = trim($_POST["dia_chi"]);

        $thong_tin = $ho_ten . " - " . $email . " - " . $dia_chi;

        setcookie("khach_hang", $thong_tin, time() + 3600, "/");

        $flag = 1;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>tao_cookie</title>
</head>

<body bgcolor="#CCFFFF">

<form method="post" action="cookies.php">

<table width="400" border="0" cellpadding="0" align="center">

<tr bgcolor="#990066">
<td colspan="2" align="center">
<strong><font color="#FFFFFF">INFORMATION LOGIN</font></strong>
</td>
</tr>

<tr bgcolor="#FFCC66">
<td width="135"><strong><font color="#0000FF">Fullname:</font></strong></td>
<td width="232">
<input name="ho_ten" type="text"
style="background-color:#BEE9DF"
value="<?php echo htmlspecialchars($_POST["ho_ten"] ?? ""); ?>"
size="30"/>
</td>
</tr>

<tr bgcolor="#FFCC66">
<td><strong><font color="#0000FF">Email:</font></strong></td>
<td>
<input name="email" type="text"
style="background-color:#BEE9DF"
value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>"
size="30"/>
</td>
</tr>

<tr bgcolor="#FFCC66">
<td><strong><font color="#0000FF">Address:</font></strong></td>
<td>
<input name="dia_chi" type="text"
style="background-color:#BEE9DF"
value="<?php echo htmlspecialchars($_POST["dia_chi"] ?? ""); ?>"
size="30"/>
</td>
</tr>

<tr bgcolor="#FFCC66">
<td colspan="2" align="center">
<input type="submit" value="Submit"/>
</td>
</tr>

</table>
</form>

<?php
if ($flag == 1) {
    echo "<table width='400' border='0' align='center' cellpadding='2' cellspacing='2' bgcolor='#009FFF'>";
    echo "<tr bgcolor='#00CCFF' align='center'><td>";
    echo "<font color='#FFFFFF'>Thông tin khách hàng:<br>";
    echo htmlspecialchars($thong_tin) . "<br>";
    echo "<a href='doc_cookies.php'>Click here!</a>";
    echo "</font>";
    echo "</td></tr></table>";
}
?>

</body>
</html>
