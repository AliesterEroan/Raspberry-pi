from gpiozero import OutputDevice
import time

red = OutputDevice(14,active_high=False,initial_value=False)
green = OutputDevice(18,active_high=False,initial_value=False)

while True:
