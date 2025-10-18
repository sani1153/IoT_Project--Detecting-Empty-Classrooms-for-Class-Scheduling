#include <HTTPClient.h>
#include <WiFi.h>
#include <WiFiClient.h>
#include <MFRC522.h>
#include <SPI.h>

//Network SSID
const char* ssid = "Redmi Note 11";
const char* password = "sani12345";

//pengenal host server = IP ADDRES KOMPUTER SERVER
const char* host = "192.168.250.52";

#define LED_PIN 2 
#define BTN_PIN 12 

//sediakan variabel untuk RFID
#define SDA_PIN 5  
#define RST_PIN 14 

MFRC522 mfrc522(SDA_PIN, RST_PIN);

void setup() {
  Serial.begin(115200);

  //setting koneksi wifi
  WiFi.hostname("NodeMCU");
  WiFi.begin(ssid, password);

  //cek koneksi wifi
  while(WiFi.status() != WL_CONNECTED){
    //progres sedang mencari wifi 
    delay(500);
    Serial.print(".");
   }
   
    Serial.println("WiFi Connected");
    Serial.println("IP Address : ");
    Serial.print(WiFi.localIP());

    pinMode(LED_PIN, OUTPUT);
    pinMode(BTN_PIN, OUTPUT); 

    SPI.begin();
    mfrc522.PCD_Init();
    Serial.println("dekatkan kartu RFID Anda ke reader");
    Serial.println();
}


void loop() {
  //baca status pin button kemudian uji
  if(digitalRead(BTN_PIN)==1) //DI TEKAN
  {
      //NYALAKAN LAMPU LED
      digitalWrite(LED_PIN, HIGH);
      while(digitalRead(BTN_PIN)==1);//MENAHAN PROSES SAMPAI TOMBOL DI LEPAS 
      //ubah mode di aplikasi web
      String getData, Link;
      HTTPClient http ;
      // get data
      Link = "http://192.168.250.52/kelas_kosong/ubahmode.php/";
      
      http.begin(Link);
      int httpCode = http.GET();
      String payload = http.getString();

      Serial.println(payload);
      http.end();
    }
     //matikan lampu led 
     digitalWrite(LED_PIN, LOW);

     if(! mfrc522.PICC_IsNewCardPresent())
        return ;
     if(! mfrc522.PICC_ReadCardSerial())
        return ;
        
     String IDTAG = "";
     for(byte i=0; i<mfrc522.uid.size; i++)
     {
         IDTAG += mfrc522.uid.uidByte[i];
      }
      //nyalakan kembali lampu led
      digitalWrite(LED_PIN, HIGH);

      //KIRIM NOMOR KARTU RFID UNTUK DI SIMPAN KE TABEL TMPRFID
      WiFiClient client;
      const int httpPort = 80;
      if(!client.connect(host,httpPort))
      {
        Serial.println("Connection Faild");
        return;
      }
      String Link;
      HTTPClient http;
      Link = "http://192.168.250.52/kelas_kosong/kirimkartu.php?nokartu=" + IDTAG;
      http.begin(Link);

      int httpCode = http.GET();
      String payload = http.getString();
      Serial.println(payload);
      http.end() ;

      delay(2000);
}
