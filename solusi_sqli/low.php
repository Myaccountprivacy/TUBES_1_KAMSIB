<?php

if( isset( $_REQUEST[ 'Submit' ] ) ) {
	// Get input
	$id = $_REQUEST[ 'id' ];

	// Check database using stored procedure
	$stmt = mysqli_prepare($GLOBALS["___mysqli_ston"], "CALL get_user_by_id(?);");
	mysqli_stmt_bind_param($stmt, "s", $id);
	mysqli_stmt_execute($stmt) or die( '<pre>' . ((is_object($GLOBALS["___mysqli_ston"])) ? mysqli_error($GLOBALS["___mysqli_ston"]) : (($___mysqli_res = mysqli_connect_error()) ? $___mysqli_res : false)) . '</pre>' );
	mysqli_stmt_bind_result($stmt, $first, $last);

	// Get results
	while( mysqli_stmt_fetch( $stmt ) ) {
		// Feedback for end user
		$html .= "<pre>ID: {$id}<br />First name: {$first}<br />Surname: {$last}</pre>";
	}

	mysqli_stmt_close($stmt);
	mysqli_close($GLOBALS["___mysqli_ston"]);
}

?>
