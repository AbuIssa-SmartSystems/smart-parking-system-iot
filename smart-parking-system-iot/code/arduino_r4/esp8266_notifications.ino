#include <WiFiS3.h>
#include <SPI.h>
#include <MFRC522.h>
#include <Ultrasonic.h>
#include <Servo.h>
#include <LiquidCrystal_I2C.h>
#include <Wire.h>

// إعدادات الشبكة
char ssid[] = "MHD";
char pass[] = "Sys12345";
int status = WL_IDLE_STATUS;
WiFiClient client;

// التعاريف
#define BUZZER_PIN 8
#define LED_PASS    7
#define LED_WAIT    16
#define LED_READY   17

LiquidCrystal_I2C lcd(0x27, 20, 4);
MFRC522 mfrc522(10, 9); // SDA, RST
Ultrasonic ultrasonic(6, 5); // Trig, Echo - استخدم أرجل موثوقة
Servo gateServo;

// الحالة
bool gateOpen = false;
bool buzzerActive = false;
bool sentToServer = false;
unsigned long lastDistanceRead = 0;
unsigned long lastBuzzerMillis = 0;
unsigned long gateOpenMillis = 0;
const unsigned long distanceInterval = 500;
const unsigned long buzzerDuration = 300;
const unsigned long gateOpenDuration = 5000;
int distance = 0;

void setup() {
  Serial.begin(9600);

  // LCD
  lcd.init();
  lcd.backlight();
  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("Garage Booting...");

  // المداخل والمخارج
  pinMode(BUZZER_PIN, OUTPUT);
  pinMode(LED_PASS, OUTPUT);
  pinMode(LED_WAIT, OUTPUT);
  pinMode(LED_READY, OUTPUT);

  digitalWrite(LED_READY, HIGH);

  // السيرفو
  gateServo.attach(2);
  gateServo.write(0); // بوابة مغلقة

  // RFID
  SPI.begin();
  mfrc522.PCD_Init();

  // الاتصال بالواي فاي
  while (status != WL_CONNECTED) {
    Serial.print(".");
    status = WiFi.begin(ssid, pass);
    delay(1000);
  }
  Serial.println("WiFi connected!");
  lcd.setCursor(0, 1);
  lcd.print("WiFi connected");
  delay(1000);
  lcd.clear();
}

// void loadValidCards() {
//   if (client.connect("172.31.178.75", 80)) {
//     client.println("GET /PHP/get_valid_cards.php HTTP/1.1");
//     client.println("Host: 10.208.5.75");
//     client.println("Connection: close");
//     client.println();

//     String line, payload;
//     while (client.connected() || client.available()) {
//       line = client.readStringUntil('\n');
//       payload += line;
//     }

    // JSONVar json = JSON.parse(payload);
    // if (JSON.typeof(json) == "array") {
    //   for (int i = 0; i < json.length(); i++) {
    //     validCards[cardCount++] = (const char*) json[i];
    //   }
    //}

//     client.stop();
//     Serial.println("✅ تم تحميل البطاقات الصالحة");
//   } else {
//     Serial.println("❌ فشل تحميل قائمة البطاقات");
//   }
// }

void loop() {
  unsigned long now = millis();

  // قراءة المسافة
  if (now - lastDistanceRead >= distanceInterval) {
    lastDistanceRead = now;
    distance = ultrasonic.read();
    Serial.print("مسافة: ");
    Serial.println(distance);
  }

  // في حال سيارة قريبة
  if (distance < 50) {
    digitalWrite(LED_WAIT, HIGH);
    lcd.setCursor(0, 0);
    lcd.print("Pass Your card");

    // إذا تم تمرير بطاقة جديدة
    if (mfrc522.PICC_IsNewCardPresent() && mfrc522.PICC_ReadCardSerial()) {
      onCardDetected(now);
    }
  } else {
    digitalWrite(LED_WAIT, LOW);
  }

  // إغلاق البوابة بعد انتهاء الوقت
  if (gateOpen && now - gateOpenMillis >= gateOpenDuration) {
    gateServo.write(0);
    gateOpen = false;
    sentToServer = false;
    lcd.clear();
  }

  // إطفاء البازر بعد وقت محدد
  if (buzzerActive && now - lastBuzzerMillis >= buzzerDuration) {
    digitalWrite(BUZZER_PIN, LOW);
    digitalWrite(LED_PASS, LOW);
    buzzerActive = false;
  }
}

void onCardDetected(unsigned long now) {
  digitalWrite(LED_PASS, HIGH);
  digitalWrite(BUZZER_PIN, HIGH);
  buzzerActive = true;
  lastBuzzerMillis = now;

  lcd.clear();
  lcd.setCursor(0, 0);
  lcd.print("Hello World!!");

  // فتح البوابة
  gateServo.write(90);
  gateOpen = true;
  gateOpenMillis = now;

  // قراءة UID
  String uid = "";
  for (byte i = 0; i < mfrc522.uid.size; i++) {
    uid += String(mfrc522.uid.uidByte[i], HEX);
  }

  Serial.print("UID: ");
  Serial.println(uid);

  if (!sentToServer) {
    sendToServer(uid);
    sentToServer = true;
  }

  mfrc522.PICC_HaltA();
  mfrc522.PCD_StopCrypto1();
}

void sendToServer(String uid) {
  if (client.connect("172.31.178.253", 80)) {
    String url = "/PHP/Move.php?CarNum=" + uid + "&cost=0&start=null&end=null&status=نشط";
    client.print("GET " + url + " HTTP/1.1\r\nHost: 172.31.178.253\r\nConnection: close\r\n\r\n");
    Serial.println("تم إرسال البيانات للسيرفر");
  } else {
    Serial.println("فشل الاتصال بالسيرفر");
  }
}
