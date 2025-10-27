<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ghana Local Government Management System</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      color: #333;
    }
    header {
      background: #006400; /* Dark Green (Ghana colors) */
      color: white;
      padding: 1rem;
      text-align: center;
    }
    .container {
      display: flex;
    }
    nav {
      width: 220px;
      background: #ffcc00; /* Yellow */
      color: black;
      min-height: 100vh;
      padding-top: 1rem;
    }
    nav ul {
      list-style: none;
      padding: 0;
    }
    nav ul li {
      padding: 15px;
      cursor: pointer;
      border-bottom: 1px solid #ddd;
    }
    nav ul li:hover {
      background: #006400;
      color: white;
    }
    main {
      flex: 1;
      padding: 20px;
    }
    .dashboard {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
    }
    .card {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .table-container, .form-container {
      margin-top: 30px;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      overflow-x: auto;
    }
    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: left;
    }
    th {
      background: #006400;
      color: white;
    }
    form input, form select, form button {
      padding: 10px;
      margin: 5px 0;
      width: 100%;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    form button {
      background: #006400;
      color: white;
      cursor: pointer;
    }
    form button:hover {
      background: #004d00;
    }
    /* Login Page */
    #login-page {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background: #006400;
      color: white;
    }
    #login-box {
      background: white;
      color: black;
      padding: 30px;
      border-radius: 10px;
      width: 300px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
  </style>
