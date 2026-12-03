<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Alumni Tracker Form</title>
  <link href="https://fonts.googleapis.com/css2?family=Marcellus&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" crossorigin="anonymous"/>
  <link rel="stylesheet" href="form.css">
</head>
<body>

<div class="form-container">
  <div class="form-intro">
    <h2>Happy Serving U!</h2>
    <p>Please fill out the information below.</p>
  </div>

  <div class="form-section-wrapper">
    <div class="form-section-border">
      <div class="form-section">
        <form action="process_forms.php" method="POST" id="alumniForm">
          <div class="form-group">
            <label>Complete Name:</label>
            <div class="full-name-row">
              <div class="name-box">
                <input type="text" name="last_name" placeholder="Last Name" required>
              </div>
              <div class="name-box">
                <input type="text" name="first_name" placeholder="First Name" required>
              </div>
              <div class="name-box">
                <input type="text" name="middle_name" placeholder="Middle Name" required>
              </div>
            </div>
          </div>

          <label for="sex">Sex:</label>
          <select id="sex" name="sex" required>
            <option value="">-- Select Sex --</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
          </select>

          <label for="birthdate">Birthdate:</label>
          <input type="date" id="birthdate" name="birthdate" required>

          <label for="age">Age:</label>
          <input type="number" id="age" name="age" placeholder="Enter your age" min="18" max="80" required>
          <small id="ageNote" style="color: white; display: none;">Age must be between 18 and 80.</small>

          <label for="home_address">Home Address:</label>
          <input type="home_address" id="home_address" name="home_address" placeholder="Enter your home address" required>

          <label for="contact_number">Contact Number:</label>
          <input type="tel" id="contact_number" name="contact_number" placeholder="Enter your contact number" required>

          <label for="email">Email Address:</label>
          <input type="email" id="email" name="email" placeholder="Enter your email address" required>

          <label for="school_year_graduated">Year Graduated in HSU:</label>
          <select id="school_year_graduated" name="school_year_graduated" required>
          <option value="">-- Select Year Graduated in HSU --</option> 
          <option value="S.Y 2011-2012">S.Y 2011-2012</option>
          <option value="S.Y 2012-2013">S.Y 2012-2013</option>
          <option value="S.Y 2013-2014">S.Y 2013-2014</option>
          <option value="S.Y 2014-2015">S.Y 2014-2015</option>
          <option value="S.Y 2015-2016">S.Y 2015-2016</option>
          <option value="S.Y 2016-2017">S.Y 2016-2017</option>
          <option value="S.Y 2017-2018">S.Y 2017-2018</option>
          <option value="S.Y 2018-2019">S.Y 2018-2019</option>
          <option value="S.Y 2019-2020">S.Y 2019-2020</option>
          <option value="S.Y 2020-2021">S.Y 2020-2021</option>
          <option value="S.Y 2021-2022">S.Y 2021-2022</option>
          <option value="S.Y 2022-2023">S.Y 2022-2023</option>
          <option value="S.Y 2023-2024">S.Y 2023-2024</option>
          <option value="S.Y 2024-2025">S.Y 2024-2025</option>
          <option value="S.Y 2025-2026">S.Y 2025-2026</option>
          <option value="S.Y 2026-2027">S.Y 2026-2027</option>
          <option value="S.Y 2027-2028">S.Y 2027-2028</option>
          <option value="S.Y 2028-2029">S.Y 2028-2029</option>
          <option value="S.Y 2029-2030">S.Y 2029-2030</option>
        </select>

        <label for="track">Track:</label>
        <select id="track" name="track" required>
          <option value="">-- Select Track --</option> 
          <option value="Academic Track">Academic Track</option>
          <option value="Technical Vocational Track">Technical Vocational Track</option>
          <option value="Sports Track">Sports Track</option>
          <option value="Arts and Design Track">Arts and Design Track</option>
          <option value="Technical Professional Track">Technical Professional Track</option>
        </select>

        <label for="strand">Strand:</label>
        <input type="text" id="strand" name="strand" placeholder="Enter your strand" required>
        <span class="error-message"></span>

        <label for="school">School Currently Enrolled:</label>
        <input type="text" id="school" name="school" placeholder="Enter N/A if not applicable" required>
        <span class="error-message"></span>

        <label for="course">College Course:</label>
        <input type="text" id="course" name="course" placeholder="Enter N/A if not applicable" required>
        <span class="error-message"></span>

        <label for="college_level">College Level:</label>
        <select id="college_level" name="college_level" required>
          <option value="">-- Select College Level --</option> 
          <option value="1st year college">1st Year College</option>
          <option value="2nd year college">2nd Year College</option>
          <option value="3rd year college">3rd Year College</option>
          <option value="4th year college">4th Year College</option>
          <option value="N/A">N/A</option>
        </select>

        <!-- E-Signature -->
