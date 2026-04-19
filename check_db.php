<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=BARBERBOOK", "root", "");
    echo "Connection successful\n";
    $stmt = $pdo->query("DESCRIBE reviews");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        print_r($row);
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
