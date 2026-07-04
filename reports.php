<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/reports.css">
<link rel="stylesheet" href="css/jgc-theme.css">
</head>

<body>

<!-- Sidebar -->
<?php include 'sidebar.php'; ?>



<!-- Main -->
<div class="main">

  <!-- Topbar -->
  <div class="topbar">
    <div class="left">
      <button class="hamburger" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
      </button>
      <div>
        <h5>Reports</h5>
        <small>Project analytics & insights</small>
      </div>
    </div>

    <div class="right">
      <div class="date mb-1">
        <span id="currentDate"></span> 
      </div>
      <button class="btn btn-warning" onclick="openUpdate()">Update Reports</button>
    </div>
  </div>

  <!-- Cards -->
  <div class="row g-4 mt-3" id="reportsContainer"></div>

</div>

<!-- DETAILS MODAL -->
<div id="reportDetails" class="details-modal">
  <div class="details-box">
    <span class="close-btn" onclick="closeDetails()">×</span>
    <h4 id="reportTitle"></h4>
    <div id="reportContent"></div>
  </div>
</div>

<!-- UPDATE MODAL -->
<div id="updateModal" class="form-modal">
  <div class="form-box">

    <h5>Update Report</h5>

    <select id="reportProject" class="form-control mb-2"></select>

    <input id="reportExpense" type="number" placeholder="Total Expense" class="form-control mb-2">
    <input id="reportBudget" type="number" placeholder="Budget" class="form-control mb-2">
    <input id="reportProgress" type="number" placeholder="Progress %" class="form-control mb-2">
    <input id="reportDays" type="number" placeholder="Days Remaining" class="form-control mb-3">

    <button class="btn btn-warning w-100 mb-2" onclick="saveReport()">Save</button>
    <button class="btn btn-light w-100" onclick="closeUpdate()">Cancel</button>

  </div>
</div>

<script src="js/sidebar.js"></script>
<script src="js/script1.js?v=10"></script>
<script src="js/script.js?v=10"></script>
<script src="js/reports.js?v=10"></script>

</body>
</html>