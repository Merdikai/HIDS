<?php
include("connection.php");
session_start();
$oror=$_SESSION['mor'];

?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>New report</title>
	<link href="style2.css" rel="stylesheet" type="text/css" media="screen"/>
		<script type="text/javascript" src="js/jquery.min.js"></script>
<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
<script type="text/javascript" src="jss/datepicker.js"></script>
	<link href="csss/datepicker.css" rel="stylesheet" type="text/css" />
	<script language="javascript" src="datetimepicker.js"></script>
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
          function noBack()
           {
               window.history.forward()
           }
          noBack();
          window.onload = noBack;
          window.onpageshow = function(evt) { if (evt.persisted) noBack() }
          window.onunload = function() { void (0) }
      </script>
						<script type="text/javascript">
    jQuery(document).ready(function($) {
      $('a[rel*=facebox]').facebox({
        loadingImage : 'src/loading1.gif',
        closeImage   : 'src/closelabel.png'
      })
    })
  </script>
</head>
<body>
<table bgcolor="bluegreen" align="center" style="border:1px 1px 1px 1px solid teal; border-radius:25px;margin-top:15px;box-shadow:1px 10px 10px 12px teal;" width="800px" height="750px">
<!--Main Content-->
<tr><td>
<?php
include("medicalmenu.php");
?>
</td></tr>
<tr>
<td valign="top" style="height:430px;width:400px"><br>
	&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp
	<div class="dropdown">
<button class="dropbtn">New report</button>
      <div class="dropdown-content" >
	
	<a href="newaccreport.php" >New account</a></li>
        <a href="blockreport.php" >Block / Unblock</a></li>	
		<a href="removereport.php" >Remove </a></li>
      </div>
    </div>
<form  method='POST' action='newaccreport.php' onsubmit='return formValidation()' enctype="multipart/form-data">
<table bgcolor="white" style="border:1px solid black; border-radius:20px;margin-top:15px;box-shadow:1px 1px 8px black;" width="500" height="550px" align="center">
<tr><td colspan=3 align='right'><p style="margin-right:3%;"><font color='black'>(<font color='red'>*</font>)Required</td></tr><tr>
<tr><td>
<font color='red'> * </font> <font color='black'>ID :</td>
<td><input type="text" required x-moz-errormessage="Please Enter your Id number correctly" title="Please Enter your Id number correctly "   name="id" size='20%'  id="user_id" placeholder='Id No'/></td></tr>
<tr><td>
<font color='red'> * </font> <font color='black'>First Name :</td>
<td><input type="text" onkeypress="return for_letter(event,this);" required   name="fn"  value="" size='20%' id="fname" placeholder='Firstname'></input></td></tr>
<tr><td><font color='red'> * </font><font color='black'>Last Name :
	</td><td><input type="text" onkeypress="return for_letter(event,this);"name="ln" size='20%' id="lname" placeholder='Lastname'  required  ></input></td></tr>
	<br>
