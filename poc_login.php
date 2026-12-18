<?php
// poc_login.php

require_once __DIR__ . '/poc_config.php';

$target = poc_safe_target((string) ($_GET['target'] ?? ($_POST['target'] ?? '')));

$page_title = 'POC Access | Detachment 842';
require('header.php');
?>

    <style>
        :root {
            --navy: #00308F;
            --deep-blue: #00205B;
            --dark-navy: #071A33;
            --air-force-blue: #00308F;
            --utsa-orange: #F15A24;
            --text: #172033;
            --muted: #667085;
            --border: #D9E0EA;
            --light-bg: #F4F7FA;
        }

        .login-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: calc(100vh - 100px);
            padding: 40px 20px;
            background: var(--light-bg);
        }

        .form_area {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            max-width: 340px;
            padding: 45px 35px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-left: 3px solid var(--air-force-blue);
            box-shadow: 0 12px 32px rgba(0, 48, 143, 0.08);
        }

        .form_area .section-label {
            display: inline-block;
            margin-bottom: 12px;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 2.5px;
            color: var(--air-force-blue);
        }

        .form_area .section-label::before {
            content: "";
            display: inline-block;
            width: 24px;
            height: 3px;
            margin-right: 9px;
            vertical-align: middle;
            background: var(--utsa-orange);
        }

        .form_area h1 {
            margin: 0 0 28px;
            font-family: 'Orbitron', sans-serif;
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: var(--navy);
            text-align: center;
        }

        .form_area form {
            width: 100%;
        }

        .form_style {
            width: 100%;
            padding: 13px 16px;
            margin-bottom: 18px;
            font-family: 'Roboto', sans-serif;
            font-size: 0.9rem;
            color: var(--text);
            background: #ffffff;
            border: 1px solid var(--border);
            outline: none;
            transition: border-color 0.25s ease;
            box-sizing: border-box;
        }

        .form_style:focus {
            border-color: var(--air-force-blue);
        }

        .form_style::placeholder {
            color: var(--muted);
            font-family: 'Orbitron', sans-serif;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        .btn {
            width: 100%;
            padding: 14px;
            font-family: 'Orbitron', sans-serif;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: #ffffff;
            background: var(--air-force-blue);
            border: none;
            cursor: pointer;
            transition: background 0.25s ease, transform 0.25s ease;
        }

        .btn:hover {
            background: var(--utsa-orange);
            transform: translateY(-2px);
        }

        .password-wrap {
            position: relative;
            width: 100%;
            margin-bottom: 8px;
        }

        .password-wrap .form_style {
            margin-bottom: 0;
            padding-right: 44px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 4px;
            cursor: pointer;
            color: var(--muted);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease;
        }

        .toggle-password:hover {
            color: var(--air-force-blue);
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
        }

        .error-message {
            width: 100%;
            min-height: 18px;
            margin: 0 0 18px;
            font-family: 'Roboto', sans-serif;
            font-size: 0.8rem;
            color: #d64545;
            text-align: left;
            display: none;
        }
    </style>

    <div class="login-container">
        <div class="form_area">
            <p class="section-label">DETACHMENT 842</p>
            <h1>Cadet Access</h1>

            <form id="poc-login-form">
                <input type="hidden" name="target" id="target" value="<?php echo htmlspecialchars($target); ?>">

                <div class="password-wrap">
                    <input
                            placeholder="ENTER PASSWORD"
                            class="form_style"
                            type="password"
                            id="password"
                            name="password"
                            autofocus
                            required
                    >
                    <button type="button" class="toggle-password" id="toggle-password" aria-label="Show password">
                        <svg id="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>

                <p class="error-message" id="error-message" role="alert">Incorrect password. Try again.</p>

                <button type="submit" class="btn">LOG IN</button>
            </form>
        </div>
    </div>

    <script src="assets/js/poc_login.js"></script>

<?php require('footer.php'); ?>