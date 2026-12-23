<?php
// Student Registration Form - Sidebar Layout
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration Portal</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <div class="brand">
      <div class="brand-mark">S</div>
      <div><strong>STUDENT</strong><span>PORTAL</span></div>
    </div>
    <div class="side-label">WORKSPACE</div>
    <nav>
      <a class="nav-item active" href="#registration"><span class="nav-icon">▦</span> Registration</a>
      <a class="nav-item" href="#personal"><span class="nav-icon">♙</span> Personal Details</a>
      <a class="nav-item" href="#academic"><span class="nav-icon">▤</span> Academic Details</a>
    </nav>
    <div class="sidebar-bottom">
      <div class="help-icon">?</div>
      <div><strong>Need help?</strong><span>Contact your administrator</span></div>
    </div>
  </aside>

  <main class="main-content" id="registration">
    <header class="topbar">
      <div class="breadcrumb">Workspace <span>/</span> Student Registration</div>
      <div class="profile"><div class="profile-avatar">ST</div><div><strong>Student Portal</strong><span>Registration Form</span></div></div>
    </header>

    <section class="page-heading">
      <div>
        <p class="eyebrow">ACADEMIC SERVICES</p>
        <h1>Student Registration</h1>
        <p class="subtitle">Enter your information below to complete your registration.</p>
      </div>
      <div class="step-chip"><span class="step-dot"></span> New Registration</div>
    </section>

    <form id="studentForm" action="process.php" method="POST" novalidate>
      <section class="form-card" id="personal">
        <div class="section-heading">
          <div class="section-icon">01</div>
          <div><h2>Personal Information</h2><p>Tell us a little about yourself.</p></div>
        </div>
        <div class="form-grid">
          <div class="field full"><label for="student_name">Student Name <b>*</b></label><input id="student_name" name="student_name" type="text" placeholder="Enter your full name" required></div>
          <div class="field"><label for="usn">USN <b>*</b></label><input id="usn" name="usn" type="text" placeholder="e.g. 1AB23CS001" required></div>
          <div class="field"><label for="dob">Date of Birth <b>*</b></label><input id="dob" name="dob" type="date" required></div>
          <div class="field"><label for="gender">Gender <b>*</b></label><select id="gender" name="gender" required><option value="">Select gender</option><option>Male</option><option>Female</option><option>Other</option></select></div>
          <div class="field"><label for="email">Email Address <b>*</b></label><input id="email" name="email" type="email" placeholder="name@example.com" required></div>
          <div class="field"><label for="mobile">Mobile Number <b>*</b></label><input id="mobile" name="mobile" type="tel" maxlength="10" placeholder="10-digit mobile number" required></div>
          <div class="field full"><label for="address">Residential Address <b>*</b></label><textarea id="address" name="address" rows="3" placeholder="Enter your complete address" required></textarea></div>
        </div>
      </section>

      <section class="form-card" id="academic">
        <div class="section-heading">
          <div class="section-icon">02</div>
          <div><h2>Academic Information</h2><p>Provide your current course details.</p></div>
        </div>
        <div class="form-grid">
          <div class="field"><label for="course">Course <b>*</b></label><select id="course" name="course" required><option value="">Select course</option><option>CSE</option><option>AIML</option><option>ECE</option><option>ISE</option></select></div>
          <div class="field"><label for="semester">Semester <b>*</b></label><select id="semester" name="semester" required><option value="">Select semester</option><?php for($i=1;$i<=8;$i++){ echo "<option>{$i}"; $suffix=($i==1?"st":($i==2?"nd":($i==3?"rd":"th"))); echo $suffix."</option>"; } ?></select></div>
        </div>
      </section>

      <div class="form-footer">
        <p><span>*</span> Required fields must be completed.</p>
        <div class="actions"><button type="reset" class="btn-reset">Reset Form</button><button type="submit" class="btn-submit">Submit Registration <span>→</span></button></div>
      </div>
      <p id="formMessage" class="form-message" role="alert"></p>
    </form>
    <footer>© 2026 Student Portal <span>•</span> Student Registration System</footer>
  </main>
</div>
<script src="script.js"></script>
</body>
</html>
