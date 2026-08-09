#include <Servo.h>

// --- PIN MAP ---
const int redPin    = 8;
const int yellowPin = 9;
const int greenPin  = 10;
const int buzzerPin = 2;
const int servoPin  = 3;

// Sensor 1: Approach (mendeteksi kereta/objek datang)
const int trigApproach = 11;
const int echoApproach = 12;

// Sensor 2: Exit (mendeteksi kereta/objek sudah lewat)
const int trigExit = 6;
const int echoExit = 7;

Servo gateServo;

const int openAngle   = 90;  // Palang terbuka
const int closedAngle = 0;   // Palang tertutup

// Ambang batas deteksi valid (2 cm - 50 cm)
const int MIN_VALID_DIST = 2;
const int MAX_VALID_DIST = 50;

// Interval kirim data ke Node-RED (800ms)
const unsigned long SEND_INTERVAL = 800;
unsigned long lastSendTime = 0;

enum State { STATE_SAFE, STATE_WARNING, STATE_DANGER };
State currentState = STATE_SAFE;
unsigned long warningStartTime = 0;
const unsigned long WARNING_DURATION_MS = 1000; // 1 detik warning

long distApproach = -1;
long distExit     = -1;

// ---------------------------------------------------------------
long readDistance(int trigPin, int echoPin) {
  digitalWrite(trigPin, LOW);
  delayMicroseconds(2);
  digitalWrite(trigPin, HIGH);
  delayMicroseconds(10);
  digitalWrite(trigPin, LOW);
  long dur = pulseIn(echoPin, HIGH, 25000); // 25ms timeout (~4meter max)
  if (dur == 0) return -1;
  long cm = dur * 0.034 / 2;
  if (cm < 2 || cm > 400) return -1; // filter noise
  return cm;
}

bool isDetected(long dist) {
  return (dist >= MIN_VALID_DIST && dist <= MAX_VALID_DIST);
}

void setLights(char color) {
  digitalWrite(greenPin,  color == 'G' ? HIGH : LOW);
  digitalWrite(yellowPin, color == 'Y' ? HIGH : LOW);
  digitalWrite(redPin,    color == 'R' ? HIGH : LOW);
}

void updateBeep() {
  static unsigned long lastToggle = 0;
  if (millis() - lastToggle > 200) {
    lastToggle = millis();
    tone(buzzerPin, 1800, 150);
  }
}

// ---------------------------------------------------------------
void sendJSON() {
  const char* stateStr;
  const char* crossingStatus;
  const char* gateState;
  const char* signalState;
  const char* eventType;

  switch (currentState) {
    case STATE_WARNING:
      stateStr       = "warning";
      crossingStatus = "warning";
      gateState      = "open";
      signalState    = "yellow";
      eventType      = "approach_detected";
      break;
    case STATE_DANGER:
      stateStr       = "danger";
      crossingStatus = "danger";
      gateState      = "closed";
      signalState    = "red";
      eventType      = "proximity_alert";
      break;
    default: // STATE_SAFE
      stateStr       = "normal";
      crossingStatus = "safe";
      gateState      = "open";
      signalState    = "green";
      eventType      = "reading";
      break;
  }

  float dA = (distApproach < 0) ? 999.0 : (float)distApproach;
  float dE = (distExit < 0)     ? 999.0 : (float)distExit;

  Serial.print("{");
  Serial.print("\"distance_approach_cm\":"); Serial.print(dA, 1); Serial.print(",");
  Serial.print("\"distance_exit_cm\":");     Serial.print(dE, 1); Serial.print(",");
  Serial.print("\"distance_cm\":");          Serial.print(dA, 1); Serial.print(",");
  Serial.print("\"speed_cms\":0,");
  Serial.print("\"event_type\":\"");         Serial.print(eventType);      Serial.print("\",");
  Serial.print("\"status\":\"");             Serial.print(stateStr);       Serial.print("\",");
  Serial.print("\"gate_state\":\"");         Serial.print(gateState);      Serial.print("\",");
  Serial.print("\"signal_state\":\"");       Serial.print(signalState);    Serial.print("\",");
  Serial.print("\"crossing_status\":\"");    Serial.print(crossingStatus); Serial.print("\",");
  Serial.print("\"confidence\":98.0");
  Serial.println("}");
}

// ---------------------------------------------------------------
void setup() {
  Serial.begin(9600);
  pinMode(redPin, OUTPUT);
  pinMode(yellowPin, OUTPUT);
  pinMode(greenPin, OUTPUT);
  pinMode(buzzerPin, OUTPUT);
  pinMode(trigApproach, OUTPUT);
  pinMode(echoApproach, INPUT);
  pinMode(trigExit, OUTPUT);
  pinMode(echoExit, INPUT);

  gateServo.attach(servoPin);
  setLights('G');
  gateServo.write(openAngle);
}

// ---------------------------------------------------------------
void loop() {
  distApproach = readDistance(trigApproach, echoApproach);
  delay(10);
  distExit     = readDistance(trigExit, echoExit);

  bool approachDetected = isDetected(distApproach);
  bool exitDetected     = isDetected(distExit);

  switch (currentState) {
    case STATE_SAFE:
      setLights('G');
      gateServo.write(openAngle);
      noTone(buzzerPin);

      // Sensor 1 mendeteksi objek -> WARNING -> DANGER
      if (approachDetected) {
        currentState = STATE_WARNING;
        warningStartTime = millis();
      }
      break;

    case STATE_WARNING:
      setLights('Y');
      updateBeep();

      if (millis() - warningStartTime >= WARNING_DURATION_MS) {
        currentState = STATE_DANGER;
      }
      if (!approachDetected) {
        currentState = STATE_SAFE;
      }
      break;

    case STATE_DANGER:
      setLights('R');
      gateServo.write(closedAngle);
      updateBeep();

      // Sensor 2 mendeteksi objek -> SAFE
      if (exitDetected) {
        currentState = STATE_SAFE;
      }
      break;
  }

  if (millis() - lastSendTime >= SEND_INTERVAL) {
    lastSendTime = millis();
    sendJSON();
  }

  delay(40);
}
