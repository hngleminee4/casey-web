const ITEMS_PER_PAGE = 15; // Her sayfada 15 ürün gösterilecek
let currentPage = 1;
let allProducts = [];
let selectedModel = null;

// Ürünleri yükle
async function loadProducts() {
    try {
        const response = await fetch('/projekilif/get_all_products.php');
        const data = await response.json();
        
        if (data.success) {
            allProducts = data.products;
            // Modelleri yükle
            loadModels(data.products);
            // Ürünleri göster
            displayProducts(allProducts, currentPage);
        } else {
            showError('Ürünler yüklenirken bir hata oluştu: ' + data.message);
        }
    } catch (error) {
        console.error('Ürün yükleme hatası:', error);
        showError('Ürünler yüklenirken bir hata oluştu.');
    }
}

// Modelleri yükle
function loadModels(products) {
    const modelList = document.getElementById('modelList');
    modelList.innerHTML = ''; // Listeyi temizle

    // Tümü seçeneği ekle
    const allOption = document.createElement('li');
    allOption.className = 'filter-item';
    allOption.innerHTML = `
        <label>
            <input type="radio" name="model" value="all" checked>
            Tümü
        </label>
    `;
    modelList.appendChild(allOption);

    // Benzersiz modelleri al
    const uniqueModels = [...new Set(products.map(product => product.model))];
    
    // Her model için radio buton ekle
    uniqueModels.forEach(model => {
        const li = document.createElement('li');
        li.className = 'filter-item';
        li.innerHTML = `
            <label>
                <input type="radio" name="model" value="${model}">
                ${model}
            </label>
        `;
        modelList.appendChild(li);
    });

    // Radio buton event listener'ları ekle
    document.querySelectorAll('.filter-item input').forEach(radio => {
        radio.addEventListener('change', filterProducts);
    });
}

// Ürünleri görüntüle
function displayProducts(products, page = 1) {
    const startIndex = (page - 1) * ITEMS_PER_PAGE;
    const endIndex = startIndex + ITEMS_PER_PAGE;
    const paginatedProducts = products.slice(startIndex, endIndex);
    
    const productsGrid = document.getElementById('productsGrid');
    productsGrid.innerHTML = '';
    
    if (paginatedProducts.length === 0) {
        productsGrid.innerHTML = `
            <div class="error-message">
                <i class="fas fa-info-circle"></i>
                <h3>Ürün Bulunamadı</h3>
                <p>Seçilen kriterlere uygun ürün bulunamadı.</p>
            </div>
        `;
        return;
    }
    
    paginatedProducts.forEach(product => {
        const productElement = createProductElement(product);
        productsGrid.appendChild(productElement);
    });
    
    // Sayfalama bilgilerini güncelle
    const totalPages = Math.ceil(products.length / ITEMS_PER_PAGE);
    document.getElementById('currentPage').textContent = page;
    document.getElementById('totalPages').textContent = totalPages;
    
    // Sayfalama butonlarını güncelle
    document.getElementById('prevPage').disabled = page === 1;
    document.getElementById('nextPage').disabled = page === totalPages;
}

// Ürün elementi oluştur
function createProductElement(product) {
    const div = document.createElement('div');
    div.className = 'case-item';
    div.innerHTML = `
        <img src="${product.image_path}" alt="${product.case_name}" 
             onerror="if(!this._error){this._error=true;this.src='resimler/default/transparent.png';}else{this.onerror=null;}" />
        <p class="case-name">${product.case_name}</p>
        <p class="case-price">${product.price} TL</p>
        <p class="case-stock">Stok: ${product.stock}</p>
        <p class="case-description">${product.description}</p>
        <button class="add-to-cart-btn" onclick="addToCart('${product.case_name}', '${product.price}')">
            <i class="fas fa-shopping-cart"></i> Sepete Ekle
        </button>
    `;
    return div;
}

// Filtreleme fonksiyonu
function filterProducts() {
    selectedModel = this.value === 'all' ? null : this.value;
    currentPage = 1; // Filtre değiştiğinde ilk sayfaya dön
    const filteredProducts = getFilteredProducts();
    displayProducts(filteredProducts, currentPage);
}

// Filtrelenmiş ürünleri al
function getFilteredProducts() {
    if (!selectedModel) {
        return allProducts;
    }
    return allProducts.filter(product => product.model === selectedModel);
}

// Hata mesajı göster
function showError(message) {
    const productsGrid = document.getElementById('productsGrid');
    productsGrid.innerHTML = `
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            <h3>Hata</h3>
            <p>${message}</p>
        </div>
    `;
}

// Sepete ekle
function addToCart(name, price) {
    alert(`${name} sepete eklendi!\nFiyat: ${price}`);
}

// Sayfalama butonları için event listener'lar
document.getElementById('prevPage').addEventListener('click', () => {
    if (currentPage > 1) {
        currentPage--;
        const filteredProducts = getFilteredProducts();
        displayProducts(filteredProducts, currentPage);
    }
});

document.getElementById('nextPage').addEventListener('click', () => {
    const totalPages = parseInt(document.getElementById('totalPages').textContent);
    if (currentPage < totalPages) {
        currentPage++;
        const filteredProducts = getFilteredProducts();
        displayProducts(filteredProducts, currentPage);
    }
});

// Sayfa yüklendiğinde ürünleri yükle
document.addEventListener('DOMContentLoaded', loadProducts); 