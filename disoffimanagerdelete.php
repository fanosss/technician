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
Create Account
</title>
<script type="text/javascript">
    function create()
	{
		var ffname=document.create1.fnamee.value;
		var llname=document.create1.lnamee.value;
		var chhname=document.create1.chnamee.value;
	    var uname=document.create1.unamee.value;
		var pass=document.create1.psswrd.value;
		var cpass=document.create1.cpsswrd.value;
		var str="Fill all the information";
		if(ffname==""||llname==""||chhname==""||uname==""||pass==""||cpass=="")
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
 logged as <?php print($usname); ?>  || <a href="logout.php">Logout</a>
</div><!--top link bar code area ends here-->
<div id="main"><!--main box code area begins here -->
 <div id="mainaa"><!--main body code area begins here -->
  <div id="maina"><!--left body code area inside main body begins here -->
   <div id="mainbb">
	 <table cellpadding="1" cellspacing="1" id="resultTable" border="1">
          
<thead>
            
<tr bgcolor="#Melkamu" style="margin-bottom:10px;">
              		
<th>User Name</th>				
<th>Password</th>				
<th>Member Type</th>				
<th>Full Name</th>					
<th>Last Name</th>
<th>Chiled Name</th>
<th>Update</th>         
</tr>
          
</thead>
          
<tbody>
         
<?php
			   
mysql_connect('localhost','root','');
		 mysql_select_db('EEPCOO1');
								
								

								
								$result3 = mysql_query("SELECT * FROM disoflogin");
								
								
								while($row3 = mysql_fetch_array($result3))
								  {
								 echo '<tr>';
									echo '<td>'.$row3['uname'].'</td>';
									echo '<td>'.$row3['pass'].'</td>';
									echo '<td>'.$row3['member_type'].'</td>';
									echo '<td>'.$row3['fname'].'</td>';
                                    echo '<td>'.$row3['lname'].'</td>';
									echo '<td>'.$row3['chname'].'</td>';
									echo '<td>';
									echo'<a  href=districtofficerdelete-exec.php?fname=' . $row3["fname"] . '><font color=black bgcolor=FFCC33>' . '[Delete]' . '</font></a>';
									echo '</td>';
								 echo '</tr>';
							
								  }
			  
			  ?>
          </tbody>
  </table>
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
			<li><a href="#">Create Acount</a>
					<ul>
			<li><a href="create.php">Admin Account</a></li>	
			<li><a href="dismanager.php">District manager Account</a></li>
            <li><a href="disoffimanager.php">District officer Account</a></li>
			<li><a href="regsmanager.php">Region manager Account</a></li>
			<li><a href="customeraccount.php">Customer Account</a></li>
			<li><a href="technicianaccount.php">Technician Account</a></li>
			<li><a href="readeraccount.php">Meter Reader Account</a></li>
				</ul>
			</li>
			<li><a href="#">Update Acount</a>
			<ul>
			<li><a href="adminupdate.php">Admin Account</a></li>	
			<li><a href="dismanagerupdate.php">District manager Account</a></li>
            <li><a href="disoffimanagerupdate.php">District officer Account</a></li>
			<li><a href="regsmanagerupdate.php">Region manager Account</a></li>
			<li><a href="customeraccountupdate.php">Customer Account</a></li>
			<li><a href="technicianupdate.php">Technician Account</a></li>
			<li><a href="readerupdate.php">Meter Reader Account</a></li>
				</ul>
			</li>
			<li><a href="#">Delete Acount</a>
			<ul>
			<li><a href="admindelete.php">Admin Account</a></li>	
			<li><a href="dismanagerdelete.php">District manager Account</a></li>
            <li><a href="disoffimanagerdelete.php">District officer Account</a></li>
			<li><a href="regsmanagerdelete.php">Region manager Account</a></li>
			<li><a href="customeraccountdelete.php">Customer Account</a></li>
			<li><a href="techniciandelete.php">Technician Account</a></li>
			<li><a href="readerdelete.php">Meter Reader Account</a></li>
				</ul>
			</li>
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