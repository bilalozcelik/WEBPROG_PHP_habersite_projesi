<?php
include('includes/db.php');
$result = $db->query("DESCRIBE yazar_tablo");
echo "<pre>";
while ($row = $result->fetch_assoc()) {
    print_r($row);
}
echo "</pre>";

$result2 = $db->query("SELECT * FROM yazar_tablo LIMIT 1");
echo "<pre>";
print_r($result2->fetch_assoc());
echo "</pre>";
?>