<?php
include "db.php";
mysqli_report(MYSQLI_REPORT_OFF);

function h($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function bindParams(mysqli_stmt $stmt, string $types, array $params): void {
  if ($types === '' || !$params) {
    return;
  }

  $bind = [$types];
  foreach ($params as $index => $value) {
    $bind[] = &$params[$index];
  }

  call_user_func_array([$stmt, 'bind_param'], $bind);
}

function preparedRow(mysqli $conn, string $sql, string $types = '', array $params = []): ?array {
  $stmt = $conn->prepare($sql);
  if (!$stmt) {
    return null;
  }

  bindParams($stmt, $types, $params);

  if (!$stmt->execute()) {
    $stmt->close();
    return null;
  }

  $result = $stmt->get_result();
  $row = $result ? $result->fetch_assoc() : null;
  $stmt->close();

  return $row ?: null;
}

function preparedScalar(mysqli $conn, string $sql, string $types = '', array $params = [], $default = 0) {
  $row = preparedRow($conn, $sql, $types, $params);
  if (!$row) {
    return $default;
  }

  return array_values($row)[0] ?? $default;
}

$project_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$project = null;
$lastUpdated = '';
$status = 'Active';
$progress = 0;
$budget = 0;
$expense = 0;
$remainingBudget = 0;
$workerCount = 0;
$materialCount = 0;
$durationDays = 0;
$daysRemaining = 0;
$projectCode = '-';
$projectImageUrl = 'https://via.placeholder.com/1200x800?text=Project';

if ($project_id > 0) {
  $project = preparedRow(
    $conn,
    'SELECT id, title, city, address, start_date, end_date, image, created_at FROM projects WHERE id = ? LIMIT 1',
    'i',
    [$project_id]
  );

  if ($project) {
    $latestReport = preparedRow(
      $conn,
      'SELECT created_at FROM reports WHERE project_id = ? ORDER BY created_at DESC, id DESC LIMIT 1',
      'i',
      [$project_id]
    );

    $workerCount = (int) preparedScalar($conn, 'SELECT COUNT(*) FROM workers WHERE project_id = ?', 'i', [$project_id], 0);
    $materialCount = (int) preparedScalar($conn, 'SELECT COUNT(*) FROM materials', '', [], 0);
    $budget = (float) preparedScalar($conn, "SELECT COALESCE(SUM(amount), 0) FROM income_expense WHERE project_id = ? AND type = 'income'", 'i', [$project_id], 0);
    $expense = (float) preparedScalar($conn, "SELECT COALESCE(SUM(amount), 0) FROM income_expense WHERE project_id = ? AND type = 'expense'", 'i', [$project_id], 0);

    $startTime = !empty($project['start_date']) ? strtotime($project['start_date']) : false;
    $endTime = !empty($project['end_date']) ? strtotime($project['end_date']) : false;
    $now = time();

    if ($startTime && $endTime && $endTime > $startTime) {
      $durationDays = (int) floor(($endTime - $startTime) / 86400) + 1;
      $elapsed = max(0, min($endTime - $startTime, $now - $startTime));
      $progress = (int) round(($elapsed / ($endTime - $startTime)) * 100);
      $daysRemaining = (int) floor(($endTime - $now) / 86400);
    }

    if ($endTime && $now > $endTime) {
      $status = 'Completed';
    }

    $remainingBudget = max($budget - $expense, 0);
    $projectCode = 'PRJ' . str_pad((string) $project['id'], 4, '0', STR_PAD_LEFT);
    $projectImageUrl = !empty($project['image']) ? $project['image'] : $projectImageUrl;
    $lastUpdated = $latestReport['created_at'] ?? $project['created_at'] ?? '';
  }
}

$projectTitle = $project['title'] ?? 'Project not found';
$projectLocation = $project['city'] ?? '-';
$projectStart = $project['start_date'] ?? '-';
$projectEnd = $project['end_date'] ?? '-';
$projectAddress = $project['address'] ?? '-';
$lastUpdatedText = $lastUpdated !== '' ? date('d M Y, h:i A', strtotime($lastUpdated)) : '-';
$progress = max(0, min(100, $progress));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Project Details</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <link rel="stylesheet" href="css/sidebar.css?v=2">
  <link rel="stylesheet" href="css/project_details.css?v=1">
  <link rel="stylesheet" href="css/jgc-theme.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main project-details-page">
  <div class="topbar detail-topbar">
    <div class="left">
      <button class="hamburger" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
      </button>
      <div>
        <h5 class="mb-0">Project: <span id="projectTitleTop"><?php echo h($projectTitle); ?></span></h5>
        <small id="projectBreadcrumb"><?php echo $project ? h($projectTitle . ' · ' . $projectCode) : 'Project not found'; ?></small>
      </div>
    </div>

    <div class="right detail-actions">
      <a href="projects.php" class="btn btn-light detail-back-btn"><i class="bi bi-arrow-left"></i> Back</a>
      <button type="button" class="btn btn-outline-primary" id="downloadSummaryBtn"><i class="bi bi-download"></i> Download Summary</button>
      <button type="button" class="btn btn-warning" id="scrollEditBtn"><i class="bi bi-pencil-square"></i> Edit Project</button>
    </div>
  </div>

  <section class="detail-hero card-surface">
    <div class="hero-image-wrap">
      <img id="projectHeroImage" src="<?php echo h($projectImageUrl); ?>" alt="Project image">
      <span class="status-pill-floating" id="projectStatusPill"><?php echo h($status); ?></span>
    </div>

    <div class="hero-copy">
      <p class="section-label">Project Overview</p>
      <h1 id="projectTitle"><?php echo h($projectTitle); ?></h1>

      <div class="hero-meta">
        <span><i class="bi bi-geo-alt"></i> <span id="projectLocation"><?php echo h($projectLocation); ?></span></span>
        <span><i class="bi bi-fingerprint"></i> <span id="projectCode"><?php echo h($projectCode); ?></span></span>
        <span><i class="bi bi-building"></i> Construction Project</span>
      </div>

      <div class="hero-summary-grid">
        <div class="summary-mini">
          <small>Start Date</small>
          <strong id="projectStart"><?php echo h($projectStart); ?></strong>
        </div>
        <div class="summary-mini">
          <small>End Date</small>
          <strong id="projectEnd"><?php echo h($projectEnd); ?></strong>
        </div>
        <div class="summary-mini">
          <small>Duration</small>
          <strong id="projectDuration"><?php echo $durationDays > 0 ? h($durationDays . ' Days') : '-'; ?></strong>
        </div>
        <div class="summary-mini">
          <small>Status</small>
          <strong id="projectStatusText"><?php echo h($status); ?></strong>
        </div>
      </div>

      <div class="progress-copy">
        <div class="progress-copy-row">
          <span>Overall Progress</span>
          <strong id="projectProgressText"><?php echo h($progress . '%'); ?></strong>
        </div>
        <div class="project-progress">
          <div class="fill" id="projectProgressFill" style="width:<?php echo (int) $progress; ?>%"></div>
        </div>
      </div>
    </div>
  </section>

  <section class="overview-strip">
    <article class="overview-card progress-card">
      <div class="section-head">
        <span class="section-label">Overall Progress</span>
      </div>
      <div class="progress-ring-wrap">
        <div class="progress-ring" id="progressRing">
          <div class="progress-ring-inner">
            <strong id="projectProgressText"><?php echo h($progress . '%'); ?></strong>
            <span id="projectStatusText"><?php echo h($status); ?></span>
          </div>
        </div>
      </div>
      <p class="card-note" id="progressRingNote"><?php echo $lastUpdatedText !== '-' ? 'Project completion based on the latest report.' : 'Project completion based on the project timeline.'; ?></p>
    </article>

    <article class="overview-card">
      <div class="section-head">
        <span class="section-label">Timeline Status</span>
      </div>
      <div class="timeline-block compact">
        <div class="timeline-row"><span>Planned Progress</span><strong id="plannedProgress"><?php echo h($progress . '%'); ?></strong></div>
        <div class="timeline-bar"><div id="plannedProgressFill"></div></div>
        <div class="timeline-row"><span>Actual Progress</span><strong id="actualProgress"><?php echo h($progress . '%'); ?></strong></div>
        <div class="timeline-bar actual"><div id="actualProgressFill"></div></div>
        <div class="timeline-row timeline-foot"><span>Delay</span><strong id="delayDays"><?php echo $daysRemaining < 0 ? h(abs($daysRemaining) . ' Days') : 'On Track'; ?></strong></div>
      </div>
    </article>

    <article class="overview-card">
      <div class="section-head">
        <span class="section-label">Budget Overview</span>
      </div>
      <div class="budget-list">
        <div><span>Total Budget</span><strong id="budgetTotal"><?php echo h('₹' . number_format($budget, 0)); ?></strong></div>
        <div><span>Amount Spent</span><strong id="budgetSpent"><?php echo h('₹' . number_format($expense, 0)); ?></strong></div>
        <div><span>Remaining Budget</span><strong id="budgetRemaining"><?php echo h('₹' . number_format($remainingBudget, 0)); ?></strong></div>
        <div><span>Cost Variance</span><strong id="budgetVariance"><?php echo h('₹' . number_format($budget - $expense, 0)); ?></strong></div>
      </div>
    </article>
  </section>

  <section class="metrics-grid">
    <article class="metric-card">
      <small>Total Workers</small>
      <h3 id="metricWorkers"><?php echo (int) $workerCount; ?></h3>
      <p>Workers assigned to this project.</p>
    </article>

    <article class="metric-card">
      <small>Materials Logged</small>
      <h3 id="metricMaterials"><?php echo (int) $materialCount; ?></h3>
      <p>Material entries linked to the project.</p>
    </article>

    <article class="metric-card">
      <small>Total Budget</small>
      <h3 id="metricBudget"><?php echo h('₹' . number_format($budget, 0)); ?></h3>
      <p>Budget recorded in the latest report.</p>
    </article>

    <article class="metric-card">
      <small>Amount Spent</small>
      <h3 id="metricExpense"><?php echo h('₹' . number_format($expense, 0)); ?></h3>
      <p>Actual amount spent to date.</p>
    </article>
  </section>

  <section class="detail-grid detail-grid-three">
    <article class="detail-card">
      <div class="card-heading">
        <span class="section-label">Project Summary</span>
      </div>
      <div class="detail-list">
        <div><span>Project ID</span><strong id="summaryProjectCode"><?php echo h($projectCode); ?></strong></div>
        <div><span>Title</span><strong id="summaryTitle"><?php echo h($projectTitle); ?></strong></div>
        <div><span>Location</span><strong id="summaryLocation"><?php echo h($projectLocation); ?></strong></div>
        <div><span>Address</span><strong id="summaryAddress"><?php echo h($projectAddress); ?></strong></div>
      </div>
    </article>

    <article class="detail-card">
      <div class="card-heading">
        <span class="section-label">Upcoming Milestones</span>
      </div>
      <div id="milestonesList" class="stack-list"></div>
    </article>

    <article class="detail-card">
      <div class="card-heading">
        <span class="section-label">Work Status</span>
      </div>
      <div id="workStatusList" class="stack-list"></div>
    </article>

    <article class="detail-card">
      <div class="card-heading">
        <span class="section-label">Site Information</span>
      </div>
      <div class="detail-list">
        <div><span>Start Date</span><strong id="siteStart"><?php echo h($projectStart); ?></strong></div>
        <div><span>End Date</span><strong id="siteEnd"><?php echo h($projectEnd); ?></strong></div>
        <div><span>Project Status</span><strong id="siteStatus"><?php echo h($status); ?></strong></div>
        <div><span>Project Type</span><strong>Construction Project</strong></div>
      </div>
    </article>

    <article class="detail-card">
      <div class="card-heading">
        <span class="section-label">Risks / Issues</span>
      </div>
      <div id="risksList" class="stack-list"></div>
    </article>

    <article class="detail-card">
      <div class="card-heading">
        <span class="section-label">Notes</span>
      </div>
      <div id="notesList" class="stack-list"></div>
    </article>

    <article class="detail-card">
      <div class="card-heading">
        <span class="section-label">Quality Checklist</span>
      </div>
      <div id="qualityList" class="stack-list"></div>
    </article>

    <article class="detail-card">
      <div class="card-heading">
        <span class="section-label">Safety Status</span>
      </div>
      <div id="safetyList" class="stack-list"></div>
    </article>

    <article class="detail-card wide-card">
      <div class="card-heading">
        <span class="section-label">Attachments</span>
      </div>
      <div id="attachmentsList" class="stack-list"></div>
    </article>

    <article class="detail-card wide-card">
      <div class="card-heading">
        <span class="section-label">Workers on Site</span>
      </div>
      <div id="workersList" class="stack-list"></div>
    </article>

    <article class="detail-card wide-card">
      <div class="card-heading">
        <span class="section-label">Materials Log</span>
      </div>
      <div id="materialsList" class="stack-list"></div>
    </article>
  </section>

  <section class="edit-section card-surface" id="editSection">
    <div class="card-heading align-start">
      <div>
        <span class="section-label">Edit Project</span>
        <h3 class="mb-1">Update project information</h3>
      </div>
      <button type="button" class="btn btn-outline-secondary" id="reloadProjectBtn"><i class="bi bi-arrow-clockwise"></i> Reset</button>
    </div>

    <form id="projectEditForm" class="edit-form">
      <input type="hidden" id="projectIdField">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Project Name</label>
          <input type="text" id="editTitle" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">City</label>
          <input type="text" id="editCity" class="form-control">
        </div>
        <div class="col-12">
          <label class="form-label">Address</label>
          <input type="text" id="editAddress" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">Start Date</label>
          <input type="date" id="editStart" class="form-control">
        </div>
        <div class="col-md-6">
          <label class="form-label">End Date</label>
          <input type="date" id="editEnd" class="form-control">
        </div>
        <div class="col-12">
          <label class="form-label">Project Image</label>
          <input type="file" id="editImage" class="form-control" accept="image/png, image/jpeg">
          <small class="form-hint">Leave blank to keep the current image.</small>
        </div>
      </div>

      <div class="edit-actions">
        <button type="button" class="btn btn-light" id="cancelEditBtn">Cancel</button>
        <button type="submit" class="btn btn-warning"><i class="bi bi-check2-circle"></i> Save Changes</button>
      </div>
    </form>
  </section>
</div>

<footer class="dash-footer">
  <div class="footer-left">
    <i class="bi bi-clock-history"></i>
    <span id="lastUpdated">Last Updated: <?php echo h($lastUpdatedText); ?></span>
  </div>
</footer>

<script src="js/sidebar.js"></script>
<script src="js/script.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="js/project_details.js?v=2"></script>
</body>
</html>