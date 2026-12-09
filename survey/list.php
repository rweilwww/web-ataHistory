<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>list ata</title>
</head>

<body>
    
    <?php
    global $eol, $errorBeg, $errorEnd;
    $eol = "<br />\n";
    $debug = true;
    $table = "atasurvey";
    if ($debug) print "try open 6 $eol";
    $db = new mysqli('localhost', 'pillowan_ata', 'Shaw55Weil', 'pillowan_atasurvey');
    if ($db->connect_error) 
        printError ($db->connect_error . " error on connect");

    if ($debug) print "is open $eol";
    $sql = "select * from $table order by sort";
    if ($debug) print "$sql $eol";
    
    $stmt = $db->stmt_init();
    if(! $stmt->prepare($sql))
        printError ("error on prepare");
    $stmt->execute();
    $recs = $stmt->get_result();
    $cntRow = 0;
    $data = array();
	while ($rec = $recs->fetch_array(MYSQLI_NUM)) 
	{
      $data[$cntRow] = $rec;
        $trail = $rec[0];
		if ($debug) print "$trail $eol";
         $cntRow ++;
        if ($cntRow > 10)
            break;
     }
    $cntItem = 0;
    print "<table>\n";
    $fieldStart = 2;
    for ($field = $fieldStart; $field < count($data[0]); $field ++) {
        $cntItem++;
        if ($cntItem > 100)
            break ;
       $title = $data[0][$field];
         if ($field == $fieldStart || $field == ($fieldStart + 14) 
            || $field == ($fieldStart + 20) || $field == ($fieldStart + 27)  
            || $field == ($fieldStart + 33) || $field == ($fieldStart + 38) 
            || $field == ($fieldStart + 41)){
         print "<tr><td>&nbsp;</td></tr><td colspan='2' ><strong>$title</strong>
                </td></tr>"; 
             continue;
        }
        print "<tr><td>&nbsp;</td><td><strong>$title</strong>
                </td></tr>";
        $color = colorSwap();
        $color = colorSwap($color);
        for ($row = 1; $row < count($data); $row++){
            $color = colorSwap($color);
            $answer = $data[$row][$field] ;
            if (is_null($answer))
                $answer = "No Response";
            $answer = str_replace($title, "", $answer);
            print "<tr style='background-color:$color;'><td valign='top'>" . $data[$row][0] . "</td>
            <td>$answer</td></tr>\n";
        }
    }
   print "</table>\n";

    foreach (array('trail', 'A', 'A1', 'A2', 'A3', 'A4', 'A5', 'A6', 'A7', 'A8', 'A9', 'A10', 'A11', 'A12', 'A13', 'B', 'B1', 'B2', 'B3', 'B4', 'B5', 'C', 'C1', 'C2', 'C3', 'C4', 'C5', 'C6', 'D', 'D1', 'D2', 'D3', 'D4', 'D5', 'E', 'E1', 'E2', 'E3', 'E4', 'F', 'F1', 'F2', 'G', 'G1', 'G2')as $item) {
        
    }

    function printError($msg) {
     global $eol, $errorBeg, $errorEnd;
       print "$msg $eol";
        exit;
    }
        
    function colorSwap( $color = "lightgray" ) {
		//	if color not defined then return white, else swap it
		$rrwcolor1 = "white";
		$rrwcolor2 = "lightgray";
		if ( $color == $rrwcolor1 )
			return $rrwcolor2;
		else
			return $rrwcolor1;
	}  // end of functin colorswap
   
    ?>
</body>
</html>