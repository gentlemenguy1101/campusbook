<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusBook — UC-03 & UC-04 Prototype</title>
  <!-- Bootstrap 5 CDN (Matches LaravelSetup_PPPL_Group 1 stack) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    body { background-color: #f4f6f9; }
    .navbar-campus { background-color: #0f294a; }
    .nav-tabs .nav-link { color: #495057; font-weight: 500; }
    .nav-tabs .nav-link.active { color: #0f294a; font-weight: 700; border-bottom: 3px solid #0f294a; }
    .facility-card { transition: transform 0.15s ease, box-shadow 0.15s ease; cursor: pointer; }
    .facility-card:hover { transform: translateY(-3px); box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1) !important; }
    .facility-img { height: 165px; object-fit: cover; }
  </style>
</head>
<body>

  <!-- Top Header -->
  <nav class="navbar navbar-expand-lg navbar-dark navbar-campus shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#">
        <i class="bi bi-building-check me-2"></i>CampusBook
        <span class="badge bg-info text-dark ms-2 fw-normal">UC-03 & UC-04 Prototype</span>
      </a>
      <span class="navbar-text text-light small">
        Logged in as: <strong>Calvin Allen Garde (5026211197)</strong>
      </span>
    </div>
  </nav>

  <!-- Prototype Screen Switcher Tabs (Matches UC-07/08 doc style) -->
  <div class="bg-white border-bottom shadow-sm">
    <div class="container">
      <ul class="nav nav-tabs border-0 pt-2" id="screenTabs" role="tablist">
        <li class="nav-item">
          <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-p05" type="button">
            UC-04: Find Facilities (P-05)
          </button>
        </li>
        <li class="nav-item">
          <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-p11" type="button">
            UC-03: Profile & Security (P-11)
          </button>
        </li>
        <li class="nav-item">
          <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-p03" type="button">
            UC-03 (A6): Forgot & Reset Password (P-03 / P-04)
          </button>
        </li>
      </ul>
    </div>
  </div>

  <div class="container py-4 tab-content">

    <!-- =====================================================================
         SCREEN 1: UC-04 — P-05 FIND FACILITIES
    ====================================================================== -->
    <div class="tab-pane fade show active" id="tab-p05">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h4 class="fw-bold mb-0">Find Facilities <span class="text-muted fs-6">(P-05)</span></h4>
          <small class="text-muted">Search rooms, laboratories, and halls and check real-time slot availability.</small>
        </div>
        <button class="btn btn-outline-secondary btn-sm" onclick="resetSearch()">
          <i class="bi bi-arrow-counterclockwise me-1"></i>Clear filters
        </button>
      </div>

      <div class="row g-4">
        <!-- Filter Sidebar -->
        <div class="col-lg-3">
          <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-semibold">Search & Filter Criteria</div>
            <div class="card-body">
              <form id="uc04Form" onsubmit="event.preventDefault(); applySearch();">
                <div class="mb-3">
                  <label class="form-label small fw-semibold">Keyword (Name / Building)</label>
                  <input type="text" id="fKeyword" class="form-control form-control-sm" placeholder="e.g. Lab RPL, Rektorat">
                </div>

                <div class="mb-3">
                  <label class="form-label small fw-semibold">Facility Type</label>
                  <select id="fType" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    <option value="Laboratory">Laboratory</option>
                    <option value="Hall">Hall</option>
                    <option value="Classroom">Classroom</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label small fw-semibold">Building</label>
                  <select id="fBuilding" class="form-select form-select-sm">
                    <option value="">All Buildings</option>
                    <option value="Departemen Sistem Informasi">Departemen Sistem Informasi</option>
                    <option value="Rektorat">Rektorat</option>
                    <option value="Tower 2 ITS">Tower 2 ITS</option>
                  </select>
                </div>

                <div class="mb-3">
                  <label class="form-label small fw-semibold">Minimum Capacity</label>
                  <input type="number" id="fCapacity" class="form-control form-control-sm" min="1" placeholder="e.g. 40">
                </div>

                <div class="mb-3">
                  <label class="form-label small fw-semibold">Date</label>
                  <input type="date" id="fDate" class="form-control form-control-sm">
                </div>

                <div class="row g-2 mb-3">
                  <div class="col-6">
                    <label class="form-label small fw-semibold">Start Time</label>
                    <input type="time" id="fStart" class="form-control form-control-sm">
                  </div>
                  <div class="col-6">
                    <label class="form-label small fw-semibold">End Time</label>
                    <input type="time" id="fEnd" class="form-control form-control-sm">
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label small fw-semibold">Required Equipment</label>
                  <div class="form-check small">
                    <input class="form-check-input eq-check" type="checkbox" value="Projector" id="eq1">
                    <label class="form-check-label" for="eq1">Projector</label>
                  </div>
                  <div class="form-check small">
                    <input class="form-check-input eq-check" type="checkbox" value="PC Workstations" id="eq2">
                    <label class="form-check-label" for="eq2">PC Workstations</label>
                  </div>
                  <div class="form-check small">
                    <input class="form-check-input eq-check" type="checkbox" value="Sound System" id="eq3">
                    <label class="form-check-label" for="eq3">Sound System</label>
                  </div>
                  <div class="form-check small">
                    <input class="form-check-input eq-check" type="checkbox" value="AC" id="eq4">
                    <label class="form-check-label" for="eq4">AC</label>
                  </div>
                </div>

                <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                  <i class="bi bi-search me-1"></i>Apply Search
                </button>
              </form>
            </div>
          </div>
        </div>

        <!-- Result Cards Grid -->
        <div class="col-lg-9">
          <div id="uc04Alert" class="alert d-none" role="alert"></div>

          <div class="card shadow-sm border-0 mb-3">
            <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
              <span id="matchCounter" class="fw-semibold small text-dark">Showing 5 active facilities</span>
              <span class="text-muted small">Ordered by name • 12 cards per page</span>
            </div>
          </div>

          <div id="facilityCardsRow" class="row g-3"></div>
        </div>
      </div>
    </div>

    <!-- =====================================================================
         SCREEN 2: UC-03 — P-11 PROFILE AND SECURITY
    ====================================================================== -->
    <div class="tab-pane fade" id="tab-p11">
      <div class="mb-3">
        <h4 class="fw-bold mb-0">Profile and Security <span class="text-muted fs-6">(P-11)</span></h4>
        <small class="text-muted">Update your personal profile information and manage account password.</small>
      </div>

      <div class="row g-4">
        <!-- Left Card: Profile Form -->
        <div class="col-md-6">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
              <span class="fw-semibold">Personal Profile</span>
              <span class="badge bg-primary">Role: Student</span>
            </div>
            <div class="card-body">
              <div id="profileAlert" class="alert d-none small"></div>

              <form id="profileForm" onsubmit="event.preventDefault(); saveProfile();">
                <div class="d-flex align-items-center mb-3">
                  <img id="profileAvatar" src="https://ui-avatars.com/api/?name=Calvin+Allen+Garde&background=0f294a&color=fff&size=80"
                       class="rounded-circle me-3 border" width="68" height="68" alt="Avatar">
                  <div>
                    <label class="form-label small fw-semibold mb-1">Profile Photo</label>
                    <input type="file" id="pPhoto" class="form-control form-control-sm" accept=".png,.jpg,.jpeg,.webp" onchange="previewPhoto(event)">
                    <div class="form-text small">PNG, JPG, or WEBP (Max 2 MB)</div>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label small fw-semibold">Full Name <span class="text-danger">*</span></label>
                  <input type="text" id="pName" class="form-control form-control-sm" value="Calvin Allen Garde">
                  <div id="errPName" class="invalid-feedback">Full name is required (min 2 characters).</div>
                </div>

                <div class="row g-2 mb-2">
                  <div class="col-6">
                    <label class="form-label small fw-semibold">Campus Email <i class="bi bi-lock-fill text-muted"></i></label>
                    <input type="email" class="form-control form-control-sm bg-light" value="5026211197@student.its.ac.id" readonly>
                  </div>
                  <div class="col-6">
                    <label class="form-label small fw-semibold">NRP / NIP <i class="bi bi-lock-fill text-muted"></i></label>
                    <input type="text" class="form-control form-control-sm bg-light" value="5026211197" readonly>
                  </div>
                </div>
                <p class="text-muted small mb-3"><i class="bi bi-info-circle me-1"></i>Campus email and NRP/NIP are read-only. Only a System Administrator can change them (UC-10).</p>

                <div class="mb-3">
                  <label class="form-label small fw-semibold">Department <span class="text-danger">*</span></label>
                  <input type="text" id="pDept" class="form-control form-control-sm" value="Information Systems">
                  <div id="errPDept" class="invalid-feedback">Department cannot be empty.</div>
                </div>

                <div class="mb-3">
                  <label class="form-label small fw-semibold">Phone Number</label>
                  <input type="text" id="pPhone" class="form-control form-control-sm" value="+6281234567890">
                  <div id="errPPhone" class="invalid-feedback">Enter a valid 9–15 digit phone number.</div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                  <button type="button" class="btn btn-outline-secondary btn-sm" onclick="cancelProfile()">Cancel</button>
                  <button type="submit" class="btn btn-primary btn-sm">Save Profile</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        <!-- Right Card: Change Password Form -->
        <div class="col-md-6">
          <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white fw-semibold">Security — Change Password</div>
            <div class="card-body">
              <div id="pwAlert" class="alert d-none small"></div>

              <form id="passwordForm" onsubmit="event.preventDefault(); changePassword();">
                <div class="mb-3">
                  <label class="form-label small fw-semibold">Current Password <span class="text-danger">*</span></label>
                  <input type="password" id="curPw" class="form-control form-control-sm" placeholder="Demo password: Password123">
                </div>

                <div class="mb-3">
                  <label class="form-label small fw-semibold">New Password <span class="text-danger">*</span></label>
                  <input type="password" id="newPw" class="form-control form-control-sm" placeholder="Min 8 chars, uppercase & number">
                  <div class="form-text small">Must differ from current password. Changing password revokes all other sessions.</div>
                </div>

                <div class="mb-3">
                  <label class="form-label small fw-semibold">Confirm New Password <span class="text-danger">*</span></label>
                  <input type="password" id="confPw" class="form-control form-control-sm">
                </div>

                <div class="d-flex justify-content-end gap-2 mb-4">
                  <button type="reset" class="btn btn-outline-secondary btn-sm">Reset</button>
                  <button type="submit" class="btn btn-dark btn-sm">Update Password</button>
                </div>
              </form>

              <hr>
              <h6 class="small fw-bold text-uppercase text-muted">Audit Log Entries (FR-23)</h6>
              <ul id="auditLogList" class="list-group list-group-flush small">
                <li class="list-group-item px-0 text-muted">No changes recorded in this session yet.</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- =====================================================================
         SCREEN 3: UC-03 (A6) — P-03 FORGOT PASSWORD & P-04 RESET PASSWORD
    ====================================================================== -->
    <div class="tab-pane fade" id="tab-p03">
      <div class="row g-4 justify-content-center">
        <!-- P-03 Forgot Password -->
        <div class="col-md-5">
          <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-semibold">P-03: Forgot Password</div>
            <div class="card-body">
              <p class="small text-muted">Enter your registered campus email to receive a single-use reset link valid for 60 minutes.</p>
              <div id="forgotAlert" class="alert d-none small"></div>
              <form onsubmit="event.preventDefault(); sendResetLink();">
                <div class="mb-3">
                  <label class="form-label small fw-semibold">Campus Email</label>
                  <input type="email" id="forgotEmail" class="form-control form-control-sm" value="5026211197@student.its.ac.id" required>
                </div>
                <button type="submit" class="btn btn-primary btn-sm w-100">Send Reset Link</button>
              </form>
            </div>
          </div>
        </div>

        <!-- P-04 Reset Password -->
        <div class="col-md-5">
          <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-semibold">P-04: Reset Password</div>
            <div class="card-body">
              <p class="small text-muted">Opened from the single-use email link. Enter your new password twice.</p>
              <div id="resetAlert" class="alert d-none small"></div>
              <form onsubmit="event.preventDefault(); submitResetPassword();">
                <div class="mb-3">
                  <label class="form-label small fw-semibold">New Password</label>
                  <input type="password" id="resetNewPw" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                  <label class="form-label small fw-semibold">Confirm New Password</label>
                  <input type="password" id="resetConfPw" class="form-control form-control-sm" required>
                </div>
                <button type="submit" class="btn btn-success btn-sm w-100">Confirm New Password</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- Bootstrap JS & Prototype Logic -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Sample Data matching CampusBook Domain Model
    const todayStr = new Date().toISOString().split('T')[0];
    document.getElementById('fDate').value = todayStr;

    const facilities = [
      { id: 'FAC-01', name: 'Auditorium Utama', type: 'Hall', building: 'Rektorat', capacity: 300, equipment: ['Projector', 'Sound System', 'AC'], status: 'Free', img: 'https://images.unsplash.com/photo-1517457373958-b7bdd4587205?w=600&q=80' },
      { id: 'FAC-02', name: 'Lab Rekayasa Perangkat Lunak', type: 'Laboratory', building: 'Departemen Sistem Informasi', capacity: 40, equipment: ['PC Workstations', 'Projector', 'AC'], status: 'Booked', img: 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=600&q=80' },
      { id: 'FAC-03', name: 'Lab Manajemen & Bisnis', type: 'Laboratory', building: 'Departemen Sistem Informasi', capacity: 35, equipment: ['Projector', 'AC'], status: 'Free', img: 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&q=80' },
      { id: 'FAC-04', name: 'Ruang Kelas SI-201', type: 'Classroom', building: 'Departemen Sistem Informasi', capacity: 60, equipment: ['Projector', 'AC'], status: 'Pending', img: 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=600&q=80' },
      { id: 'FAC-05', name: 'Ruang Seminar Tower 2', type: 'Hall', building: 'Tower 2 ITS', capacity: 120, equipment: ['Projector', 'Sound System', 'AC'], status: 'Free', img: 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=600&q=80' }
    ];

    function renderCards(list, showStatusBadge) {
      const row = document.getElementById('facilityCardsRow');
      document.getElementById('matchCounter').textContent = `Showing ${list.length} matching facilit${list.length === 1 ? 'y' : 'ies'}`;
      if (list.length === 0) {
        row.innerHTML = `<div class="col-12"><div class="card border-0 shadow-sm p-4 text-center">
          <p class="mb-2 fw-semibold">No facilities match your filter criteria.</p>
          <div><button class="btn btn-primary btn-sm" onclick="resetSearch()">Clear filters</button></div>
        </div></div>`;
        return;
      }
      row.innerHTML = list.map(f => {
        const badgeColor = f.status === 'Free' ? 'bg-success' : (f.status === 'Pending' ? 'bg-warning text-dark' : 'bg-danger');
        const badge = showStatusBadge ? `<span class="badge ${badgeColor}">${f.status}</span>` : `<span class="badge bg-secondary">Active</span>`;
        return `
          <div class="col-md-6 col-xl-4">
            <div class="card facility-card h-100 border-0 shadow-sm" onclick="alert('Navigating to P-06 Facility Detail & Availability (UC-05) for: ${f.name}')">
              <img src="${f.img}" class="card-img-top facility-img" alt="${f.name}">
              <div class="card-body d-flex flex-column justify-content-between">
                <div>
                  <div class="d-flex justify-content-between align-items-start gap-1 mb-1">
                    <h6 class="fw-bold mb-0">${f.name}</h6>
                    ${badge}
                  </div>
                  <p class="text-muted small mb-2">${f.building} • ${f.type}</p>
                  <p class="small mb-2"><i class="bi bi-people-fill me-1 text-primary"></i>Capacity: <strong>${f.capacity}</strong></p>
                </div>
                <div class="pt-2 border-top">
                  ${f.equipment.map(e => `<span class="badge bg-light text-dark border me-1 mb-1">${e}</span>`).join('')}
                </div>
              </div>
            </div>
          </div>`;
      }).join('');
    }

    function applySearch() {
      const alertBox = document.getElementById('uc04Alert');
      alertBox.classList.add('d-none');

      const kw = document.getElementById('fKeyword').value.trim().toLowerCase();
      const type = document.getElementById('fType').value;
      const bld = document.getElementById('fBuilding').value;
      const cap = parseInt(document.getElementById('fCapacity').value || '0', 10);
      const dt = document.getElementById('fDate').value;
      const st = document.getElementById('fStart').value;
      const et = document.getElementById('fEnd').value;
      const reqEq = Array.from(document.querySelectorAll('.eq-check:checked')).map(c => c.value);

      if (dt && dt < todayStr) {
        alertBox.className = 'alert alert-danger small';
        alertBox.textContent = `Date cannot be in the past (Alternate Course A3). Nearest valid date is ${todayStr}.`;
        alertBox.classList.remove('d-none');
        return;
      }
      if (st && et && et <= st) {
        alertBox.className = 'alert alert-danger small';
        alertBox.textContent = 'End time must be later than start time (Alternate Course A2).';
        alertBox.classList.remove('d-none');
        return;
      }

      const filtered = facilities.filter(f => {
        if (kw && !f.name.toLowerCase().includes(kw) && !f.building.toLowerCase().includes(kw)) return false;
        if (type && f.type !== type) return false;
        if (bld && f.building !== bld) return false;
        if (cap && f.capacity < cap) return false;
        if (reqEq.length && !reqEq.every(e => f.equipment.includes(e))) return false;
        return true;
      }).sort((a, b) => a.name.localeCompare(b.name));

      const hasSlot = Boolean(st && et);
      if (hasSlot && filtered.length > 0 && filtered.every(f => f.status === 'Booked')) {
        alertBox.className = 'alert alert-warning small d-flex justify-content-between align-items-center';
        alertBox.innerHTML = `<span>All matching facilities are <strong>Booked</strong> for ${st}–${et} (Alternate Course A6).</span>
          <button class="btn btn-sm btn-warning fw-semibold" onclick="document.getElementById('fStart').value='08:00';document.getElementById('fEnd').value='12:00';applySearch();">Widen ±1 hr</button>`;
        alertBox.classList.remove('d-none');
      }
      renderCards(filtered, hasSlot);
    }

    function resetSearch() {
      document.getElementById('uc04Form').reset();
      document.getElementById('fDate').value = todayStr;
      document.getElementById('uc04Alert').classList.add('d-none');
      renderCards([...facilities].sort((a, b) => a.name.localeCompare(b.name)), false);
    }

    // UC-03 Profile & Password Logic
    let storedPassword = 'Password123';
    function addAudit(action, detail) {
      const list = document.getElementById('auditLogList');
      if (list.children[0]?.classList.contains('text-muted')) list.innerHTML = '';
      const li = document.createElement('li');
      li.className = 'list-group-item px-0';
      li.innerHTML = `<span class="badge bg-info text-dark me-1">${action}</span> ${detail} <span class="text-muted float-end">${new Date().toLocaleTimeString()}</span>`;
      list.prepend(li);
    }

    function previewPhoto(e) {
      const file = e.target.files[0];
      if (!file) return;
      if (file.size > 2 * 1024 * 1024) {
        const a = document.getElementById('profileAlert');
        a.className = 'alert alert-danger small';
        a.textContent = 'Photo rejected (A2): Maximum file size is 2 MB.';
        a.classList.remove('d-none');
        e.target.value = '';
        return;
      }
      document.getElementById('profileAvatar').src = URL.createObjectURL(file);
    }

    function saveProfile() {
      const nameEl = document.getElementById('pName');
      const deptEl = document.getElementById('pDept');
      const phoneEl = document.getElementById('pPhone');
      let valid = true;

      [nameEl, deptEl, phoneEl].forEach(el => el.classList.remove('is-invalid'));
      if (nameEl.value.trim().length < 2) { nameEl.classList.add('is-invalid'); valid = false; }
      if (!deptEl.value.trim()) { deptEl.classList.add('is-invalid'); valid = false; }
      if (phoneEl.value.trim() && !/^\+?[0-9]{9,15}$/.test(phoneEl.value.trim())) { phoneEl.classList.add('is-invalid'); valid = false; }

      const alertBox = document.getElementById('profileAlert');
      if (!valid) {
        alertBox.className = 'alert alert-danger small';
        alertBox.textContent = 'Please correct the highlighted profile fields (Alternate Course A1).';
        alertBox.classList.remove('d-none');
        return;
      }
      alertBox.className = 'alert alert-success small';
      alertBox.textContent = 'Profile updated and recorded in AuditLogEntry.';
      alertBox.classList.remove('d-none');
      addAudit('PROFILE_UPDATED', `Updated profile for ${nameEl.value.trim()}`);
    }

    function cancelProfile() {
      document.getElementById('profileForm').reset();
      document.getElementById('profileAlert').classList.add('d-none');
    }

    function changePassword() {
      const cur = document.getElementById('curPw').value;
      const nw = document.getElementById('newPw').value;
      const cf = document.getElementById('confPw').value;
      const alertBox = document.getElementById('pwAlert');

      if (cur !== storedPassword) {
        alertBox.className = 'alert alert-danger small';
        alertBox.textContent = 'Current password is incorrect (Alternate Course A4).';
        alertBox.classList.remove('d-none');
        document.getElementById('passwordForm').reset();
        return;
      }
      if (nw !== cf || nw === cur || nw.length < 8 || !/[A-Z]/.test(nw) || !/\d/.test(nw)) {
        alertBox.className = 'alert alert-danger small';
        alertBox.textContent = 'New password must be ≥8 chars with uppercase & number, match confirmation, and differ from current (Alternate Course A5).';
        alertBox.classList.remove('d-none');
        return;
      }
      storedPassword = nw;
      document.getElementById('passwordForm').reset();
      alertBox.className = 'alert alert-success small';
      alertBox.textContent = 'Password changed! Other sessions invalidated and confirmation email sent.';
      alertBox.classList.remove('d-none');
      addAudit('PASSWORD_CHANGED', 'Password updated & sessions revoked');
    }

    function sendResetLink() {
      const a = document.getElementById('forgotAlert');
      a.className = 'alert alert-info small';
      a.textContent = 'If that campus email belongs to an Active account, a single-use reset link valid for 60 minutes has been sent.';
      a.classList.remove('d-none');
    }

    function submitResetPassword() {
      const nw = document.getElementById('resetNewPw').value;
      const cf = document.getElementById('resetConfPw').value;
      const a = document.getElementById('resetAlert');
      if (nw !== cf || nw.length < 8) {
        a.className = 'alert alert-danger small';
        a.textContent = 'Passwords must match and be at least 8 characters.';
        a.classList.remove('d-none');
        return;
      }
      storedPassword = nw;
      a.className = 'alert alert-success small';
      a.textContent = 'Password reset complete. All active sessions have been revoked.';
      a.classList.remove('d-none');
      addAudit('PASSWORD_RESET', 'Password reset via P-04 token');
    }

    // Initialize P-05 view
    resetSearch();
  </script>
</body>
</html>