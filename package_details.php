<?php
// package_details.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// ===================
// All package details (12 places, in the order you requested)
// ===================
$details = [

  "Paris, France" => [
    "images" => ["paris1.jpg","paris2.jpg","paris3.jpg"],
    "intro" => "",
    "itinerary" => [
      "Day 1: Arrive Paris. Transfer to hotel. Evening Seine river cruise to see illuminated monuments.",
      "Day 2: Morning at the Eiffel Tower, picnic at Champ de Mars. Afternoon at Trocadéro & photo stops.",
      "Day 3: Full-day Louvre Museum (guided) and Île de la Cité walk.",
      "Day 4: Day trip to Palace of Versailles — palace tour & gardens.",
      "Day 5: Morning at Musée d'Orsay. Afternoon shopping in Saint-Germain-des-Prés.",
      "Day 6: Montmartre & Sacré-Cœur, artists’ square and local cafés.",
      "Day 7: Day trip to Giverny (Monet’s garden) or Champagne region winery visit.",
      "Day 8: Explore Latin Quarter, Panthéon and Luxembourg Gardens.",
      "Day 9: Free day — optional cooking class, market visit or Moulin Rouge evening show.",
      "Day 10: Check-out and departure."
    ],
    "best_time" => "April–June and September–November",
    "guides" => [
      ["name"=>"Jean Dupont","phone"=>"+33 6 12 34 56 78"],
      ["name"=>"Claire Moreau","phone"=>"+33 6 98 76 54 32"],
      ["name"=>"Pierre Martin","phone"=>"+33 6 11 22 33 44"]
    ]
  ],

  "New York, USA" => [
    "images" => ["newyork1.jpg","newyork2.jpg","newyork3.jpg"],
    "intro" => "New York City — skyscrapers, culture and food from every corner of the globe. The city that never sleeps.",
    "itinerary" => [
      "Day 1: Arrival — Times Square evening walk and welcome dinner.",
      "Day 2: Statue of Liberty & Ellis Island (morning). Afternoon Battery Park & 9/11 Memorial.",
      "Day 3: Central Park stroll, Central Park Zoo and bicycle tour.",
      "Day 4: Museums — Metropolitan Museum of Art or MoMA (choose).",
      "Day 5: Empire State Building and High Line walk; Chelsea Market for food.",
      "Day 6: Brooklyn Bridge & DUMBO, Brooklyn food tour.",
      "Day 7: Broadway matinee or evening show (tickets assisted).",
      "Day 8: Day trip to Hudson Valley or outlet shopping.",
      "Day 9: Explore neighborhoods: SoHo, Greenwich Village, Little Italy.",
      "Day 10: Departure."
    ],
    "best_time" => "April–June and September–early November",
    "guides" => [
      ["name"=>"John Smith","phone"=>"+1 555 123 4567"],
      ["name"=>"Emily Johnson","phone"=>"+1 555 765 4321"],
      ["name"=>"Michael Brown","phone"=>"+1 555 234 5678"]
    ]
  ],

  "Tokyo, Japan" => [
    "images" => ["tokyo1.jpg","tokyo2.jpg","tokyo3.jpg"],
    "intro" => "Tokyo — frenetic modernity, ancient temples, impeccable food and efficient transportation.",
    "itinerary" => [
      "Day 1: Arrival & Shinjuku night walk — neon and street food.",
      "Day 2: Asakusa (Senso-ji) & river cruise. Explore Ueno Park and museums.",
      "Day 3: Tsukiji outer market, Ginza luxury shopping and Kabukiza theatre.",
      "Day 4: Day trip to Nikko (shrines & natural beauty).",
      "Day 5: Akihabara electronics & anime district.",
      "Day 6: Harajuku & Omotesando fashion walk, Meiji Shrine.",
      "Day 7: Day trip to Hakone for onsen + views of Mt Fuji (weather permitting).",
      "Day 8: Explore Roppongi art scene and Mori Tower observation.",
      "Day 9: Food tour — izakaya crawl and sushi masterclass.",
      "Day 10: Departure."
    ],
    "best_time" => "March–May (cherry blossom) and September–November",
    "guides" => [
      ["name"=>"Hiroshi Tanaka","phone"=>"+81 90 1234 5678"],
      ["name"=>"Yumi Sato","phone"=>"+81 80 9876 5432"],
      ["name"=>"Kenji Nakamura","phone"=>"+81 70 2468 1357"]
    ]
  ],

  "Rome, Italy" => [
    "images" => ["rome1.jpg","rome2.jpg","rome3.jpg"],
    "intro" => "Rome — the Eternal City, full of ancient ruins, baroque fountains and fantastic Italian cuisine.",
    "itinerary" => [
      "Day 1: Arrive & evening piazza walk — Piazza Navona and Trevi Fountain.",
      "Day 2: Colosseum, Roman Forum & Palatine Hill (guided).",
      "Day 3: Vatican Museums, Sistine Chapel and St. Peter’s Basilica.",
      "Day 4: Trastevere exploration and local trattoria dinner.",
      "Day 5: Day trip to Tivoli (Villa d'Este & Hadrian’s Villa).",
      "Day 6: Borghese Gallery and gardens; Spanish Steps.",
      "Day 7: Cooking class: fresh pasta & gelato making.",
      "Day 8: Ostia Antica or Appian Way bicycle tour.",
      "Day 9: Market & shopping — Campo de' Fiori and Via del Corso.",
      "Day 10: Departure."
    ],
    "best_time" => "April–June and September–October",
    "guides" => [
      ["name"=>"Marco Rossi","phone"=>"+39 333 1234567"],
      ["name"=>"Giulia Bianchi","phone"=>"+39 333 7654321"],
      ["name"=>"Luca Romano","phone"=>"+39 335 9876543"]
    ]
  ],

  "Bali, Indonesia" => [
    "images" => ["bali1.jpg","bali2.jpg","bali3.jpg"],
    "intro" => "Bali — rice terraces, temples, spiritual retreats, world-class surf and relaxed island life.",
    "itinerary" => [
      "Day 1: Arrival in Denpasar → Transfer to Ubud. Evening local dance performance.",
      "Day 2: Ubud Monkey Forest, Ubud Palace & local markets.",
      "Day 3: Tegallalang rice terraces and coffee plantation visit.",
      "Day 4: Mount Batur sunrise trek & hot springs relaxation.",
      "Day 5: Transfer to Seminyak/Kuta — beach time and sunset.",
      "Day 6: Tanah Lot temple visit and coastal walks.",
      "Day 7: Nusa Penida day trip — Kelingking & Angel’s Billabong.",
      "Day 8: Cultural village visit and Balinese cooking class.",
      "Day 9: Spa day & beach leisure.",
      "Day 10: Departure."
    ],
    "best_time" => "April–October",
    "guides" => [
      ["name"=>"Wayan Putra","phone"=>"+62 812 3456 7890"],
      ["name"=>"Ketut Arta","phone"=>"+62 812 9876 5432"],
      ["name"=>"Made Dewi","phone"=>"+62 813 2468 1357"]
    ]
  ],

  "Sydney, Australia" => [
    "images" => ["sydney1.jpg","sydney2.jpg","sydney3.jpg"],
    "intro" => "Sydney — iconic harbour, beaches, outdoor lifestyle and a cosmopolitan food scene.",
    "itinerary" => [
      "Day 1: Arrival and Darling Harbour evening walk.",
      "Day 2: Sydney Opera House guided tour & Royal Botanic Garden.",
      "Day 3: Harbour Bridge walk/Climb and ferry to Manly Beach.",
      "Day 4: Bondi to Coogee coastal walk and beach time.",
      "Day 5: Blue Mountains day trip — Three Sisters & scenic rides.",
      "Day 6: Taronga Zoo & city museums.",
      "Day 7: Hunter Valley wine tour (day trip).",
      "Day 8: Free day: markets or Watsons Bay seafood lunch.",
      "Day 9: Coastal experiences — whale watching or surfing lesson (seasonal).",
      "Day 10: Departure."
    ],
    "best_time" => "September–November & March–May",
    "guides" => [
      ["name"=>"James Wilson","phone"=>"+61 412 345 678"],
      ["name"=>"Olivia Taylor","phone"=>"+61 413 987 654"],
      ["name"=>"Benjamin Davis","phone"=>"+61 414 222 333"]
    ]
  ],

  "Cape Town, South Africa" => [
    "images" => ["cape1.jpg","cape2.jpg","cape3.jpg"],
    "intro" => "Cape Town — majestic Table Mountain, Cape Point panoramas, wildlife, and Cape Winelands.",
    "itinerary" => [
      "Day 1: Arrival & V&A Waterfront evening.",
      "Day 2: Table Mountain cable car and city orientation.",
      "Day 3: Robben Island museum tour and historical sites.",
      "Day 4: Cape Peninsula drive to Cape Point and Boulders Beach penguins.",
      "Day 5: Stellenbosch wine tasting day trip.",
      "Day 6: Kirstenbosch Botanical Gardens & Constantia Valley.",
      "Day 7: Adventure day — shark cage (optional) or scenic hikes.",
      "Day 8: Wildlife day — safari near Garden Route (overnight optional).",
      "Day 9: Local markets, township cultural experience.",
      "Day 10: Departure."
    ],
    "best_time" => "March–May & September–November",
    "guides" => [
      ["name"=>"Thabo Mokoena","phone"=>"+27 82 123 4567"],
      ["name"=>"Lerato Dlamini","phone"=>"+27 82 987 6543"],
      ["name"=>"Sipho Ndlovu","phone"=>"+27 82 246 8101"]
    ]
  ],

  "Maldives" => [
    "images" => ["maldives1.jpg","maldives2.jpg","maldives3.jpg"],
    "intro" => "Maldives — turquoise lagoons, coral reefs and private overwater villas for ultimate relaxation.",
    "itinerary" => [
      "Day 1: Arrive Malé → speedboat/seaplane transfer to resort, check-in.",
      "Day 2: Intro snorkel trip & reef exploration.",
      "Day 3: Diving for beginners/advanced (guided).",
      "Day 4: Sandbank picnic & private island experience.",
      "Day 5: Local island cultural tour and market visit.",
      "Day 6: Sunset dolphin cruise.",
      "Day 7: Water sports day — kayaking, paddleboarding, jet-ski (optional).",
      "Day 8: Spa day and relaxation.",
      "Day 9: Malé city visit & souvenir shopping.",
      "Day 10: Departure."
    ],
    "best_time" => "November–April",
    "guides" => [
      ["name"=>"Ameen Rasheed","phone"=>"+960 7712345"],
      ["name"=>"Fathimath Ahmed","phone"=>"+960 7798765"],
      ["name"=>"Ibrahim Hassan","phone"=>"+960 7778889"]
    ]
  ],

  "Dubai, UAE" => [
    "images" => ["dubai1.jpg","dubai2.jpg","dubai3.jpg"],
    "intro" => "Dubai — futuristic skyline, lavish malls, desert adventures and modern Arabian hospitality.",
    "itinerary" => [
      "Day 1: Arrive & Dubai Marina evening walk.",
      "Day 2: Burj Khalifa (At The Top) & Dubai Mall Aquarium.",
      "Day 3: Desert safari with dune bashing, camel ride & BBQ dinner.",
      "Day 4: Palm Jumeirah and Atlantis Aquaventure waterpark.",
      "Day 5: Abu Dhabi day trip (Sheikh Zayed Grand Mosque & Louvre Abu Dhabi).",
      "Day 6: Old Dubai — Al Fahidi district, Dubai Museum & Gold/Spice Souk.",
      "Day 7: Miracle Garden / Global Village (seasonal).",
      "Day 8: Theme park day (IMG Worlds or Dubai Parks).",
      "Day 9: Beach day and luxury yacht cruise (optional).",
      "Day 10: Departure."
    ],
    "best_time" => "November–March",
    "guides" => [
      ["name"=>"Ahmed Al Mansoori","phone"=>"+971 50 123 4567"],
      ["name"=>"Fatima Khalid","phone"=>"+971 50 765 4321"],
      ["name"=>"Omar Hassan","phone"=>"+971 55 234 5678"]
    ]
  ],

  "Switzerland" => [
    "images" => ["swiss1.jpg","swiss2.jpg","swiss3.jpg"],
    "intro" => "Switzerland — snow-capped Alps, emerald lakes, scenic trains and pristine towns.",
    "itinerary" => [
      "Day 1: Arrival Zurich & city walk.",
      "Day 2: Lucerne city & Lake Lucerne cruise.",
      "Day 3: Mount Titlis or Pilatus excursion.",
      "Day 4: Interlaken — adventure sports or scenic hikes.",
      "Day 5: Jungfraujoch (Top of Europe) full-day trip.",
      "Day 6: Bern old town and local markets.",
      "Day 7: Zermatt & Matterhorn views (train journey).",
      "Day 8: Geneva & Lake Geneva promenade.",
      "Day 9: Chocolate factory visit and watchmaking experience.",
      "Day 10: Departure."
    ],
    "best_time" => "April–October (summer); December–February (skiing)",
    "guides" => [
      ["name"=>"Hans Müller","phone"=>"+41 79 123 4567"],
      ["name"=>"Anna Schmidt","phone"=>"+41 79 765 4321"],
      ["name"=>"Lukas Steiner","phone"=>"+41 79 222 3333"]
    ]
  ],

  "Singapore" => [
    "images" => ["singapore1.jpg","singapore2.jpg","singapore3.jpg"],
    "intro" => "Singapore — clean, modern city with futuristic gardens, great food and family attractions.",
    "itinerary" => [
      "Day 1: Arrival & Marina Bay Sands evening (light show).",
      "Day 2: Gardens by the Bay & OCBC Skyway.",
      "Day 3: Sentosa Island — Universal Studios & beaches.",
      "Day 4: Chinatown & Little India cultural walk.",
      "Day 5: Singapore Zoo & Night Safari.",
      "Day 6: Botanic Gardens & Orchard Road shopping.",
      "Day 7: Hawker centres food crawl & cooking demo.",
      "Day 8: Pulau Ubin day trip — nature and cycling.",
      "Day 9: Science Centre or ArtScience Museum.",
      "Day 10: Departure."
    ],
    "best_time" => "February–April (less rain) — year-round tropical climate",
    "guides" => [
      ["name"=>"Wei Ming","phone"=>"+65 8123 4567"],
      ["name"=>"Li Xiu Ying","phone"=>"+65 8123 9876"],
      ["name"=>"Tan Kai","phone"=>"+65 8123 0000"]
    ]
  ],

  "Cairo, Egypt" => [
    "images" => ["cairo1.jpg","cairo2.jpg","cairo3.jpg"],
    "intro" => "Cairo — the gateway to ancient Egypt with the Pyramids, Sphinx and Nile cruises.",
    "itinerary" => [
      "Day 1: Arrival & Nile dinner cruise (evening).",
      "Day 2: Pyramids of Giza and Sphinx (sunrise option).",
      "Day 3: Saqqara (Step Pyramid) & Memphis ancient ruins.",
      "Day 4: Egyptian Museum guided tour (Tutankhamun collection).",
      "Day 5: Khan El Khalili bazaar shopping and historic neighborhoods.",
      "Day 6: Alexandria day trip — Library, Citadel & Corniche.",
      "Day 7: Islamic Cairo monuments & Al-Azhar area.",
      "Day 8: Pharaonic village or optional hot-air balloon (Luxor if extended).",
      "Day 9: Relaxation & local culinary experiences.",
      "Day 10: Departure."
    ],
    "best_time" => "October–April",
    "guides" => [
      ["name"=>"Mohamed Ali","phone"=>"+20 100 1234567"],
      ["name"=>"Aisha Hassan","phone"=>"+20 100 7654321"],
      ["name"=>"Omar Farouk","phone"=>"+20 100 2468101"]
    ]
  ]

];

