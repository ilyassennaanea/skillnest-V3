
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du cours - SkillNest</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f3f7ed;
            color: #333;
        }

        header {
            background-color: #173b2d;
            color: white;
            padding: 22px 8%;
        }

        header h2 {
            font-size: 25px;
        }

        .container {
            max-width: 1150px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .breadcrumb {
            color: #777;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .breadcrumb a {
            color: #24563f;
            text-decoration: none;
        }

        .course-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            align-items: start;
        }

        .course-content,
        .course-card {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .category {
            display: inline-block;
            background-color: #e5efdf;
            color: #24563f;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        h1 {
            color: #173b2d;
            font-size: 30px;
            margin-bottom: 15px;
        }

        .description {
            color: #666;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        h2 {
            color: #173b2d;
            font-size: 21px;
            margin: 25px 0 15px;
        }

        .objectives {
            list-style: none;
        }

        .objectives li {
            margin-bottom: 12px;
            color: #555;
        }

        .objectives li::before {
            content: "✓";
            color: #24563f;
            font-weight: bold;
            margin-right: 10px;
        }

        .module {
            padding: 15px;
            border: 1px solid #eee;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .module h3 {
            color: #173b2d;
            font-size: 16px;
        }

        .module p {
            color: #777;
            font-size: 14px;
            margin-top: 7px;
        }

        .course-card {
            position: sticky;
            top: 20px;
        }

        .price {
            color: #173b2d;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .course-info {
            border-top: 1px solid #eee;
            padding: 15px 0;
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }

        .course-info span:first-child {
            color: #777;
        }

        .course-info span:last-child {
            color: #173b2d;
            font-weight: bold;
        }

        .enroll-btn {
            display: block;
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            background-color: #173b2d;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .enroll-btn:hover {
            background-color: #24563f;
        }

        @media (max-width: 768px) {
            .course-layout {
                grid-template-columns: 1fr;
            }

            .course-card {
                position: static;
            }
        }
    </style>
</head>

<body>

    <header>
        <h2>SkillNest</h2>
    </header>

    <main class="container">

        <p class="breadcrumb">
            <a href="courses.php">Catalogue</a> / Détails du cours
        </p>

        <div class="course-layout">

            <section class="course-content">

                <span class="category">Développement Web</span>

                <h1>Développement Web avec PHP</h1>

                <p class="description">
                    Découvrez le développement web avec PHP.
                    Apprenez à créer des applications dynamiques,
                    gérer les formulaires et connecter vos applications
                    à une base de données MySQL.
                </p>

                <h2>Ce que vous allez apprendre</h2>

                <ul class="objectives">
                    <li>Comprendre les bases du langage PHP.</li>
                    <li>Utiliser les variables, conditions et boucles.</li>
                    <li>Créer et traiter des formulaires HTML.</li>
                    <li>Connecter PHP avec MySQL grâce à PDO.</li>
                    <li>Créer des applications web dynamiques.</li>
                </ul>

                <h2>Programme du cours</h2>

                <div class="module">
                    <h3>Module 1 : Introduction à PHP</h3>
                    <p>Présentation et configuration de PHP.</p>
                </div>

                <div class="module">
                    <h3>Module 2 : Les bases de PHP</h3>
                    <p>Variables, conditions, boucles et fonctions.</p>
                </div>

                <div class="module">
                    <h3>Module 3 : Formulaires HTML</h3>
                    <p>Récupération et validation des données.</p>
                </div>

                <div class="module">
                    <h3>Module 4 : PHP et MySQL</h3>
                    <p>Connexion avec PDO et manipulation des données.</p>
                </div>

            </section>

            <aside class="course-card">

                <div class="price">350 MAD</div>

                <div class="course-info">
                    <span>Formateur</span>
                    <span>Ahmed Benali</span>
                </div>

                <div class="course-info">
                    <span>Niveau</span>
                    <span>Débutant</span>
                </div>

                <div class="course-info">
                    <span>Langue</span>
                    <span>Français</span>
                </div>

                <div class="course-info">
                    <span>Durée</span>
                    <span>25 heures</span>
                </div>

                <div class="course-info">
                    <span>Note</span>
                    <span>⭐ 4.8 / 5</span>
                </div>

                <a href="#" class="enroll-btn">
                    S'inscrire à ce cours
                </a>

            </aside>

        </div>

    </main>

</body>
</html>

