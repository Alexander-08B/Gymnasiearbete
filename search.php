<?php
require_once 'assets/functions.php';
session_start();

// Hämta sökhistorik
if (isset($_GET['history'])) {

    header('Content-Type: application/json; charset=utf-8');

    $user = getUser($_SESSION['username']);
    $history = getHistory($user['anv_id']);


    echo json_encode($history, JSON_UNESCAPED_UNICODE);
    exit;
}

if (isset($_GET['ajax'])) {

    header('Content-Type: application/json; charset=utf-8');

    $search = trim($_GET['word'] ?? '');

    // Minst två tecken krävs
    if (mb_strlen($search) < 2) {
        echo json_encode([]);
        exit;
    }

    // Hämta sökresultat
    $results = liveSearch($search);

    // Returnera resultat som JSON
    echo json_encode($results, JSON_UNESCAPED_UNICODE);
    exit;
}

if (isset($_POST['submit'])){
    $word = trim($_POST['word']);

    header('Location: word.php?word=' . urlencode($word));
    exit;
}//Test
?>

<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search</title>
    <link rel = "stylesheet" href=""/> <!--Tillfälg-->
</head>
<body>
    <header>
        <div class="navbar">
            <h1>Titel</h1>
            <p><a href ="logout.php">Logga ut</a></p>
            <!--Tillfälg struktur för navbar-->
        </div>
</header>

<!--Innehåll-->
<h1>Sök efter ord</h1>
    <form method="post" action="">
        <label for="word"></label>
        <input type="text" id="word" name="word" autocomplete="off" required>
        <div id="res"></div>
        <br>
        <input type="submit" name="submit" value="Sök efter ord">
    </form>

<script src="assets/live_search.js"></script>
</body>
</html>