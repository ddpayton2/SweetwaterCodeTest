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
            if (str_contains($row['comments'],("candy"))) {
                $candyResult[] = $row['comments'];
            } else if (str_contains($row['comments'],"call me")) {
                $callCommentResults[] = $row['comments'];
            } else if (str_contains($row['comments'],("referred"))) {
                $referredCommentsResults[] = $row['comments'];
            } else if (str_contains($row['comments'],("signature"))) {
                $signatureResults[] = $row['comments'];
            } else {
                $miscCommentResults[] = $row['comments'];
            }
        }

        echo "candy results";
        foreach ($candyResult as $value) {
            echo $value;
        }
        echo "call comment results";
        foreach ($callCommentResults as $value) {
            echo $value;
        }
        echo "referred comment results";
        foreach ($referredCommentsResults as $value) {
            echo $value;
        }
        echo "signature results";
        foreach ($signatureResults as $value) {
            echo $value;
        }
        echo "misc results";
        foreach ($miscCommentResults as $value) {
            echo $value;
        }
    }
    catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

    $conn = null;
}
