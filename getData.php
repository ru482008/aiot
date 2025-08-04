<?php
$servername = "localhost";
$username = "test123";
$password = "test123";
$dbname = "aiotdb"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM sensors ORDER BY id DESC LIMIT 100"; // 可以限制最多筆數
$result = $conn->query($sql);

$data = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $data[] = [
            'id' => $row['id'],
            'temp' => $row['temp'],
            'humid' => $row['humid'],
            'time' => $row['time']
        ];
    }
}

$conn->close();

header('Content-Type: application/json');
echo json_encode($data);
?>
