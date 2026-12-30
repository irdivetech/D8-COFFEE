<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Staff Portal Login — DNEIGHTT COFFEE</title>
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-icons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/dneightt-style.css') }}">

  <style>
    body {
      background-color: var(--d8-navy);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: var(--d8-font-sans);
      margin: 0;
      padding: 20px;
    }
    .login-card {
      background: #FFFFFF;
      border-radius: 24px;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
      width: 100%;
      max-width: 440px;
      overflow: hidden;
    }
    .login-header {
      background-color: var(--d8-cream);
      padding: 36px 28px 24px;
      text-align: center;
      border-bottom: 2px solid rgba(19, 21, 46, 0.08);
    }
  </style>
</head>
<body>

  <div class="login-card">
    
    <!-- Header with Brand Logo -->
    <div class="login-header">
      <img src="{{ asset('assets/images/brand/d8-logo.png') }}" alt="D8 Logo" height="54" class="mb-3">
      <h1 class="fs-4 fw-bold text-d8-navy font-serif mb-1 letter-spacing-1">DNEIGHTT COFFEE</h1>
      <div class="small text-muted letter-spacing-2" style="font-size: 0.72rem;">STAFF &amp; MANAGEMENT PORTAL</div>
    </div>

    <!-- Login Form -->
    <div class="p-4 p-md-4">
      
      @if (session('success'))
        <div class="alert alert-success small rounded-3 py-2">
          {{ session('success') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger small rounded-3 py-2">
          <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
        </div>
      @endif

      <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="mb-3">
          <label class="form-label small fw-bold text-d8-navy" for="emailInput">
            <i class="bi bi-envelope me-1"></i> Staff Email
          </label>
          <input type="email" name="email" id="emailInput" class="form-control rounded-3 py-2 px-3" 
                 placeholder="e.g. cashier@dneightt.com" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="mb-3">
          <div class="d-flex justify-content-between align-items-center">
            <label class="form-label small fw-bold text-d8-navy" for="passwordInput">
              <i class="bi bi-lock me-1"></i> Password
            </label>
          </div>
          <input type="password" name="password" id="passwordInput" class="form-control rounded-3 py-2 px-3" 
                 placeholder="••••••••" required>
        </div>

        <div class="d-flex align-items-center justify-content-between mb-4">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
            <label class="form-check-label small text-muted" for="rememberMe">
              Remember me
            </label>
          </div>
        </div>

        <button type="submit" class="btn btn-d8-navy w-100 py-3 rounded-pill text-d8-cream fw-bold shadow mb-3">
          <i class="bi bi-box-arrow-in-right me-2"></i> SIGN IN TO PORTAL
        </button>

      </form>

      <!-- Quick Demo Account Fillers -->
      <div class="border-top pt-3 text-center">
        <div class="small text-muted mb-2" style="font-size: 0.75rem;">Quick Sign-in Credential (Demo):</div>
        <div class="d-flex gap-2 justify-content-center">
          <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1" style="font-size: 0.75rem;" 
                  onclick="document.getElementById('emailInput').value='cashier@dneightt.com'; document.getElementById('passwordInput').value='password';">
            <i class="bi bi-person-badge me-1"></i> Kasir
          </button>
          <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-1" style="font-size: 0.75rem;" 
                  onclick="document.getElementById('emailInput').value='admin@dneightt.com'; document.getElementById('passwordInput').value='password';">
            <i class="bi bi-shield-lock me-1"></i> Admin
          </button>
        </div>
      </div>

    </div>

    <!-- Card Footer -->
    <div class="py-2 text-center bg-light border-top small text-muted" style="font-size: 0.75rem;">
      <a href="{{ route('home') }}" class="text-decoration-none text-muted">
        &larr; Return to Customer Website
      </a>
    </div>

  </div>

</body>
</html>
