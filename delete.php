<?php
session_start();
if(($_SESSION['uname']))
{
   $usname=$_SESSION['uname'];
}
else
{
   header("Location:../index.php");
}
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" type="text/css" href="css/regcss1.css">
<link rel="stylesheet" href="css/style2.css" type="text/css" media="screen">
<title>
Delete Account
</title>
<script type="text/javascript">
    function create()
	{
	    var uname=document.delte.unamee.value;
		var pass=document.delte.passwrd.value;
		var str="Fill all information";
		if(uname==""||pass=="")
		{
		  document.getElementById("error").innerHTML=str;
		   return false;
		}
		return true;
	}
</script>
</head>
<body>
<div id="logo"><!--logo code area begins here-->

   
</div><!--logo code area ends here-->
<div id="lnbar"><!--link bar code area begins here-->

</div><!--link bar code area ends here-->
<div id="lnbara"><!--top link bar code area begins here-->
 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
 logged as <?php print($usname); ?>  || <a href="../logout.php">Logout</a>
</div><!--top link bar code area ends here-->
<div id="main"><!--main box code area begins here -->
 <div id="mainaa"><!--main body code area begins here -->
  <div id="maina"><!--left body code area inside main body begins here -->
   <div id="mainbb">
	 <form action="deletepp.php" method="POST" onSubmit="return create();" name="delte">
            <fieldset style="width:400px;">
			<legend>Delete Account:</legend>
			<br>
						 User name:
						  <input style="height: 32px;"class="box11" type="text" name="unamee" size="30"><br><br>
                          password:&nbsp;&nbsp;
						  <input style="height: 32px;"class="box11" type="password" name="passwrd" size="30"><br><br>
	                        Select account type:&nbsp;&nbsp;<select name="actype" id="actype" style="width:170px">
						    <option value="" disabled="disabled" selected="selected">Account type to delete</option>
							<option value="dmngr">District manager</option>
							<option value="doff">District officer</option>
							<option value="roff">Region Officer</option>
							<option value="admin">Administrator</option>
						</select><br><br>
						 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							 <input class="groovybutton" type="submit" name="cre" value="Delete">
							 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							 <input class="groovybutton" type="Reset" name="cre" value="Reset"><br>
                             &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<div id="error" style="color:red"></div>
            </fieldset>
        </form>
   </div>
  </div>	<!--left body code area inside main body ends here -->
     <div id="mainb"><!--right body code area inside main body begins here -->
   
	</div>	<!--right body code area inside main body ends here -->
	<div id="adverta">
	   
		    	
		  <img src="get.php?id=1" alt="Advertisments">
		
	</div>
	<div id="news">
	<b>News:</b>
	 <table border="0">
		<?php
		 $pname="";
		 $nws="";
		 $datee="";
		 $newid="";
		 mysql_connect('localhost','root','');
		 mysql_select_db('EEPCOO1');
		$results = mysql_query("SELECT * from news order by date DESC LIMIT 5");
		while($row=mysql_fetch_array($results))
		{
			$pname=$row['poster'];
			$nws=$row['news'];
			$newstring = substr($nws,0,200);
			$datee=$row['date'];
			$newid=$row['id'];
			echo "<tr>
			  <td>{$newstring}.....<a href=Dnews.php?val=$newid>Read more</a></td>
			     </tr>";
		}
		
		?>
	</table>
	</div>
	<div id="advertb">
			    	
		  <img src="get.php?id=2" alt="Advertisments">
		 
	</div>
  </div>	<!--main body code area ends here -->
	<div id="lnbar"><!--link bar code area begins here -->
		<ul id="menu">
			<li><a href="Admin.php">Home</a></li>
			<li><a href="create.php">Create Acount</a></li>
			<li><a href="update.php">Update Acount</a></li>
			<li><a href="delete.php">Delete Acount</a></li>
		</ul>		
	</div>
  </div><!--main body code area ends here -->

<div id="footer"><!--main footer code area begins here -->
                                                                           
                                                   
</div><!--main foter code area ends here -->
<div id="footerl"><!--left footer code area begins here -->
	<a href="admin.php">Home</a>
</div> <!--left footer code area ends here -->

<div id="footerb"><!--bottom footer code area begins here -->
	All Right Reserved@EEPCO Mettu district 2018 
</div> <!--bottom footer code area ens here -->
<div id="under"><!--under code area begins here -->

</div><!--under code area ends here -->
</body>
</html>