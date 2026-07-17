from gpiozero import OutputDevice
import time
red = OutputDevice(14,active_high=False,initial_value=False)
yellow = OutputDevice(15,active_high=False,initial_value=False)
green = OutputDevice(18,active_high=False,initial_value=False)
while True:
	#Red:
	red.on()
	yellow.off()
	green.off()
	time.sleep(6)
	red.off()
	#Yellow:
	for i in range(2):
		red.off()
		yellow.on()
		green.off()
		time.sleep(0.5)
		yellow.off()
		time.sleep(0.5)
	#Green
	red.off()
	yellow.off()
	green.on()
	time.sleep(5)
	green.off()

