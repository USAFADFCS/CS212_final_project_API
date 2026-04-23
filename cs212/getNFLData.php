<?php
    // Extracts the Start Year from the URL
    $start_year = $_GET['start'];

    // Extracts the End Year from the URL
    $end_year = $_GET['end'];

    // Extracts the Specific Headings You Want from the File (Separated by comma, case sensitive)
    $headings_of_interest = isset($_GET['headings']) ? explode(',', $_GET['headings']) : array();

    // This stores all of the data from the files
    $result = array();

    // Opens Each of the Files and Collects the Data Contained Within
    for ($i = $start_year; $i <= $end_year; $i++) {
        $filename = $i . '.csv';
        $file = fopen($filename, "r") or die("Could not open file " . $filename);
        
        // Extracts the First Line Containing the Column Headings
        $line = fgets($file);
        $headings = explode(',', $line);
        
        // Extracts the Other Lines in the Files, and Pulls Out the Exact Columns we Want
        while (!feof($file)) {
            $line = fgets($file);
            $columns = explode(',', $line);
            $new_row = array();
            
	    // Sets the headings of interest to ALL if not specified
	    if (sizeof($headings_of_interest) == 0) {
		$headings_of_interest = $headings;
	    }

	    // Inserts the selected columns into the new row
            for ($id = 0; $id < sizeof($headings); $id++) {
                $heading = trim($headings[$id]);
                
                // Looks to see if column is associated with a heading of interest
                if (in_array($heading, $headings_of_interest)) {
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
    }

    // Sets the Content Type
    header('Content-type: application/json; charset=utf-8');

    // Converts the Result Array Into a JSON Object
    echo json_encode($result, JSON_PRETTY_PRINT|JSON_FORCE_OBJECT);

?>