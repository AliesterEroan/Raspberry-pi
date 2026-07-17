from gpiozero import OutputDevice
import time
relay = OutputDevice(14)
while True:
	relay.on()
	time.sleep(2)
	relay.off()
	time.sleep(2)
