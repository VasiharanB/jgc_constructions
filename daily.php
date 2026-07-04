<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daily Updates</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="css/daily.css"> <!-- 🔥 NEW CSS -->
<link rel="stylesheet" href="css/jgc-theme.css">
</head>

<body>

<!-- Sidebar -->
<?php include 'sidebar.php'; ?>

<!-- Main -->
<div class="main">

  <!-- 🔥 TOPBAR -->
  <div class="topbar1">

    <div class="left">
      <button class="hamburger" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
      </button>

      <div class="title">
        <h5>Daily Updates</h5>
        <small>Auto-generated site activity logs</small>
      </div>
    </div>

    <div class="time-box">
      <span id="currentDate"></span> |
      <span id="currentTime"></span>
    </div>

  </div>

  <!-- 🔥 UPDATES -->
  <div class="updates" id="updatesContainer"></div>

</div>

<script src="js/sidebar.js"></script>
<script src="js/script1.js"></script>
<script src="js/script.js"></script>

</body>
</html>