<!-- addData.php?temp=30&humid=30 -->

<?php

// 取得 URL 參數
// $temp = $_GET['temp'] ?? null;
// $humid = $_GET['humid'] ?? null;

// // 檢查是否有傳入值
// if ($temp === null || $humid === null) {
//     die("缺少參數 temp 或 humid");
// }

//1.connect db
$servername = "localhost";
$username = "test123";
$password = "test123";
$dbname = "aiotdb"; 

// Create connection
$conn = new mysqli($servername, $username, $password,$dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
//echo "Connected successfully";

//2.db quesry

$sql = "Select * FROM sensors";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  while($row = $result->fetch_assoc()) {
    echo "id: " . $row["id"]. " - temp: " . $row["temp"]. " - humid: " . $row["humid"]. " - time: " . $row["time"]. "<br>";
  }
} else {
  echo "0 results";
}


//3.close db

$conn->close();


?> 