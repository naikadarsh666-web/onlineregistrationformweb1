<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Registration | Student Portal</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="script.js" defer></script>
</head>
<body>
  <header class="header">
    <div class="logo">SR<span>.</span></div>
    <div class="header-label">STUDENT REGISTRATION PORTAL</div>
  </header>

  <main class="container">
    <section class="intro">
      <p class="eyebrow">ONLINE APPLICATION</p>
      <h1>Student <span>Registration</span></h1>
      <p>Complete the form below to submit your application. Please review your details before submitting.</p>
    </section>

    <form id="registrationForm" action="submit.php" method="POST">
      <div class="form-section">
        <h2>Personal Details</h2>
        <div class="form-grid">
          <div class="field">
            <label for="fullName">Full Name *</label>
            <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required>
          </div>
          <div class="field">
            <label for="dob">Date of Birth *</label>
            <input type="date" id="dob" name="dob" required>
          </div>
          <div class="field">
            <label for="gender">Gender *</label>
            <select id="gender" name="gender" required>
              <option value="">Select gender</option>
              <option>Male</option><option>Female</option><option>Other</option><option>Prefer not to say</option>
            </select>
          </div>
          <div class="field">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" placeholder="name@example.com" required>
          </div>
          <div class="field">
            <label for="phone">Mobile Number *</label>
            <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" maxlength="10" placeholder="10-digit mobile number" required>
          </div>
          <div class="field">
            <label for="address">Address *</label>
            <input type="text" id="address" name="address" placeholder="City, State" required>
          </div>
        </div>
      </div>

      <div class="form-section">
        <h2>Academic Details</h2>
        <div class="form-grid">
          <div class="field">
            <label for="course">Course Applying For *</label>
            <select id="course" name="course" required>
              <option value="">Select course</option>
              <option>B.E. Computer Science</option>
              <option>B.E. Information Science</option>
              <option>B.E. Electronics and Communication</option>
              <option>BCA</option><option>MCA</option><option>Other</option>
            </select>
          </div>
          <div class="field">
            <label for="qualification">Previous Qualification *</label>
            <select id="qualification" name="qualification" required>
              <option value="">Select qualification</option>
              <option>SSLC / 10th</option><option>PUC / 12th</option><option>Diploma</option><option>Undergraduate</option><option>Other</option>
            </select>
          </div>
          <div class="field">
            <label for="institution">Previous Institution *</label>
            <input type="text" id="institution" name="institution" placeholder="School / College name" required>
          </div>
          <div class="field">
            <label for="percentage">Percentage / CGPA *</label>
            <input type="number" id="percentage" name="percentage" min="0" max="100" step="0.01" placeholder="Enter score (percentage)" required>
          </div>
        </div>
      </div>

      <div class="form-section">
        <h2>Additional Information</h2>
        <div class="field">
          <label for="message">Why are you applying? (Optional)</label>
          <textarea id="message" name="message" rows="4" placeholder="Write a short note..."></textarea>
        </div>
        <label class="check-row"><input type="checkbox" id="declaration" name="declaration" value="yes" required> I confirm that the information provided is accurate to the best of my knowledge. *</label>
      </div>

      <div class="form-actions">
        <button type="reset" class="btn light">Clear Form</button>
        <button type="submit" class="btn primary">Submit Application <span>→</span></button>
      </div>
      <p class="form-note">Fields marked with * are required. This is a sample academic registration application.</p>
    </form>
  </main>
  <footer>© 2026 Student Registration Portal · Academic Web Application</footer>
</body>
</html>
