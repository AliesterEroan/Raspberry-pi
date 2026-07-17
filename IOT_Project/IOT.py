import time
import board
import adafruit_dht
#Initialisation du capteur sur la broche GPIO 14
#Remplacer par adafruit_dht.DHT11(board.D14) si vous avez un capteur DHT22(blanc)
try:
    dht_device = adafruit_dht.DHT22(board.D2)
    print("Initialisation du capteur réussie. Début des lectures...")
except Exception as e:
    print(f"Erreur critique à l'initialisation : {e}")
    exit(1)
while True:
    try:
        # Tente de lire la température et l'humidité
        temperature_c = dht_device.temperature
        humidite = dht_device.humidity
        # Vérification que les valeurs ne sont pas vides
        if temperature_c is not None and humidite is not None:
            print(f" Température: {temperature_c:.1f}°C | Humidité: {humidite}%")
        else:
            print(" Le capteur a renvoyé des valeurs vides.")
    except RuntimeError as error:
        # Erreur très fréquente et normale avec le DHT11 (timeout, checksum)
        print(f" Erreur de lecture passagère ({error.args[0]}). On réessaie...")
        time.sleep(2.0)
        continue
    except Exception as error:
        # Fermeture propre en cas de déconnexion inattendue
        dht_device.exit()
        raise error
    # Le capteur DHT11 a besoin d'au moins 2 secondes de repos entre chaque lecture
    time.sleep(2.0)
