<?php
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

$stmt = $conn->prepare("SELECT user_id, username, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
  if (password_verify($password, $user['password'])) {
    session_start();
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['user_name'] = $user['username'];  // ✅ use consistent session variable
    echo json_encode(["success" => true]);
  } else {
    http_response_code(401);
    echo json_encode(["error" => "Incorrect password"]);
  }
} else {
  http_response_code(404);
  echo json_encode(["error" => "User not found"]);
}
?>