<tr>
<td>
<font color="red">*</font><label>Nationality</label>
</td>
<td>
<select name="nationality" required>
	<option></option>
    <option>Afghanistan</option>
    <option>Aringl and Islands</option>
    <option>Albania</option>
    <option>Algeria</option>
    <option>American Samoa</option>
    <option>Andorra</option>
    <option>Angola</option>
    <option>Anguilla</option>
    <option>Antarctica</option>
    <option>Antigua and Barbuda</option>
    <option>Argentina</option>
    <option>Armenia</option>
    <option>Aruba</option>
    <option>Australia</option>
    <option>Austria</option>
    <option>Azerbaijan</option>
    <option>Bahamas</option>
    <option>Bahrain</option>
    <option>Bangladesh</option>
    <option>Barbados</option>
    <option>Belarus</option>
    <option>Belgium</option>
    <option>Belize</option>
    <option>Benin</option>
    <option>Bermuda</option>
    <option>Bhutan</option>
    <option>Bolivia, Plurinational State of</option>
    <option>Bosnia and Herzegovina</option>
    <option>Botswana</option>
    <option>Bouvet Island</option>
    <option>Brazil</option>
    <option>British Indian Ocean Territory</option>
    <option>Brunei Darussalam</option>
    <option>Bulgaria</option>
    <option>Burkina Faso</option>
    <option>Burundi</option>
    <option>Cambodia</option>
    <option>Cameroon</option>
    <option>Canada</option>
    <option>Cape Verde</option>
    <option>Cayman Islands</option>
    <option>Central African Republic</option>
    <option>Chad</option>
    <option>Chile</option>
    <option>China</option>
    <option>Christmas Island</option>
    <option>Cocos (Keeling) Islands</option>
    <option>Colombia</option>
    <option>Comoros</option>
    <option>Congo</option>
    <option>Congo, the Democratic Republic of the</option>
    <option>Cook Islands</option>
    <option>Costa Rica</option>
    <option>Cote d'Ivoire</option>
    <option>Croatia</option>
    <option>Cuba</option>
    <option>Cyprus</option>
    <option>Czech Republic</option>
    <option>Denmark</option>
    <option>Djibouti</option>
    <option>Dominica</option>
    <option>Dominican Republic</option>
    <option>Ecuador</option>
    <option>Egypt</option>
    <option>El Salvador</option>
    <option>Equatorial Guinea</option>
    <option>Eritrea</option>
    <option>Estonia</option>
    <option>Ethiopia</option>
    <option>Falkland Islands (Malvinas)</option>
    <option>Faroe Islands</option>
    <option>Fiji</option>
    <option>Finland</option>
    <option>France</option>
    <option>French Guiana</option>
    <option>French Polynesia</option>
    <option>French Southern Territories</option>
    <option>Gabon</option>
    <option>Gambia</option>
    <option>Georgia</option>
    <option>Germany</option>
    <option>Ghana</option>
    <option>Gibraltar</option>
    <option>Greece</option>
    <option>Greenland</option>
    <option>Grenada</option>
    <option>Guadeloupe</option>
    <option>Guam</option>
    <option>Guatemala</option>
    <option>Guernsey</option>
    <option>Guinea</option>
    <option>Guinea-Bissau</option>
    <option>Guyana</option>
    <option>Haiti</option>
    <option>Heard Island and McDonald Islands</option>
    <option>Holy See (Vatican City State)</option>
    <option>Honduras</option>
    <option>Hong Kong</option>
    <option>Hungary</option>
    <option>Iceland</option>
    <option>India</option>
    <option>Indonesia</option>
    <option>Iran, Islamic Republic of</option>
    <option>Iraq</option>
    <option>Ireland</option>
    <option>Isle of Man</option>
    <option>Israel</option>
    <option>Italy</option>
    <option>Jamaica</option>
    <option>Japan</option>
    <option>Jersey</option>
    <option>Jordan</option>
    <option>Kazakhstan</option>
    <option>Kenya</option>
    <option>Kiribati</option>
    <option>Korea, Democratic People's Republic of</option>
    <option>Korea, Republic of</option>
    <option>Kuwait</option>
    <option>Kyrgyzstan</option>
    <option>Lao People's Democratic Republic</option>
    <option>Latvia</option>
    <option>Lebanon</option>
    <option>Lesotho</option>
    <option>Liberia</option>
    <option>Libyan Arab Jamahiriya</option>
    <option>Liechtenstein</option>
    <option>Lithuania</option>
    <option>Luxembourg</option>
    <option>Macao</option>
    <option>Macedonia, the former Yugoslav Republic of</option>
    <option>Madagascar</option>
    <option>Malawi</option>
    <option>Malaysia</option>
    <option>Maldives</option>
    <option>Mali</option>
    <option>Malta</option>
    <option>Marshall Islands</option>
    <option>Martinique</option>
    <option>Mauritania</option>
    <option>Mauritius</option>
    <option>Mayotte</option>
    <option>Mexico</option>
    <option>Micronesia, Federated States of</option>
    <option>Moldova, Republic of</option>
    <option>Monaco</option>
    <option>Mongolia</option>
    <option>Montenegro</option>
    <option>Montserrat</option>
    <option>Morocco</option>
    <option>Mozambique</option>
    <option>Myanmar</option>
    <option>Namibia</option>
    <option>Nauru</option>
    <option>Nepal</option>
    <option>Netherlands</option>
    <option>Netherlands Antilles</option>
    <option>New Caledonia</option>
    <option>New Zealand</option>
    <option>Nicaragua</option>
    <option>Niger</option>
    <option>Nigeria</option>
    <option>Niue</option>
    <option>Norfolk Island</option>
    <option>Northern Mariana Islands</option>
    <option>Norway</option>
    <option>Oman</option>
    <option>Pakistan</option>
    <option>Palau</option>
    <option>Palestinian Territory, Occupied</option>
    <option>Panama</option>
    <option>Papua New Guinea</option>
    <option>Paraguay</option>
    <option>Peru</option>
    <option>Philippines</option>
    <option>Pitcairn</option>
    <option>Poland</option>
    <option>Portugal</option>
    <option>Puerto Rico</option>
    <option>Qatar</option>
    <option>Romania</option>
    <option>Russian Federation</option>
    <option>Rwanda</option>
    <option>Saint Barth&eacute;lemy</option>
    <option>Saint Helena, Ascension and Tristan da Cunha</option>
    <option>Saint Kitts and Nevis</option>
    <option>Saint Lucia</option>
    <option>Saint Martin (French part)</option>
    <option>Saint Pierre and Miquelon</option>
    <option>Saint Vincent and the Grenadines</option>
    <option>Samoa</option>
    <option>San Marino</option>
    <option>Sao Tome and Principe</option>
    <option>Saudi Arabia</option>
    <option>Senegal</option>
    <option>Serbia</option>
    <option>Seychelles</option>
    <option>Sierra Leone</option>
    <option>Singapore</option>
    <option>Slovakia</option>
    <option>Slovenia</option>
    <option>Solomon Islands</option>
    <option>Somalia</option>
    <option>South Africa</option>
    <option>South Georgia and the South Sandwich Islands</option>
    <option>Spain</option>
    <option>Sri Lanka</option>
    <option>Sudan</option>
    <option>Suriname</option>
    <option>Svalbard and Jan Mayen</option>
    <option>Swaziland</option>
    <option>Sweden</option>
    <option>Switzerland</option>
    <option>Syrian Arab Republic</option>
    <option>Taiwan, Province of China</option>
    <option>Tajikistan</option>
    <option>Tanzania, United Republic of</option>
    <option>Thailand</option>
    <option>Timor-Leste</option>
    <option>Togo</option>
    <option>Tokelau</option>
    <option>Tonga</option>
    <option>Trinidad and Tobago</option>
    <option>Tunisia</option>
    <option>Turkey</option>
    <option>Turkmenistan</option>
    <option>Turks and Caicos Islands</option>
    <option>Tuvalu</option>
    <option>Uganda</option>
    <option>Ukraine</option>
    <option>United Arab Emirates</option>
    <option>United Kingdom</option>
    <option>United States</option>
    <option>United States Minor Outlying Islands</option>
    <option>Uruguay</option>
    <option>Uzbekistan</option>
    <option>Vanuatu</option>
    <option>Venezuela, Bolivarian Republic of</option>
    <option>Viet Nam</option>
    <option>Virgin Islands, British</option>
    <option>Virgin Islands, U.S.</option>
    <option>Wallis and Futuna</option>
    <option>Western Sahara</option>
    <option>Yemen</option>
    <option>Zambia</option>
    <option>Zimbabwe</option>
