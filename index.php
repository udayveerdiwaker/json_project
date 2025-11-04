<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

// Initialize data
$data = [];
if (file_exists('data.json')) {
    $data = json_decode(file_get_contents('data.json'), true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $data = [
        'choice' => $_POST['choice'] ?? 'false',
        'name' => trim($_POST['name'] ?? ''),
        'theme' => $_POST['theme'] ?? 'light',
        'notifications' => isset($_POST['notifications']) ? 'true' : 'false'
    ];
    
    file_put_contents('data.json', json_encode($data));

    // Optional: Redirect to avoid form resubmission
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Retrieving
$storedValue = $data['choice'] ?? 'false';
$storedName = $data['name'] ?? '';
$storedTheme = $data['theme'] ?? 'light';
$storedNotifications = $data['notifications'] ?? 'false';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - User Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root {
        --primary-color: #4361ee;
        --secondary-color: #3f37c9;
        --success-color: #4cc9f0;
        --danger-color: #f72585;
        --warning-color: #f8961e;
        --info-color: #4895ef;
        --light-color: #f8f9fa;
        --dark-color: #212529;
        --gray-color: #6c757d;
        --border-radius: 12px;
        --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s ease;
    }

    .dark-theme {
        --primary-color: #4895ef;
        --secondary-color: #4361ee;
        --light-color: #121212;
        --dark-color: #f8f9fa;
        --gray-color: #adb5bd;
        --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: var(--light-color);
        color: var(--dark-color);
        line-height: 1.6;
        transition: var(--transition);
    }

    .dashboard-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
    }

    .header h1 {
        color: var(--primary-color);
        font-size: 1.8rem;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
    }

    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .card {
        background-color: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 25px;
        transition: var(--transition);
    }

    .dark-theme .card {
        background-color: #1e1e1e;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .card h2 {
        margin-bottom: 15px;
        color: var(--primary-color);
        font-size: 1.3rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card h2 i {
        font-size: 1.1rem;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .radio-group {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }

    .radio-option {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .radio-option input[type="radio"] {
        accent-color: var(--primary-color);
    }

    select,
    input[type="text"] {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
        transition: var(--transition);
    }

    .dark-theme select,
    .dark-theme input[type="text"] {
        background-color: #2d2d2d;
        border-color: #444;
        color: var(--dark-color);
    }

    select:focus,
    input[type="text"]:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
    }

    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 30px;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: var(--transition);
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 22px;
        width: 22px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: var(--transition);
        border-radius: 50%;
    }

    input:checked+.slider {
        background-color: var(--primary-color);
    }

    input:checked+.slider:before {
        transform: translateX(30px);
    }

    .toggle-label {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn {
        display: inline-block;
        padding: 12px 25px;
        background-color: var(--primary-color);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        text-align: center;
    }

    .btn:hover {
        background-color: var(--secondary-color);
        transform: translateY(-2px);
    }

    .btn-block {
        display: block;
        width: 100%;
    }

    .btn-logout {
        background-color: var(--danger-color);
    }

    .btn-logout:hover {
        background-color: #d1145a;
    }

    .status-message {
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        background-color: rgba(76, 201, 240, 0.2);
        border-left: 4px solid var(--success-color);
    }

    .dark-theme .status-message {
        background-color: rgba(76, 201, 240, 0.1);
    }

    .footer {
        text-align: center;
        padding: 20px 0;
        margin-top: 40px;
        border-top: 1px solid rgba(0, 0, 0, 0.1);
        color: var(--gray-color);
        font-size: 0.9rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .card-grid {
            grid-template-columns: 1fr;
        }

        .user-info {
            align-self: flex-end;
        }
    }

    @media (max-width: 480px) {
        .dashboard-container {
            padding: 15px;
        }

        .card {
            padding: 20px;
        }

        .radio-group {
            flex-direction: column;
            gap: 10px;
        }
    }
    </style>
</head>

<body class="<?php echo $storedTheme === 'dark' ? 'dark-theme' : ''; ?>">
    <div class="dashboard-container">
        <div class="header">
            <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
            <div class="user-info">
                <div class="user-avatar">
                    <?php 
                    $username = htmlspecialchars($_SESSION['username']);
                    echo strtoupper(substr($username, 0, 1)); 
                    ?>
                </div>
                <span>Welcome, <?php echo $username; ?>!</span>
            </div>
        </div>

        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <div class="status-message">
            <i class="fas fa-check-circle"></i> Your settings have been saved successfully!
        </div>
        <?php endif; ?>

        <form method="post">
            <div class="card-grid">
                <div class="card">
                    <h2><i class="fas fa-user"></i> Profile Settings</h2>

                    <div class="form-group">
                        <label>Select User</label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="choice" value="Shiva"
                                    <?= $storedValue === 'Shiva' ? 'checked' : '' ?>>
                                Shiva
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="choice" value="Krishna"
                                    <?= $storedValue === 'Krishna' ? 'checked' : '' ?>>
                                Krishna
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="choice" value="Vishnu"
                                    <?= $storedValue === 'Vishnu' ? 'checked' : '' ?>>
                                Vishnu
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="name">Change Display Name</label>
                        <select id="name" name="name">
                            <option value="Diwaker" <?php echo ($storedName == 'Diwaker') ? 'selected' : ''; ?>>Diwaker
                            </option>
                            <option value="yadav" <?php echo ($storedName == 'yadav') ? 'selected' : ''; ?>>Yadav
                            </option>
                            <option value="admin" <?php echo ($storedName == 'admin') ? 'selected' : ''; ?>>Admin
                            </option>
                            <option value="user" <?php echo ($storedName == 'user') ? 'selected' : ''; ?>>User</option>
                        </select>
                    </div>

                    <p>Currently using: <strong><?php echo $storedName ?: 'None'; ?></strong></p>
                </div>

                <div class="card">
                    <h2><i class="fas fa-palette"></i> Appearance</h2>

                    <div class="form-group">
                        <label>Theme Preference</label>
                        <div class="radio-group">
                            <label class="radio-option">
                                <input type="radio" name="theme" value="light"
                                    <?= $storedTheme === 'light' ? 'checked' : '' ?>>
                                Light Mode
                            </label>
                            <label class="radio-option">
                                <input type="radio" name="theme" value="dark"
                                    <?= $storedTheme === 'dark' ? 'checked' : '' ?>>
                                Dark Mode
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="toggle-label">
                            <span>Enable Notifications</span>
                            <div class="toggle-switch">
                                <input type="checkbox" name="notifications"
                                    <?= $storedNotifications === 'true' ? 'checked' : '' ?>>
                                <span class="slider"></span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="card">
                    <h2><i class="fas fa-info-circle"></i> System Information</h2>

                    <div class="form-group">
                        <p><strong>Current User:</strong> <?php echo $username; ?></p>
                        <p><strong>Last Login:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                        <p><strong>Selected Profile:</strong> <?php echo $storedValue ?: 'None'; ?></p>
                        <p><strong>Display Name:</strong> <?php echo $storedName ?: 'None'; ?></p>
                    </div>

                    <button type="submit" class="btn btn-block">
                        <i class="fas fa-save"></i> Save All Settings
                    </button>
                </div>
            </div>
        </form>

        <div class="footer">
            <p>Dashboard System &copy; <?php echo date('Y'); ?> |
                <a href="logout.php" class="btn btn-logout"
                    style="display: inline-block; padding: 8px 15px; margin-left: 10px;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </p>
        </div>
    </div>

    <script>
    // Add instant theme switching without page reload
    document.querySelectorAll('input[name="theme"]').forEach(radio => {
        radio.addEventListener('change', function() {
            document.body.classList.toggle('dark-theme', this.value === 'dark');
        });
    });
    </script>
</body>

</html>