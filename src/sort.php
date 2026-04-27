<html>
   <body>
<?php
	include_once "php_db.php";
	$myDb = new php_db('root','example','online');
	$myDb->initDatabase();   

	$name_option = htmlspecialchars($_REQUEST['option']);
	$filter_option = htmlspecialchars($_REQUEST['filter']);
	$distance_option = htmlspecialchars($_REQUEST['distance']);
	$dis_en_option = htmlspecialchars($_REQUEST['dis_en']);
	$id = htmlspecialchars($_REQUEST['id']);

	//Sort by Artist
	$query = '';
	if($name_option == "CONCERT") {
		$query = "SELECT * FROM (SELECT *, ST_Distance_Sphere(ST_PointFromText(CONCAT('POINT(', VENUE_LOCATION, ')')), ST_PointFromText('POINT(-94.171852 36.082157)'))/1000 AS distance_in_kilometers FROM VENUE NATURAL JOIN CONCERT NATURAL JOIN ARTIST) AS distances";
		$slice = 0;
		if($dis_en_option != '') {
			$slice = 1;
			$distance = escapeshellarg($distance_option);
			$query = $query." WHERE distances.distance_in_kilometers <= ".$distance;
		}
		$extra = 0;
		if($filter_option != '' && $filter_option != 'Any') {
			$query = $query." AND ARTIST_NAME = ".escapeshellarg($filter_option);
		}
		$query= $query.';';

		$test = $myDb->query('SELECT ARTIST_NAME FROM ARTIST NATURAL JOIN CONCERT');
		$names = array();
		$names[] = "Any";
		foreach ($test as $element) {
			foreach ($element as $key => $value) {
				if($key == "ARTIST_NAME") {
					$names[] = $value;
				}
			}
		}
		$names = array_unique($names);

		$citys = $myDb->query($query);
		$myDb->printTable($citys);
	  
		echo '<h3><a href="main.php">Home</a><br></h3>';

		echo '<form action="/sort.php" id="subphp">';
		echo '<input type="hidden" id="option" name="option" value="CONCERT">';
		echo '<input type="checkbox" id="dis_en" name="dis_en" value="checked" '.$dis_en_option.'>';
		echo '<label for="dis_en"> Filter by distance</label><br>';
		echo '<input type="range" id="distance" value="'.$distance_option.'" max="20000" step="10" name="distance"><br>';
		echo '<label for="filter">Sort by Artist:</label>';
	  
		echo '<select name="filter" id="filter" form="subphp">';
		foreach ($names as $element) {
			echo '<option value="'.$element.'">'.$element.'</option>';
		}
		echo '</select>';
		echo '<input type="submit">';
		echo '</form>';
	}
	//Aggregate Tickets
	elseif($name_option == "TICKETS") {
		if($id != '') {
			echo '<h3><a href="main.php">Home</a><br></h3>';
			echo '<h3>Spending for Customer ID '.$id.':</h3>';
			$query = 'SELECT CUSTOMER_NAME, SUM(PRICE) AS TOTAL_SALES FROM CUSTOMER NATURAL JOIN TICKET WHERE CUSTOMER_ID = '.escapeshellarg($id).';';
			$citys = $myDb->query($query);
			$myDb->printTable($citys);

			echo '<form action="/sort.php" id="subphp">';
			echo '<input type="hidden" id="option" name="option" value="TICKETS">';
			echo '<input type="submit" value="Artist Leaderboard">';
			echo '</form>';
		} else {
			echo '<h3><a href="main.php">Home</a><br></h3>';
			echo '<h3>Artists Leaderboard:</h3>';
			$query = 'SELECT ARTIST_NAME, SUM(PRICE) AS TOTAL_SALES FROM ARTIST NATURAL JOIN CONCERT NATURAL JOIN TICKET GROUP BY ARTIST_NAME;';
			$citys = $myDb->query($query);
			$myDb->printTable($citys);

			echo '<form action="/sort.php" id="subphp">';
			echo '<input type="hidden" id="option" name="option" value="TICKETS">';
			echo '<input type="text" name="id" id="id">';
			echo '<label for="id">Customer ID</label><br>';
			echo '<input type="submit" value="Amount spent">';
			echo '</form>';
		}
	} else {
		echo '<h3>'
		echo '<a href="sort.php?option=CONCERT">Concert Sorting</a><br>';
		echo '<a href="sort.php?option=TICKETS">Ticket Sorting</a><br>';
		echo '<a href="main.php">Home</a>';
		echo '</h3>';
	}
?>
   </body>
</html>