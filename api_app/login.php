<?php
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    try {
        $db = new PDO('sqlite:' . __DIR__ . '/users.db');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $db->prepare('SELECT * FROM users WHERE username = :username AND password = :password');
        $stmt->execute([':username' => $username, ':password' => $password]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            echo "<script>
                sessionStorage.setItem('user_logged', 'true');
                window.location.href = 'index.html';
            </script>";
            exit();
        } else {
            $error = "REJECTED"; 
        }
    } catch (PDOException $e) {
        $error = "DB_ERROR : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MES Gateway - Authentification</title>
    <style>
        /* CHARTE COULEUR MODE SOMBRE (DARK MODE) - ACCENTS INFRA-ROUGE */
        :root {
            --bg-color: #060913;
            --card-bg: #000000;       /* Noir absolu pour fusionner avec profile-dark.gif */
            --border-glow: #1b2644;
            --text-main: #d1d5db;
            --text-muted: #56688a;
            --accent-color: #ff3333;  /* Thème industriel rouge pour le mode sombre */
            --accent-alert: #ff3333;
        }

        /* CHARTE COULEUR MODE CLAIR (LIGHT MODE) - BLEU TECHNIQUE */
        .light-mode {
            --bg-color: #f0f4f8;
            --card-bg: #ffffff;       /* Blanc pur pour fusionner avec profile.gif */
            --border-glow: #cbd5e1;
            --text-main: #334155;
            --text-muted: #64748b;
            --accent-color: #0284c7;  /* Bleu industriel technique en mode clair */
            --accent-alert: #ef4444;
        }

        body {
            font-family: 'Consolas', 'Courier New', monospace;
            background-color: var(--bg-color);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            transition: background-color 0.3s, color 0.3s;
        }

        html[dir="rtl"] body { font-family: 'Segoe UI', Tahoma, sans-serif; }

        .login-container {
            background-color: var(--card-bg);
            border: 1px solid var(--border-glow);
            box-shadow: 0 0 25px rgba(255, 51, 51, 0.05);
            padding: 40px;
            width: 320px;
            text-align: center;
            border-radius: 4px;
            position: relative;
            transition: background-color 0.3s, border-color 0.3s;
        }

        .config-bar {
            position: absolute;
            top: 15px;
            right: 15px;
            display: flex;
            gap: 8px;
        }
        html[dir="rtl"] .config-bar { left: 15px; right: auto; }

        .config-bar select, .btn-theme {
            background: transparent;
            border: 1px solid var(--border-glow);
            color: var(--text-main);
            font-size: 0.75rem;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 3px;
            font-family: monospace;
            transition: border-color 0.3s, color 0.3s;
        }
        .config-bar select { background-color: var(--card-bg); }

        .profile-img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 2px solid var(--accent-color);
            margin-bottom: 20px;
            object-fit: cover;
            transition: border-color 0.3s;
        }

        h2 {
            color: var(--text-main);
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0 0 25px 0;
        }

        .input-group { margin-bottom: 20px; text-align: initial; }

        label {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            display: block;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            background-color: var(--bg-color);
            border: 1px solid var(--border-glow);
            padding: 10px;
            color: var(--text-main);
            font-family: monospace;
            box-sizing: border-box;
            border-radius: 4px;
            transition: background-color 0.3s, border-color 0.3s, color 0.3s;
        }
        input:focus { outline: none; border-color: var(--accent-color); }

        .btn-submit {
            width: 100%;
            background-color: transparent;
            border: 1px solid var(--accent-color);
            color: var(--accent-color);
            padding: 12px;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            font-family: monospace;
            margin-top: 10px;
            border-radius: 4px;
            transition: all 0.3s;
        }
        .btn-submit:hover { 
            background-color: var(--accent-color); 
            color: var(--card-bg); 
        }

        .error-msg {
            color: var(--accent-alert);
            font-size: 0.75rem;
            margin-top: 15px;
            text-transform: uppercase;
        }
    </style>
    <script>
        if (localStorage.getItem("theme") === "light") {
            document.documentElement.classList.add("light-mode");
        }
    </script>
</head>
<body>

    <div class="login-container">
        <div class="config-bar">
            <button class="btn-theme" onclick="toggleTheme()">🌓</button>
            <select id="lang-select" onchange="changeLanguage(this.value)">
                <option value="fr">FR</option>
                <option value="en">EN</option>
                <option value="ar">AR</option>
            </select>
        </div>

        <img id="profile-pic" src="images/profile-dark.gif" alt="Profile" class="profile-img">
        <h2 id="txt-title">AUTHENTIFICATION </h2>
        
        <form method="POST" action="login.php">
            <div class="input-group">
                <label id="txt-user-lbl">Nom d'utilisateur :</label>
                <input type="text" name="username" required autocomplete="off">
            </div>
            <div class="input-group">
                <label id="txt-pass-lbl">Mot de passe :</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-submit" id="txt-btn">Se connecter</button>
        </form>

        <?php if(!empty($error)): ?>
            <div class="error-msg" id="php-err-box">// <?php echo $error; ?></div>
        <?php endif; ?>
    </div>

    <script>
        // DICTIONNAIRE COMPLET DES TRADUCTIONS (FR - EN - AR)
        const loginLang = {
            fr: { title: "AUTHENTIFICATION d'Operateur ", user: "Nom d'utilisateur :", pass: "Mot de passe :", btn: "Se connecter", err: "IDENTIFIANTS SÉCURITÉ REJETÉS" },
            en: { title: "OPERATOR AUTHENTICATION ", user: "Username:", pass: "Password:", btn: "Login", err: "SECURITY CREDENTIALS REJECTED" },
            ar: { title: " صلاحيات المشغل", user: "اسم المستخدم:", pass: "كلمة المرور:", btn: "تسجيل الدخول", err: "تم رفض صلاحيات الدخول" }
        };

        let currentLang = localStorage.getItem("lang") || "fr";

        function applyThemeAndImages() {
            const isLight = document.documentElement.classList.contains('light-mode');
            const img = document.getElementById("profile-pic");
            if (img) {
                img.src = isLight ? "images/profile.gif" : "images/profile-dark.gif";
            }
        }

        function toggleTheme() {
            const isLight = document.documentElement.classList.toggle('light-mode');
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
            applyThemeAndImages();
        }

        function changeLanguage(lang) {
            currentLang = lang;
            localStorage.setItem("lang", lang);
            
            if (lang === 'ar') {
                document.documentElement.setAttribute("dir", "rtl");
            } else {
                document.documentElement.setAttribute("dir", "ltr");
            }

            const t = loginLang[lang];
            document.getElementById("txt-title").innerText = t.title;
            document.getElementById("txt-user-lbl").innerText = t.user;
            document.getElementById("txt-pass-lbl").innerText = t.pass;
            document.getElementById("txt-btn").innerText = t.btn;
            document.getElementById("lang-select").value = lang;

            const errBox = document.getElementById("php-err-box");
            if (errBox && errBox.innerText.includes("REJECTED")) {
                errBox.innerText = "// " + t.err;
            }
        }

        applyThemeAndImages();
        changeLanguage(currentLang);
    </script>
</body>
</html>