</head>
<body>
  <!-- Login Page -->
  <div id="login-page">
    <div id="login-box">
      <h2>Login</h2>
      <form onsubmit="return loginUser(event)">
        <input type="text" id="username" placeholder="Username" required>
        <input type="password" id="password" placeholder="Password" required>
        <button type="submit">Login</button>
      </form>
      <p style="color:red;" id="login-error"></p>
    </div>
  </div>

  <!-- Main System -->
  <div id="system" style="display:none;">
    <header>
      <h1>Ghana Local Government Management System</h1>
    </header>

    <div class="container">
      <!-- Sidebar -->
      <nav>
        <ul>
          <li onclick="showSection('dashboard')">🏠 Dashboard</li>
          <li onclick="showSection('attendance')">🕒 Attendance</li>
          <li onclick="showSection('revenue')">💰 Revenue</li>
          <li onclick="showSection('records')">📑 Records</li>
          <li onclick="showSection('requests')">📨 Citizen Requests</li>
          <li onclick="showSection('logout')">🚪 Logout</li>
        </ul>
      </nav>

      <!-- Main Content -->
       <?php
        // PHP code here
        
    ?>
      <main>
        <!-- Dashboard -->
        <section id="dashboard" class="section">
          <h2>Dashboard</h2>
          <div class="dashboard">
            <div class="card"><h3>Employees</h3><p>120</p></div>
            <div class="card"><h3>Revenue (Monthly)</h3><p>₵450,000</p></div>
            <div class="card"><h3>Pending Requests</h3><p>23</p></div>
            <div class="card"><h3>Approved Records</h3><p>342</p></div>
          </div>
          <div class="card" style="margin-top:20px;">
            <h3>Revenue Trends</h3>
            <canvas id="revenueChart"></canvas>
          </div>
        </section>

        <!-- Attendance -->
        <section id="attendance" class="section" style="display:none;">
          <h2>Attendance</h2>
          <div class="table-container">
            <table id="attendanceTable">
              <tr><th>Name</th><th>Date</th><th>Status</th></tr>
              <tr><td>Kofi Mensah</td><td>2025-09-26</td><td>Present</td></tr>
              <tr><td>Akua Serwaa</td><td>2025-09-26</td><td>Absent</td></tr>
              <tr><td>Alberta oforiwaa</td><td>2025-09-26</td><td>Absent</td></tr>
              <tr><td>Abigail Gyamfua</td><td>2025-09-26</td><td>present</td></tr>
              <tr><td>Eric Koomson</td><td>2025-09-26</td><td>present</td></tr>
              <tr><td>Mr.John Kofi Sarpong</td><td>2025-09-26</td><td>present</td></tr>
              <tr><td>Mr.Abdule Samid Mohammed</td><td>2025-09-26</td><td>present</td></tr>
              <tr><td>Nana Serwaa Juanita</td><td>2025-09-26</td><td>present</td></tr>
              <tr><td>Jeffery Oteng Boateng</td><td>2025-09-26</td><td>Absent</td></tr>
              <tr><td>Patricia Boateng</td><td>2025-09-26</td><td>present</td></tr>
               <tr><td>Lydia Kwarteng</td><td>2025-09-26</td><td>Absent</td></tr>
              <tr><td>Linda Ansaah</td><td>2025-09-26</td><td>present</td></tr>
              <tr><td>Angelina Otoo Asare</td><td>2025-09-26</td><td>present</td></tr>
              <tr><td>Abena Agyakum</td><td>2025-09-26</td><td>Absent</td></tr>
              <tr><td>Kwaku Manu</td><td>2025-09-26</td><td>present</td></tr>












            </table>
          </div>
        </section>

        <!-- Revenue -->
        <section id="revenue" class="section" style="display:none;">
          <h2>Revenue Collection</h2>
          <div class="table-container">
            <table id="revenueTable">
              <tr><th>Source</th><th>Amount (₵)</th><th>Date</th></tr>
              <tr><td>Property Tax</td><td>₵120,000</td><td>2025-09-20</td></tr>
              <tr><td>Business License</td><td>₵50,000</td><td>2025-09-21</td></tr>
              <tr><td>Market Tolls</td><td>₵1000,000</td><td>2025-09-21</td></tr>
              <tr><td>Building/Development permit fees</td><td>₵200,000</td><td>2025-09-21</td></tr>
              <tr><td>Rent from Assembly Assets</td><td>₵500,000</td><td>2025-09-21</td></tr>
              <tr><td>Licensing Fees</td><td>₵150,000</td><td>2025-09-21</td></tr>
              <tr><td>Investment Income</td><td>₵600,000</td><td>2025-09-21</td></tr>





            </table>
          </div>
          <div class="form-container">
            <h3>Add New Revenue</h3>
            <form onsubmit="return addRevenue(event)">
              <input type="text" id="revSource" placeholder="Source" required>
              <input type="number" id="revAmount" placeholder="Amount (₵)" required>
              <input type="date" id="revDate" required>
              <button type="submit">Add Revenue</button>
            </form>
          </div>
        </section>

        <!-- Records -->
        <section id="records" class="section" style="display:none;">
          <h2>Official Records</h2>
          <div class="table-container">
            <table id="recordsTable">
              <tr><th>ID</th><th>Type</th><th>Date Issued</th></tr>
              <tr><td>001</td><td>Birth Certificate</td><td>2025-05-11</td></tr>
              <tr><td>002</td><td>Marriage Certificate</td><td>2025-07-19</td></tr>
            </table>
          </div>
          <div class="form-container">
            <h3>Add New Record</h3>
            <form onsubmit="return addRecord(event)">
              <input type="text" id="recId" placeholder="Record ID" required>
              <input type="text" id="recType" placeholder="Type" required>
              <input type="date" id="recDate" required>
              <button type="submit">Add Record</button>
            </form>
          </div>
        </section>

        <!-- Requests -->
        <section id="requests" class="section" style="display:none;">
          <h2>Citizen Requests</h2>
          <div class="table-container">
            <table id="requestsTable">
              <tr><th>ID</th><th>Citizen Name</th><th>Request</th><th>Status</th></tr>
              <tr><td>101</td><td>Kwame Boateng</td><td>Street light repair</td><td>Pending</td></tr>
              <tr><td>102</td><td>Adwoa Yeboah</td><td>Water supply issue</td><td>Resolved</td></tr>
            </table>
          </div>
          <div class="form-container">
            <h3>New Citizen Request</h3>
            <form onsubmit="return addRequest(event)">
              <input type="text" id="reqId" placeholder="Request ID" required>
              <input type="text" id="reqName" placeholder="Citizen Name" required>
              <input type="text" id="reqDetails" placeholder="Request Details" required>
              <select id="reqStatus">
                <option value="Pending">Pending</option>
                <option value="Resolved">Resolved</option>
              </select>
              <button type="submit">Add Request</button>
            </form>
          </div>
        </section>
      </main>
    </div>
  </div>

  <script>
    // Login system
    function loginUser(event) {
      event.preventDefault();
      const user = document.getElementById('username').value;
      const pass = document.getElementById('password').value;
      if (user === "admin" && pass === "1234") {
        document.getElementById('login-page').style.display = "none";
        document.getElementById('system').style.display = "block";
      } else {
        document.getElementById('login-error').innerText = "Invalid login details!";
      }
    }

    function showSection(sectionId) {
      if(sectionId === 'logout'){
        document.getElementById('system').style.display = "none";
        document.getElementById('login-page').style.display = "flex";
        return;
      }
      const sections = document.querySelectorAll('.section');
      sections.forEach(sec => sec.style.display = 'none');
      document.getElementById(sectionId).style.display = 'block';
    }

    // Add new revenue
    function addRevenue(event) {
      event.preventDefault();
      const source = document.getElementById('revSource').value;
      const amount = document.getElementById('revAmount').value;
      const date = document.getElementById('revDate').value;
      const table = document.getElementById('revenueTable');
      const row = table.insertRow();
      row.innerHTML = `<td>${source}</td><td>₵${amount}</td><td>${date}</td>`;
      event.target.reset();
    }

    // Add new record
    function addRecord(event) {
      event.preventDefault();
      const id = document.getElementById('recId').value;
      const type = document.getElementById('recType').value;
      const date = document.getElementById('recDate').value;
      const table = document.getElementById('recordsTable');
      const row = table.insertRow();
      row.innerHTML = `<td>${id}</td><td>${type}</td><td>${date}</td>`;
      event.target.reset();
    }

    // Add new request
    function addRequest(event) {
      event.preventDefault();
      const id = document.getElementById('reqId').value;
      const name = document.getElementById('reqName').value;
      const details = document.getElementById('reqDetails').value;
      const status = document.getElementById('reqStatus').value;
      const table = document.getElementById('requestsTable');
      const row = table.insertRow();
      row.innerHTML = `<td>${id}</td><td>${name}</td><td>${details}</td><td>${status}</td>`;
      event.target.reset();
    }

    // Chart.js for revenue trends
    const ctx = document.getElementById('revenueChart');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['May', 'Jun', 'Jul', 'Aug', 'Sep'],
        datasets: [{
          label: 'Revenue (₵)',
          data: [120000, 150000, 200000, 250000, 450000],
          backgroundColor: '#ffcc00'
        }]
      }
    });
  </script>
</body>
</html>
