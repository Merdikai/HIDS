<?php
include("connection.php");
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>Forgot password ?</title>
<link rel="icon" type="image/jpg" href="images/logof.jpg"/>
<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
<link rel="stylesheet" type="text/css" href="css/menu.css" />
 <link href="src/facebox.css" media="screen" rel="stylesheet" type="text/css" />
<link href="themes/6/js-image-slider.css" rel="stylesheet" type="text/css" />
    <script src="themes/6/mcVideoPlugin.js" type="text/javascript"></script>
    <script src="themes/6/js-image-slider.js" type="text/javascript"></script>
    <link href="generic.css" rel="stylesheet" type="text/css" />
 <script src="lib/jquery.js" type="text/javascript"></script>
  <script src="src/facebox.js" type="text/javascript"></script>
 <script type="text/javascript">
function validate(evt){
var check=(evt.which) ? 
evt.which : event.check
if((check >= 48 && check <= 57)||check==46||check==8)
return true;
return false;
}
function for_letter(q)
{
var letter=(q.which) ? q.which :event.keyCode
if((letter >=48)&&(letter<=57))
{
return false;
return true;
}
}
function validate1(evt){
var check=(evt.which) ? 
evt.which : event.check
if((check >= 48 && check <= 57)||check==8)
return true;
return false;
}
</script>
</head>
<body>
<table bgcolor="bluegreen" align="center" style="border:1px 1px 1px 1px solid teal; border-radius:25px;margin-top:15px;box-shadow:1px 10px 10px 12px teal;" width="800px" height="750px">
<tr>
<td height="100px"><img src="header.PNG" style="width:880px;height:170px;margin-left:100px"/>
</td>
</tr>
<tr>
<td colspan="2">
<div id="menubar">
      <div id="top_nav" class="ddsmoothmenu">
	  <ul>
             <li><a href="index.php" >Home</a></li>
		  <li><a href="about.php">About</a>          </li>
          <li><a href="contact.php">Contact</a></li>
          <li><a href="help.php">Help</a></li>
          <li><a href="indexnews.php">News</a></li>
		  <li><a  href="register.php">Register</a></li>
		  <li><a  href="login.php">Login</a></li>
	


        </ul>
      </div>
	  
	  

    </div>
</td>
</tr>
<!--Main Content-->
<tr>
<td valign="top" style="height:430px;width:400px"><br><br><br>
<table bgcolor="white" style="border:1px solid teal; border-radius:50px;margin-top:15px;box-shadow:1px 1px 15px 1px teal;" width="400" height="300" align="center">
<form  method='POST' action='forget.php' onsubmit='return formValidation()' enctype="multipart/form-data">
<tr><td colspan=2><center><img src="z.png" width="200" height="200"></td></tr>
<tr><td>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspID : &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp <input type="text" required  name="id" size='20%'  id="user_id" placeholder='Id No'/></td></tr>
<tr><td colspan=2>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspSecurity question : &nbsp<select name="squestion" required>
<option></option>
<option>Favourite food ?</option>
<option>where did you learn highschool ?</option>
<option>Year of birth ?</option>
<option>Where did your parents meet ?</option>
</select></td></tr>
<tr><td colspan=2>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspSecurity answer : &nbsp&nbsp&nbsp<input type="text" name="sanswer"  required size='20%'  id="answer" placeholder='Security answer'/></td></tr>
<tr><td><br>&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type='submit' class="button_example" value='Send' name='send' Onclick="return check(this.form);"/>
&nbsp&nbsp&nbsp&nbsp
<input type='reset' class="button_example" value='clear'/><br></td></tr>
</form></table>
</fieldset>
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
<?php
if(isset($_POST['send'])){
$id=$_POST['id'];
$que=$_POST['squestion'];
$ans=$_POST['sanswer'];
$w=mysql_query("select * from account where ID='$id'");
$d=mysql_num_rows($w);
if($d==0){
echo '<script type="text/javascript">alert("Failed to get your account!!!");</script>';
}
else{
while($ro=mysql_fetch_array($w)){
$quest=$ro['squestion'];
$answe=$ro['sanswer'];
$user=$ro['username'];
$pass=$ro['password'];
}
if($que==$quest && $ans==$answe){
?>
  <script type="text/javascript">
    alert("Username = <?php echo $user."  Password = ".$pass?> ");
  </script>
<?php
}
else{
echo '<script type="text/javascript">alert("Incorrect input!!!");</script>';
}
}
}
?>
</body></html>
