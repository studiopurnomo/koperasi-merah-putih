<?php

/* @var $this yii\web\View */
/* @var $categories app\models\KategoriProduk[] */
/* @var $dataProvider yii\data\ActiveDataProvider */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Point of Sale';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="pos-system">
    <!-- Top Header -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card border-0 bg-primary text-white">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">
                                <i class="bi bi-cart3 me-2"></i>Point of Sale
                            </h4>
                            <small class="opacity-75">Kasir: <?= Html::encode(Yii::$app->user->identity->nama_pengguna) ?></small>
                        </div>
                        <div class="text-end">
                            <div class="h5 mb-0" id="current-time"></div>
                            <small class="opacity-75"><?= date('d F Y') ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Product Section -->
        <div class="col-lg-8">
            <!-- Search and Filter -->
            <div class="card mb-3">
                <div class="card-body py-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" class="form-control" id="search-product" 
                                       placeholder="Cari produk atau scan barcode...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" id="filter-category">
                                <option value="">Semua Kategori</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category->id ?>"><?= Html::encode($category->nama) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-outline-primary w-100" id="clear-search">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category Tabs -->
            <div class="card mb-3">
                <div class="card-body py-2">
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-sm btn-primary category-tab active" data-category="">
                            <i class="bi bi-grid-3x3"></i> Semua
                        </button>
                        <?php foreach ($categories as $category): ?>
                            <button class="btn btn-sm btn-outline-primary category-tab" 
                                    data-category="<?= $category->id ?>">
                                <?= Html::encode($category->nama) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="card">
                <div class="card-body">
                    <div id="products-loading" class="text-center py-5" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Memuat produk...</p>
                    </div>

                    <div id="products-grid" class="pos-grid">
                        <!-- Products will be loaded here -->
                    </div>

                    <div id="load-more-container" class="text-center mt-3" style="display: none;">
                        <button class="btn btn-outline-primary" id="load-more-btn">
                            <i class="bi bi-arrow-down-circle me-2"></i>Muat Lebih Banyak
                        </button>
                    </div>

                    <div id="no-products" class="text-center py-5" style="display: none;">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <p class="text-muted mt-3">Tidak ada produk ditemukan</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shopping Cart Section -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="bi bi-cart-fill me-2"></i>Keranjang Belanja
                        </h6>
                        <button class="btn btn-sm btn-outline-danger" id="clear-cart">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <!-- Member Selection -->
                    <div class="p-3 border-bottom">
                        <label class="form-label small">Anggota (Opsional)</label>
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" id="search-member" 
                                   placeholder="Cari kode atau nama anggota...">
                            <button class="btn btn-outline-secondary" type="button" id="clear-member">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                        <div id="selected-member" class="mt-2" style="display: none;">
                            <div class="bg-light p-2 rounded">
                                <small class="text-muted">Anggota Terpilih:</small>
                                <div class="fw-bold" id="member-name"></div>
                                <small class="text-muted" id="member-code"></small>
                            </div>
                        </div>
                    </div>

                    <!-- Cart Items -->
                    <div class="cart-items" style="max-height: 300px; overflow-y: auto;">
                        <div id="cart-empty" class="text-center py-4">
                            <i class="bi bi-cart-x display-4 text-muted"></i>
                            <p class="text-muted mt-2">Keranjang kosong</p>
                            <small class="text-muted">Klik produk untuk menambahkan</small>
                        </div>
                        <div id="cart-items-list">
                            <!-- Cart items will be added here -->
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <div class="border-top p-3">
                        <div class="row mb-2">
                            <div class="col">Subtotal:</div>
                            <div class="col-auto fw-bold" id="cart-subtotal">Rp 0</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Diskon</span>
                                    <input type="number" class="form-control" id="discount-amount" 
                                           placeholder="0" min="0" value="0">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col">Pajak (<?= Yii::$app->params['pajak_persen'] ?? 10 ?>%):</div>
                            <div class="col-auto fw-bold" id="cart-tax">Rp 0</div>
                        </div>
                        <hr>
                        <div class="row mb-3">
                            <div class="col"><strong>Total:</strong></div>
                            <div class="col-auto"><strong id="cart-total">Rp 0</strong></div>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-3">
                            <label class="form-label small">Metode Pembayaran</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="payment_method" id="payment_cash" value="tunai" checked>
                                <label class="btn btn-outline-primary btn-sm" for="payment_cash">
                                    <i class="bi bi-cash"></i> Tunai
                                </label>

                                <input type="radio" class="btn-check" name="payment_method" id="payment_transfer" value="transfer">
                                <label class="btn btn-outline-primary btn-sm" for="payment_transfer">
                                    <i class="bi bi-credit-card"></i> Transfer
                                </label>

                                <input type="radio" class="btn-check" name="payment_method" id="payment_qris" value="qris">
                                <label class="btn btn-outline-primary btn-sm" for="payment_qris">
                                    <i class="bi bi-qr-code"></i> QRIS
                                </label>
                            </div>
                        </div>

                        <!-- Payment Amount -->
                        <div class="mb-3">
                            <label class="form-label small">Jumlah Bayar</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="payment-amount" 
                                       placeholder="0" min="0" step="0.01">
                            </div>
                            <div class="mt-2">
                                <div class="row">
                                    <div class="col">Kembalian:</div>
                                    <div class="col-auto fw-bold" id="change-amount">Rp 0</div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <button class="btn btn-success btn-lg" id="process-payment" disabled>
                                <i class="bi bi-credit-card me-2"></i>Proses Pembayaran
                            </button>
                            <button class="btn btn-outline-secondary" id="hold-transaction">
                                <i class="bi bi-pause-circle me-2"></i>Tahan Transaksi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Receipt Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Struk Belanja</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="receipt-content">
                <!-- Receipt content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="printReceipt()">
                    <i class="bi bi-printer me-2"></i>Cetak
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<style>
.pos-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 1rem;
}

