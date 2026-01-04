#include <Stepper.h>

// عدد الخطوات للدورة الكاملة (28BYJ-48 = 2048 خطوات تقريبًا)
const int stepsPerRevolution = 2048;
Stepper myStepper(stepsPerRevolution, 8, 10, 9, 11);

unsigned long lastStepTime = 0;
const unsigned long interval = 60000; // كل دقيقة = 60000 ميللي ثانية

void setup() {
  myStepper.setSpeed(10);  // سرعة بطيئة (دورات بالدقيقة)
  Serial.begin(9600);
  Serial.println("Stepper جاهز...");
}

void loop() {
  unsigned long currentMillis = millis();

  if (currentMillis - lastStepTime >= interval) {
    lastStepTime = currentMillis;

    int stepAngle = stepsPerRevolution / 12;  // 360 / 12 = 30 درجة
    myStepper.step(stepAngle);
    Serial.println("↻ دار 30 درجة");
  }
}
