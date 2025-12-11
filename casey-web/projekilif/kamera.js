const videoElement = document.getElementById('videoElement');
const startButton = document.getElementById('startButton');
const stopButton = document.getElementById('stopButton');
const detectButton = document.getElementById('detectButton');
const detectionCanvas = document.getElementById('detectionCanvas');
const resultContainer = document.getElementById('result-container');
const phoneModelElement = document.getElementById('phone-model');
const confidenceElement = document.getElementById('confidence');
const suggestionsElement = document.getElementById('suggestions');
const loadingElement = document.getElementById('loading');

let stream = null;
let isDetecting = false;
const API_URL = "http://127.0.0.1:5000";

// Kamera başlat
async function startCamera() {
    try {
        // Mevcut stream'i tamamen durdur
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            videoElement.srcObject = null;
            console.log("Önceki kamera akışı durduruldu ve video sıfırlandı.");
        }
        // Düşük çözünürlükle başlat
        stream = await navigator.mediaDevices.getUserMedia({
            video: {
                facingMode: 'environment',
                width: { ideal: 320 },
                height: { ideal: 240 }
            },
            audio: false
        });
        videoElement.srcObject = stream;
        videoElement.onloadedmetadata = () => {
            videoElement.play();
            detectionCanvas.width = videoElement.videoWidth;
            detectionCanvas.height = videoElement.videoHeight;
            console.log("Kamera görüntüsü yüklendi. Genişlik:", videoElement.videoWidth, "Yükseklik:", videoElement.videoHeight);
        };
        detectButton.disabled = false;
        startButton.disabled = true;
        stopButton.disabled = false;
        console.log("Kamera başarıyla başlatıldı");
    } catch (err) {
        console.error("Kamera erişimi hatası:", err);
        alert("Kamera erişimi sağlanamadı. Lütfen izinleri ve başka bir uygulamanın kamerayı kullanmadığını kontrol edin.");
    }
}

// Kamera durdur
function stopCamera() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        videoElement.srcObject = null;
        resultContainer.style.display = 'none';

        startButton.disabled = false;
        stopButton.disabled = true;
        detectButton.disabled = true;
    }
}

// Yükleme göstergesini kontrol et
function toggleLoading(show, message = "Yükleniyor...") {
    loadingElement.style.display = show ? 'flex' : 'none';
    loadingElement.querySelector('p').textContent = message;
}

// Telefon algıla
async function detectPhone() {
    if (isDetecting) return;

    try {
        isDetecting = true;
        toggleLoading(true, "Tahmin yapılıyor...");

        const canvas = document.createElement('canvas');
        canvas.width = videoElement.videoWidth;
        canvas.height = videoElement.videoHeight;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(videoElement, 0, 0, canvas.width, canvas.height);

        const imageData = canvas.toDataURL('image/jpeg').split(',')[1];

        const response = await fetch(`${API_URL}/predict`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ image: imageData })
        });

        if (!response.ok) {
            throw new Error(`API Hatası: ${response.status}`);
        }

        const data = await response.json();

        if (data.result_image) {
            const img = new Image();
            img.src = `data:image/jpeg;base64,${data.result_image}`;
            img.onload = () => {
                const ctx = detectionCanvas.getContext('2d');
                detectionCanvas.width = img.width;
                detectionCanvas.height = img.height;
                ctx.clearRect(0, 0, detectionCanvas.width, detectionCanvas.height);
                ctx.drawImage(img, 0, 0, img.width, img.height);
            };

            resultContainer.style.display = 'block';
            phoneModelElement.textContent = `Algılanan Telefon: ${data.phone_name}`;
            console.log("Algılanan model adı:", data.phone_name);
            confidenceElement.textContent = `Güven Oranı: ${Math.round(data.confidence * 100)}%`;

            await showCaseSuggestions(data.phone_name);
        } else {
            alert("Telefon algılanamadı. Lütfen telefonu kameraya daha net gösterin.");
        }

    } catch (err) {
        console.error("Algılama hatası:", err);
        alert("Algılama sırasında bir hata oluştu.");
    } finally {
        isDetecting = false;
        toggleLoading(false);
    }
}

