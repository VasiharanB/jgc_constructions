<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Project Locations</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Your CSS -->
  <link rel="stylesheet" href="css/sidebar.css">
  <link rel="stylesheet" href="css/projects.css?v=3">
  <link rel="stylesheet" href="css/jgc-theme.css">
</head>

<body>

<!-- 🔹 SIDEBAR -->
<?php include 'sidebar.php'; ?>

<!-- 🔹 MAIN -->
<div class="main">

  <!-- TOPBAR -->
  <div class="topbar mb-4">

    <div class="left">
      <button class="hamburger" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
      </button>

      <div>
        <h5 class="mb-0">Projects</h5>
        <small>Manage all construction sites</small>
      </div>
    </div>

    <div class="right">
      <button class="btn btn-warning" onclick="openForm()">+ Add Project</button>
    </div>

  </div>

  <div class="projects-shell">

    <div class="projects-toolbar">
      <div class="toolbar-left">
        <div class="field-icon-wrap search-wrap">
          <i class="bi bi-search"></i>
          <input type="text" id="projectSearch" class="form-control" placeholder="Search projects...">
        </div>

        <select id="statusFilter" class="form-select">
          <option value="all">All Status</option>
          <option value="active">Active</option>
          <option value="completed">Completed</option>
        </select>

        <select id="locationFilter" class="form-select">
          <option value="all">All Locations</option>
        </select>

        <select id="sortFilter" class="form-select">
          <option value="newest">Newest First</option>
          <option value="oldest">Oldest First</option>
          <option value="name_asc">Name A-Z</option>
          <option value="name_desc">Name Z-A</option>
        </select>
      </div>

      <div class="view-toggle" role="group" aria-label="View toggle">
        <button id="viewGridBtn" class="active" type="button" title="Grid view"><i class="bi bi-grid"></i></button>
        <button id="viewListBtn" type="button" title="List view"><i class="bi bi-list"></i></button>
      </div>
    </div>

    <!-- PROJECTS -->
    <div id="projectsContainer"></div>

    <div class="projects-footer">
      <small id="projectCountText">Showing 0 of 0 projects</small>
      <div class="pagination" id="projectsPagination"></div>
    </div>

  </div>

</div>

<!-- 🔥 ADD PROJECT MODAL -->
<div class="form-modal" id="formModal">
  <div class="form-box">

    <h5 id="formTitle" class="mb-3">Add Project</h5>

    <input type="text" id="title" placeholder="Project Name" class="form-control mb-2">

    <input type="text" id="city" placeholder="City" class="form-control mb-2">

    <input type="text" id="address" placeholder="Full Address" class="form-control mb-2">

    <label class="mb-1">Work Commencement</label>
    <input type="date" id="start" class="form-control mb-2">

    <label class="mb-1">Work Completion</label>
    <input type="date" id="end" class="form-control mb-2">

    <label class="mb-1">Upload Image (PNG / JPEG only)</label>
    <input type="file" id="image" accept="image/png, image/jpeg" class="form-control mb-3">

    <button class="btn btn-warning w-100 mb-2" onclick="saveProject()">Save Project</button>

    <button class="btn btn-light w-100" onclick="closeForm()">Cancel</button>

  </div>
</div>

<!-- 🔥 DETAILS MODAL (RECTANGLE AJAX STYLE) -->
<div class="details-modal" id="detailsModal">

  <div class="details-box">

    <span class="close-btn" onclick="closeDetails()">×</span>

    <div class="details-content">

      <!-- LEFT IMAGE -->
      <div class="details-left">
        <img id="detailImage">
      </div>

      <!-- RIGHT DETAILS -->
      <div class="details-right">
        <h4 id="detailTitle"></h4>

        <p><b>City:</b> <span id="detailCity"></span></p>
        <p><b>Address:</b> <span id="detailAddress"></span></p>
        <p><b>Workers:</b> <span id="detailWorkers"></span></p>
        <p><b>Start Date:</b> <span id="detailStart"></span></p>
        <p><b>End Date:</b> <span id="detailEnd"></span></p>
      </div>

    </div>

  </div>

</div>

<!-- 🔹 JS -->
<script src="js/sidebar.js"></script>
<script src="js/script1.js"></script>
<script src="js/script.js"></script>
<script src="js/projects.js?v=3"></script>

</body>
</html>