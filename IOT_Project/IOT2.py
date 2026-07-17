import time
import board
import digitalio
import adafruit_dht

# 1. Initialize LEDs
led_green = digitalio.DigitalInOut(board.D18)
led_yellow = digitalio.DigitalInOut(board.D15)
led_red = digitalio.DigitalInOut(board.D14)

# Set directions to OUTPUT
led_green.direction = digitalio.Direction.OUTPUT
led_yellow.direction = digitalio.Direction.OUTPUT
led_red.direction = digitalio.Direction.OUTPUT

# Helper function to reset all LEDs to off
def turn_off_all_leds():
    led_green.value = False
    led_yellow.value = False
    led_red.value = False

# 2. Initialize the DHT22 Sensor
try:
    dht_device = adafruit_dht.DHT22(board.D2)
    print("Initialisation du capteur réussie. Début des lectures...")
except Exception as e:
    print(f"Erreur critique à l'initialisation : {e}")
    exit(1)

# Main Loop
try:
    while True:
        try:
            # Read metrics
            temperature_c = dht_device.temperature
            humidite = dht_device.humidity
            if temperature_c is not None and humidite is not None:
                print(f" Température: {temperature_c:.1f}°C | Humidité: {humidite}%")
                # Temperature control logic
                if temperature_c < 20.0:
                    # T < 20 ====> green led
                    led_green.value = True
                    led_yellow.value = False
                    led_red.value = False
                elif 20.0 <= temperature_c < 25.0:
                    # 20 <= T < 25 ====> yellow led
                    led_green.value = False
                    led_yellow.value = True
                    led_red.value = False
                else:
                    # T >= 25 =====> red led
                    led_green.value = False
                    led_yellow.value = False
                    led_red.value = True
            else:
                print(" Le capteur a renvoyé des valeurs vides.")
        except RuntimeError as error:
            print(f" Erreur de lecture passagère ({error.args[0]}). On réessaie...")
            time.sleep(2.0)
            continue
        except Exception as error:
            dht_device.exit()
            turn_off_all_leds()
            raise error
        time.sleep(2.0)

except KeyboardInterrupt:
    print("\nScript arrêté par l'utilisateur.")
finally:
    # Always turn off the LEDs when exiting the script safely
    turn_off_all_leds()
    dht_device.exit()
    print("Nettoyage des GPIO terminé.")
