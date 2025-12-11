from ultralytics import YOLO
import cv2

# Modeli yükle
model_path = "best-7.pt"
model = YOLO(model_path)

# Kamerayı başlat
cap = cv2.VideoCapture(0)  # Eğer başka bir kamera kullanıyorsan (1, 2 gibi) değiştirebilirsin.

if not cap.isOpened():
    print("Kamera açılamadı.")
    exit()

while True:
    ret, frame = cap.read()
    if not ret:
        print("Kare okunamadı, çıkılıyor...")
        break

    # Model ile tahmin yap
    results = model(frame)

    # Sonuçları çiz ve ekrana göster
    annotated_frame = results[0].plot()
    cv2.imshow("telefon algilama", annotated_frame)

    if cv2.waitKey(1) & 0xFF == ord('q'):
        break

cap.release()
cv2.destroyAllWindows()
