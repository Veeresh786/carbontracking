<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>About Us | Carbon Tracker</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
  <style>
    .about-hero {
      background: linear-gradient(135deg, #eaf7e6 0%, #d4e8d0 100%);
      padding: 4rem 2rem;
      text-align: center;
      border-radius: 2rem;
      margin: 2rem auto;
      max-width: 1280px;
    }
    .about-hero h1 { font-size: 2.8rem; font-weight: 700; color: #1e3a2f; margin-bottom: 1rem; }
    .about-hero .tagline { font-size: 1.2rem; color: #2d5a3b; max-width: 700px; margin: 0 auto; }
    .mission-section { max-width: 1280px; margin: 3rem auto; padding: 0 2rem; display: flex; flex-wrap: wrap; gap: 3rem; align-items: center; }
    .mission-text { flex: 1; min-width: 280px; }
    .mission-text h2 { font-size: 2rem; margin-bottom: 1.5rem; color: #1e293b; }
    .mission-text p { font-size: 1.05rem; line-height: 1.6; color: #334155; margin-bottom: 1.2rem; }
    .mission-icon { flex: 0.5; text-align: center; font-size: 8rem; color: #2b9348; }
    .values-grid { background: #f8fafc; padding: 3rem 2rem; text-align: center; border-radius: 2rem; max-width: 1280px; margin: 2rem auto; }
    .values-grid h2 { font-size: 2rem; margin-bottom: 2rem; }
    .value-cards { display: flex; flex-wrap: wrap; gap: 2rem; justify-content: center; }
    .value-card { background: white; padding: 2rem; border-radius: 1.5rem; width: 260px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; transition: transform 0.2s; }
    .value-card:hover { transform: translateY(-5px); }
    .value-card i { font-size: 2.5rem; color: #2b9348; margin-bottom: 1rem; }
    .value-card h3 { margin-bottom: 0.75rem; }
    .team-section { max-width: 1280px; margin: 3rem auto; padding: 0 2rem; text-align: center; }
    .team-grid { display: flex; flex-wrap: wrap; gap: 2rem; justify-content: center; margin-top: 2rem; }
    .team-member { background: white; border-radius: 1.5rem; padding: 1.5rem; width: 220px; text-align: center; border: 1px solid #eef2ff; }
    .team-member i { font-size: 3.5rem; color: #2b9348; background: #e9f5eb; padding: 1rem; border-radius: 100%; margin-bottom: 1rem; }
    .cta-about { background: #1e293b; color: white; text-align: center; padding: 3rem; border-radius: 2rem; max-width: 1280px; margin: 3rem auto; }
    .cta-about .btn-primary { background: #2b9348; color: white; text-decoration: none; padding: 0.75rem 1.8rem; border-radius: 40px; display: inline-block; margin-top: 1rem; }
    @media (max-width: 768px) { .about-hero h1 { font-size: 2rem; } .mission-icon { font-size: 4rem; } }
  </style>
</head>
<body>
  <nav class="navbar">
    <div class="nav-container">
      <div class="logo"><i class="fas fa-leaf"></i> Carbon<span>Tracker</span></div>
      <ul class="nav-links" id="navLinks">
        <li><a href="index.php">Home</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="data-entry.php">Log Data</a></li>
        <li><a href="reports.php">Reports</a></li>
        <li><a href="goals.php">Goals</a></li>
        <li><a href="about.php" class="active">About</a></li>
        <li id="authNav"><a href="login.php" class="btn-outline-nav"><?php echo isLoggedIn() ? $_SESSION['username'] : 'Login'; ?></a></li>
      </ul>
      <div class="mobile-menu" id="mobileMenu"><i class="fas fa-bars"></i></div>
    </div>
  </nav>
  <main>
    <div class="about-hero">
      <h1>Our mission is <span class="accent">climate action</span></h1>
      <p class="tagline">We believe that understanding your carbon footprint is the first step toward a sustainable future.</p>
    </div>
    <div class="mission-section">
      <div class="mission-text">
        <h2>🌱 Why we built Carbon Tracker</h2>
        <p>In a world where climate data feels overwhelming, we created a simple, intuitive way for individuals to track their environmental impact.</p>
        <p>Carbon Tracker started as a small project to help people see the direct effect of daily choices: from switching off lights to choosing public transport.</p>
        <p><strong>Our promise:</strong> Your data is stored securely. We're committed to helping you reduce your carbon footprint.</p>
      </div>
      <div class="mission-icon"><i class="fas fa-globe-asia"></i></div>
    </div>
    <div class="values-grid">
      <h2>Our core values</h2>
      <div class="value-cards">
        <div class="value-card"><i class="fas fa-shield-alt"></i><h3>Security First</h3><p>Your data is protected with secure database storage.</p></div>
        <div class="value-card"><i class="fas fa-chart-line"></i><h3>Actionable Insights</h3><p>We turn numbers into clear charts and personalized goals.</p></div>
        <div class="value-card"><i class="fas fa-hand-holding-heart"></i><h3>Community Driven</h3><p>Built with feedback from real users.</p></div>
        <div class="value-card"><i class="fas fa-leaf"></i><h3>Science-Based</h3><p>Emission factors derived from trusted sources like EPA and DEFRA.</p></div>
      </div>
    </div>
    <div class="team-section">
      <h2><i class="fas fa-users"></i> Behind the code</h2>
      <div class="team-grid">
        <div class="team-member"><i class="fas fa-user-astronaut"></i><h4>Alex Rivera</h4><div class="role">Founder & Climate Lead</div></div>
        <div class="team-member"><i class="fas fa-chart-pie"></i><h4>Jamie Lin</h4><div class="role">Data Scientist</div></div>
        <div class="team-member"><i class="fas fa-mobile-alt"></i><h4>Taylor Chen</h4><div class="role">UX & Design</div></div>
        <div class="team-member"><i class="fas fa-tree"></i><h4>Samira Kapoor</h4><div class="role">Sustainability Advisor</div></div>
      </div>
    </div>
    <div class="cta-about">
      <h3>Ready to start your carbon journey?</h3>
      <p>Join users who are taking control of their footprint — one log at a time.</p>
      <a href="signup.php" class="btn-primary">Get started for free →</a>
    </div>
  </main>
  <footer><div class="footer-content"><p>🌱 Carbon Tracker — Act for climate, one step at a time.</p></div></footer>
  <script src="js/app.js"></script>
</body>
</html>