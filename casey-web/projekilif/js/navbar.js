// Navbar güncelleme fonksiyonu
function updateNavbar(isLoggedIn) {
    const loginLink = document.getElementById('loginLink');
    const logoutLink = document.getElementById('logoutLink');
    const cartLink = document.getElementById('cartLink');
    const ordersLink = document.getElementById('ordersLink');

    if (isLoggedIn) {
        // Giriş yapılmış durumda
        if (loginLink) loginLink.style.display = 'none';
        if (logoutLink) {
            logoutLink.style.display = 'block';
            logoutLink.innerHTML = '<a href="#" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Çıkış Yap</a>';
        }
        if (cartLink) cartLink.style.display = 'block';
        if (ordersLink) ordersLink.style.display = 'block';
    } else {
        // Giriş yapılmamış durumda
        if (loginLink) loginLink.style.display = 'block';
        if (logoutLink) logoutLink.style.display = 'none';
        if (cartLink) cartLink.style.display = 'none';
        if (ordersLink) ordersLink.style.display = 'none';
    }
}

// Oturum durumunu kontrol et
function checkLoginStatus() {
    fetch('check_session.php')
        .then(response => response.json())
        .then(data => {
            updateNavbar(data.logged_in);
        })
        .catch(error => {
            console.error('Oturum kontrolü hatası:', error);
        });
}

// Çıkış yapma işlemi
function handleLogout(e) {
    if (e) e.preventDefault();
    
    fetch('logout.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateNavbar(false);
                window.location.href = 'index.html';
            }
        })
        .catch(error => {
            console.error('Çıkış yapma hatası:', error);
        });
}

// Sayfa yüklendiğinde oturum kontrolü yap
document.addEventListener('DOMContentLoaded', function() {
    checkLoginStatus();
    
    // Çıkış yapma bağlantısına tıklama olayı ekle
    const logoutLink = document.getElementById('logoutLink');
    if (logoutLink) {
        logoutLink.addEventListener('click', handleLogout);
    }
}); 