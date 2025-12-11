from flask import Flask, request, jsonify
from flask_cors import CORS
from ultralytics import YOLO
import base64
import numpy as np
import io
import cv2
import os

app = Flask(__name__)
CORS(app)  # CORS desteği ekle

# YOLOv8 modelini yükle
model_path = os.path.join(os.path.dirname(__file__), "best-7.pt")
model = YOLO(model_path)

@app.route('/')
def index():
    return "YOLOv8 + Flask API Çalışıyor!"

@app.route('/predict', methods=['POST'])
def predict():
    try:
        data = request.get_json()

        if 'image' not in data:
            return jsonify({'error': 'Görsel verisi eksik'}), 400

        # Base64'ten görüntüyü çöz
        image_data = base64.b64decode(data['image'])
        nparr = np.frombuffer(image_data, np.uint8)
        img = cv2.imdecode(nparr, cv2.IMREAD_COLOR)

        # YOLO model ile tahmin
        results = model(img)
        
        # Sonuçları işle
        result = results[0]
        boxes = result.boxes
        names = result.names
        
        # En yüksek güvenilirlikli tespiti bul
        if len(boxes) > 0:
            best_box = boxes[0]
            class_id = int(best_box.cls[0])
            confidence = float(best_box.conf[0])
            phone_name = names[class_id]
            
            # Görüntüyü işaretle
            annotated_img = result.plot()
            
            # Sonucu base64'e çevir
            _, buffer = cv2.imencode('.jpg', annotated_img)
            encoded_result = base64.b64encode(buffer).decode('utf-8')
            
            return jsonify({
                'result_image': encoded_result,
                'phone_name': phone_name,
                'confidence': confidence
            })
        else:
            return jsonify({'error': 'Telefon algılanamadı'}), 404

    except Exception as e:
        print(f"Hata: {str(e)}")  # Hata mesajını konsola yazdır
        return jsonify({'error': str(e)}), 500

if __name__ == '__main__':
    app.run(debug=True, host='0.0.0.0', port=5000)
