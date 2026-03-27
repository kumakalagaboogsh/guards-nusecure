<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Visitor - SVMS Guard</title>
  <meta name="description" content="Register visitors with destination, phone, and visit reason before generating a QR ticket.">
  <link href="../css/main.css" rel="stylesheet">
  <style>
    :root {
      --blue: #35408f;
      --blue-2: #4a5299;
      --page: #f0f2f7;
      --card: #ffffff;
      --line: #d6d9e3;
      --text: #161616;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: "Inter", "Segoe UI", Arial, sans-serif;
      background: var(--page);
      color: var(--text);
    }

    .app {
      min-height: 100vh;
      display: flex;
    }

 .sidebar {
      width: 252px;
      background: linear-gradient(180deg, #31459f 0%, #2a367d 100%);
      color: #eef1ff;
      padding: 24px 14px 18px;
      display: flex;
      flex-direction: column;
      gap: 20px;
      box-shadow: 6px 0 30px rgba(23, 37, 84, 0.24);
      z-index: 5;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 0 10px;
    }

    .brand-mark {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: #f8fbff;
      display: grid;
      place-items: center;
      box-shadow: 0 10px 14px rgba(14, 30, 86, 0.15);
    }

    .brand-mark img {
      width: 30px;
      height: 30px;
      object-fit: contain;
    }

    .brand h1 {
      margin: 0;
      font-size: 25px;
      line-height: 1;
      font-weight: 800;
      letter-spacing: -0.5px;
    }

    .brand p {
      margin: 4px 0 0;
      font-size: 11px;
      color: #bdc8f5;
    }

    .nav {
      display: grid;
      gap: 6px;
    }

    .nav-item {
      border: 1px solid transparent;
      border-radius: 12px;
      color: #cad3fb;
      background: transparent;
      padding: 12px 14px;
      display: flex;
      align-items: center;
      gap: 10px;
      font: inherit;
      font-size: 15px;
      font-weight: 600;
      text-align: left;
      cursor: pointer;
      transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
    }

    .nav-item:hover {
      border-color: rgba(255, 255, 255, 0.22);
      background: rgba(255, 255, 255, 0.14);
      color: #ffffff;
      transform: translateX(2px);
    }

    .nav-item.active {
      color: #ffffff;
      border-color: rgba(255, 255, 255, 0.34);
      background: rgba(255, 255, 255, 0.18);
    }

    .sidebar-footer {
      margin-top: auto;
      border-top: 1px solid rgba(255, 255, 255, 0.2);
      padding: 14px 10px 0;
    }

    .officer {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 12px;
    }

    .logout {
      border: 0;
      border-radius: 14px;
      background: #d9d9d9;
      color: #ff0000;
      font-weight: 700;
      font-size: 13px;
      padding: 8px 14px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      cursor: pointer;
    }

    .main {
      flex: 1;
      padding: 24px 28px;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 20px;
    }

    .header h2 {
      margin: 0;
      font-size: 52px;
      line-height: 1;
      font-weight: 700;
    }

    .step-box {
      text-align: right;
      font-size: 14px;
      line-height: 1.3;
    }

    .step-box strong { display: block; font-size: 18px; font-weight: 500; }

    .layout-grid {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 360px;
      gap: 24px;
      align-items: start;
    }

    .card {
      background: var(--card);
      border: 1px solid var(--line);
      border-radius: 16px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
      padding: 18px;
    }

    .card + .card { margin-top: 16px; }

    .visitor-card h3,
    .field-card label,
    .reason-card label {
      display: block;
      margin: 0 0 10px;
      font-size: 16px;
      color: #4b5563;
    }

    .visitor-row {
      display: flex;
      align-items: center;
      gap: 18px;
      background: #f5f6fa;
      border-radius: 14px;
      padding: 14px;
    }

    .visitor-row img {
      width: 110px;
      height: 110px;
      border-radius: 18px;
      object-fit: cover;
    }

    .name-label, .id-label { margin: 0; font-size: 14px; color: #6b7280; }
    .name-value, .id-value { margin: 2px 0 10px; font-size: 31px; font-weight: 600; color: #0f172a; line-height: 1.1; }

    .field-card select,
    .field-card input,
    .reason-card textarea {
      width: 100%;
      border: 1px solid #b8c0d1;
      border-radius: 10px;
      padding: 12px 14px;
      font-size: 16px;
      outline: none;
      background: #fff;
    }

    .reason-card textarea { min-height: 120px; resize: vertical; }

    .field-card select:focus,
    .field-card input:focus,
    .reason-card textarea:focus {
      border-color: #35408f;
      box-shadow: 0 0 0 3px rgba(53, 64, 143, 0.15);
    }

    .side-card {
      background: #eef3ff;
      border: 1px solid #c9daf8;
      border-radius: 16px;
      padding: 16px;
    }

    .side-card + .side-card { margin-top: 14px; }

    .side-card h4 {
      margin: 0 0 10px;
      font-size: 18px;
      color: #1d4d93;
    }

    .side-card p,
    .side-card li {
      margin: 0;
      font-size: 14px;
      color: #2e5ea8;
      line-height: 1.45;
    }

    .side-card ul { margin: 0; padding-left: 20px; }
    .side-card li + li { margin-top: 6px; }

    .actions {
      margin-top: 18px;
      display: flex;
      justify-content: flex-end;
    }

    .actions button {
      border: 0;
      border-radius: 12px;
      background: var(--blue);
      color: #fff;
      font-size: 17px;
      font-weight: 700;
      padding: 14px 24px;
      cursor: pointer;
    }

    .actions button:hover { background: #2c3578; }

    @media (max-width: 1200px) {
      .header h2 { font-size: 40px; }
      .name-value, .id-value { font-size: 24px; }
    }

    @media (max-width: 1023px) {
      .app { flex-direction: column; }
      .sidebar { width: 100%; }
      .main { padding: 18px 14px; }
      .layout-grid { grid-template-columns: 1fr; }
      .header { flex-direction: column; gap: 10px; }
      .step-box { text-align: left; }
      .visitor-row { flex-direction: column; align-items: flex-start; }
      .actions { justify-content: stretch; }
      .actions button { width: 100%; }
    }
  </style>
</head>
<body>
  <div class="app">
    <aside class="sidebar" aria-label="Main navigation">
      <div class="brand">
        <div class="brand-mark" aria-hidden="true">
          <img src="/assets/images/img_image_1.png" alt="NU Logo">
        </div>
        <div>
          <h1>SVMS Guard</h1>
          <p>Smart Visitor Monitoring</p>
        </div>
      </div>

      <nav class="nav" role="navigation" aria-label="Main navigation menu">
        <button type="button"  class="nav-item"><img src="/assets/images/img_grid_white_a700.svg" alt="Dashboard"><span>Dashboard</span></button>
        <button type="button"  class="nav-item active" aria-current="page"><img src="/assets/images/img_material_symbol.svg" alt="Register Visitor"><span>Register Visitor</span></button>
        <button type="button"  class="nav-item"><img src="/assets/images/img_clarity_qr_code_line.svg" alt="Exit Scan"><span>Exit Scan</span></button>
        <button type="button"  class="nav-item"><img src="/assets/images/img_fluent_alert_16_filled.svg" alt="Active Alerts"><span>Active Alerts</span></button>
      </nav>

      <div class="sidebar-footer">
        <div class="officer"><img src="../assets/images/img_clarity_avatar_solid.svg" alt="Officer">Officer Martinez</div>
        <button class="logout" type="button"><img src="../assets/images/img_log_out.svg" alt="Logout">Logout</button>
      </div>
    </aside>

    <main class="main">
      <header class="header">
        <h2>Register Visitor</h2>
        <div class="step-box">
          <strong>Visitor Information</strong>
          <span>Step 3 of 3</span>
        </div>
      </header>

      <div class="layout-grid">
        <section>
          <article class="card visitor-card">
            <h3>Visitor Details (Auto-filled)</h3>
            <div class="visitor-row">
              <img src="../assets/images/img_free_avatar_ico.png" alt="Visitor profile photo">
              <div>
                <p class="name-label">Full Name</p>
                <p class="name-value">John Rodriguez</p>
                <p class="id-label">ID Number</p>
                <p class="id-value">ID990182</p>
              </div>
            </div>
          </article>

          <article class="card field-card">
            <label for="destination-dropdown">Destination Office (Select one or more) *</label>
            <select id="destination-dropdown" aria-label="Select destination office">
              <option value="">Select destination office...</option>
              <option value="hr">Human Resources</option>
              <option value="finance">Finance Department</option>
              <option value="it">IT Department</option>
              <option value="admin">Administration</option>
            </select>
          </article>

          <article class="card field-card">
            <label for="phone-input">Phone Number (Optional)</label>
            <input type="tel" id="phone-input" placeholder="Enter phone number" aria-label="Phone number input">
          </article>

          <article class="card reason-card">
            <label for="reason-textarea">Reason For Visit *</label>
            <textarea id="reason-textarea" placeholder="Please describe the purpose of your visit..." aria-label="Reason for visit textarea" required></textarea>
          </article>

          <div class="actions">
            <button type="button" onclick="window.location.href='register4'" onclick="generateQRTicket()">Generate QR Ticket</button>
          </div>
        </section>

        <aside>
          <section class="side-card">
            <h4>Visitor Summary</h4>
            <p>Auto-filled identity details are shown on the left panel. Verify all information before generating the QR ticket.</p>
          </section>
          <section class="side-card">
            <h4>Instructions</h4>
            <ul>
              <li>Select the correct destination office.</li>
              <li>Phone number is optional but recommended.</li>
              <li>Provide a clear purpose of visit before proceeding.</li>
            </ul>
          </section>
        </aside>
      </div>
    </main>
  </div>

  <script>
    // Generate QR Ticket functionality
    function generateQRTicket() {
      const destinationOffice = document.getElementById('destination-dropdown').value;
      const phoneNumber = document.getElementById('phone-input').value;
      const reasonForVisit = document.getElementById('reason-textarea').value;
      
      // Validate required fields
      if (!destinationOffice) {
        alert('Please select a destination office.');
        document.getElementById('destination-dropdown').focus();
        return;
      }
      
      if (!reasonForVisit.trim()) {
        alert('Please provide a reason for your visit.');
        document.getElementById('reason-textarea').focus();
        return;
      }
      
      // Simulate QR ticket generation
      const visitorData = {
        name: 'John Rodriguez',
        idNumber: 'ID990182',
        destinationOffice: destinationOffice,
        phoneNumber: phoneNumber || 'Not provided',
        reasonForVisit: reasonForVisit.trim(),
        timestamp: new Date().toISOString(),
        ticketId: 'QR' + Date.now()
      };
      
      // Show success message
      alert(`QR Ticket generated successfully!\nTicket ID: ${visitorData.ticketId}\nVisitor: ${visitorData.name}\nDestination: ${destinationOffice}`);
      
      // In a real application, this would redirect to a QR code display page
      console.log('Generated visitor data:', visitorData);
    }
    
    // Form validation and interaction handlers
    document.addEventListener('DOMContentLoaded', function() {
      const destinationDropdown = document.getElementById('destination-dropdown');
      const phoneInput = document.getElementById('phone-input');
      const reasonTextarea = document.getElementById('reason-textarea');
      
      // Add real-time validation feedback
      destinationDropdown.addEventListener('change', function() {
        if (this.value) {
          this.classList.remove('border-red-500');
          this.classList.add('border-green-500');
        } else {
          this.classList.remove('border-green-500');
        }
      });
      
      reasonTextarea.addEventListener('input', function() {
        if (this.value.trim()) {
          this.classList.remove('border-red-500');
          this.classList.add('border-green-500');
        } else {
          this.classList.remove('border-green-500');
        }
      });
      
      // Phone number formatting
      phoneInput.addEventListener('input', function() {
        let value = this.value.replace(/\D/g, '');
        if (value.length >= 6) {
          value = value.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
        } else if (value.length >= 3) {
          value = value.replace(/(\d{3})(\d{0,3})/, '($1) $2');
        }
        this.value = value;
      });
    });
  </script>
</body>
</html>