// Kılıf önerisi fonksiyonu
async function showCaseSuggestions(phoneName) {
    try {
        const cleanPhoneName = phoneName.toLowerCase().replace(/\s+/g, ' ');
        console.log("Algılanan telefon modeli:", cleanPhoneName);
        toggleLoading(true, "Veritabanına bağlanılıyor...");

        const connRes = await fetch('/projekilif/check_db_connection.php');
        const connRaw = await connRes.text();
        let connectionStatus = null;

        try {
            connectionStatus = JSON.parse(connRaw);
        } catch (e) {
            throw new Error("Veritabanı bağlantısı yanıtı geçersiz.");
        }

        if (!connectionStatus.connected) {
            toggleLoading(false);
            suggestionsElement.innerHTML = `
                <div class="error-message">
                    <h3>Veritabanı Bağlantı Hatası</h3>
                    <p>Hata: ${connectionStatus.message}</p>
                </div>`;
            return;
        }

        toggleLoading(true, "Kılıflar yükleniyor...");

        const response = await fetch(`/projekilif/get_cases.php?model_name=${encodeURIComponent(cleanPhoneName)}`);
        const raw = await response.text();
        let data = null;

        try {
            data = JSON.parse(raw);
        } catch (e) {
            console.error("Geçersiz JSON:", raw);
            throw new Error("Sunucudan geçersiz veri geldi.");
        }

        if (!data.success) {
            throw new Error(data.message);
        }

        const cases = data.cases;
        console.log("Veritabanından gelen kılıf kayıtları:", cases);

        const initialCases = cases.slice(0, 3);
        const remainingCases = cases.slice(3);

        suggestionsElement.innerHTML = `
            <div class="success-message">
                <p>Veritabanı bağlantısı başarılı!</p>
            </div>
            <div class="initial-cases">
                ${initialCases.map(item => `
                    <div class="case-item">
                        <img src="${item.image_path}" alt="${item.case_name}" onerror="if(!this._error){this._error=true;this.src='resimler/default/transparent.png';}else{this.onerror=null;}" />
                        <p class="case-name">${item.case_name}</p>
                        <p class="case-price">${item.price} TL</p>
                        <p class="case-stock">Stok: ${item.stock}</p>
                        <p class="case-description">${item.description}</p>
                        <button class="add-to-cart-btn" onclick="addToCart('${item.case_name}', '${item.price}')">
                            <i class="fas fa-shopping-cart"></i> Sepete Ekle
                        </button>
                    </div>
                `).join('')}
            </div>
            ${remainingCases.length > 0 ? `
                <div class="remaining-cases" style="display: none;">
                    ${remainingCases.map(item => `
                        <div class="case-item">
                            <img src="${item.image_path}" alt="${item.case_name}" onerror="if(!this._error){this._error=true;this.src='resimler/default/transparent.png';}else{this.onerror=null;}" />
                            <p class="case-name">${item.case_name}</p>
                            <p class="case-price">${item.price} TL</p>
                            <p class="case-stock">Stok: ${item.stock}</p>
                            <p class="case-description">${item.description}</p>
                            <button class="add-to-cart-btn" onclick="addToCart('${item.case_name}', '${item.price}')">
                                <i class="fas fa-shopping-cart"></i> Sepete Ekle
                            </button>
                        </div>
                    `).join('')}
                </div>
                <button class="show-more-btn" onclick="showMoreCases()">
                    <i class="fas fa-chevron-down"></i> Daha Fazla Göster
                </button>` : ''}
        `;

        window.showMoreCases = function () {
            const remaining = document.querySelector('.remaining-cases');
            const btn = document.querySelector('.show-more-btn');
            if (remaining.style.display === 'none') {
                remaining.style.display = 'grid';
                btn.innerHTML = '<i class="fas fa-chevron-up"></i> Daha Az Göster';
            } else {
                remaining.style.display = 'none';
                btn.innerHTML = '<i class="fas fa-chevron-down"></i> Daha Fazla Göster';
            }
        };

    } catch (error) {
        console.error('Kılıf öneri hatası:', error);
        toggleLoading(false);
        suggestionsElement.innerHTML = `
            <div class="error-message">
                <h3>Hata</h3>
                <p>${error.message}</p>
            </div>`;
    } finally {
        toggleLoading(false);
    }
}

// Sepete ekle
function addToCart(name, price) {
    alert(`${name} sepete eklendi!\nFiyat: ${price}`);
}

// Sayfa yüklendiğinde başlangıç durumu
document.addEventListener('DOMContentLoaded', () => {
    stopButton.disabled = true;
    detectButton.disabled = true;
});

// Buton dinleyicileri
startButton.addEventListener('click', startCamera);
stopButton.addEventListener('click', stopCamera);
detectButton.addEventListener('click', detectPhone);
