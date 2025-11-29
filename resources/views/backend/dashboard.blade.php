<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Single Page Dashboard</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      border: none;
      border-radius: 10px;
    }
    .card-title {
      font-size: 1rem;
      color: #6c757d;
    }
  </style>
</head>
<body>
  <header class="bg-primary text-white py-3 mb-4 shadow-sm">
    <div class="container">
      <div class="d-flex justify-content-between align-items-center">
        <h3 class="mb-0">admin Dashboard</h3>
        <a href="{{ url('logout2') }}" class="btn btn-light btn-sm">Logout</a>
      </div>
    </div>
  </header>
  <div class="container">
    <h4 class="mb-3">Overview</h4>
    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <div class="card text-center p-3 shadow-sm">
          <h6 class="card-title">Users</h6>
          <h3 class="fw-bold">1,250</h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-3 shadow-sm">
          <h6 class="card-title">Revenue</h6>
          <h3 class="fw-bold">$12,480</h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-3 shadow-sm">
          <h6 class="card-title">Orders</h6>
          <h3 class="fw-bold">324</h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-3 shadow-sm">
          <h6 class="card-title">Feedback</h6>
          <h3 class="fw-bold">96%</h3>
        </div>
      </div>
    </div>

    <div class="card shadow-sm">
      <div class="card-header bg-white">
        <h5 class="mb-0">Recent Users</h5>
      </div>
      <div class="card-body">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Joined</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>John Doe</td>
              <td>john@example.com</td>
              <td>Oct 15, 2025</td>
              <td><span class="badge bg-success">Active</span></td>
            </tr>
            <tr>
              <td>2</td>
              <td>Jane Smith</td>
              <td>jane@example.com</td>
              <td>Oct 20, 2025</td>
              <td><span class="badge bg-warning">Pending</span></td>
            </tr>
            <tr>
              <td>3</td>
              <td>Michael Brown</td>
              <td>michael@example.com</td>
              <td>Oct 25, 2025</td>
              <td><span class="badge bg-danger">Banned</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
