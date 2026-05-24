<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration System - Sign In</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/auth-login.css') ?>">
</head>
<body>
    <h1 style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0)">EventHub Login</h1>

    <div class="login-wrapper">

        <!-- LEFT: Form -->
        <div class="login-form-section">
            <div class="login-form-container">

                <div class="form-brand">
                    <div class="form-brand-mark" aria-hidden="true"></div>
                    <span class="form-brand-name">EventHub</span>
                </div>

                <div class="form-header">
                    <h2>Welcome <em>back</em></h2>
                    <p>Enter your credentials to continue</p>
                </div>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= esc(session()->getFlashdata('success')) ?>
                    </div>
                <?php endif; ?>

                <form id="loginForm" class="login-form" action="<?= site_url('auth/attemptLogin') ?>" method="post" autocomplete="on">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Email address"
                            value="<?= esc(old('email') ?? '') ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Password"
                            required
                        >
                    </div>

                    <div class="form-footer">
                        <label>
                            <input type="checkbox" name="remember" value="1">
                            Remember me
                        </label>
                        <a href="<?= site_url('auth/forgot-password') ?>" class="forgot-link">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn-submit">Sign in</button>
                </form>

                <div class="or-divider" aria-hidden="true">
                    <div class="or-divider-line"></div>
                    <span>Secure login</span>
                    <div class="or-divider-line"></div>
                </div>

                <p class="signup-link">Demo account: <strong>admin@system.com</strong> / <strong>admin123</strong></p>

            </div>
        </div>

        <!-- RIGHT: Illustration -->
        <div class="login-illustration">
            <div class="illustration-inner">

                <div class="illus-brand">
                    <div class="illus-brand-mark" aria-hidden="true"></div>
                    <span class="illus-brand-name">EventHub</span>
                </div>

                <div class="illus-tagline">
                    <p style="font-size:11px;font-weight:600;color:rgba(255,255,255,0.35);letter-spacing:0.1em;text-transform:uppercase;margin-bottom:12px;">Event Management</p>
                    <h3>Events made <em>effortless.</em></h3>
                    <p>Register, track attendance, and get email confirmations.</p>
                </div>

                <div class="illus-stats">
                    <div class="illus-stat">
                        <span class="illus-stat-num">Secure</span>
                        <span class="illus-stat-label">CSRF protected</span>
                    </div>
                    <div class="illus-stat">
                        <span class="illus-stat-num">RBAC</span>
                        <span class="illus-stat-label">Admin/User roles</span>
                    </div>
                    <div class="illus-stat">
                        <span class="illus-stat-num">Email</span>
                        <span class="illus-stat-label">Registration notice</span>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <script src="<?= base_url('assets/js/auth-login.js') ?>"></script>
</body>
</html>