<label for="signature">E-Signature:</label>
<canvas id="signature-pad" width="500" height="250" style="border:1px solid #ccc; background-color: white;"></canvas>
<br>
<button type="button" onclick="clearSignature()">Clear Signature</button>
<input type="hidden" name="signature" id="signature-input">

        <div class="form-navigation">
            <button type="button" onclick="window.location.href='login1.php'">Back</button>
            <button type="submit" id="nextBtn" disabled>Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>

// BIRTHDATE
const birthdateInput = document.getElementById('birthdate');
const ageInput = document.getElementById('age');
const contactInput = document.getElementById('contact_number');
const nextBtn = document.getElementById('nextBtn');
const ageNote = document.getElementById('ageNote');
const form = document.getElementById('alumniForm');

// CALCULATE AGE
function calculateAge(birthdate) {
    const birthDate = new Date(birthdate);
    const today = new Date();
    let age = today.getFullYear() - birthDate.getFullYear();
    const m = today.getMonth() - birthDate.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    return age;
}

// REQUIRED FIELDS
function validateForm() {
    const requiredFields = form.querySelectorAll('[required]');
    let valid = true;

    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            valid = false;
        }
    });

    const age = parseInt(ageInput.value);
    if (isNaN(age) || age < 18 || age > 80) {
        valid = false;
        ageNote.style.display = 'inline';
    } else {
        ageNote.style.display = 'none';
    }

    nextBtn.disabled = !valid;
}

// BIRTHDATE TO AGE
birthdateInput.addEventListener('input', function () {
    const age = calculateAge(this.value);
    ageInput.value = age;
    validateForm();
});

// VALIDATE ON INPUT
form.querySelectorAll('[required]').forEach(field => {
    field.addEventListener('input', validateForm);
});

// RESTRICTION TO NUMBERS ONLY
function restrictToNumbers(e) {
    const isAllowedKey = ['Backspace', 'ArrowLeft', 'ArrowRight', 'Tab', 'Delete'].includes(e.key);
    if (!/^\d$/.test(e.key) && !isAllowedKey) {
        e.preventDefault();
        alert("Please enter numbers only.");
    }
}

function preventInvalidPaste(e) {
    const pasted = e.clipboardData.getData('text');
    if (!/^\d+$/.test(pasted)) {
        e.preventDefault();
        alert("Only numbers are allowed.");
    }
}

[ageInput, contactInput].forEach(input => {
    input.addEventListener('keypress', restrictToNumbers);
    input.addEventListener('paste', preventInvalidPaste);
});

// E-SIGNATURE
const canvas = document.getElementById('signature-pad');
const ctx    = canvas.getContext('2d');
let drawing  = false;

canvas.style.touchAction = 'none';

ctx.lineWidth = 2;
ctx.lineCap   = 'round';
ctx.lineJoin  = 'round';
ctx.strokeStyle = '#000';

canvas.addEventListener('pointerdown', e => {
  drawing = true;
  ctx.beginPath();
  ctx.moveTo(e.offsetX, e.offsetY);
});

canvas.addEventListener('pointermove', e => {
  if (!drawing) return;
  ctx.lineTo(e.offsetX, e.offsetY);
  ctx.stroke();
});

['pointerup', 'pointerout', 'pointercancel'].forEach(evt =>
  canvas.addEventListener(evt, () => drawing = false)
);

function clearSignature() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);
}

document.getElementById('alumniForm').addEventListener('submit', function(e) {
  document.getElementById('signature-input').value = canvas.toDataURL();
});
</script>

</body>
</html>