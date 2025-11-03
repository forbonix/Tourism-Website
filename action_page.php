<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "tourism");
if ($conn->connect_error) die("Database connection failed: " . $conn->connect_error);

// --- Step 1: If booking form was submitted ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place'])) {

    $place = $_POST['place'];
    $guide = $_POST['guide'] ?? '';
    $travelers = $_POST['travelers'] ?? '';
    $start_date = $_POST['start_date'] ?? '';

    if (!$place || !$travelers || !$start_date) {
        die("All fields are required.");
    }

    // Default guide list (with phone)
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

    // Pick the first guide automatically if not chosen
    if (!$guide) {
        $guide = array_key_first($guides);
    }
    $phone = $guides[$guide] ?? "N/A";

    // Insert booking into DB
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, place, guide_name, guide_phone, travelers, start_date)
                            VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssis", $_SESSION['id'], $place, $guide, $phone, $travelers, $start_date);
    $stmt->execute();
    $stmt->close();

    // Redirect to show confirmation for this place
    header("Location: action_page.php?place=" . urlencode($place));
    exit;
}

// --- Step 2: Display the most recent booking ---
$place = $_GET['place'] ?? '';
if ($place) {
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE user_id=? AND place=? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("is", $_SESSION['id'], $place);
} else {
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE user_id=? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("i", $_SESSION['id']);
}
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$booking) {
    die("<h2>No booking found!</h2><a href='packages.php'>Back to Packages</a>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Booking Confirmed</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="alert alert-success shadow">
        <h2>✅ Booking Confirmed!</h2>
        <p><strong>Traveler:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
        <p><strong>Destination:</strong> <?php echo htmlspecialchars($booking['place']); ?></p>
        <p><strong>Guide:</strong> <?php echo htmlspecialchars($booking['guide_name']); ?></p>
        <p><strong>Guide Phone:</strong> <?php echo htmlspecialchars($booking['guide_phone']); ?></p>
        <p><strong>Number of Travelers:</strong> <?php echo htmlspecialchars($booking['travelers']); ?></p>
        <p><strong>Start Date:</strong> <?php echo htmlspecialchars($booking['start_date']); ?></p>
    </div>

    <form method="post" action="request_change.php">
      <input type="hidden" name="booking_place" value="<?php echo htmlspecialchars($booking['place']); ?>">
      <input type="hidden" name="current_guide" value="<?php echo htmlspecialchars($booking['guide_name']); ?>">
      <button type="submit" class="btn btn-outline-warning ms-2">Request Guide Change</button>
      <a href="packages.php" class="btn btn-outline-primary ms-2">&larr; Back to Packages</a>
    </form>
</div>
</body>
</html>
