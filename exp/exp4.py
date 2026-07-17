from gpiozero import OutputDevice
import time
red = OutputDevice(14,active_high=False,initial_value=False)
yellow = OutputDevice(15,active_high=False,initial_value=False)
green = OutputDevice(18,active_high=False,initial_value=False)
while True:
	#Red:
	red.off()
	yellow.on()
	green.on()
	time.sleep(6)
	red.on()
	#Yellow:
	for i in range(2):
		red.on()
		yellow.off()
		green.on()
		time.sleep(0.5)
		yellow.on()
		time.sleep(0.5)
	#Green
	red.on()
	yellow.on()
	green.off()
	time.sleep(5)
	green.on()
