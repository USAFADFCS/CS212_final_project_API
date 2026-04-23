<?php
    // Extracts the dataset (train or test) from the URL
    $dataset = $_GET['data'];

    // This stores all of the data from the files
    $result = array();

    // Opens Each of the Files and Collects the Data Contained Within
	$filename = $dataset . '.csv';
	$file = fopen($filename, "r") or die("Could not open file " . $filename);
	
	// Extracts the First Line Containing the Column Headings
	$line = fgets($file);
	$headings = explode(',', $line);
	
	// Set up binary for file type
	if ($dataset == "training") {
		$x = 0;
	} else {
		$x = 1;
	}
	
	// Extracts the Other Lines in the Files, and Pulls Out the Exact Columns we Want
	while (!feof($file)) {
		$line = fgets($file);
		$columns = explode(',', $line);
		$new_row = array();
		
	    // Inserts the selected columns into the new row
		for ($id = 0; $id < sizeof($columns); $id++) {
			
			// Checks if column 3
			if ($id < (3 - $x)) {
				$heading = trim($headings[$id]);
				$new_row[trim($heading)] = ($columns[$id] == '') ? NULL : trim($columns[$id]);
			} elseif ($id == (3 - $x)) {
				$heading = trim($headings[$id]);
				$new_row[trim($heading)] = trim(trim($columns[$id] . ',' . $columns[$id + 1]), '"');
			} elseif ($id > (4 - $x)){
				$heading = trim($headings[$id - 1]);
				$new_row[trim($heading)] = ($columns[$id] == '') ? NULL : trim($columns[$id]);
			}
        }
		
		// Adds the New Row to the End (if there is data contained in it)
	    if (sizeof($new_row) > 0) {
            array_push($result, $new_row);
	    }

    }
        
	// Closes the File
	fclose($file);

    // Sets the Content Type
    header('Content-type: application/json; charset=utf-8');

    // Converts the Result Array Into a JSON Object
    echo json_encode($result, JSON_PRETTY_PRINT|JSON_FORCE_OBJECT);

?>