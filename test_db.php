<?php
echo "Testing database connection...\n";
try {
    $pdo = new PDO('mysql:host=hico-mysql;dbname=hico_database', 'hico_user', 'hico_password_2024');
    echo "Database connection successful!\n";
    
    // Test query
    $result = $pdo->query("SHOW TABLES");
    $tables = $result->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables found: " . count($tables) . "\n";
    foreach($tables as $table) {
        echo "- $table\n";
    }
} catch(Exception $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
?>