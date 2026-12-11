<?php
{
    $servername = "localhost";
    $username = "ddpayton2";
    $password = "DorianTr0mbone9542!";
    $dbname = "mysql";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        // set the PDO error mode to exception
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $e){
        die("Could not connect. " . $e->getMessage());
    }

    try {


        $sql = "SELECT *
                FROM sweetwater_test;";

        $result = $conn->query($sql);
        $candyResults = array();
        $callCommentResults = array();
        $referredCommentsResults = array();
        $signatureResults = array();
        $miscCommentResults = array();

        while ($row = $result->fetch()) {
            if (str_contains($row['comment'],("candy"))) {
                $candyResult[] = $row['comment'];
            } else if (str_contains($row['comment'],"call me")) {
                $callCommentResults[] = $row['comment'];
            } else if (str_contains($row['comment'],("referred"))) {
                $referredCommentsResults[] = $row['comment'];
            } else if (str_contains($row['comment'],("signature"))) {
                $signatureResults[] = $row['comment'];
            } else {
                $miscCommentResults[] = $row['comment'];
            }
            }

        echo $candyResults . "<td>";
        echo $callCommentResults . "<td>";
        echo $referredCommentsResults . "<td>";
        echo $signatureResults . "<td>";
        echo $miscCommentResults . "<td>";
    }
    catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

    $conn = null;
}
