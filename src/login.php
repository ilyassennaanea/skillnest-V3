<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - SkillNest</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f3f7ed;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .form-box {
            background-color: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: #173b2d;
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            text-align: center;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            color: #173b2d;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            outline: none;
        }

        input:focus {
            border-color: #173b2d;
        }

        button {
            width: 100%;
            padding: 13px;
            background-color: #173b2d;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #24563f;
        }

        .register-link {
            margin-top: 20px;
            font-size: 14px;
            color: #777;
            text-align: center;
        }

        .register-link a {
            color: #173b2d;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <main class="container">
        <div class="form-box">

            <h1>Bienvenue !</h1>
            <p class="subtitle">Connectez-vous à votre compte SkillNest.</p>

            <form action="login.php" method="POST">

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="exemple@email.com"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="motpasse">Mot de passe</label>
                    <input
                        type="password"
                        id="motpasse"
                        name="motpasse"
                        placeholder="Votre mot de passe"
                        required
                    >
                </div>

                <button type="submit" name="login">
                    Se connecter
                </button>

            </form>

            <p class="register-link">
                Vous n'avez pas encore de compte ?
                <a href="register.php">Créer un compte</a>
            </p>

        </div>
    </main>

</body>
</html>

