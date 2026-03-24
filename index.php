<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SketchPad</title>
    <style>
        :root {
            --bg-dark: #0f172a;
            --container-bg: #1e293b;
            --text-light: #f1f5f9;
            --text-muted: #94a3b8;
            --input-bg: #ffffff;
            --primary-accent: #6366f1; /* Purple button */
            --primary-hover: #4f46e5;
            --link-color: #38bdf8; /* Blue link */
            --border-color: #334155;
            --radius-main: 12px;
            --radius-inner: 6px;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-color: var(--bg-dark);
            color: var(--text-light);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .main-container {
            display: flex;
            width: 900px;
            height: 550px;
            background-color: var(--container-bg);
            border-radius: var(--radius-main);
            overflow: hidden; /* Important for border-radius on children */
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
        }

        /* --- Left Column: Cover --- */
        .cover-side {
            flex: 1;
    
            background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)),
                        url('VID.gif') no-repeat center center/cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
            border-right: 1px solid var(--border-color);
        }

        .cover-side h1 { font-size: 2.5rem; margin-bottom: 10px; }
        .cover-side p { color: var(--text-muted); line-height: 1.6; max-width: 300px; }

        /* --- Right Column: Form --- */
        .form-side {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-side h2 { font-size: 2rem; margin-top: 0; margin-bottom: 10px; font-weight: 700; }
        .form-subtitle { color: var(--text-muted); font-size: 0.95rem; margin-bottom: 30px; }
        .form-subtitle a { color: var(--link-color); text-decoration: none; font-weight: 500; }
        .form-subtitle a:hover { text-decoration: underline; }

        /* Input Grouping */
        .input-group { margin-bottom: 18px; }
        .input-row { display: flex; gap: 15px; } /* Row for First/Last Name */

        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 13px 15px;
            background-color: var(--input-bg);
            border: 1px solid #d1d5db; /* Lighter border for light input */
            border-radius: var(--radius-inner);
            font-size: 1rem;
            color: #1f2937; /* Dark text in light input */
            box-sizing: border-box;
            transition: border-color 0.2s;
        }

        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus {
            outline: none;
            border-color: var(--primary-accent);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }

        /* Checkbox Styling */
        .checkbox-group {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            font-size: 0.9rem;
            color: var(--text-muted);
        }
        .checkbox-group input { margin-right: 10px; width: 16px; height: 16px; cursor: pointer; }
        .checkbox-group a { color: var(--link-color); text-decoration: none; }
        .checkbox-group a:hover { text-decoration: underline; }

        /* Button Styling */
        button.btn-primary {
            width: 100%;
            padding: 13px;
            background-color: var(--primary-accent);
            color: white;
            border: none;
            border-radius: var(--radius-inner);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        button.btn-primary:hover { background-color: var(--primary-hover); }

        /* Visibility and Logic */
        .hidden { display: none !important; }
        .message { padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 0.9rem; text-align: center; }
        .msg-error { background-color: #fee2e2; color: #991b1b; border: 1px solid #f87171; }
        .msg-success { background-color: #d1fae5; color: #065f46; border: 1px solid #34d399; }
    </style>
</head>
<body>

<div class="main-container">
    
    <div class="cover-side">
    
    </div>

    <div class="form-side">
        
        <?php if(isset($_GET['error'])): ?>
            <div class="message msg-error"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php elseif(isset($_GET['msg']) && $_GET['msg'] == 'registered'): ?>
            <div class="message msg-success">Registration successful! Plase log in.</div>
        <?php endif; ?>

        <div id="register-container">
            <h2>Create an account</h2>
            <div class="form-subtitle">
                Already have an account? <a href="#" onclick="showLoginForm()">Log in</a>
            </div>

            <form action="process.php" method="POST">
                <div class="input-row input-group">
                    <input type="text" name="firstname" placeholder="First name" required>
                    <input type="text" name="lastname" placeholder="Last name" required>
                </div>

                <div class="input-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>

                <div class="input-group">
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" name="terms" id="terms" required>
                    <label for="terms">I agree to the <a href="#">Terms & Conditions</a></label>
                </div>

                <button type="submit" name="register" class="btn-primary">Create account</button>
            </form>
        </div>

        <div id="login-container" class="hidden">
            <h2>Welcome back</h2>
            <div class="form-subtitle">
                New here? <a href="process.php" onclick="showRegisterForm()">Create an account</a>
            </div>

            <form action="process.php" method="POST">
                <div class="input-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>

                <div class="input-group">
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" name="login" class="btn-primary">Log in</button>
            </form>
        </div>

    </div>
</div>

<script>
    // Simple functions to switch which form is visible
    function showLoginForm() {
        document.getElementById('register-container').classList.add('hidden');
        document.getElementById('login-container').classList.remove('hidden');
    }

    function showRegisterForm() {
        document.getElementById('login-container').classList.add('hidden');
        document.getElementById('register-container').classList.remove('hidden');
    }

    // Optional: Auto-switch to login if user just registered successfully
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'registered'): ?>
        showLoginForm();
    <?php endif; ?>
</script>

</body>
</html>