function formatCurrency(value) {
  return `₹${Number(value || 0).toLocaleString("en-US")}`;
}

function formatDate(value) {
  if (!value) return "-";

  const date = new Date(value);
  if (Number.isNaN(date.getTime())) return "-";

  return date.toLocaleDateString("en-GB", {
    day: "2-digit",
    month: "short",
    year: "numeric"
  });
}

function escapeHtml(value) {
  return String(value || "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/\"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

function addDays(dateValue, days) {
  const date = new Date(dateValue);
  if (Number.isNaN(date.getTime())) return null;
  date.setDate(date.getDate() + days);
  return date;
}

function formatDateFromDate(date) {
  if (!(date instanceof Date) || Number.isNaN(date.getTime())) return "-";

  return date.toLocaleDateString("en-GB", {
    day: "2-digit",
    month: "short",
    year: "numeric"
  });
}

function getProgressTier(progress) {
  if (progress >= 90) return "Almost done";
  if (progress >= 70) return "Finishing";
  if (progress >= 45) return "In progress";
  if (progress > 0) return "Starting";
  return "Pending";
}

function getProjectIdFromQuery() {
  const params = new URLSearchParams(window.location.search);
  return params.get("id") || "";
}

function scrollToEditSection() {
  const editSection = document.getElementById("editSection");
  if (editSection) {
    editSection.scrollIntoView({ behavior: "smooth", block: "start" });
  }
}

function setText(id, value) {
  const element = document.getElementById(id);
  if (element) {
    element.textContent = value;
  }
}

function renderWorkers(workers) {
  const container = document.getElementById("workersList");
  if (!container) return;

  if (!workers.length) {
    container.innerHTML = '<div class="empty-state">No workers linked to this project.</div>';
    return;
  }

  container.innerHTML = workers.map(worker => `
    <div class="stack-row compact">
      <div>
        <strong>${escapeHtml(worker.name || "Unnamed Worker")}</strong>
        <span>${escapeHtml(worker.type || "Worker")}${worker.phone ? ` · ${escapeHtml(worker.phone)}` : ""}</span>
      </div>
      <div class="text-end">
        <strong>${worker.shift_am == 1 || worker.shift_pm == 1 ? "Active" : "Assigned"}</strong>
        <span>${escapeHtml(worker.extra || "No notes")}</span>
      </div>
    </div>
  `).join("");
}

function renderMaterials(materials) {
  const container = document.getElementById("materialsList");
  if (!container) return;

  if (!materials.length) {
    container.innerHTML = '<div class="empty-state">No materials logged for this project.</div>';
    return;
  }

  container.innerHTML = materials.map(material => `
    <div class="stack-row compact">
      <div>
        <strong>${escapeHtml(material.name || "Unnamed Material")}</strong>
        <span>${Number(material.quantity || 0).toLocaleString("en-US")} ${escapeHtml(material.unit || "units")}</span>
      </div>
      <div class="text-end">
        <strong>Logged</strong>
        <span>Project material entry</span>
      </div>
    </div>
  `).join("");
}

function renderMilestones(project) {
  const container = document.getElementById("milestonesList");
  if (!container) return;

  const startDate = project.start_date ? new Date(project.start_date) : null;
  const endDate = project.end_date ? new Date(project.end_date) : null;
  const steps = [
    { title: "Foundation", ratio: 0.15 },
    { title: "Structure", ratio: 0.35 },
    { title: "Brickwork", ratio: 0.55 },
    { title: "Plastering", ratio: 0.75 },
    { title: "Finishing", ratio: 0.92 }
  ];

  if (!startDate || Number.isNaN(startDate.getTime()) || !endDate || Number.isNaN(endDate.getTime())) {
    container.innerHTML = '<div class="empty-state">Milestone schedule is not available for this project.</div>';
    return;
  }

  const durationMs = Math.max(endDate.getTime() - startDate.getTime(), 0);
  const progress = Number(project.progress || 0);

  container.innerHTML = steps.map(step => {
    const stepDate = addDays(startDate, Math.round((durationMs / 86400000) * step.ratio));
    const completed = progress >= step.ratio * 100;
    const current = !completed && progress >= step.ratio * 100 - 20;
    const label = completed ? "Completed" : current ? "In Progress" : "Pending";
    const icon = completed ? "bi-check-circle-fill text-success" : current ? "bi-arrow-right-circle-fill text-primary" : "bi-circle text-secondary";

    return `
      <div class="check-row ${completed ? "" : "muted"}">
        <div>
          <strong><i class="bi ${icon}"></i> ${escapeHtml(step.title)}</strong>
          <span>${formatDateFromDate(stepDate)}</span>
        </div>
        <strong>${label}</strong>
      </div>
    `;
  }).join("");
}

function renderWorkStatus(project) {
  const container = document.getElementById("workStatusList");
  if (!container) return;

  const progress = Number(project.progress || 0);
  const stages = ["Foundation", "Structure", "Brickwork", "Plastering", "Electrical", "Flooring"];

  container.innerHTML = stages.map((stage, index) => {
    const threshold = (index + 1) * 15;
    const completed = progress >= threshold;
    const current = !completed && progress >= threshold - 10;
    const label = completed ? "Completed" : current ? "In Progress" : "Pending";
    const icon = completed ? "bi-check-circle-fill text-success" : current ? "bi-arrow-right-circle-fill text-primary" : "bi-circle text-secondary";

    return `
      <div class="check-row ${completed ? "" : "muted"}">
        <div>
          <strong><i class="bi ${icon}"></i> ${escapeHtml(stage)}</strong>
          <span>${completed ? "Finished work stage" : current ? "Current focus" : "Awaiting start"}</span>
        </div>
        <strong>${label}</strong>
      </div>
    `;
  }).join("");
}

function renderRisks(project) {
  const container = document.getElementById("risksList");
  if (!container) return;

  const risks = [];

  if (!project.budget || Number(project.budget) === 0) {
    risks.push("Budget data has not been recorded yet.");
  }

  if ((project.material_count || 0) === 0) {
    risks.push("No material entries linked to this project.");
  }

  if (Number(project.progress || 0) < 50) {
    risks.push("Progress is under 50%, so schedule slippage should be watched.");
  }

  if (!risks.length) {
    risks.push("No major risks flagged from the current project data.");
  }

  container.innerHTML = risks.map(risk => `
    <div class="check-row muted">
      <div>
        <strong><i class="bi bi-exclamation-triangle text-warning"></i> Risk note</strong>
        <span>${escapeHtml(risk)}</span>
      </div>
    </div>
  `).join("");
}

function renderNotes(project) {
  const container = document.getElementById("notesList");
  if (!container) return;

  const notes = [
    `${project.title || "Project"} is running in ${project.city || "the current location"}.`,
    `${project.worker_count || 0} workers and ${project.material_count || 0} material entries are tracked.`,
    `Project period: ${formatDate(project.start_date)} to ${formatDate(project.end_date)}.`
  ];

  container.innerHTML = notes.map(note => `
    <div class="check-row muted">
      <div>
        <strong><i class="bi bi-stickies"></i> Note</strong>
        <span>${escapeHtml(note)}</span>
      </div>
    </div>
  `).join("");
}

function renderQualityChecklist(project) {
  const container = document.getElementById("qualityList");
  if (!container) return;

  const checks = [
    { label: "Project record available", ok: true },
    { label: "Workers assigned", ok: Number(project.worker_count || 0) > 0 },
    { label: "Materials tracked", ok: Number(project.material_count || 0) > 0 },
    { label: "Progress updated", ok: Number(project.progress || 0) > 0 }
  ];

  container.innerHTML = checks.map(check => `
    <div class="check-row ${check.ok ? "" : "muted"}">
      <div>
        <strong><i class="bi ${check.ok ? "bi-check-circle-fill text-success" : "bi-circle text-secondary"}"></i> ${escapeHtml(check.label)}</strong>
        <span>${check.ok ? "Completed" : "Pending"}</span>
      </div>
      <strong>${check.ok ? "Yes" : "No"}</strong>
    </div>
  `).join("");
}

function renderSafetyStatus(project) {
  const container = document.getElementById("safetyList");
  if (!container) return;

  const safetyItems = [
    { label: "PPE compliance", ok: Number(project.worker_count || 0) > 0 },
    { label: "Incident log", ok: true },
    { label: "Site monitoring", ok: Number(project.progress || 0) > 0 },
    { label: "Safety checks", ok: Number(project.material_count || 0) > 0 }
  ];

  container.innerHTML = safetyItems.map(item => `
    <div class="check-row ${item.ok ? "" : "muted"}">
      <div>
        <strong><i class="bi ${item.ok ? "bi-shield-check text-success" : "bi-shield-slash text-secondary"}"></i> ${escapeHtml(item.label)}</strong>
        <span>${item.ok ? "Passed" : "Needs attention"}</span>
      </div>
      <strong>${item.ok ? "Safe" : "Review"}</strong>
    </div>
  `).join("");
}

function renderAttachments(project) {
  const container = document.getElementById("attachmentsList");
  if (!container) return;

  const imageUrl = project.image || "https://via.placeholder.com/1200x800?text=Project";
  const fileName = project.image ? project.image.split(/[\\/]/).pop() : "project-image";

  container.innerHTML = `
    <a class="attachment-link" href="${escapeHtml(imageUrl)}" target="_blank" rel="noopener">
      <div>
        <strong><i class="bi bi-image"></i> Project Image</strong>
        <span>${escapeHtml(fileName)}</span>
      </div>
      <i class="bi bi-arrow-up-right"></i>
    </a>
    <button type="button" class="attachment-link w-100" id="downloadSummaryInlineBtn">
      <div>
        <strong><i class="bi bi-file-earmark-arrow-down"></i> Summary Export</strong>
        <span>Download a PDF summary of the current project</span>
      </div>
      <i class="bi bi-download"></i>
    </button>
  `;
}

function downloadProjectSummary(project) {
  if (!window.jspdf || !window.jspdf.jsPDF) {
    alert("PDF library failed to load. Please refresh and try again.");
    return;
  }

  const { jsPDF } = window.jspdf;
  const doc = new jsPDF({ unit: "pt", format: "a4" });
  const lineHeight = 22;
  let y = 56;

  const title = project.title || "Project";
  const projectCode = project.project_code || "-";

  doc.setFont("helvetica", "bold");
  doc.setFontSize(18);
  doc.text("Project Summary Report", 40, y);

  y += 28;
  doc.setFont("helvetica", "normal");
  doc.setFontSize(11);
  doc.text(`Generated: ${new Date().toLocaleString("en-IN")}`, 40, y);

  y += 30;
  doc.setFont("helvetica", "bold");
  doc.setFontSize(13);
  doc.text(`${title} (${projectCode})`, 40, y);

  const rows = [
    ["Location", `${project.city || "-"}, Tamil Nadu`],
    ["Address", project.address || "-"],
    ["Start Date", formatDate(project.start_date)],
    ["End Date", formatDate(project.end_date)],
    ["Status", project.status || "-"],
    ["Progress", `${project.progress || 0}%`],
    ["Budget", `INR ${Number(project.budget || 0).toLocaleString("en-IN")}`],
    ["Expense", `INR ${Number(project.expense || 0).toLocaleString("en-IN")}`],
    ["Remaining Budget", `INR ${Number(project.remaining_budget || 0).toLocaleString("en-IN")}`],
    ["Workers", String(project.worker_count || 0)],
    ["Materials", String(project.material_count || 0)],
    ["Duration", `${project.duration_days || 0} Days`],
    ["Days Remaining", `${project.days_remaining || 0} Days`]
  ];

  y += 24;
  rows.forEach(([label, value]) => {
    if (y > 780) {
      doc.addPage();
      y = 56;
    }

    doc.setFont("helvetica", "bold");
    doc.setFontSize(11);
    doc.text(`${label}:`, 40, y);

    doc.setFont("helvetica", "normal");
    doc.text(String(value), 180, y);
    y += lineHeight;
  });

  doc.save(`${(projectCode || "project").toLowerCase()}-summary.pdf`);
}

function loadProject(projectId) {
  fetch(`get_project.php?id=${encodeURIComponent(projectId)}`)
    .then(response => response.json())
    .then(data => {
      if (!data || data.error || !data.project) {
        setText("projectBreadcrumb", "Project not found");
        return;
      }

      const project = data.project;
  window.currentProjectSnapshot = project;
      const image = project.image || "https://via.placeholder.com/1200x800?text=Project";
      const progress = Number(project.progress || 0);
      const budget = Number(project.budget || 0);
      const expense = Number(project.expense || 0);
      const remainingBudget = Number(project.remaining_budget || 0);
      const variance = budget - expense;
      const plannedProgress = Math.max(0, Math.min(100, project.duration_days ? Math.round(((project.duration_days - project.days_remaining) / project.duration_days) * 100) : progress));

      if (document.getElementById("progressRing")) {
        document.getElementById("progressRing").style.background = `conic-gradient(#b68d40 ${progress * 3.6}deg, #e5e7eb 0deg)`;
      }

      document.getElementById("projectHeroImage").src = image;
      document.getElementById("projectHeroImage").alt = project.title || "Project image";
      setText("projectTitleTop", project.title || "Untitled Project");
      setText("projectStatusPill", project.status || "Active");
      setText("projectStatusText", project.status || "Active");
      setText("siteStatus", project.status || "Active");
      setText("projectTitle", project.title || "Untitled Project");
      setText("projectLocation", `${project.city || "Unknown"}${project.city ? ", Tamil Nadu" : ""}`);
      setText("projectCode", project.project_code || "-");
      setText("projectStart", formatDate(project.start_date));
      setText("projectEnd", formatDate(project.end_date));
      setText("projectDuration", project.duration_days ? `${project.duration_days} Days` : "-" );
      setText("projectProgressText", `${progress}%`);
      document.getElementById("projectProgressFill").style.width = `${Math.max(0, Math.min(100, progress))}%`;
      setText("metricWorkers", String(project.worker_count || 0));
      setText("metricMaterials", String(project.material_count || 0));
      setText("metricBudget", formatCurrency(budget));
      setText("metricExpense", formatCurrency(expense));
      setText("summaryProjectCode", project.project_code || "-");
      setText("summaryTitle", project.title || "-");
      setText("summaryLocation", project.city || "-");
      setText("summaryAddress", project.address || "-");
      setText("summaryDaysRemaining", project.days_remaining !== undefined ? `${project.days_remaining} Days` : "-");
      setText("budgetTotal", formatCurrency(budget));
      setText("budgetSpent", formatCurrency(expense));
      setText("budgetRemaining", formatCurrency(remainingBudget));
      setText("budgetVariance", formatCurrency(variance));
      setText("plannedProgress", `${plannedProgress}%`);
      setText("actualProgress", `${progress}%`);
      setText("delayDays", project.days_remaining < 0 ? `${Math.abs(project.days_remaining)} Days` : "On Track");
      document.getElementById("plannedProgressFill").style.width = `${Math.max(0, Math.min(100, plannedProgress))}%`;
      document.getElementById("actualProgressFill").style.width = `${Math.max(0, Math.min(100, progress))}%`;
      setText("siteStart", formatDate(project.start_date));
      setText("siteEnd", formatDate(project.end_date));

      setText("projectBreadcrumb", `${project.title || "Project"} · ${project.project_code || "-"}`);

      renderMilestones(project);
      renderWorkStatus(project);
      renderRisks(project);
      renderNotes(project);
      renderQualityChecklist(project);
      renderSafetyStatus(project);
      renderAttachments(project);
      renderWorkers(Array.isArray(project.workers) ? project.workers : []);
      renderMaterials(Array.isArray(project.materials) ? project.materials : []);

      const downloadButtons = [document.getElementById("downloadSummaryBtn"), document.getElementById("downloadSummaryInlineBtn")];
      downloadButtons.forEach(button => {
        if (button) {
          button.onclick = () => downloadProjectSummary(project);
        }
      });

      document.getElementById("projectIdField").value = project.id || "";
      document.getElementById("editTitle").value = project.title || "";
      document.getElementById("editCity").value = project.city || "";
      document.getElementById("editAddress").value = project.address || "";
      document.getElementById("editStart").value = project.start_date || "";
      document.getElementById("editEnd").value = project.end_date || "";
      document.getElementById("editImage").value = "";
    })
    .catch(() => {
      setText("projectBreadcrumb", "Unable to load project details");
    });
}

function saveProjectChanges(event) {
  event.preventDefault();

  const id = document.getElementById("projectIdField").value;
  const title = document.getElementById("editTitle").value.trim();
  const city = document.getElementById("editCity").value.trim();
  const address = document.getElementById("editAddress").value.trim();
  const start = document.getElementById("editStart").value;
  const end = document.getElementById("editEnd").value;
  const file = document.getElementById("editImage").files[0];

  if (!id || !title || !city || !address || !start || !end) {
    alert("Fill all fields before saving.");
    return;
  }

  const formData = new FormData();
  formData.append("id", id);
  formData.append("title", title);
  formData.append("city", city);
  formData.append("address", address);
  formData.append("start", start);
  formData.append("end", end);

  if (file) {
    formData.append("image", file);
  }

  fetch("update_project.php", {
    method: "POST",
    body: formData
  })
    .then(response => response.text())
    .then(result => {
      if (result.trim() === "success") {
        alert("Project updated");
        loadProject(id);
      } else {
        alert(result);
      }
    });
}

document.addEventListener("DOMContentLoaded", () => {
  const projectId = getProjectIdFromQuery();

  if (!projectId) {
    setText("projectBreadcrumb", "Missing project id");
    return;
  }

  document.getElementById("scrollEditBtn").addEventListener("click", scrollToEditSection);
  document.getElementById("reloadProjectBtn").addEventListener("click", () => loadProject(projectId));
  document.getElementById("cancelEditBtn").addEventListener("click", () => loadProject(projectId));
  document.getElementById("projectEditForm").addEventListener("submit", saveProjectChanges);
  document.getElementById("downloadSummaryBtn").addEventListener("click", () => {
    if (window.currentProjectSnapshot) {
      downloadProjectSummary(window.currentProjectSnapshot);
    }
  });

  loadProject(projectId);
});