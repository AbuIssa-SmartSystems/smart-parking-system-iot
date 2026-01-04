#include <SPI.h>
#include <MFRC522.h>
#include <Servo.h>

#define SS_PIN 10
#define RST_PIN 9
#define SERVO_PIN 2
#define FLAME_SENSOR_PIN 7
#define BUZZER_PIN 8
#define LED_ALERT 3
#define TRIG_PIN 6
#define ECHO_PIN 5
#define PUMP_RELAY_PIN 4  // 💦 مضخة على ريليه

MFRC522 mfrc522(SS_PIN, RST_PIN);
Servo myservo;

bool gateOpen = false;
bool fireDetected = false;
bool carDetected = false;

unsigned long gateOpenTime = 0;
unsigned long lastFireCheck = 0;
unsigned long lastDistanceCheck = 0;
unsigned long lastLEDBlink = 0;
bool ledState = false;

void setup() {
  Serial.begin(9600);
  SPI.begin();
  mfrc522.PCD_Init();

  pinMode(FLAME_SENSOR_PIN, INPUT);  // حساس اللهب
  pinMode(BUZZER_PIN, OUTPUT);
  pinMode(LED_ALERT, OUTPUT);
  pinMode(PUMP_RELAY_PIN, OUTPUT);
  pinMode(TRIG_PIN, OUTPUT);
  pinMode(ECHO_PIN, INPUT);

  digitalWrite(PUMP_RELAY_PIN, LOW); // تأكد أن المضخة مطفأة بالبداية

  myservo.attach(SERVO_PIN);
  myservo.write(0);

  Serial.println("🚦 النظام جاهز للعمل!");
}

void loop() {
  unsigned long now = millis();

  checkFlame();
  checkDistance();
  blinkLED(now);

  if (gateOpen && now - gateOpenTime >= 5000) {
    myservo.write(0);
    gateOpen = false;
    Serial.println("🔒 البوابة أُغلقت");
  }

  if (!fireDetected &&
      mfrc522.PICC_IsNewCardPresent() &&
      mfrc522.PICC_ReadCardSerial()) {

    Serial.print("✅ UID: ");
    for (byte i = 0; i < mfrc522.uid.size; i++) {
      if (mfrc522.uid.uidByte[i] < 0x10) Serial.print("0");
      Serial.print(mfrc522.uid.uidByte[i], HEX);
      Serial.print(" ");
    }
    Serial.println();

    myservo.write(90);
    gateOpen = true;
    gateOpenTime = millis();

    mfrc522.PICC_HaltA();
    mfrc522.PCD_StopCrypto1();
  }
}

// 🔥 فحص الحريق + تشغيل المضخة
void checkFlame() {
  int flame = digitalRead(FLAME_SENSOR_PIN);
  if (flame == LOW && !fireDetected) {
    fireDetected = true;
    Serial.println("🔥🔥 حريق مكتشف!");
    digitalWrite(BUZZER_PIN, HIGH);
    digitalWrite(PUMP_RELAY_PIN, HIGH);  // 🟢 تشغيل المضخة
    myservo.write(90);
  } else if (flame == HIGH && fireDetected) {
    fireDetected = false;
    Serial.println("✅ تم نفي الحريق");
    digitalWrite(BUZZER_PIN, LOW);
    digitalWrite(PUMP_RELAY_PIN, LOW);  // 🔴 إطفاء المضخة
    myservo.write(0);
  }
}

// 🚗 فحص اقتراب سيارة
void checkDistance() {
  if (millis() - lastDistanceCheck < 500) return;
  lastDistanceCheck = millis();

  digitalWrite(TRIG_PIN, LOW);
  delayMicroseconds(2);
  digitalWrite(TRIG_PIN, HIGH);
  delayMicroseconds(10);
  digitalWrite(TRIG_PIN, LOW);

  long duration = pulseIn(ECHO_PIN, HIGH);
  int distance = duration * 0.034 / 2;

  carDetected = (distance > 0 && distance < 50);
  Serial.print("📏 المسافة: ");
  Serial.println(distance);
}

// 💡 وميض LED حسب الحالة
void blinkLED(unsigned long now) {
  int interval = 0;
  if (fireDetected) interval = 200;
  else if (carDetected) interval = 700;
  else {
    digitalWrite(LED_ALERT, LOW);
    return;
  }

  if (now - lastLEDBlink >= interval) {
    ledState = !ledState;
    digitalWrite(LED_ALERT, ledState);
    lastLEDBlink = now;
  }
}
