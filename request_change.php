<?php
session_start();
if(!isset($_SESSION['id'])) {
  header("Location: login.php");
  exit;
}

$place = $_POST['booking_place'] ?? '';
$current_guide = $_POST['current_guide'] ?? '';

// ✅ List of guides for each place
$all_guides = [
  "Paris, France" => ["Jean Dupont","Claire Moreau","Pierre Martin"],
  "New York, USA" => ["John Smith","Emily Johnson","Michael Brown"],
  "Tokyo, Japan" => ["Hiroshi Tanaka","Yumi Sato","Kenji Nakamura"],
  "Rome, Italy" => ["Marco Rossi","Giulia Bianchi","Luca Romano"],
  "Bali, Indonesia" => ["Wayan Putra","Ketut Arta","Made Dewi"],
  "Sydney, Australia" => ["James Wilson","Olivia Taylor","Benjamin Davis"],
  "Cape Town, South Africa" => ["Thabo Mokoena","Lerato Dlamini","Sipho Ndlovu"],
  "Maldives" => ["Ameen Rasheed","Fathimath Ahmed","Ibrahim Hassan"],
  "Dubai, UAE" => ["Ahmed Al Mansoori","Fatima Khalid","Omar Hassan"],
  "Switzerland" => ["Hans Müller","Anna Schmidt","Lukas Steiner"],
  "Singapore" => ["Wei Ming","Li Xiu Ying","Tan Kai"],
  "Cairo, Egypt" => ["Mohamed Ali","Aisha Hassan","Omar Farouk"]
];

// Default empty array if place not found
$guides_for_place = $all_guides[$place] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Request Guide Change</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card shadow p-4">
    <h3>Request Guide Change</h3>
    <p><strong>Destination:</strong> <?php echo htmlspecialchars($place); ?></p>
    <p><strong>Current Guide:</strong> <?php echo htmlspecialchars($current_guide); ?></p>

    <form method="post" action="submit_change.php">
      <input type="hidden" name="place" value="<?php echo htmlspecialchars($place); ?>">

      <!-- Dropdown for New Guide -->
      <div class="mb-3">
        <label class="form-label">New Preferred Guide</label>
        <select name="new_guide" class="form-select" required>
          <option value="">-- Select a New Guide --</option>
          <?php foreach($guides_for_place as $g): 
            if($g !== $current_guide): // exclude current guide from dropdown ?>
              <option value="<?php echo htmlspecialchars($g); ?>"><?php echo htmlspecialchars($g); ?></option>
          <?php endif; endforeach; ?>
        </select>
      </div>
    <div class="mb-3"> <label class="form-label">Reason for Change</label> 
    <textarea name="reason" class="form-control" placeholder="Enter reason" required></textarea> 
</div>

      <button type="submit" class="btn btn-primary">Submit Request</button>
      <a href="packages.php" class="btn btn-outline-secondary ms-2">Cancel</a>
    </form>
  </div>
</div>
</body>
</html>
