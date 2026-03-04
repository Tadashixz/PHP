<?php
$numero = null;

if (isset($_POST['sortear'])) {
    $numero = random_int(0, 100);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sorteio de 0 a 100</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #667eea, #764ba2);
            font-family: Arial, sans-serif;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
            width: 320px;
        }

        h1 {
            margin-bottom: 20px;
            color: #333;
        }

        .numero {
            font-size: 48px;
            font-weight: bold;
            color: #764ba2;
            margin: 20px 0;
        }

        button {
            padding: 12px 25px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            background: #667eea;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #5563c1;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Sorteio 🎲</h1>

    <?php if ($numero !== null): ?>
        <div class="numero"><?php echo $numero; ?></div>
    <?php else: ?>
        <div class="numero">?</div>
    <?php endif; ?>

    <form method="post">
        <button type="submit" name="sortear">Sortear Número</button>
    </form>
</div>

</body>
</html>