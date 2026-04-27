<html>
<body>
<?php
	include_once "php_db.php";
	$myDb = new php_db('root','example','online'); // create a new object, class php_db(), replace MYUSERNAME and MYSQLPASSWORD with your MySQL username and password
	$myDb->initDatabase();

	$name_option = htmlspecialchars($_REQUEST['option']);
	$mode_option = htmlspecialchars($_REQUEST['mode']);

	$tab_list = array();
	$tables = $myDb->query('SHOW TABLES');
	foreach ($tables as $element) {
		array_push($tab_list, $element["Tables_in_online"]);
	}
  	if(!in_array($name_option, $tab_list)) { //No mode selected
		echo "<div><h3><a href=insert.php?option=&mode=add>Add</a>/<a href=insert.php?option=&mode=modify>Modify</a>/<a href=insert.php?option=&mode=remove>Remove</a><br>Select Table to Continue: </h3>";
		foreach($tab_list as $element) {
			echo '<a href="insert.php?option='.$element.'&mode='.$mode_option.'">'.$element.'</a><br>';
		}
		echo "</div>";
		die();
	}

	$Items = $myDb->query('DESC '.$name_option);

	if (isset($_POST['submit'])) {
		$query = '';
		if($mode_option == "add") {
			$values = '';
			foreach (array_slice($_POST, 0, -1) as $key => $value) {
		  		$values = $values . escapeshellarg($value) . ', ';
			}
			$query = "INSERT INTO ".$name_option." (";
			foreach (array_slice($Items, 1) as $element) {
				$query = $query.$element["Field"].', ';
			}
			$query = substr($query, 0, -2).") VALUES (";
			$query = $query.substr($values, 0, -2).");";
		} elseif ($mode_option == "modify") {
			$key_one = array_key_first($_POST);
			$id = $_POST[$key_one];
			$query = 'UPDATE ' .$name_option. " SET ";
			foreach (array_slice($_POST, 1, -1) as $key => $value) {
				if($value != '') {
					$query = $query . $key . "=" . escapeshellarg($value) . ', ';
				}
			}
			$query = substr($query, 0, -2). " WHERE " . $key_one . "=" . $id . ";";
		} elseif ($mode_option == "remove") {
			$query = "DELETE FROM ".$name_option." WHERE ";
			$key_one = array_key_first($_POST);
			$id = array_slice($Items, 1)[0]["Field"];
			if($key_one == $id && $_POST[$key_one] != "") {
				$query = $query . $id . "=" . $_POST[$key_one].';';
			} else {
				foreach (array_slice($_POST, 0, -1) as $key => $value) {
					if($value != '') {
						$query = $query . $key . "=" . escapeshellarg($value) . ' AND ';
					}
				}
				$query = substr($query, 0, -5). ";";
			}
		} else {}
		$myDb->query($query);
	}
	echo "<div><h3>";
	foreach($tab_list as $element) {
		echo "<a href=insert.php?option=".$element."&mode=".$mode_option.">".$element."</a>/";
	}
	echo '<a href=main.php>HOME</a></h3></div>';

	if(!in_array($mode_option, array("add", "modify", "remove"))) {
		echo "<div><h3>Select Mode  Operation FIRST From:</h3></div>";
	}
	echo "<div><h3><a href=insert.php?option=".$name_option."&mode=add>Add</a>/<a href=insert.php?option=".$name_option."&mode=modify>Modify</a>/<a href=insert.php?option=".$name_option."&mode=remove>Remove</a></h3></div>";

	$form = '<form action="insert.php?option='.$name_option.'&mode='.$mode_option.'" method="post">';
	$slice = 0;
	if($mode_option == 'add') {
	  	$slice = 1;
	}
	foreach (array_slice($Items, $slice) as $element) {
		$form = $form.$element["Field"].': <input type="text" name="'.$element["Field"].'"><br>';
	}
	$form = $form.'<br><input name="submit" type="submit"></form>';

	$citys = $myDb->query('SELECT * FROM '. $name_option.';');
	$myDb->printTable($citys);
	echo $form;
	echo "</div>";
?>

</body>
</html>