// ===================
// Validate 'place' parameter (exact match expected)
// ===================
$place = $_GET['place'] ?? '';
// The user may pass encoded names, we try to match case-insensitively:
$foundKey = null;
foreach ($details as $k => $v) {
    if (strcasecmp($k, $place) === 0) { $foundKey = $k; break; }
}
if ($foundKey === null) {
    // also try if they used lowercase keys like "paris" or spaces normalized
    foreach ($details as $k => $v) {
        if (strcasecmp(str_replace(' ', '', $k), str_replace(' ', '', $place)) === 0) { $foundKey = $k; break; }
    }
}

if ($foundKey === null) {
    // Not found: show friendly message with available options
    http_response_code(404);
    echo "<!doctype html><html><head><meta charset='utf-8'><title>Package not found</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'></head><body class='bg-light text-dark'>";
    echo "<div class='container py-5'><h2 class='text-danger'>Package not found</h2>";
    echo "<p>We couldn't find the selected package. Available packages:</p><ul>";
    foreach (array_keys($details) as $available) {
        echo "<li>" . htmlspecialchars($available) . "</li>";
    }
    echo "</ul><a href='packages.php' class='btn btn-primary'>Back to Packages</a></div></body></html>";
    exit;
}

$info = $details[$foundKey];

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($foundKey); ?> — GlobeTrek Holidays</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f8f9fa; }
    .carousel-item img { height: 420px; object-fit: cover; }
    .guide-phone { font-weight:700; color:#0d6efd; }
    #pillsOverlay { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:9999; overflow:auto; padding:40px 20px; }
    #pillsOverlay .card { max-width:520px; margin:auto; }
  </style>
</head>
<body>

<div class="container my-4">
  <a href="packages.php" class="btn btn-outline-secondary mb-3">&larr; Back to Packages</a>

  <h1 class="mb-3"><?php echo htmlspecialchars($foundKey); ?></h1>
  <p class="lead"><?php echo htmlspecialchars($info['intro']); ?></p>

  <!-- Carousel -->
  <div id="carouselExampleIndicators" class="carousel slide mb-4">
    <div class="carousel-indicators">
      <?php foreach($info['images'] as $i => $img): ?>
        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="<?php echo $i; ?>" <?php if ($i===0) echo 'class="active" aria-current="true"'; ?> aria-label="Slide <?php echo $i+1; ?>"></button>
      <?php endforeach; ?>
    </div>
    <div class="carousel-inner shadow-sm rounded">
      <?php foreach($info['images'] as $i => $img): ?>
        <div class="carousel-item <?php if ($i===0) echo 'active'; ?>">
          <img src="<?php echo htmlspecialchars($img); ?>" class="d-block w-100" alt="<?php echo htmlspecialchars($foundKey) . ' image ' . ($i+1); ?>">
        </div>
      <?php endforeach; ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>

  <!-- Itinerary -->
  <div class="row">
    <div class="col-lg-8">
      <h4>10-Day Itinerary</h4>
      <ol class="list-group list-group-numbered mb-4">
        <?php foreach($info['itinerary'] as $day): ?>
          <li class="list-group-item"><?php echo htmlspecialchars($day); ?></li>
        <?php endforeach; ?>
      </ol>

      <p><strong>Best time to visit:</strong> <?php echo htmlspecialchars($info['best_time']); ?></p>
    </div>

<!-- Booking form -->
<div class="card shadow-sm">
  <div class="card-body">
    <h5 class="card-title">Book This Package</h5>
    <form id="bookingForm" method="post" class="needs-validation" novalidate>
      <input type="hidden" name="place" value="<?php echo htmlspecialchars($foundKey); ?>">

      <!-- Hidden default guide (first one in the list) -->
      <input type="hidden" name="guide" value="<?php echo htmlspecialchars($info['guides'][0]['name']); ?>">

      <div class="mb-3">
        <label for="travelers" class="form-label">Number of Travelers</label>
        <input type="number" name="travelers" id="travelers" class="form-control" min="1" required>
        <div class="invalid-feedback">Enter number of travellers.</div>
      </div>

      <div class="mb-3">
        <label for="start_date" class="form-label">Preferred Start Date</label>
        <input type="date" name="start_date" id="start_date" class="form-control" required>
        <div class="invalid-feedback">Please choose a start date.</div>
      </div>

      <button type="submit" class="btn btn-outline-primary mb-3 w-100">Confirm Booking</button>
    </form>
  </div>
</div>


<!-- Login/Register overlay shown when user is not logged-in -->
<div id="pillsOverlay" aria-hidden="true">
  <div class="card p-4">
    <ul class="nav nav-pills nav-justified mb-3" id="ex1" role="tablist">
      <li class="nav-item" role="presentation">
        <a class="nav-link active" id="tab-login" href="#pills-login" role="tab">Login</a>
      </li>
      <li class="nav-item" role="presentation">
        <a class="nav-link" id="tab-register" href="#pills-register" role="tab">Register</a>
      </li>
    </ul>

    <div class="tab-content">
      <!-- LOGIN -->
      <div class="tab-pane fade show active" id="pills-login" role="tabpanel">
        <form method="post" action="login.php" class="p-3 bg-light rounded shadow-sm" style="max-width:420px; margin:auto;">
          <h4 class="mb-3 text-center">Login</h4>
          <div class="mb-2">
            <label class="form-label">Email or Username</label>
            <input type="text" name="email" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
      </div>

           <!-- REGISTER -->
      <div class="tab-pane fade" id="pills-register" role="tabpanel">
        <form method="post" action="signup.php" class="p-4 bg-light rounded shadow" style="max-width: 400px; margin:auto;">
          <h3 class="mb-4 text-center">Register</h3>
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control" placeholder="Choose a username" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Enter a password" required>
          </div>
          <button type="submit" class="btn btn-unique w-100 mb-2">Register</button>
        </form>
      </div>
    </div>
    

    <button id="closePillsBtn" class="btn btn-danger mt-3 w-100">Close</button>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Form validation bootstrap style
(function () {
  'use strict'
  const form = document.getElementById('bookingForm')
  form.addEventListener('submit', function (event) {

    // client-side validation
    if (!form.checkValidity()) {
      event.preventDefault()
      event.stopPropagation()
      form.classList.add('was-validated')
      return
    }

    // If user not logged in, stop and show overlay
    <?php if (!isset($_SESSION['id'])): ?>
      event.preventDefault()
      document.getElementById('pillsOverlay').style.display = 'block'
      document.getElementById('pillsOverlay').scrollIntoView({behavior:'smooth'})
      return
    <?php else: ?>
      // logged in -> set action to action_page.php and allow submit
      form.action = 'action_page.php'
    <?php endif; ?>

  }, false)
})();

// Close overlay
document.getElementById('closePillsBtn').addEventListener('click', function(){
  document.getElementById('pillsOverlay').style.display = 'none';
});

// Tab switching links in overlay
document.querySelectorAll('#ex1 .nav-link').forEach(link => {
  link.addEventListener('click', function(e){
    e.preventDefault();
    document.querySelectorAll('#ex1 .nav-link').forEach(l => l.classList.remove('active'));
    this.classList.add('active');
    document.querySelectorAll('.tab-pane').forEach(tp => tp.classList.remove('show','active'));
    const target = document.querySelector(this.getAttribute('href'));
    target.classList.add('show','active');
  });
});
</script>
</body>
</html>
