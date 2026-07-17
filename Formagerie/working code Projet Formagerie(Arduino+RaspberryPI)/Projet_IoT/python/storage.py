import os
from datetime import datetime

# Détermination dynamique du dossier racine du projet (Projet_IoT/)
BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
FICHIER_HISTORIQUE = os.path.join(BASE_DIR, "data", "history.txt")

def sauvegarder_mesure(temperature, humidite):
    try:
        # Sécurité : Crée le dossier data/ s'il n'existe pas encore
        os.makedirs(os.path.dirname(FICHIER_HISTORIQUE), exist_ok=True)
        
        maintenant = datetime.now()
        date_str = maintenant.strftime("%d/%m/%Y")
        heure_str = maintenant.strftime("%H:%M:%S")
        
        # 1. Préparation de la nouvelle trame
        nouvelle_ligne = f"{date_str} | {heure_str} | {temperature:.1f} C | {humidite:.1f}%\n"
        
        # 2. Récupération et nettoyage strict des lignes existantes
        lignes_existantes = []
        if os.path.exists(FICHIER_HISTORIQUE):
            with open(FICHIER_HISTORIQUE, "r", encoding="utf-8") as f:
                # On ne garde que les lignes qui contiennent du texte (on vire les sauts de ligne vides)
                lignes_existantes = [l for l in f.readlines() if l.strip()]
        
        # 3. Insertion de la nouvelle mesure tout en haut
        lignes_existantes.insert(0, nouvelle_ligne)
        
        # 4. TRONCATURE STRATEGIQUE : Coupe stricte à 10 éléments max
        # Qu'il y ait eu 100 lignes ou 12 lignes avant, on ne garde QUE les 10 premières
        lignes_conservees = lignes_existantes[:10]
        
        # 5. Réécriture complète du fichier avec les 10 lignes filtrées
        with open(FICHIER_HISTORIQUE, "w", encoding="utf-8") as f:
            f.writelines(lignes_conservees)
            
        print(f"[Storage] Synchronisation réussie. {len(lignes_conservees)} lignes max dans history.txt")
        
    except Exception as e:
        print(f"[Storage] Erreur critique lors de l'écriture de l'historique : {e}")