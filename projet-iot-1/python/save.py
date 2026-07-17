import os
from datetime import datetime

# Path to the history file
HISTORY_FILE = os.path.join(os.path.dirname(__file__), "../data/history.txt")

def save_reading(temperature, humidity):
    """
    Saves a new sensor reading to the history file.
    Maintains a strict 10-record limit (FIFO circular buffer).
    """
    # Get current date and time
    now = datetime.now()
    date_str = now.strftime("%Y-%m-%d")
    time_str = now.strftime("%H:%M:%S")
    
    # Format the new line: Date,Time,Temp,Hum
    new_line = f"{date_str},{time_str},{temperature:.1f},{humidity:.1f}\n"
    
    # Ensure the directory exists
    os.makedirs(os.path.dirname(HISTORY_FILE), exist_ok=True)
    
    # Read existing records
    lines = []
    if os.path.exists(HISTORY_FILE):
        with open(HISTORY_FILE, "r") as file:
            lines = file.readlines()
            
    # Append the new reading
    lines.append(new_line)
    
    # If we exceed 10 records, keep only the latest 10 (removes the oldest)
    if len(lines) > 10:
        lines = lines[-10:]
        
    # Write the updated records back to the file
    with open(HISTORY_FILE, "w") as file:
        file.writelines(lines)
        
    print(f"[SAVE] Saved reading: {new_line.strip()} (Total history size: {len(lines)})")