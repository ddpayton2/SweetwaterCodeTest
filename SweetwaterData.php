<?php
{
    $conn = getConnection();

    try {

        $sql = "SELECT *
                FROM sweetwater_test;";

        $result = $conn->query($sql);

        $categories = [
            'Candy Mentions'     => [],
            'Call Me Requests'   => [],
            'Referred Customers' => [],
            'Signature Notes'    => [],
            'Miscellaneous'      => [],
        ];

        while ($row = $result->fetch()) {
            $comment = $row['comments'] ?? '';
            $lowerComment = strtolower($comment);

            if (str_contains($lowerComment, 'candy')) {
                $categories['Candy Mentions'][] = $comment;
            } elseif (str_contains($lowerComment, 'call me')) {
                $categories['Call Me Requests'][] = $comment;
            } elseif (str_contains($lowerComment, 'referred')) {
                $categories['Referred Customers'][] = $comment;
            } elseif (str_contains($lowerComment, 'signature')) {
                $categories['Signature Notes'][] = $comment;
            } else {
                $categories['Miscellaneous'][] = $comment;
            }
        }
    }
    catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    fixDatesFromComments();
    $conn = null;
}

function fixDatesFromComments(): void
{
    $selectSql = "SELECT orderid, comments
                  FROM sweetwater_test
                  WHERE comments LIKE '%Expected Ship Date:%';";

    $updateSql = "UPDATE sweetwater_test
                  SET shipdate_expected = :shipdate
                  WHERE orderid = :orderid;";

    $conn = getConnection();

    $results = $conn->query($selectSql);
    $updatesResults = $conn->prepare($updateSql);

    while ($row = $results->fetch()) {
        $id = $row['orderid'];
        $comment = $row['comments'] ?? '';

        $search = "Expected Ship Date: ";
        $positionOfExpectedShipDate = strpos($comment, $search);

        if ($positionOfExpectedShipDate !== false) {
            $dateText = substr($comment, $positionOfExpectedShipDate + strlen($search), 8);
            $newDate = date("Y-m-d", strtotime($dateText));

            $updatesResults->execute([
                ':shipdate' => $newDate,
                ':orderid'  => $id
            ]);
        }
    }
}


function getConnection()
{
    $servername = "localhost";
    $username = "ddpayton2";
    $password = "DorianTr0mbone9542!";
    $dbname = "mysql";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Could not connect. " . $e->getMessage());
    }
    return $conn;
}