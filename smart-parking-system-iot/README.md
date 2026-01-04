# Smart Parking System – Graduation Project

**Author:** Abu Issa – Computer Engineering Student  
**GitHub:** [AbuIssa-SmartSystems](https://github.com/AbuIssa-SmartSystems)  

---

## Project Overview
This is a graduation project for Computer Engineering, focused on designing and implementing an IoT-based smart parking system.

The system automates vehicle entry and exit using Arduino boards, ESP8266, sensors, and a web dashboard for real-time monitoring.

---

## Hardware Components
- Arduino Uno boards (2)  
- Arduino R4  
- ESP8266 WiFi module  
- RFID Reader  
- Ultrasonic Sensors  
- Servo Motors  
- Relays  

---

## Project Features
- Automated gate control for vehicle entry/exit  
- Vehicle detection and slot availability using sensors  
- RFID-based access system  
- ESP8266 sends notifications to the web dashboard  
- Localhost web interface using PHP & MySQL for monitoring  

---

## Code Structure
code/
├── arduino_uno_1/ # Camera + gate control
├── arduino_uno_2/ # Flame sensor or extra functions
├── arduino_r4/ # Stepper motor + communication
└── esp8266/ # Notifications + WiFi communication

web/
├── php/ # dashboard.php, move.php
├── html/ # index.html
└── sql/ # database.sql

images/
├── hardware/ # Pictures of the hardware setup
└── screenshots/ # Screenshots of the web dashboard

---

## How to Run
1. Upload Arduino code to the corresponding boards.  
2. Run the web files on a local server (XAMPP/WAMP).  
3. Connect ESP8266 to the same network as your server.  
4. Open your browser and access: `localhost/dashboard.php`  

---

## Technologies Used
- Embedded C (Arduino)  
- ESP8266  
- PHP / MySQL  
- HTML / CSS  

---

## Notes
- This project is designed to run on a local server (no internet hosting required).  
- All files are organized for easy understanding and deployment.  

