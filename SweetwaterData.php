<?php
{
    $servername = "localhost";
    $username = "ddpayton2";
    $password = "DorianTr0mbone9542!";
    $dbname = "mysql";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch(PDOException $e){
        die("Could not connect. " . $e->getMessage());
    }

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

    $conn = null;
}
