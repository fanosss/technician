<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="stylesheet" type="text/css" href="css/style3.css">
<link rel="stylesheet" href="css/style.css" type="text/css" media="screen">
<title>
Feedback
</title>
<script type="text/javascript">
    function check1()
	{
	    var namee=document.form.nam.value;
		var emaill=document.form.email.value;
		var cmm=document.form.commnt.value;
		var str="Fill all the neccessary information";
		if(namee==""||emaill==""||cmm=="")
		{
		  document.getElementById("error1").innerHTML=str;
		   return false;
		}
		return true;
	}
	function check()
	{
	    var uname=document.login.uname.value;
		var pass=document.login.pass.value;
		 if( document.login.position.value == "-1" )
   {
     alert( "Please select your account type!" );
     document.login.position.focus() ;
     return false;
   }
		if( document.login.uname.value == "" )
   {
     alert( "User's name is empty!" );
     document.login.uname.focus() ;
     return false;
   }
    
   //validate user password
    if( document.login.psswrd.value == "" )
   {
     alert( "Empty password. Please enter your password" );
     document.login.psswrd.focus() ;
     return false;
   }
		var str="Fill all the neccessary information";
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
<!--logo code begins here -->
<div id="logo">

   
</div>
<div id="main"><!--main box code area begins here -->
 <div id="mainaa"><!--main body code area begins here -->
     <div id="maina"><!--left body code area inside main body begins here -->
	     <p style="font-weight:bold;">Latest comments:</p>
		 <table border='0'>
		<?php
		 $dbname="";
		 $dbcommnt="";
		 $dbdatee="";
		 mysql_connect('localhost','root','');
		 mysql_select_db('EEPCOO1');
		$results = mysql_query("SELECT * from comment order by date DESC LIMIT 10");
		while($row=mysql_fetch_array($results))
		{
			$dbname=$row['name'];
			$dbcommn=$row['comment'];
			$dbdatee=$row['date'];
			echo"<tr>
			  <td><b>Name: </b>{$dbname}</td>
			     </tr>
				 ";
			echo"<tr>
			<td>{$dbcommn}&nbsp;&nbsp;{$dbdatee}</td>
			</tr>";
		}
		
		?>
		
		</table>
		<a href=feedbackmore.php>Older Comments:</a>
		 <p style="font-weight:bold;">Feedback:</p>
		 <form action="comment.php" method="POST" name="form" onSubmit="return check1();">
		    Name: <input type="text" name="nam"><br><br>
			<textarea name="commnt" placeholder="Enter your comment here.."></textarea><br><br>
			<div id="error1" style="color:red"></div>
			<input class="groovybutton" type="submit" name="comm" value="Publish"> <input class="groovybutton" type="reset">
		 </form>
	 </div>	<!--left body code area inside main body ends here -->
	  <div id="mainb"><!--right body code area inside main body begins here -->
 <form action="login.php" method="POST" onSubmit="return check();" name="login">
            <fieldset id="fieldsetle">
			   <legend>Member Login</legend>
                   <br>
				   <select name="position" id="position">
		<option value="-1">--Select position--</option>
			<option>Administrator</option>
			<option>District manager</option>
			<option>District officer</option>
			<option>Region manager</option>
			<option>Customer</option>
			</select><br/><br/>
                          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						  <input style="height: 32px;"class="box11" type="text" name="uname" size="30" placeholder="Enter your user name here" id="uname"><br><br>
                                &nbsp;&nbsp; &nbsp;  &nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;
								<input type="password" style="height: 30px;"class="box11" name="psswrd" size="30" placeholder="Enter your pasword here" id="psswrd"><br><br>
                         &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						 <input class="groovybutton" type="submit" name="pass" value="Login"><input class="groovybutton" type="reset" name="reset" value="Clear">
                             <p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							 <a href="forgot.php">Forgot password?</a></p>
							 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
							 
							 <div id="error" style="color:red"></div>
                    
                
            </fieldset>
        </form>
	</div>	<!--right body code area inside main body ends here -->
	<div id="adverta">
	   
		    	
		  <img src="adv/get.php?id=1" alt="Advertisments">
		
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
		 mysql_select_db('EEPCOO');
		$results = mysql_query("SELECT * from news order by date DESC LIMIT 5");
		while($row=mysql_fetch_array($results))
		{
			$pname=$row['poster'];
			$nws=$row['news'];
			$newstring = substr($nws,0,200);
			$datee=$row['date'];
			$newid=$row['id'];
			echo "<tr>
			  <td>{$newstring}.....<a href=news.php?val=$newid>Read more</a></td>
			     </tr>";
		}
		
		?>
	</table>
	</div>
	<div id="advertb">
			    	
		  <img src="adv/ge.php?id=2" alt="Advertisments">
		 
	</div>
  </div>	<!--main body code area ends here -->
	<div id="lnbar"><!--link bar code area begins here -->
	<ul id="menu">
			<li><a href="index.php">Home</a></li>
			<li><a href="feedback.php">Feedback</a></li>
			<li><a href="contact.php">Contact</a></li>
			<li><a href="#">About Us</a>
				<ul>
					<li><a href="organstructure.php">Organizational structure</a></li>
				</ul>		
			</li>
			<li>
			<a href="#">More Links</a>
		<ul>
			<li><a href="emergecy.php">Emergency Call</a></li>
			<li><a href="photo.php">Photo Gallery</a></li>
		</ul>
			</li>
		</ul>		
	</div>
  </div><!--main box code area ends here -->
<div id="footer"><!--main footer code area begins here -->
                                                                           
                                                   
</div><!--main foter code area ends here -->
<div id="footerl"><!--left footer code area begins here -->
	<a href="index.php">Home</a>
</div> <!--left footer code area ends here -->

<div id="footerr"><!--right footer code area begins here -->
	<a href="contact.php">contact us</a></pre><br>
</div> <!--center footer code area ends here -->
<div id="footerb"><!--bottom footer code area begins here -->
	All Right Reserved@EEPCO Mettu district 2018
</div> <!--bottom footer code area ens here -->
<div id="under"><!--under code area begins here -->

</div><!--under code area ends here -->
</body>
</html>