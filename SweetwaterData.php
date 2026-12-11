<?php
{
    $servername = "localhost";
    $username = "ddpayton2";
    $password = "DorianTr0mbone9542!";
    $dbname = "sweetwater_test";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    echo "Connected successfully";

    $sql = "SELECT *
                FROM sweetwater_test;";

    $result = $conn->query($sql);

    $candyResult = array();
    $callCommentResults = array();
    $referredCommentsResults = array();
    $signatureResults = array();
    $miscCommentResults = array();

    while ($row = $result->fetch_assoc()) {
        if ()
    }

}
