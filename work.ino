#include <WiFi.h>
#include <HTTPClient.h>

const char* ssid = "YOUR_WIFI_NAME";
const char* password = "YOUR_WIFI_PASSWORD";

// Replace with your PC IP Address
String serverName =
"http://192.168.1.100/security/insert.php";

#define TRIG_PIN 27
#define ECHO_PIN 12
#define BUZZER 15
#define RED_LED 21

float distance;
String eventStatus;

void setup()
{
  Serial.begin(115200);

  pinMode(TRIG_PIN, OUTPUT);
  pinMode(ECHO_PIN, INPUT);

  pinMode(BUZZER, OUTPUT);
  pinMode(RED_LED, OUTPUT);

  digitalWrite(BUZZER, LOW);
  digitalWrite(RED_LED, LOW);

  WiFi.begin(ssid, password);

  Serial.print("Connecting");

  while (WiFi.status() != WL_CONNECTED)
  {
    delay(500);
    Serial.print(".");
  }

  Serial.println();
  Serial.println("WiFi Connected");
  Serial.println(WiFi.localIP());
}

void loop()
{
  distance = getDistance();

  Serial.print("Distance: ");
  Serial.println(distance);

  if(distance <= 30)
  {
    eventStatus = "INTRUSION";

    digitalWrite(BUZZER, HIGH);
    digitalWrite(RED_LED, HIGH);
  }
  else
  {
    eventStatus = "SAFE";

    digitalWrite(BUZZER, LOW);
    digitalWrite(RED_LED, LOW);
  }

  sendData();

  delay(5000);
}

float getDistance()
{
  digitalWrite(TRIG_PIN, LOW);
  delayMicroseconds(2);

  digitalWrite(TRIG_PIN, HIGH);
  delayMicroseconds(10);

  digitalWrite(TRIG_PIN, LOW);

  long duration =
  pulseIn(ECHO_PIN, HIGH);

  float distance =
  duration * 0.034 / 2;

  return distance;
}

void sendData()
{
  if(WiFi.status()==WL_CONNECTED)
  {
    HTTPClient http;

    http.begin(serverName);

    http.addHeader(
    "Content-Type",
    "application/x-www-form-urlencoded"
    );

    String postData =
    "distance=" + String(distance) +
    "&event_status=" + eventStatus;

    int httpResponseCode =
    http.POST(postData);

    Serial.print("HTTP Response: ");
    Serial.println(httpResponseCode);

    http.end();
  }
}