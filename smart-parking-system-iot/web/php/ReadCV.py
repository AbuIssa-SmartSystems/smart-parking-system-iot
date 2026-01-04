import cv2
import pytesseract
import mysql.connector
from datetime import datetime

# إعداد Tesseract OCR
pytesseract.pytesseract.tesseract_cmd = r'C:\Program Files\Tesseract-OCR\tesseract.exe'

def read_plate(image_path):
    img = cv2.imread(image_path)
    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
    plate_number = pytesseract.image_to_string(gray, config='--psm 8')
    return plate_number.strip()

# الاتصال بقاعدة البيانات
db = mysql.connector.connect(host="localhost", user="root", password="", database="parkings99")
cursor = db.cursor()

def check_subscription(plate_number):
    cursor.execute("SELECT * FROM Cust WHERE CarNum = %s", (plate_number,))
    result = cursor.fetchone()
    
    if result:
        print("🚗 سيارة مشترك - السماح بالدخول ✅")
        return True
    else:
        print("🚗 سيارة غير مشترك - تسجيل الدخول ❌")
        entry_time = datetime.now().strftime('%Y-%m-%d %H:%M:%S')
        cursor.execute("INSERT INTO movements (CarNum, Start) VALUES (%s, %s)", (plate_number, entry_time))
        db.commit()
        return False

# اختبار النظام
plate = read_plate("car_plate.jpg")
check_subscription(plate)

db.close()
