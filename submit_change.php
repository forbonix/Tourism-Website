<?php
session_start();
if(!isset($_SESSION['id'])) {
  header("Location: login.php");
  exit;
}

// Database connection
$conn = new mysqli("localhost", "root", "", "tourism");
if($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

// Get POST data
$place = $_POST['place'] ?? '';
$new_guide = $_POST['new_guide'] ?? '';
$reason = $_POST['reason'] ?? '';

if(!$place || !$new_guide || !$reason){
  die("All fields are required.");
}

// ✅ Full guide list with phone numbers
$guides = [
  "Jean Dupont" => "+33 123 456 789",
  "Claire Moreau" => "+33 987 654 321",
  "Pierre Martin" => "+33 111 222 333",
  "John Smith" => "+1 555 123 4567",
  "Emily Johnson" => "+1 555 765 4321",
  "Michael Brown" => "+1 555 999 8888",
  "Hiroshi Tanaka" => "+81 90 1234 5678",
  "Yumi Sato" => "+81 80 9876 5432",
  "Kenji Nakamura" => "+81 70 5555 6666",
  "Marco Rossi" => "+39 06 1234 5678",
  "Giulia Bianchi" => "+39 06 8765 4321",
  "Luca Romano" => "+39 06 1122 3344",
  "Wayan Putra"=>"+62 812 3456 7890",
  "Ketut Arta"=>"+62 812 9876 5432",
  "Made Dewi"=>"+62 813 2468 1357",
  "James Wilson"=>"+61 412 345 678",
  "Olivia Taylor"=>"+61 413 987 654",
  "Benjamin Davis"=>"+61 414 222 333",
  "Thabo Mokoena"=>"+27 82 123 4567",
  "Lerato Dlamini"=>"+27 82 987 6543",
  "Sipho Ndlovu"=>"+27 82 246 8101",
  "Ameen Rasheed"=>"+960 7712345",
  "Fathimath Ahmed"=>"+960 7798765",
  "Ibrahim Hassan"=>"+960 7778889",
  "Ahmed Al Mansoori"=>"+971 50 123 4567",
  "Fatima Khalid"=>"+971 50 765 4321",
  "Omar Hassan"=>"+971 55 234 5678",
  "Hans Müller"=>"+41 79 123 4567",
  "Anna Schmidt"=>"+41 79 765 4321",
  "Lukas Steiner"=>"+41 79 222 3333",
  "Wei Ming"=>"+65 8123 4567",
  "Li Xiu Ying"=>"+65 8123 9876",
  "Tan Kai"=>"+65 8123 0000",
  "Mohamed Ali"=>"+20 100 1234567",
  "Aisha Hassan"=>"+20 100 7654321",
  "Omar Farouk"=>"+20 100 2468101"
];

$new_phone = $guides[$new_guide] ?? "N/A";

// ✅ Update latest booking for this user & place
$stmt = $conn->prepare("UPDATE bookings 
    SET guide_name=?, guide_phone=? 
    WHERE user_id=? AND place=? 
    ORDER BY id DESC LIMIT 1");
$stmt->bind_param("ssis", $new_guide, $new_phone, $_SESSION['id'], $place);
$stmt->execute();
$stmt->close();

// Optional: store reason in separate log table
$log = $conn->prepare("INSERT INTO guide_change_requests (user_id, place, new_guide, reason) VALUES (?,?,?,?)");
$log->bind_param("isss", $_SESSION['id'], $place, $new_guide, $reason);
$log->execute();
$log->close();

$conn->close();

// ✅ Store success message
$_SESSION['success_msg'] = "Guide successfully changed to $new_guide ($new_phone).";

// ✅ Redirect back to confirmation page
header("Location: action_page.php?place=" . urlencode($place));
exit;
?>
