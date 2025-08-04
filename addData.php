<!-- addData.php?temp=30&humid=30 -->

<?php

// 取得 URL 參數
$temp = $_GET['temp'] ?? null;
$humid = $_GET['humid'] ?? null;

// 檢查是否有傳入值
if ($temp === null || $humid === null) {
    die("缺少參數 temp 或 humid");
}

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


$sql = "INSERT INTO sensors (temp, humid) VALUES (?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);  // 若語法有誤會在這裡顯示
}

$stmt->bind_param("dd", $temp, $humid); // "dd" 表示兩個 double 數字

if ($stmt->execute()) {
    echo "資料新增成功";
} else {
    echo "執行失敗: " . $stmt->error;
}


//3.close db
$stmt->close();
$conn->close();


?> 