.product-card {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
    cursor: pointer;
    background: white;
}

.product-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    border-color: #007bff;
}

.product-image {
    height: 120px;
    background: linear-gradient(45deg, #f8f9fa, #e9ecef);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.product-image img {
    max-width: 100%;
    max-height: 100%;
    object-fit: cover;
}

.product-image .stock-badge {
    position: absolute;
    top: 5px;
    right: 5px;
    font-size: 0.7rem;
}

.product-info {
    padding: 12px;
}

.product-name {
    font-size: 0.9rem;
    font-weight: 600;
    color: #212529;
    margin-bottom: 4px;
    line-height: 1.2;
    height: 2.4em;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.product-price {
    font-size: 1rem;
    font-weight: bold;
    color: #28a745;
    margin-bottom: 8px;
}

.product-stock {
    font-size: 0.8rem;
    color: #6c757d;
}

.cart-item {
    border-bottom: 1px solid #e9ecef;
    padding: 12px 16px;
    transition: background-color 0.2s;
}

.cart-item:hover {
    background-color: #f8f9fa;
}

.cart-item:last-child {
    border-bottom: none;
}

.quantity-control {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.quantity-btn {
    width: 24px;
    height: 24px;
    border: 1px solid #dee2e6;
    background: white;
    color: #495057;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
}

.quantity-btn:hover {
    background-color: #e9ecef;
    border-color: #adb5bd;
}

.quantity-input {
    width: 50px;
    text-align: center;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    padding: 2px 4px;
    font-size: 0.9rem;
}

.category-tab.active {
    background-color: #007bff !important;
    color: white !important;
    border-color: #007bff !important;
}

@media (max-width: 768px) {
    .pos-grid {
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 0.75rem;
    }
    
    .product-image {
        height: 100px;
    }
    
    .product-info {
        padding: 8px;
    }
}
</style>

<script>
// POS System JavaScript
class POSSystem {
    constructor() {
        this.cart = [];
        this.selectedMember = null;
        this.currentPage = 1;
        this.currentCategory = '';
        this.currentKeyword = '';
        this.taxRate = <?= Yii::$app->params['pajak_persen'] ?? 10 ?> / 100;
        
        this.init();
    }
    
    init() {
        this.bindEvents();
        this.loadProducts();
        this.updateTime();
        setInterval(() => this.updateTime(), 1000);
    }
    
    bindEvents() {
        // Search functionality
        $('#search-product').on('input', (e) => {
            this.currentKeyword = e.target.value;
            this.currentPage = 1;
            this.loadProducts();
        });
        
        // Category filter
        $('#filter-category').on('change', (e) => {
            this.currentCategory = e.target.value;
            this.currentPage = 1;
            this.loadProducts();
        });
        
        // Category tabs
        $('.category-tab').on('click', (e) => {
            $('.category-tab').removeClass('active');
            $(e.target).addClass('active');
            this.currentCategory = $(e.target).data('category');
            this.currentPage = 1;
            this.loadProducts();
        });
        
        // Clear search
        $('#clear-search').on('click', () => {
            $('#search-product').val('');
            $('#filter-category').val('');
            $('.category-tab').removeClass('active');
            $('.category-tab[data-category=""]').addClass('active');
            this.currentKeyword = '';
            this.currentCategory = '';
            this.currentPage = 1;
            this.loadProducts();
        });
        
        // Load more products
        $('#load-more-btn').on('click', () => {
            this.currentPage++;
            this.loadProducts(true);
        });
        
        // Member search
        $('#search-member').on('input', (e) => {
            const keyword = e.target.value;
            if (keyword.length >= 2) {
                this.searchMember(keyword);
            } else {
                this.clearMember();
            }
        });
        
        $('#clear-member').on('click', () => {
            this.clearMember();
        });
        
        // Cart actions
        $('#clear-cart').on('click', () => {
            if (confirm('Hapus semua item dari keranjang?')) {
                this.clearCart();
            }
        });
        
        // Payment calculations
        $('#discount-amount, #payment-amount').on('input', () => {
            this.updateCartSummary();
        });
        
        // Process payment
        $('#process-payment').on('click', () => {
            this.processPayment();
        });
        
        // Barcode scanner (Enter key)
        $('#search-product').on('keypress', (e) => {
            if (e.which === 13) {
                this.searchByBarcode(e.target.value);
            }
        });
    }
    
    async loadProducts(append = false) {
        if (!append) {
            $('#products-loading').show();
            $('#products-grid').hide();
        }
        
        try {
            const response = await fetch(`<?= Url::to(['/pos/search-products']) ?>?` + 
                new URLSearchParams({
                    kategori_id: this.currentCategory,
                    keyword: this.currentKeyword,
                    page: this.currentPage
                }));
            
            const result = await response.json();
            
            if (result.success) {
                if (append) {
                    this.appendProducts(result.data);
                } else {
                    this.renderProducts(result.data);
                }
                
                // Show/hide load more button
                if (result.pagination.hasNext) {
                    $('#load-more-container').show();
                } else {
                    $('#load-more-container').hide();
                }
                
                if (result.data.length === 0 && !append) {
                    $('#no-products').show();
                    $('#products-grid').hide();
                } else {
                    $('#no-products').hide();
                    $('#products-grid').show();
                }
            }
        } catch (error) {
            console.error('Error loading products:', error);
        }
        
        $('#products-loading').hide();
    }
    
    renderProducts(products) {
        const grid = $('#products-grid');
        grid.empty();
        this.appendProducts(products);
    }
    
    appendProducts(products) {
        const grid = $('#products-grid');
        
        products.forEach(product => {
            const productCard = $(`
                <div class="product-card" data-product-id="${product.id}">
                    <div class="product-image">
                        <img src="${product.url_gambar}" alt="${product.nama}" loading="lazy">
                        <span class="badge bg-info stock-badge">${product.stok_tersedia}</span>
                    </div>
                    <div class="product-info">
                        <div class="product-name" title="${product.nama}">${product.nama}</div>
                        <div class="product-price">${product.formatted_harga}</div>
                        <div class="product-stock">Stok: ${product.stok_tersedia} ${product.satuan}</div>
                    </div>
                </div>
            `);
            
            productCard.on('click', () => {
                this.addToCart(product);
            });
            
            grid.append(productCard);
        });
    }
    
    async searchByBarcode(barcode) {
        try {
            const response = await fetch(`<?= Url::to(['/pos/get-product-by-barcode']) ?>?barcode=${barcode}`);
            const result = await response.json();
            
            if (result.success) {
                this.addToCart(result.data);
                $('#search-product').val('');
            } else {
                alert(result.message);
            }
        } catch (error) {
            console.error('Error searching by barcode:', error);
        }
    }
    
    addToCart(product) {
        const existingItem = this.cart.find(item => item.id === product.id);
        
        if (existingItem) {
            if (existingItem.quantity < product.stok_tersedia) {
                existingItem.quantity++;
                this.renderCart();
                this.updateCartSummary();
            } else {
                alert('Stok tidak mencukupi');
            }
        } else {
            this.cart.push({
                id: product.id,
                nama: product.nama,
                harga_jual: product.harga_jual,
                quantity: 1,
                stok_tersedia: product.stok_tersedia,
                satuan: product.satuan
            });
            this.renderCart();
            this.updateCartSummary();
        }
    }
    
    removeFromCart(productId) {
        this.cart = this.cart.filter(item => item.id !== productId);
        this.renderCart();
        this.updateCartSummary();
    }
    
    updateQuantity(productId, quantity) {
        const item = this.cart.find(item => item.id === productId);
        if (item) {
            if (quantity <= 0) {
                this.removeFromCart(productId);
            } else if (quantity <= item.stok_tersedia) {
                item.quantity = quantity;
                this.renderCart();
                this.updateCartSummary();
            } else {
                alert('Stok tidak mencukupi');
            }
        }
    }
    
    renderCart() {
        const cartList = $('#cart-items-list');
        const cartEmpty = $('#cart-empty');
        
        if (this.cart.length === 0) {
            cartEmpty.show();
            cartList.hide();
            return;
        }
        
        cartEmpty.hide();
        cartList.show();
        cartList.empty();
        
        this.cart.forEach(item => {
            const cartItem = $(`
                <div class="cart-item">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="flex-grow-1">
                            <div class="fw-bold" style="font-size: 0.9rem;">${item.nama}</div>
                            <div class="text-muted small">${this.formatCurrency(item.harga_jual)} / ${item.satuan}</div>
                        </div>
                        <button class="btn btn-sm btn-outline-danger" onclick="pos.removeFromCart(${item.id})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="quantity-control">
                            <button class="quantity-btn" onclick="pos.updateQuantity(${item.id}, ${item.quantity - 1})">
                                <i class="bi bi-dash"></i>
                            </button>
                            <input type="number" class="quantity-input" value="${item.quantity}" 
                                   onchange="pos.updateQuantity(${item.id}, parseInt(this.value))" min="1" max="${item.stok_tersedia}">
                            <button class="quantity-btn" onclick="pos.updateQuantity(${item.id}, ${item.quantity + 1})">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                        <div class="fw-bold">${this.formatCurrency(item.harga_jual * item.quantity)}</div>
                    </div>
                </div>
            `);
            
            cartList.append(cartItem);
        });
    }
    
    updateCartSummary() {
        const subtotal = this.cart.reduce((sum, item) => sum + (item.harga_jual * item.quantity), 0);
        const discount = parseFloat($('#discount-amount').val()) || 0;
        const subtotalAfterDiscount = subtotal - discount;
        const tax = subtotalAfterDiscount * this.taxRate;
        const total = subtotalAfterDiscount + tax;
        const paymentAmount = parseFloat($('#payment-amount').val()) || 0;
        const change = paymentAmount - total;
        
        $('#cart-subtotal').text(this.formatCurrency(subtotal));
        $('#cart-tax').text(this.formatCurrency(tax));
        $('#cart-total').text(this.formatCurrency(total));
        $('#change-amount').text(this.formatCurrency(change));
        
        // Enable/disable payment button
        $('#process-payment').prop('disabled', this.cart.length === 0 || paymentAmount < total);
    }
    
    clearCart() {
        this.cart = [];
        this.renderCart();
        this.updateCartSummary();
        $('#discount-amount').val(0);
        $('#payment-amount').val('');
    }
    
    async searchMember(keyword) {
        try {
            const response = await fetch(`<?= Url::to(['/pos/search-anggota']) ?>?keyword=${keyword}`);
            const result = await response.json();
            
            if (result.success && result.data.length > 0) {
                // Show member suggestions (simplified for this demo)
                const member = result.data[0]; // Take first match
                this.selectMember(member);
            }
        } catch (error) {
            console.error('Error searching member:', error);
        }
    }
    
    selectMember(member) {
        this.selectedMember = member;
        $('#selected-member').show();
        $('#member-name').text(member.nama_lengkap);
        $('#member-code').text(member.kode_anggota);
        $('#search-member').val(member.kode_anggota + ' - ' + member.nama_lengkap);
    }
    
    clearMember() {
        this.selectedMember = null;
        $('#selected-member').hide();
        $('#search-member').val('');
    }
    
    async processPayment() {
        if (this.cart.length === 0) {
            alert('Keranjang kosong');
            return;
        }
        
        const subtotal = this.cart.reduce((sum, item) => sum + (item.harga_jual * item.quantity), 0);
        const total = subtotal - (parseFloat($('#discount-amount').val()) || 0) + (subtotal * this.taxRate);
        const paymentAmount = parseFloat($('#payment-amount').val()) || 0;
        
        if (paymentAmount < total) {
            alert('Jumlah pembayaran kurang dari total belanja');
            return;
        }
        
        const data = {
            items: this.cart.map(item => ({
                produk_id: item.id,
                jumlah: item.quantity,
                harga_satuan: item.harga_jual,
                diskon: 0
            })),
            anggota_id: this.selectedMember ? this.selectedMember.id : null,
            metode_pembayaran: $('input[name="payment_method"]:checked').val(),
            jumlah_bayar: paymentAmount,
            diskon_global: parseFloat($('#discount-amount').val()) || 0,
            catatan: ''
        };
        
        try {
            const response = await fetch('<?= Url::to(['/pos/proses-penjualan']) ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-Token': $('meta[name=csrf-token]').attr('content')
                },
                body: new URLSearchParams(data)
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Transaksi berhasil disimpan!');
                
                // Show receipt (simplified)
                const receiptContent = `
                    <div class="text-center">
                        <h6>KOPERASI MERAH PUTIH</h6>
                        <p class="small">Struk Belanja</p>
                        <hr>
                        <p><strong>No: ${result.data.nomor_penjualan}</strong></p>
                        <p>Total: ${this.formatCurrency(result.data.total_penjualan)}</p>
                        <p>Bayar: ${this.formatCurrency(result.data.jumlah_bayar)}</p>
                        <p>Kembali: ${this.formatCurrency(result.data.jumlah_kembalian)}</p>
                        <hr>
                        <p class="small">Terima kasih atas kunjungan Anda</p>
                    </div>
                `;
                
                $('#receipt-content').html(receiptContent);
                $('#receiptModal').modal('show');
                
                // Reset form
                this.clearCart();
                this.clearMember();
                
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            console.error('Error processing payment:', error);
            alert('Terjadi kesalahan saat memproses pembayaran');
        }
    }
    
    formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(amount);
    }
    
    updateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        $('#current-time').text(timeString);
    }
}

// Initialize POS System
let pos;
document.addEventListener('DOMContentLoaded', function() {
    pos = new POSSystem();
});

// Print receipt function
function printReceipt() {
    const printContents = $('#receipt-content').html();
    const originalContents = document.body.innerHTML;
    
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    
    // Reload page after printing
    location.reload();
}
</script>