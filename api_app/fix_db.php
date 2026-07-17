<?php
header('Content-Type: text/plain; charset=utf-8');

$dbFile = __DIR__ . '/users.db';

echo "--- RECONSTRUCTION DE LA BASE DE DONNÉES SÉCURISÉE ---\n\n";

// 1. Supprimer l'ancienne base potentiellement corrompue ou mal configurée
if (file_exists($dbFile)) {
    if (@unlink($dbFile)) {
        echo "[OK] Ancienne base de données supprimée.\n";
    } else {
        echo "[ATTENTION] Impossible de supprimer le fichier. Tentative d'écrasement direct...\n";
    }
}

try {
    // 2. Création de la nouvelle base par l'utilisateur Apache (www-data)
    $db = new PDO('sqlite:' . $dbFile);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "[OK] Nouveau fichier users.db créé avec succès.\n";

    // 3. Création de la table des opérateurs
    $sqlTable = "CREATE TABLE users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE,
        password TEXT
    );";
    $db->exec($sqlTable);
    echo "[OK] Table 'users' initialisée.\n";

    // 4. Insertion de l'utilisateur de secours admin / admin
    $stmt = $db->prepare("INSERT INTO users (username, password) VALUES ('admin', 'admin')");
    $stmt->execute();
    echo "[OK] Compte administrateur temporaire injecté (admin / admin).\n";
    
    echo "\n--> TOUT EST OPÉRATIONNEL. Tu peux retourner sur login.php !";

} catch (PDOException $e) {
    echo "\n[ÉCHEC CRITIQUE] L'opération a échoué : " . $e->getMessage() . "\n";
    echo "Vérifie les droits en écriture sur le DOSSIER global 'api_app'.\n";
}
