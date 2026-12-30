
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillNest - Courses</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7fb;
            color: #1e293b;
        }

        header {
            background: #172554;
            color: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 span {
            color: #60a5fa;
        }

        nav {
            display: flex;
            gap: 25px;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        .hero {
            text-align: center;
            padding: 55px 20px 35px;
        }

        .hero h1 {
            font-size: 36px;
            margin-bottom: 12px;
        }

        .hero p {
            color: #64748b;
        }

        .container {
            width: 85%;
            margin: auto;
            padding-bottom: 60px;
        }

        .courses {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .06);
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .category {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .card h3 {
            font-size: 21px;
            margin-bottom: 12px;
        }

        .description {
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .info {
            color: #475569;
            font-size: 14px;
            line-height: 2;
        }

        .footer-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
        }

        .price {
            font-size: 20px;
            font-weight: bold;
            color: #1d4ed8;
        }

        .rating {
            color: #eab308;
        }

        @media(max-width: 600px) {
            .container {
                width: 92%;
            }

            .hero h1 {
                font-size: 28px;
            }

            nav {
                gap: 12px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h2>Skill<span>Nest</span></h2>

        <nav>
            <a href="index.php">Accueil</a>
            <a href="login.php">Connexion</a>
            <a href="register.php">Inscription</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Explorez nos formations</h1>
        <p>Développez vos compétences et construisez votre avenir.</p>
    </section>

    <main class="container">

        <?php

require_once 'connection.php';

$sql = "SELECT courses.*, categories.nom AS categorie
        FROM courses
        INNER JOIN categories
        ON courses.categorie_id = categories.id";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="courses">

    <?php foreach ($courses as $course): ?>

        <div class="card">

            <span class="category">
                <?= htmlspecialchars($course['categorie']) ?>
            </span>

            <h3>
                <?= htmlspecialchars($course['titre']) ?>
            </h3>

            <p class="description">
                <?= htmlspecialchars($course['description_courte']) ?>
            </p>

            <div class="info">
                <p>Formateur :
                    <?= htmlspecialchars($course['formateur']) ?>
                </p>

                <p> Niveau :
                    <?= htmlspecialchars($course['niveau']) ?>
                </p>

                <p> Langue :
                    <?= htmlspecialchars($course['langue']) ?>
                </p>

                <p>Durée :
                    <?= htmlspecialchars($course['duree_heures']) ?> heures
                </p>
            </div>

            <div class="footer-card">

                <span class="price">
                    <?= htmlspecialchars($course['prix']) ?> MAD
                </span>
				<a href="login.php?id=<?= $course['id'] ?>">
    Voir les détails
</a>
            </div>

        </div>

    <?php endforeach; ?>

</div>

    </main>

</body>
</html>