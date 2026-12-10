<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>doc_cookie</title>

<style type="text/css">
body, td, th {
    color: #F00;
}

body {
    background-color: #D5EAFF;
}
</style>

</head>

<body>

<p align="center">

<?php
if (isset($_COOKIE["khach_hang"])) {
    echo "Xin chào khách hàng <b><i>";
    echo htmlspecialchars($_COOKIE["khach_hang"]);
    echo "</i></b><br />";
}
else {
    echo "Xin chào quý khách!<br />";
}

echo "<a href='cookies.php'>Quay về trang thông tin khách hàng!</a><br />";
?>

</p>

<table width="398" height="442" border="2"
align="center" cellpadding="0" cellspacing="0">

<tr>
<td height="177" colspan="2" align="center">
<img src="anh/dfc683a4ae0c10335bd5ec484b274de2.jpg"
width="389" height="164" />
</td>
</tr>

<tr>
<td width="194" height="140" align="center">
<p>
<img src="anh/dfc683a4ae0c10335bd5ec484b274de2.jpg"
width="185" height="128" />
</p>
<p>HOA ...VNĐ</p>
</td>

<td width="196" align="center">
<p>
<img src="anh/dotlight_31207807390.jpg"
width="188" height="129" />
</p>
<p>HOA...VNĐ</p>
</td>
</tr>

<tr>
<td align="center">
<p>
<img src="anh/hoa huong duong_23.jpg"
width="188" height="106" />
</p>
<p>HOA...VNĐ</p>
</td>

<td align="center">
<p>
<img src="anh/TY02.jpg"
width="191" height="105" />
</p>
<p>HOA...VNĐ</p>
</td>
</tr>

</table>

</body>
</html>
