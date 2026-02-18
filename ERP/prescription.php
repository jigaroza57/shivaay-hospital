<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Shivaay Children Hospital - Prescription</title>
   <!-- Favicon -->
    <link rel="shortcut icon" href="../img/favicon.png">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root {
      --brand: #0d6efd;
      --muted: #6c757d;
    }

    body {
      background: #f6f8fb;
      padding: 2rem;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, 'Helvetica Neue', Arial
    }

    .prescription-card {
      max-width: 900px;
      margin: 0 auto;
      background: white;
      border-radius: 12px;
      padding: 24px;
      box-shadow: 0 8px 30px rgba(13, 40, 72, 0.08);
    }

    .clinic-logo {
      width: 84px;
      height: 84px;
      object-fit: cover;
      border-radius: 12px;
      border: 2px solid rgba(0, 0, 0, 0.06)
    }

    .clinic-name {
      font-weight: 700;
      color: var(--brand);
      letter-spacing: 0.2px
    }

    .clinic-meta {
      color: var(--muted);
      font-size: 0.92rem
    }

    .prescription-title {
      background: linear-gradient(90deg, rgba(13, 110, 253, 0.06), rgba(13, 110, 253, 0.02));
      padding: 10px;
      border-radius: 8px;
      margin-top: 10px
    }

    .rx-table th {
      background: transparent;
      border-top: 0
    }

    .pill {
      display: inline-block;
      padding: 6px 10px;
      border-radius: 999px;
      background: rgba(13, 110, 253, 0.08);
      color: var(--brand);
      font-weight: 600;
      font-size: 0.82rem
    }

    .footer-note {
      font-size: 0.9rem;
      color: #495057
    }

    /* print styles */
    @media print {
      body {
        background: white;
        padding: 0
      }

      .prescription-card {
        box-shadow: none;
        border-radius: 0;
        padding: 12px;
        margin: 0
      }

      .no-print {
        display: none
      }
    }

    /* responsive tweaks */
    @media (max-width:575px) {
      .clinic-logo {
        width: 64px;
        height: 64px
      }

      .prescription-card {
        padding: 16px
      }
    }
  </style>
</head>

<body>
  <div class="prescription-card">
    <div class="d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-3">
        <!-- <img src="https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?q=80&w=400&auto=format&fit=crop&ixlib=rb-4.0.3&s=example" alt="Clinic logo" class="clinic-logo"> -->
        <div>
          <img src="../img/bg_logo.png" style="width: 25vh;" alt="">
          <!-- <div class="clinic-name fs-4">Green Leaf Clinic</div> -->
          <div class="clinic-meta" style="font-weight: bold; ">Dr. Sudhir Jadhav</div>
          <div class="clinic-meta">Third Floor, Shanti Height, Top-3 Rd, <br> opposite D-Mart, B.A.D.A. Vikash Path, <br> Adhewada, Bhavnagar, Gujarat 364001</div>
        </div>
      </div>
      <div class="text-end">
        <div class="pill">Prescription</div>
        <div class="text-muted mt-2">Date: <strong id="rx-date">10 Dec 2025</strong></div>
      </div>
    </div>

    <div class="prescription-title d-flex justify-content-between align-items-center mt-3">
      <div>
        <div class="fw-semibold">Patient</div>
        <div class="d-flex gap-3 align-items-center">
          <div>
            <div class="fw-bold">Name: <span id="patient-name">Rita Patel</span></div>
            <div class="text-muted">Age / Sex: <span id="patient-age">34</span> / <span id="patient-sex">F</span></div>
          </div>
          <div>
            <div class="fw-bold">ID: <span id="patient-id">#PT12345</span></div>
            <div class="text-muted">Ref: <span id="referral">OPD-456</span></div>
          </div>
        </div>
      </div>
      <div class="text-end">
        <div class="fw-semibold">BP: <span id="bp">120/80</span></div>
        <div class="text-muted">Pulse: <span id="pulse">78</span> / Temp: <span id="temp">98.6°F</span></div>
      </div>
    </div>

    <hr>

    <div class="table-responsive">
      <table class="table align-middle rx-table">
        <thead>
          <tr>
            <th style="width:8%">#</th>
            <th style="width:40%">Medicine</th>
            <th style="width:20%">Strength / Form</th>
            <th style="width:18%">Dosage</th>
            <th style="width:14%">Duration</th>
          </tr>
        </thead>
        <tbody id="med-list">
          <tr>
            <td>1</td>
            <td><strong>Paracetamol</strong>
              <div class="text-muted small">For fever / pain</div>
            </td>
            <td>500 mg — Tablet</td>
            <td>1 tablet — TDS</td>
            <td>5 days</td>
          </tr>
          <tr>
            <td>2</td>
            <td><strong>Amoxicillin</strong>
              <div class="text-muted small">If infection suspected</div>
            </td>
            <td>500 mg — Capsule</td>
            <td>1 capsule — BD</td>
            <td>7 days</td>
          </tr>
          <tr>
            <td>3</td>
            <td><strong>Ondansetron</strong>
              <div class="text-muted small">For nausea</div>
            </td>
            <td>4 mg — Tablet</td>
            <td>1 tablet — SOS</td>
            <td>As needed</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="row mt-3">
      <div class="col-md-8">
        <div class="fw-semibold">Directions / Notes</div>
        <div class="border rounded p-3 mt-2">
          <p class="mb-1">• Take medicines after food unless advised otherwise.</p>
          <p class="mb-1">• Drink plenty of fluids and rest. Return if fever persists beyond 3 days.</p>
          <p class="mb-0 text-muted small">All prescriptions are for the named patient only.</p>
        </div>
      </div>
      <div class="col-md-4 text-end">
       
        <div class="mt-4">
        <div class="fw-semibold">Dr. Shudhir Jadhav</div>
         <div class="fw-semibold">Doctor</div>

          <!-- <img src="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='180' height='60'><text x='10' y='40' font-size='32' font-family='cursive' fill='%230d6efd'>A. Kumar</text></svg>" alt="signature" style="max-width:180px">
          <div class="text-muted small">Reg. No: MD-98765</div> -->
        </div>
      </div>
    </div>

    <hr>
    <!-- <div class="d-flex justify-content-between align-items-center">
      <div class="footer-note">Scan for patient copy: <span class="text-muted small">(Use clinic QR on final print)</span></div>
      <div class="text-end text-muted small">© Green Leaf Clinic</div>
    </div> -->

    <div class="mt-3 d-flex gap-2 no-print">
      <button class="btn btn-outline-primary" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
      <button class="btn btn-primary" onclick="downloadHTML()"><i class="bi bi-download"></i> Download</button>
    </div>
  </div>

  <script>
    // small helper: download current page HTML as a file
    function downloadHTML() {
      const blob = new Blob([document.documentElement.outerHTML], {
        type: 'text/html'
      });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'prescription.html';
      document.body.appendChild(a);
      a.click();
      a.remove();
      URL.revokeObjectURL(url);
    }

    // set today's date in a localized friendly format
    document.addEventListener('DOMContentLoaded', () => {
      const d = new Date();
      const opts = {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
      };
      document.getElementById('rx-date').textContent = d.toLocaleDateString(undefined, opts);
    });
  </script>

</body>

</html>