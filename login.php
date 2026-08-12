<?php
// Initialize secure session options
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    ini_set('session.cookie_secure', 1);
}
session_start();

// Generate CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Track login failures for simulated Brute Force Protection
$lockout_duration = 30; // seconds
$max_attempts = 5;
$is_locked = false;
$seconds_left = 0;

if (isset($_SESSION['lockout_time'])) {
    $time_diff = time() - $_SESSION['lockout_time'];
    if ($time_diff < $lockout_duration) {
        $is_locked = true;
        $seconds_left = $lockout_duration - $time_diff;
    } else {
        unset($_SESSION['lockout_time']);
        $_SESSION['login_attempts'] = 0;
    }
}

$error_msg = '';
$success_msg = '';
$action = $_POST['action'] ?? '';

// Simple session-based user registry for mock database demo
if (empty($_SESSION['mock_users'])) {
    $_SESSION['mock_users'] = [
        'demo@tennishubpadel.com' => password_hash('SecurePass123!', PASSWORD_DEFAULT)
    ];
}

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Verify CSRF Token
    $post_csrf = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $post_csrf)) {
        $error_msg = 'Security validation failed. Please reload the page and try again.';
    } elseif ($is_locked) {
        $error_msg = "Account temporarily locked. Please wait {$seconds_left} seconds.";
    } else {
        $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (!$email) {
            $error_msg = 'Please enter a valid email address.';
        } elseif (empty($password)) {
            $error_msg = 'Please enter your password.';
        } elseif ($action === 'login') {
            if (isset($_SESSION['mock_users'][$email]) && password_verify($password, $_SESSION['mock_users'][$email])) {
                $_SESSION['login_attempts'] = 0;
                $_SESSION['user_email'] = $email;
                $success_msg = 'Logged in successfully! Redirecting…';
            } else {
                $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
                if ($_SESSION['login_attempts'] >= $max_attempts) {
                    $_SESSION['lockout_time'] = time();
                    $is_locked = true;
                    $seconds_left = $lockout_duration;
                    $error_msg = 'Too many failed attempts. Login locked for 30 seconds.';
                } else {
                    $remaining = $max_attempts - $_SESSION['login_attempts'];
                    $error_msg = "Invalid email or password. {$remaining} attempts remaining.";
                }
            }
        } elseif ($action === 'register') {
            $uppercase = preg_match('@[A-Z]@', $password);
            $lowercase = preg_match('@[a-z]@', $password);
            $number    = preg_match('@[0-9]@', $password);
            $special   = preg_match('@[^\w]@', $password);

            if (strlen($password) < 8 || !$uppercase || !$lowercase || !$number || !$special) {
                $error_msg = 'Password must be 8+ characters with uppercase, lowercase, number, and special character.';
            } elseif (isset($_SESSION['mock_users'][$email])) {
                $error_msg = 'An account with this email already exists.';
            } else {
                $_SESSION['mock_users'][$email] = password_hash($password, PASSWORD_DEFAULT);
                $success_msg = 'Account created! You can now log in.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Sign In | TennisHub Padel</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800;900&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <style>
    :root {
      --ink: #062532;
      --deep: #031f2b;
      --lime: #caff36;
      --paper: #f5f7f6;
      --line: #d8e0dc;
      --muted: #5c7075;
    }
    * { box-sizing: border-box; margin: 0; }
    body {
      min-height: 100dvh;
      background: var(--paper);
      color: var(--ink);
      font-family: 'Barlow Condensed', Arial, sans-serif;
      display: flex;
      flex-direction: column;
    }
    a { color: inherit; text-decoration: none; }
    button { font: inherit; }

    /* ===== Minimal top bar ===== */
    .login-topbar {
      background: var(--deep);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 14px 30px;
    }
    .login-topbar .logo-link {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .login-topbar .logo-link img {
      height: 40px;
      display: block;
    }
    .login-topbar .back-link {
      color: #92b4c1;
      font-family: 'DM Mono', monospace;
      font-size: 12px;
      display: flex;
      align-items: center;
      gap: 6px;
      transition: color 0.2s;
    }
    .login-topbar .back-link:hover {
      color: #fff;
    }

    /* ===== Split layout ===== */
    .login-wrapper {
      flex: 1;
      display: grid;
      grid-template-columns: 1fr 1fr;
      min-height: 0;
    }

    /* Left: Visual showcase */
    .login-visual {
      background: linear-gradient(160deg, #031f2b 0%, #0c4a5e 50%, #062532 100%);
      color: #fff;
      padding: 60px 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      position: relative;
      overflow: hidden;
    }
    .login-visual::before {
      content: '';
      position: absolute;
      inset: 0;
      background: url('https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=1200&q=80') center/cover;
      opacity: 0.08;
    }
    .login-visual > * { position: relative; z-index: 2; }

    .visual-badge {
      font-family: 'DM Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.1em;
      color: var(--lime);
      margin-bottom: 20px;
      text-transform: uppercase;
    }
    .login-visual h1 {
      font-size: 52px;
      font-weight: 900;
      line-height: 0.92;
      text-transform: uppercase;
      letter-spacing: -1.5px;
      margin-bottom: 20px;
    }
    .login-visual h1 span { color: var(--lime); }
    .login-visual > p {
      font-family: Arial, sans-serif;
      font-size: 15px;
      line-height: 1.6;
      color: #92b4c1;
      max-width: 380px;
      margin-bottom: 45px;
    }

    .security-features {
      display: flex;
      flex-direction: column;
      gap: 22px;
    }
    .sec-feature {
      display: flex;
      align-items: flex-start;
      gap: 14px;
    }
    .sec-icon {
      width: 36px;
      height: 36px;
      border-radius: 8px;
      background: rgba(202, 255, 54, 0.1);
      border: 1px solid rgba(202, 255, 54, 0.15);
      color: var(--lime);
      display: grid;
      place-items: center;
      font-size: 14px;
      flex: 0 0 36px;
    }
    .sec-feature h4 {
      font-size: 14px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.3px;
      margin: 0 0 3px;
    }
    .sec-feature p {
      font-family: Arial, sans-serif;
      font-size: 12px;
      color: #7aa3b0;
      margin: 0;
      line-height: 1.4;
    }

    /* Right: Form side */
    .login-form-side {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 50px 45px;
      background: #fff;
    }
    .form-card {
      width: 100%;
      max-width: 420px;
    }

    /* Tabs */
    .auth-tabs {
      display: flex;
      gap: 6px;
      margin-bottom: 35px;
      background: #f0f3f1;
      border-radius: 8px;
      padding: 4px;
    }
    .auth-tab {
      flex: 1;
      background: none;
      border: 0;
      padding: 12px 0;
      font-size: 15px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: var(--muted);
      cursor: pointer;
      border-radius: 6px;
      transition: all 0.2s;
    }
    .auth-tab.active {
      background: #fff;
      color: var(--ink);
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    /* Form inputs */
    .input-group {
      margin-bottom: 22px;
    }
    .input-group label {
      display: block;
      font-family: 'DM Mono', monospace;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 0.05em;
      color: var(--muted);
      margin-bottom: 8px;
      text-transform: uppercase;
    }
    .input-wrapper {
      position: relative;
    }
    .input-wrapper i.prefix-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #a0b0b4;
      font-size: 14px;
      pointer-events: none;
    }
    .input-control {
      width: 100%;
      height: 48px;
      padding: 10px 15px 10px 42px;
      border: 1.5px solid var(--line);
      border-radius: 8px;
      font-family: Arial, sans-serif;
      font-size: 14px;
      outline: none;
      background: #fcfdfc;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    .input-control:focus {
      border-color: var(--ink);
      box-shadow: 0 0 0 3px rgba(6, 37, 50, 0.06);
      background: #fff;
    }
    .toggle-password {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: 0;
      color: #a0b0b4;
      cursor: pointer;
      padding: 5px;
      font-size: 14px;
      transition: color 0.2s;
    }
    .toggle-password:hover { color: var(--ink); }

    /* Password Strength Meter */
    .strength-meter { margin-top: 10px; display: none; }
    .strength-meter.visible { display: block; }
    .strength-bars {
      display: flex;
      gap: 4px;
      height: 4px;
    }
    .strength-bars span {
      flex: 1;
      background: #e2e6e4;
      border-radius: 2px;
      transition: background 0.3s;
    }
    .strength-label {
      font-family: 'DM Mono', monospace;
      font-size: 10px;
      margin-top: 6px;
      color: var(--muted);
    }

    /* MFA option */
    .mfa-option {
      background: #f0f7ff;
      border: 1px solid #c4dff5;
      border-radius: 8px;
      padding: 14px 16px;
      margin-bottom: 22px;
      display: none;
    }
    .mfa-option.visible { display: block; }
    .mfa-option label {
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      font-size: 13px;
      font-weight: 700;
      color: #1a4971;
    }
    .mfa-option input[type="checkbox"] { accent-color: #1a4971; }
    .mfa-option .mfa-desc {
      font-family: Arial, sans-serif;
      font-size: 11px;
      color: #5c7d94;
      margin: 6px 0 0 25px;
    }

    /* Form options row */
    .form-options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
      font-family: Arial, sans-serif;
      font-size: 13px;
    }
    .remember-me {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      color: var(--muted);
    }
    .remember-me input { accent-color: var(--ink); cursor: pointer; }
    .forgot-link {
      color: #14605e;
      font-weight: 600;
      transition: color 0.2s;
    }
    .forgot-link:hover { text-decoration: underline; }

    /* Submit button */
    .submit-btn {
      width: 100%;
      height: 50px;
      background: var(--ink);
      color: #fff;
      border: 0;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 800;
      letter-spacing: 0.5px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: background 0.2s, transform 0.1s;
    }
    .submit-btn:hover { background: #0e3d50; }
    .submit-btn:active { transform: scale(0.98); }

    /* Social divider & buttons */
    .divider {
      display: flex;
      align-items: center;
      gap: 14px;
      margin: 28px 0;
      font-family: 'DM Mono', monospace;
      font-size: 10px;
      color: #a0b0b4;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .divider::before, .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--line);
    }
    .social-buttons {
      display: flex;
      gap: 12px;
    }
    .social-btn {
      flex: 1;
      height: 44px;
      border: 1.5px solid var(--line);
      border-radius: 8px;
      background: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      font-size: 13px;
      font-weight: 700;
      color: var(--ink);
      cursor: pointer;
      transition: border-color 0.2s, background 0.2s;
    }
    .social-btn:hover {
      border-color: var(--ink);
      background: #f8faf9;
    }
    .social-btn i { font-size: 16px; }

    /* Alerts */
    .alert {
      padding: 14px 16px;
      border-radius: 8px;
      margin-bottom: 22px;
      font-family: Arial, sans-serif;
      font-size: 13px;
      line-height: 1.4;
      display: flex;
      align-items: flex-start;
      gap: 10px;
    }
    .alert i { margin-top: 2px; flex: 0 0 16px; }
    .alert-error {
      background: #fef2f2;
      border: 1px solid #fca5a5;
      color: #991b1b;
    }
    .alert-success {
      background: #ecfdf5;
      border: 1px solid #6ee7b7;
      color: #065f46;
    }

    /* Bottom bar */
    .login-footer {
      background: var(--deep);
      color: #5a7c85;
      font-family: 'DM Mono', monospace;
      font-size: 10px;
      text-align: center;
      padding: 16px 20px;
      display: flex;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
    }
    .login-footer a { color: #7aa3b0; transition: color 0.2s; }
    .login-footer a:hover { color: #fff; }

    /* Responsive */
    @media (max-width: 850px) {
      .login-wrapper { grid-template-columns: 1fr; }
      .login-visual { display: none; }
      .login-form-side { padding: 40px 25px; }
    }
  </style>
</head>
<body>

  <!-- Minimal branded top bar — no full navigation, no mega menu, no cart -->
  <div class="login-topbar">
    <a class="logo-link" href="index.php">
      <img src="https://d2f594itnhlick.cloudfront.net/media/logo/stores/1/logo-1_1_1__2_.png" alt="TennisHub Padel">
    </a>
    <a class="back-link" href="index.php">
      <i class="fa-solid fa-arrow-left"></i> Back to Store
    </a>
  </div>

  <div class="login-wrapper">
    <!-- Left: Visual & Security Info -->
    <div class="login-visual">
      <div class="visual-badge"><i class="fa-solid fa-shield-halved"></i>&nbsp; Secure Authentication</div>
      <h1>Welcome<br>Back to the <span>Court.</span></h1>
      <p>Sign in to access your orders, track shipments, manage your wishlist, and unlock exclusive member pricing on premium padel gear.</p>

      <div class="security-features">
        <div class="sec-feature">
          <div class="sec-icon"><i class="fa-solid fa-fingerprint"></i></div>
          <div>
            <h4>CSRF Protection</h4>
            <p>Every form submission is validated against session-bound security tokens.</p>
          </div>
        </div>
        <div class="sec-feature">
          <div class="sec-icon"><i class="fa-solid fa-ban"></i></div>
          <div>
            <h4>Brute Force Guard</h4>
            <p>Automated rate limiting locks accounts after 5 failed attempts for 30 seconds.</p>
          </div>
        </div>
        <div class="sec-feature">
          <div class="sec-icon"><i class="fa-solid fa-database"></i></div>
          <div>
            <h4>Hashed Credentials</h4>
            <p>Passwords are stored using bcrypt hashing — never in plain text.</p>
          </div>
        </div>
        <div class="sec-feature">
          <div class="sec-icon"><i class="fa-solid fa-lock"></i></div>
          <div>
            <h4>HTTP-Only Sessions</h4>
            <p>Session cookies are HTTP-only and restricted to prevent XSS access.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Right: Authentication Form -->
    <div class="login-form-side">
      <div class="form-card">
        <div class="auth-tabs">
          <button class="auth-tab active" id="tabLogin" onclick="switchTab('login')">Sign In</button>
          <button class="auth-tab" id="tabRegister" onclick="switchTab('register')">Create Account</button>
        </div>

        <?php if ($error_msg): ?>
          <div class="alert alert-error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div><?= htmlspecialchars($error_msg) ?></div>
          </div>
        <?php endif; ?>

        <?php if ($success_msg): ?>
          <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <div><?= htmlspecialchars($success_msg) ?></div>
          </div>
        <?php endif; ?>

        <form action="login.php" method="post" id="authForm" onsubmit="return validateForm()">
          <input type="hidden" name="action" id="formAction" value="login">
          <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

          <!-- Email -->
          <div class="input-group">
            <label for="email">Email Address</label>
            <div class="input-wrapper">
              <i class="prefix-icon fa-solid fa-envelope"></i>
              <input class="input-control" type="email" id="email" name="email" required placeholder="you@example.com" autocomplete="email">
            </div>
          </div>

          <!-- Password -->
          <div class="input-group">
            <label for="password">Password</label>
            <div class="input-wrapper">
              <i class="prefix-icon fa-solid fa-lock"></i>
              <input class="input-control" type="password" id="password" name="password" required placeholder="••••••••" autocomplete="current-password" oninput="checkStrength(this.value)">
              <button class="toggle-password" type="button" onclick="togglePw()" aria-label="Toggle password visibility">
                <i class="fa-solid fa-eye" id="eyeIcon"></i>
              </button>
            </div>
            <div class="strength-meter" id="strengthMeter">
              <div class="strength-bars">
                <span id="bar1"></span><span id="bar2"></span><span id="bar3"></span><span id="bar4"></span>
              </div>
              <div class="strength-label" id="strengthLabel">Enter a password</div>
            </div>
          </div>

          <!-- MFA toggle (register only) -->
          <div class="mfa-option" id="mfaBox">
            <label>
              <input type="checkbox" name="mfa_enabled" value="1">
              <span>Enable Two-Factor Authentication</span>
            </label>
            <div class="mfa-desc">Adds an extra layer of security with a verification code on each sign-in.</div>
          </div>

          <!-- Remember / Forgot -->
          <div class="form-options" id="loginOptions">
            <label class="remember-me">
              <input type="checkbox" name="remember">
              <span>Remember me</span>
            </label>
            <a href="#" class="forgot-link" onclick="alert('Password reset link sent to your inbox (demo).')">Forgot password?</a>
          </div>

          <button class="submit-btn" type="submit" id="submitBtn">
            <i class="fa-solid fa-right-to-bracket" id="submitIcon"></i>
            <span id="submitText">SIGN IN</span>
          </button>
        </form>

        <div class="divider">or continue with</div>

        <div class="social-buttons">
          <button class="social-btn" type="button" onclick="alert('Google OAuth integration (demo)')">
            <i class="fa-brands fa-google"></i> Google
          </button>
          <button class="social-btn" type="button" onclick="alert('Apple Sign-In integration (demo)')">
            <i class="fa-brands fa-apple"></i> Apple
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Minimal footer — no full site footer, just legal links -->
  <div class="login-footer">
    <span>&copy; <?= date('Y') ?> TennisHub Padel</span>
    <a href="#">Privacy Policy</a>
    <a href="#">Terms of Service</a>
    <a href="#">Help Center</a>
  </div>

  <script>
    <?php if ($success_msg && !empty($_SESSION['user_email'])): ?>
    // Auto-redirect on successful login
    localStorage.setItem('userEmail', '<?= htmlspecialchars($_SESSION['user_email']) ?>');
    setTimeout(() => { window.location.href = 'account.php'; }, 1200);
    <?php endif; ?>

    function switchTab(mode) {
      const tabLogin = document.getElementById('tabLogin');
      const tabRegister = document.getElementById('tabRegister');
      const formAction = document.getElementById('formAction');
      const submitText = document.getElementById('submitText');
      const submitIcon = document.getElementById('submitIcon');
      const strengthMeter = document.getElementById('strengthMeter');
      const mfaBox = document.getElementById('mfaBox');
      const loginOptions = document.getElementById('loginOptions');
      const pw = document.getElementById('password');

      if (mode === 'login') {
        tabLogin.classList.add('active');
        tabRegister.classList.remove('active');
        formAction.value = 'login';
        submitText.textContent = 'SIGN IN';
        submitIcon.className = 'fa-solid fa-right-to-bracket';
        strengthMeter.classList.remove('visible');
        mfaBox.classList.remove('visible');
        loginOptions.style.display = 'flex';
        pw.placeholder = '••••••••';
        pw.autocomplete = 'current-password';
      } else {
        tabLogin.classList.remove('active');
        tabRegister.classList.add('active');
        formAction.value = 'register';
        submitText.textContent = 'CREATE ACCOUNT';
        submitIcon.className = 'fa-solid fa-user-plus';
        strengthMeter.classList.add('visible');
        mfaBox.classList.add('visible');
        loginOptions.style.display = 'none';
        pw.placeholder = 'Min 8 chars, A-z, 0-9, symbols';
        pw.autocomplete = 'new-password';
      }
    }

    function togglePw() {
      const pw = document.getElementById('password');
      const icon = document.getElementById('eyeIcon');
      if (pw.type === 'password') {
        pw.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
      } else {
        pw.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
      }
    }

    function checkStrength(val) {
      if (document.getElementById('formAction').value !== 'register') return;
      const bars = [document.getElementById('bar1'), document.getElementById('bar2'), document.getElementById('bar3'), document.getElementById('bar4')];
      const label = document.getElementById('strengthLabel');
      let score = 0;
      if (val.length >= 8) score++;
      if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
      if (/[0-9]/.test(val)) score++;
      if (/[^\w]/.test(val)) score++;

      const colors = ['#ef4444', '#f59e0b', '#22c55e', '#10b981'];
      const labels = ['Weak', 'Fair', 'Good', 'Strong'];

      bars.forEach((b, i) => {
        b.style.background = i < score ? colors[Math.min(score - 1, 3)] : '#e2e6e4';
      });
      label.textContent = val.length > 0 ? labels[Math.min(score, 3)] + ' password' : 'Enter a password';
      label.style.color = val.length > 0 ? colors[Math.min(score - 1, 3)] : '#a0b0b4';
    }

    function validateForm() {
      const pw = document.getElementById('password').value;
      if (document.getElementById('formAction').value === 'register') {
        if (pw.length < 8 || !/[A-Z]/.test(pw) || !/[a-z]/.test(pw) || !/[0-9]/.test(pw) || !/[^\w]/.test(pw)) {
          alert('Password must be 8+ characters with uppercase, lowercase, number, and special character.');
          return false;
        }
      }
      return true;
    }
  </script>
</body>
</html>
