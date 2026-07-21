<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eFSDM</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; color: #222; }

        header {
            background: #1a237e; color: #fff;
            padding: 14px 30px;
            display: flex; justify-content: space-between; align-items: center;
        }
        header h1 { font-size: 1.2rem; }

        nav { background: #283593; }
        nav ul { list-style: none; display: flex; flex-wrap: wrap; padding: 0 20px; }
        nav ul li a {
            display: block; padding: 10px 16px; color: #c5cae9;
            text-decoration: none; font-size: .88rem; font-weight: 600;
        }
        nav ul li a:hover { background: #1a237e; color: #fff; }

        main { max-width: 1100px; margin: 28px auto; padding: 0 16px; }

        footer {
            text-align: center; padding: 16px;
            font-size: .8rem; color: #888; margin-top: 40px;
        }
    </style>
</head>
<body>

<header>
    <h1>🎓 eFSDM — Gestion de la faculté</h1>
    <span><?= afficherDate('FR') ?></span>
</header>

<nav>
    <ul>
        <?php foreach (require 'Config/menu.php' as $module => $label): ?>
            <li>
                <a href="<?= urlFor($module) ?>"><?= $label ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>

<main>
    <?= $view /* contenu généré par la vue courante */ ?>
</main>

<footer>eFSDM &copy; <?= date('Y') ?></footer>

</body>
</html>
