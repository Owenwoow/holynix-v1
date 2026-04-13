<?php
include '../config.inc';
include '../opendb.inc';

// Grab inputs
$username = $_REQUEST["user_name"];
$password = $_REQUEST["password"];
$surname = $_REQUEST["surname"];
$dosomething = $_REQUEST["do"];

if ($username <> "" and $password <> "") {
	$query  = "SELECT * FROM accounts WHERE username='". $username ."' AND password='".stripslashes($password)."'";
	$result = mysql_query($query) or die('<b>SQL Error:</b>' . mysql_error($conn) . '<p><b>SQL Statement:</b>' . $query);
	if (mysql_num_rows($result) > 0) {
		$row = mysql_fetch_array($result, MYSQL_ASSOC);
		setcookie("uid", $row['cid']); 
		$failedloginflag=0;
		echo '<meta http-equiv="refresh" content="0;url=index.php">';
	} else {
		$failedloginflag=1;
	}
}

switch ($dosomething) {
	case "logout":
		setcookie('uid','',1);
		break;
}

?>
<html><head>
<?php
if ($dosomething  == "logout") {
	echo '<meta http-equiv="refresh" content="0;url=index.php">';
	$auth = 0;
}
?>
</head>
<body bgcolor="#00bbcc">
<table border="0" width="100%" cellspacing="0" cellpadding="0">
	<tr><td bgcolor="#00bbcc"align="center" colspan="2">
		<table width="100%">
		<td valign="top"><br></td>
		<td align="center" valign="top"><h1><b>Nakimura Industries Production Server</b></h1>
		<?php
		$query  = "SELECT * FROM accounts WHERE cid='".$_COOKIE["uid"]."'";
		$result = mysql_query($query) or die('Error Connecting to Database');
		echo mysql_error($conn);
		echo mysql_error($conn);
		if (mysql_num_rows($result) > 0) {
			while($row = mysql_fetch_array($result, MYSQL_ASSOC))
			{
				$logged_in_user = $row['username'];
				$upload = $row['upload'];
				$auth = 1;
				echo "Welcome, " .$logged_in_user. ".";
			}
		} else {
			$logged_in_user = "anonymous";
			$auth = 0;
			echo '<font color="#ff0000">Not logged in</font>';
		}
		?>
		</td>
		</table>
	</td></tr>
	<tr>
		<td bgcolor="#00bbcc" valign="top" width="12%">
		<hr>
		<a href="index.php">Home</a><br>
		<?php
		if ( $auth == 0 ) { echo "<a href='?page=login.php'>Login</a><br />"; }
		if ( $auth == 1 ) {
			echo "<a href='?page=employeedir.php'>Directory</a><br />";
			echo "<a href='?page=messageboard.php'>Message Board</a><br />";
			echo "<a href='?page=calender.php'>Calender</a><br />";
			echo "<a href='?page=upload.php'>Upload</a><br />";
			echo "<a href='?page=ssp.php'>Security</a><br />";
			echo "<a href='?do=logout'>Logout</a><br />";
		}
		?>
		<hr>
		</td>
		<td  valign="top" width="80%">
		<blockquote>

