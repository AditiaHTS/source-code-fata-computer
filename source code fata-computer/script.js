// ========================================
// LOAD PRODUCTS FROM DATABASE
// ========================================
let allProducts = [];

async function loadProducts() {
    try {
        const response = await fetch('get_products.php');
        const products = await response.json();
        allProducts = products;
        displayProducts(products);
    } catch (error) {
        console.error('Error loading products:', error);
        // Jika gagal load dari database, tampilkan pesan error
        document.getElementById('productsGrid').innerHTML = `
            <div style="grid-column: 1/-1; text-align: center; padding: 2rem;">
                <p style="color: red;">Gagal memuat produk. Pastikan server PHP sudah berjalan.</p>
            </div>
        `;
    }
}

// ========================================
// DISPLAY PRODUCTS
// ========================================
function displayProducts(productsToShow) {
    const grid = document.getElementById('productsGrid');
    
    if (productsToShow.length === 0) {
        grid.innerHTML = `
            <div style="grid-column: 1/-1; text-align: center; padding: 2rem;">
                <p style="color: #666;">Tidak ada produk yang ditemukan.</p>
            </div>
        `;
        return;
    }
    
    grid.innerHTML = productsToShow.map(product => `
        <div class="product-card">
            <div class="product-image">${product.icon}</div>
            <div class="product-info">
                <h3>${product.name}</h3>
                <p class="product-price">Rp ${parseFloat(product.price).toLocaleString('id-ID')}</p>
                <p class="product-stock">Stok: ${product.stock}</p>
                <button class="btn" onclick="addToCart(${product.id})">Tambah ke Keranjang</button>
            </div>
        </div>
    `).join('');
}

// ========================================
// SEARCH FUNCTIONALITY
// ========================================
document.getElementById('searchInput').addEventListener('input', (e) => {
    const searchTerm = e.target.value.toLowerCase();
    const filtered = allProducts.filter(product => 
        product.name.toLowerCase().includes(searchTerm)
    );
    displayProducts(filtered);
});

// ========================================
// ADD TO CART
// ========================================
async function addToCart(productId) {
    try {
        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('quantity', 1);
        
        const response = await fetch('add_to_cart.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('✅ Produk berhasil ditambahkan ke keranjang!');
        } else {
            alert('❌ Gagal menambahkan produk: ' + result.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('❌ Terjadi kesalahan saat menambahkan produk. Pastikan server PHP berjalan.');
    }
}

// ========================================
// FOTOCOPY PRICE CALCULATOR
// ========================================
const hargaFotocopy = {
    'a4': { 'hitam-putih': 300, 'berwarna': 1500 },
    'a3': { 'hitam-putih': 600, 'berwarna': 3000 },
    'f4': { 'hitam-putih': 350, 'berwarna': 1800 },
    'legal': { 'hitam-putih': 400, 'berwarna': 2000 }
};

function hitungHarga() {
    const ukuran = document.getElementById('ukuran').value;
    const jenis = document.getElementById('jenis').value;
    const jumlah = parseInt(document.getElementById('jumlah').value) || 0;

    if (ukuran && jenis && jumlah > 0) {
        const hargaSatuan = hargaFotocopy[ukuran][jenis];
        const total = hargaSatuan * jumlah;
        document.getElementById('estimasiHarga').textContent = total.toLocaleString('id-ID');
    } else {
        document.getElementById('estimasiHarga').textContent = '0';
    }
}

// Event listeners untuk kalkulator harga
document.getElementById('ukuran').addEventListener('change', hitungHarga);
document.getElementById('jenis').addEventListener('change', hitungHarga);
document.getElementById('jumlah').addEventListener('input', hitungHarga);

// ========================================
// FOTOCOPY FORM SUBMISSION
// ========================================
document.getElementById('fotocopyForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    // Ambil data form
    const formData = new FormData(e.target);
    
    // Validasi
    const nama = formData.get('nama');
    const telepon = formData.get('telepon');
    const ukuran = formData.get('ukuran');
    const jenis = formData.get('jenis');
    const jumlah = formData.get('jumlah');
    
    if (!nama || !telepon || !ukuran || !jenis || !jumlah) {
        alert('❌ Mohon lengkapi semua field yang wajib diisi!');
        return;
    }
    
    // Tampilkan loading
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Mengirim...';
    submitBtn.disabled = true;
    
    try {
        const response = await fetch('submit_fotocopy.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('✅ Pesanan fotocopy Anda telah diterima!\n\n' +
                  'Nomor Pesanan: #' + result.order_id + '\n' +
                  'Total Harga: Rp ' + result.total_harga.toLocaleString('id-ID') + '\n\n' +
                  'Kami akan segera menghubungi Anda.');
            
            // Reset form
            e.target.reset();
            document.getElementById('estimasiHarga').textContent = '0';
        } else {
            alert('❌ Gagal menyimpan pesanan: ' + result.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('❌ Terjadi kesalahan saat menyimpan pesanan. Pastikan server PHP berjalan.');
    } finally {
        // Kembalikan tombol ke kondisi normal
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    }
});

// ========================================
// SMOOTH SCROLLING
// ========================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'start' 
            });
        }
    });
});

// ========================================
// INITIALIZE - LOAD DATA SAAT HALAMAN DIBUKA
// ========================================
document.addEventListener('DOMContentLoaded', function() {
    // Load products dari database
    loadProducts();
    
    // Log untuk debugging
    console.log('✅ Fata Computer Website Loaded');
    console.log('📦 Loading products from database...');
});

// ========================================
// UTILITY FUNCTIONS
// ========================================

// Format currency Indonesia
function formatRupiah(angka) {
    return 'Rp ' + parseFloat(angka).toLocaleString('id-ID');
}

// Validate phone number
function validatePhone(phone) {
    const phoneRegex = /^(\+62|62|0)[0-9]{9,12}$/;
    return phoneRegex.test(phone);
}

// Show notification (optional - bisa dikembangkan)
function showNotification(message, type = 'success') {
    // Bisa dikembangkan dengan toast notification
    console.log(`[${type.toUpperCase()}] ${message}`);
}