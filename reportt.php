<?php
session_start();
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head runat="server">
<title>My schedule</title>
<link rel="stylesheet" type="text/css" href="aaa.css" />
<link rel="icon" type="image/png" href="images/logo.png"/>
<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
<link rel="stylesheet" type="text/css" href="css/menu.css" />
 <link href="src/facebox.css" media="screen" rel="stylesheet" type="text/css" />
 <link href="hospital.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="nivo-slider.css" type="text/css" media="screen" />
<link href="date/htmlDatepicker.css" rel="stylesheet" />
 <script src="lib/jquery.js" type="text/javascript"></script>
 <script type="text/javascript" src="js/ddsmoothmenu.js"/>
 <SCRIPT LANGUAGE="JavaScript" src="js/jquery.js"></SCRIPT>
 <SCRIPT LANGUAGE="JavaScript" src="js/script.js"></SCRIPT>
  <script src="src/facebox.js" type="text/javascript"></script>
  <link href="themes/6/js-image-slider.css" rel="stylesheet" type="text/css" />
    <script src="themes/6/mcVideoPlugin.js" type="text/javascript"></script>
    <script src="themes/6/js-image-slider.js" type="text/javascript"></script>
    <link href="generic.css" rel="stylesheet" type="text/css" />
<script type="text/javascript">
    jQuery(document).ready(function($) {
      $('a[rel*=facebox]').facebox({
        loadingImage : 'src/loading.gif',
        closeImage   : 'src/closelabel.png'
      })
    })
  </script>
  <script type="text/javascript">

ddsmoothmenu.init({
	mainmenuid: "top_nav", //menu DIV id
	orientation: 'h', //Horizontal or vertical menu: Set to "h" or "v"
	classname: 'ddsmoothmenu', //class added to menu's outer DIV
	//customtheme: ["#1c5a80", "#18374a"],
	contentsource: "markup" //"markup" or ["container_id", "path_to_menu_file"]
})

</script>
</head>
<body style="background:url(images/bg2.JPG) repeat-x left top;margin-top:20px; ">
<table align="center" style="border:1px 1px 1px 1px solid teal; border-radius:25px;margin-top:15px;box-shadow:1px 10px 10px 12px teal;" width="800px" height="750px">
<tr><td height="50">
<?php
include("medicalmenu.php");
?>
</td>
</tr>
<!--Main Content-->
<td>
<?php
include("report.php");
?>
</td>
<tr>
</tr>

<br>
<br>
<br>


</td>
</tr>
<!--End Of Main Content-->
<!--Footer-->
<tr>
<td colspan="2" style="height:50px;text-align:center;" bgcolor="teal">
<font color="white"> Copyright &copy; 2020 Reserved.
</td>
</tr>
<!--End of Footer-->
</body></table>
</html>