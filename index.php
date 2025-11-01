<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the radio button value (assuming name="choice")
    //$selectedValue = isset($_POST['choice']) ? $_POST['choice'] : 'false';

    // Store in a file
    $data = ['choice' => $_POST['choice']];
    $data['name'] = trim($_POST['name']);
    
    file_put_contents('data.json', json_encode($data));

    // Optional: Redirect to avoid form resubmission
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Retrieving
$data = json_decode(file_get_contents('data.json'), true);
$storedValue = $data['choice'] ?? 'false';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
    }

    .dashboard-container {
        max-width: 600px;
        margin: 100px auto;
        padding: 20px;
        background: #fff;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    a {
        color: #337ab7;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }

    .dashboard-container div {
        border: 1px solid #000;
        padding: 10px;
        margin: 10px;
    }

    .dashboard-container button {
        font-size: 15px;
        padding: 10px 30px;
        font-weight: normal;
        margin: 20px;
    }
    </style>
</head>

<body>
    <div class="dashboard-container">

        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        <p>You have successfully logged in to the system.</p>

        <div>
            <h2>Select name</h2>
            <form method="post">


                <label>
                    <input type="radio" name="choice" value="Shiva" <?= $storedValue === 'Shiva' ? 'checked' : '' ?>>
                    Shiva
                </label>

                <br />
        </div>
        <div>
            <br />change name
            <select name="name">
                <option value="Diwaker" <?php echo ($data['name']== 'Diwaker')? 'selected':''?>>
                    Diwaker</option>
                <option value="Kashayap" <?php echo ($data['name']== 'Kashayap')? 'selected':''?>>
                    Kashayap</option>
            </select>
            <br />

            <br />
            <p>Currently we are using this [<?php echo $data['name'];?>] for View.<br> if you want to
                change you can select from drop down and press save button </p>


            <br />
        </div>


        <button type="submit">Save</button>
        </form>



        <br>
        <br>
        <br>
        <br>
        <br>
        <br>

        <p><a href="logout.php">Logout</a></p>
    </div>
</body>

</html>