</select></td>
</tr>
<tr><td><font color='red'> * </font><font color='black'>Specialization:</td><td><input type="text" name="spec"  onkeypress="return for_letter(event,this);"  size='20%'  id="username" /></td></tr>
<tr><td colspan="2" align="center"><input type='submit' class="button_example" value='Report' name='create' Onclick="return check(this.form);"/>
<input type='reset' class="button_example" value='clear'/></td></tr>
</form>
</fieldset>
</table>

</td>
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
if(isset($_POST['create'])){
$pre1="ID: ";
$pre2="Firstname: ";
$pre3="Lastname: ";
$pre4="Position: ";
$pre5="Specialization: ";
$pre6="Nationality: ";
$idd=$_POST['id'];
$fname=$_POST['fn'];
$lname=$_POST['ln'];
$nati=$_POST['nationality'];  
$poss="Doctor";
$spe=$_POST['spec'];
$ty="New account";
$d=mysqli_query($conn,"select * from account where ID='$idd'");
if(mysqli_num_rows($d)!=0){
echo '<script type="text/javascript">alert("Already have account !");</script>';
}
else{
$a=mysqli_query($conn,"INSERT INTO report(type,sender,description,Date) VALUES
('$ty','$oror','$pre1 $idd \n $pre2 $fname \n $pre3 $lname \n $pre4 $poss \n $pre5 $spe \n $pre6 $nati',NOW())");
if($a){
echo '<script type="text/javascript">alert("Successful");</script>';
}
else{
echo '<script type="text/javascript">alert("Unsuccessful");</script>';
}}}
?>
</body></html>