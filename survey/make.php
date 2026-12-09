<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
<?php
//print "processing $eol$eol$eol";
    global $sort;
    $sort = 1;
    error_reporting(E_ALL);

if ( true ) {
    doit( "create", "Trail Name" );
    doit( "data", "Trail Name" );
    doit( "data", "Mountain Maryland" );
    doit("data", "Steel Valley");
    doit( "data", "Westmoreland Trail Council" );
    print "select * from atasurvey; $eol";
} else {
    doit( "foreach", "source" );
}

function doit( $pass, $file ) {
    global $eol, $table, $keylist, $itemlist, $valuelist, $sort;
    $eol = "<br />\n";
    $table = "atasurvey";
    $sort ++;
    $debug = false;

     $db = new mysqli('localhost', 'pillowan_ata', 'Shaw55Weil', 'pillowan_atasurvey');
    if ($db->connect_error) 
        printError ($db->connect_error . " error on connect");
    if ($debug) print "is open $eol";
 
    $fp = fopen( "ataSurvey/$file.txt", "r" );
    if ($debug)  print "Pass number $pass - $file $eol";  
    switch ( $pass ) {
        case 1:
            break;
        case "create":
            print " drop table $table; $eol$eol$eol";
            ptint "SET GLOBAL innodb_default_row_format=COMPACT; $eol";
            print "create table $table ($eol trail varchar(70) default null, 
                    sort int, $eol";
            break;
        case "foreach":
            $itemlist = "'trail', 'sort'";
        case "data":
            $keylist = "trail, sort";
            $valuelist = "'$file', '$sort'";
            break;
        case "char":
            break;
        default:
            print "pass not recognized '$pass'";
            break;
    }

    $key = "not yet";
    $cnt = 0;
    $cntMax = 500;
    $text = "";
    while ( $line = fgets( $fp ) ) {
        $cnt++;
       if ( $cnt > $cntMax ) {
            print "* * * * * * * * more than $cntMax lines of input";
            break;
        }
        if ( strlen( $line ) < 4 )
            continue;
        $period = strpos( $line, "." );
        if ( $period === false || $period > 3 ) {
            $text .= $line;
            continue;
        }
        // got a period - start of new item
        if ( $key != "not yet" )
            output( $pass, $key, $text );
        $text = substr( $line, $period + 1 );
        $key = substr( $line, 0, $period );
        if ( is_numeric( $key ) )
            $key = "$letter$key";
        else {
            $letter = $key;
        }

    } // end while
//    print "-- read $cnt lines $eol";
    output( $pass, $key, $text );
    switch ( $pass ) {
        case 1:
            break;
        case "create":
            print " ); $eol           
            ALTER TABLE $table ADD PRIMARY KEY(`trail`); $eol  $eol";
            break;
        case "data":
            print "insert into $table ($keylist) values ($valuelist);$eol$eol$eol";
            break;
        case "foreach":
            print "foreach (array($itemlist)as \$item) $eol$eol";
        case "char":
            break;
        default:
            print "pass not recognized '$pass'";
            break;
    }
    fclose( $fp );

} // end doit; 

function output( $pass, $key, $text ) {
    global $eol, $table, $keylist, $itemlist, $valuelist;

    switch ( $pass ) {
        case 1:
            print "#$cnt - $key $eol";
            break;
        case "create":
            print "$key blob default null";
            if ( $key != "G2" )
                print ", $eol";
            break;
        case "foreach":
            $itemlist .= ", '$key'";
        case "data":
            $text = str_replace( "'", "''", $text );
            $text = str_replace( chr( 146 ), "''", $text );
            $text = str_replace( chr( 147 ), "", $text );
            $text = str_replace( chr( 148 ), "", $text );
            $text = str_replace( "SVTC Ans:", "", $text );
            //             $text = str_replace( "?", "|questionmark|", $text );
            $keylist .= ", $key";
            $valuelist .= ", '$text'";
            break;
        case "char":
            if ( $key != "E3" )
                return;
            print "$text $eol";
            for ( $ii = 0; $ii < strlen( $text ); $ii++ ) {
                $char = substr( $text, $ii, 1 );
                print " --$char " . ord( $char );
            }
            return;
    }
}
//print "$eol $eol Finished$eol";
?>
</body>
</html>