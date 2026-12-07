
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Quick Order - Sembako</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root {
    --red: #e53935;
    --orange: #ff8a00;
    --dark: #252525;
    --muted: #777;
    --bg: #f8f8fa;
}

body {
    background: var(--bg);
    font-family: 'Segoe UI', sans-serif;
    padding-bottom: 80px;
}

.navbar {
    background: white;
    border-bottom: 1px solid #eee;
}

.brand {
    font-size: 23px;
    font-weight: 800;
    color: var(--red);
}

.brand span { color: var(--orange); }

.btn-main {
    background: linear-gradient(110deg,var(--red),var(--orange));
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 600;
}

.btn-main:hover {
    color: white;
    opacity: .9;
}

.hero {
    background: linear-gradient(110deg,#d62828,#ff8a00);
    color: white;
    padding: 45px;
    border-radius: 20px;
    position: relative;
    overflow: hidden;
}

.hero h1 {
    font-size: clamp(28px,4vw,44px);
    font-weight: 800;
}

.hero p { max-width: 500px; color: #fff; opacity: .9; }

.hero-icon {
    position: absolute;
    right: 8%;
    bottom: -20px;
    font-size: 150px;
    opacity: .2;
}

.section-title {
    font-weight: 800;
    color: var(--dark);
}

.search-box {
    border-radius: 12px;
    padding: 13px;
    border: 1px solid #eee;
}

.category {
    border: 1px solid #eee;
    background: white;
    padding: 9px 18px;
    border-radius: 30px;
    white-space: nowrap;
    font-size: 14px;
}

.category.active,
.category:hover {
    background: var(--red);
    color: white;
    border-color: var(--red);
}

.product-card {
    background: white;
    border: 1px solid #eee;
    border-radius: 15px;
    overflow: hidden;
    height: 100%;
    transition: .2s;
}

.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px #0000000d;
}

.product-image {
    height: 155px;
    background: linear-gradient(135deg,#fff0e5,#ffe0d8);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #dc7952;
    position: relative;
}

.product-image i { font-size: 55px; }

.placeholder {
    position: absolute;
    bottom: 10px;
    left: 10px;
    font-size: 10px;
    background: white;
    padding: 4px 8px;
    border-radius: 5px;
    color: #888;
}

.product-body { padding: 14px; }

.product-category {
    font-size: 11px;
    color: #999;
    text-transform: uppercase;
    font-weight: 700;
}

.product-name {
    font-weight: 700;
    margin-top: 5px;
}

.product-price {
    color: var(--red);
    font-weight: 800;
}

.add-btn {
    background: var(--red);
    color: white;
    border: none;
    border-radius: 9px;
    width: 35px;
    height: 35px;
    font-size: 20px;
}

.cart-panel {
    background: white;
    padding: 20px;
    border-radius: 15px;
    border: 1px solid #eee;
}

.cart-item {
    padding: 12px 0;
    border-bottom: 1px solid #eee;
}

.qty-btn {
    border: none;
    background: #f2f2f2;
    border-radius: 5px;
    width: 25px;
}

.total {
    border-top: 1px dashed #ddd;
    padding-top: 15px;
    font-size: 18px;
    font-weight: 800;
}

.mobile-nav {
    display: none;
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: white;
    border-top: 1px solid #eee;
    padding: 10px;
    z-index: 1000;
}

.mobile-nav a {
    color: #777;
    text-decoration: none;
    text-align: center;
    flex: 1;
    font-size: 12px;
}

.mobile-nav i {
    display: block;
    font-size: 20px;
}

.modal-content {
    border: none;
    border-radius: 18px;
}

.order-code {
    background: #fff0ed;
    border: 1px dashed var(--red);
    color: var(--red);
    padding: 15px;
    font-size: 25px;
    font-weight: 800;
    letter-spacing: 3px;
    border-radius: 12px;
}

@media(min-width:992px) {
    .catalog-layout {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 25px;
        align-items: start;
    }

    .cart-panel {
        position: sticky;
        top: 90px;
    }
}

@media(max-width:991px) {
    .desktop-cart { display: none; }
    .mobile-nav { display: flex; }
}

@media(max-width:575px) {
    .hero { padding: 27px 20px; }
    .hero h1 { font-size: 30px; }
    .hero-icon { right: -20px; font-size: 110px; }
    .product-image { height: 120px; }
    .product-image i { font-size: 42px; }
    .product-body { padding: 10px; }
    .product-name { font-size: 14px; }
    .product-price { font-size: 13px; }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar sticky-top">
<div class="container py-2 d-flex justify-content-between align-items-center">
    <a class="brand text-decoration-none" href="#">
        <i class="bi bi-basket2-fill"></i>
        Quick<span>Order</span>
    </a>

    <div class="d-flex align-items-center gap-2">
        <span class="small text-secondary">
            <i class="bi bi-geo-alt-fill text-danger"></i>
            Drive Thru Jepara
        </span>

        <button class="btn btn-main px-3 desktop-cart"
                data-bs-toggle="offcanvas"
                data-bs-target="#cartCanvas">
            <i class="bi bi-bag"></i>
            Keranjang <span id="cartCount">0</span>
        </button>
    </div>
</div>
</nav>

<main class="container py-4">

<!-- HERO -->
<section class="hero mb-4">
    <div style="position:relative;z-index:2">
        <span class="badge bg-light text-danger mb-3">
            BELANJA PRAKTIS & MUDAH
        </span>

        <h1>Kebutuhan Harian,<br>Lebih Mudah!</h1>

        <p>
            Pesan kebutuhan sembako dari rumah.
            Datang ke Drive Thru, bayar, dan bawa pulang belanjaanmu.
        </p>

        <a href="#produk" class="btn btn-light text-danger fw-bold px-4">
            Mulai Belanja <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <i class="bi bi-basket2 hero-icon"></i>
</section>

<!-- INFO -->
<div class="alert alert-warning border-0 rounded-3 small">
    <i class="bi bi-info-circle-fill"></i>
    Belanja tanpa login. Cukup isi nama dan nomor HP saat checkout.
    Simpan kode unik untuk ditunjukkan kepada petugas.
</div>

<!-- PRODUK -->
<section id="produk">

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="section-title mb-1">Katalog Sembako</h3>
        <p class="text-secondary small mb-0">
            Pilih kebutuhan sehari-harimu.
        </p>
    </div>
</div>

<div class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="search" id="search"
               class="form-control search-box"
               placeholder="Cari beras, minyak, gula...">
    </div>

    <div class="col-md-4">
        <select id="sort" class="form-select search-box">
            <option value="default">Produk pilihan</option>
            <option value="low">Harga terendah</option>
            <option value="high">Harga tertinggi</option>
        </select>
    </div>
</div>

<div class="d-flex gap-2 overflow-auto pb-3" id="categories">
    <button class="category active" data-cat="Semua">Semua</button>
    <button class="category" data-cat="Beras">Beras</button>
    <button class="category" data-cat="Minyak">Minyak</button>
    <button class="category" data-cat="Gula">Gula & Tepung</button>
    <button class="category" data-cat="Bumbu">Bumbu</button>
    <button class="category" data-cat="Lainnya">Lainnya</button>
</div>

<div class="catalog-layout">

    <!-- PRODUCT GRID -->
    <div>
        <div class="row row-cols-2 row-cols-md-3 g-3" id="productGrid"></div>
        <div id="emptyProduct" class="text-center p-5 d-none">
            Produk tidak ditemukan.
        </div>
    </div>

    <!-- CART DESKTOP -->
    <aside class="cart-panel desktop-cart">
        <h5 class="fw-bold mb-3">
            <i class="bi bi-bag text-danger"></i> Keranjang
        </h5>

        <div id="cartItems"></div>

        <div id="cartSummary" class="d-none">
            <div class="d-flex justify-content-between mt-3">
                <span>Subtotal</span>
                <b id="subtotal">Rp0</b>
            </div>

            <div class="total d-flex justify-content-between">
                <span>Total</span>
                <span class="text-danger" id="total">Rp0</span>
            </div>

            <button class="btn btn-main w-100 py-3 mt-3"
                    onclick="checkout()">
                Checkout <i class="bi bi-arrow-right"></i>
            </button>
        </div>
    </aside>

</div>
</section>

</main>

<!-- MOBILE CART -->
<div class="offcanvas offcanvas-bottom rounded-top-4"
     tabindex="-1" id="cartCanvas" style="height:80vh">

    <div class="offcanvas-header">
        <h5 class="fw-bold">Keranjang Belanja</h5>
        <button class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <div id="mobileCartItems"></div>

        <div id="mobileSummary" class="d-none">
            <div class="d-flex justify-content-between mt-3">
                <span>Total</span>
                <b class="text-danger" id="mobileTotal">Rp0</b>
            </div>

            <button class="btn btn-main w-100 mt-3 py-3"
                    onclick="checkout()">
                Lanjut Checkout
            </button>
        </div>
    </div>
</div>

<!-- CHECKOUT MODAL -->
<div class="modal fade" id="checkoutModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">

    <div class="modal-header border-0">
        <h5 class="fw-bold">Checkout Pesanan</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">

        <form id="checkoutForm">

            <div class="mb-3">
                <label class="form-label">Nama Pembeli</label>
                <input type="text" id="customerName"
                       class="form-control"
                       placeholder="Masukkan nama lengkap"
                       maxlength="100" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor HP</label>
                <input type="tel" id="customerPhone"
                       class="form-control"
                       placeholder="08xxxxxxxxxx"
                       pattern="[0-9+ ]{9,16}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Catatan (opsional)</label>
                <textarea class="form-control" id="notes"
                          rows="2"
                          placeholder="Catatan pesanan"></textarea>
            </div>

            <div class="alert alert-light d-flex justify-content-between">
                <b>Total Pesanan</b>
                <b class="text-danger" id="checkoutTotal">Rp0</b>
            </div>

            <button type="submit" class="btn btn-main w-100 py-3">
                Buat Pesanan
            </button>

        </form>
    </div>
</div>
</div>

<!-- SUCCESS MODAL -->
<div class="modal fade" id="successModal">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<div class="modal-body text-center p-4">

    <i class="bi bi-check-circle-fill text-success"
       style="font-size:55px"></i>

    <h4 class="fw-bold mt-3">Pesanan Berhasil!</h4>

    <p class="text-secondary small">
        Simpan kode unik berikut dan tunjukkan kepada petugas Drive Thru.
    </p>

    <div class="order-code my-3" id="orderCode"></div>

    <button class="btn btn-outline-danger btn-sm mb-3"
            onclick="copyCode()">
        <i class="bi bi-copy"></i> Salin Kode
    </button>

    <div class="alert alert-warning small text-start">
        <i class="bi bi-info-circle-fill"></i>
        Silakan datang ke Drive Thru dan tunjukkan kode pesanan.
        Lakukan pembayaran sebelum menerima barang.
    </div>

    <button class="btn btn-main w-100"
            data-bs-dismiss="modal"
            onclick="finishOrder()">
        Selesai
    </button>

</div>
</div>
</div>
</div>

<!-- MOBILE NAVIGATION -->
<nav class="mobile-nav">
    <a href="#"><i class="bi bi-house-door"></i>Beranda</a>
    <a href="#produk"><i class="bi bi-grid"></i>Produk</a>
    <a href="#" data-bs-toggle="offcanvas"
       data-bs-target="#cartCanvas">
       <i class="bi bi-bag"></i>Keranjang
    </a>
    <a href="#produk"><i class="bi bi-info-circle"></i>Info</a>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const products = [
    {id:1,name:"Beras Premium",cat:"Beras",unit:"5 Kg",price:75000,icon:"bi-basket2"},
    {id:2,name:"Beras Medium",cat:"Beras",unit:"5 Kg",price:65000,icon:"bi-basket"},
    {id:3,name:"Minyak Goreng",cat:"Minyak",unit:"1 Liter",price:18000,icon:"bi-droplet-half"},
    {id:4,name:"Gula Pasir",cat:"Gula",unit:"1 Kg",price:17000,icon:"bi-box-seam"},
    {id:5,name:"Tepung Terigu",cat:"Gula",unit:"1 Kg",price:12500,icon:"bi-bag"},
    {id:6,name:"Garam Dapur",cat:"Bumbu",unit:"500 Gram",price:5000,icon:"bi-box"},
    {id:7,name:"Kecap Manis",cat:"Bumbu",unit:"600 ml",price:21000,icon:"bi-droplet"},
    {id:8,name:"Mie Instan",cat:"Lainnya",unit:"5 Pcs",price:16000,icon:"bi-cup-hot"}
];

let cart = {};
let activeCategory = "Semua";
let currentCode = "";

const formatRupiah = n =>
    new Intl.NumberFormat("id-ID", {
        style:"currency",
        currency:"IDR",
        maximumFractionDigits:0
    }).format(n);

function getTotal() {
    return products.reduce((sum,p) =>
        sum + (cart[p.id] || 0) * p.price, 0);
}

function getCount() {
    return Object.values(cart).reduce((a,b)=>a+b,0);
}

function renderProducts() {
    const keyword = document.getElementById("search").value.toLowerCase();
    const sort = document.getElementById("sort").value;

    let data = products.filter(p =>
        (activeCategory === "Semua" || p.cat === activeCategory) &&
        p.name.toLowerCase().includes(keyword)
    );

    if(sort === "low") data.sort((a,b)=>a.price-b.price);
    if(sort === "high") data.sort((a,b)=>b.price-a.price);

    document.getElementById("emptyProduct").classList.toggle("d-none",data.length > 0);

    document.getElementById("productGrid").innerHTML =
        data.map(p => `
        <div class="col">
            <div class="product-card">
                <div class="product-image">
                    <i class="bi ${p.icon}"></i>
                    <span class="placeholder">Placeholder Foto</span>
                </div>

                <div class="product-body">
                    <div class="product-category">${p.cat}</div>
                    <div class="product-name">${p.name}</div>
                    <small class="text-secondary">${p.unit}</small>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="product-price">${formatRupiah(p.price)}</span>
                        <button class="add-btn" onclick="addCart(${p.id})">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        `).join("");
}

function cartHTML() {
    const selected = products.filter(p => cart[p.id]);

    if(!selected.length)
        return `<div class="text-center text-secondary py-4">
            <i class="bi bi-bag fs-1"></i>
            <p class="small mt-2">Keranjang masih kosong</p>
        </div>`;

    return selected.map(p => `
        <div class="cart-item">
            <div class="d-flex justify-content-between gap-2">
                <div>
                    <b class="small">${p.name}</b>
                    <div class="text-danger small fw-bold">
                        ${formatRupiah(p.price)}
                    </div>
                    <div class="mt-2">
                        <div class="d-inline-flex gap-2 align-items-center">
                            <button class="qty-btn" onclick="changeQty(${p.id},-1)">−</button>
                            <b>${cart[p.id]}</b>
                            <button class="qty-btn" onclick="changeQty(${p.id},1)">+</button>
                        </div>
                    </div>
                </div>
                <b class="small">${formatRupiah(p.price*cart[p.id])}</b>
            </div>
        </div>
    `).join("");
}

function renderCart() {
    const count = getCount();
    const total = formatRupiah(getTotal());

    document.getElementById("cartCount").textContent = count;
    document.getElementById("cartItems").innerHTML = cartHTML();
    document.getElementById("mobileCartItems").innerHTML = cartHTML();

    document.getElementById("cartSummary").classList.toggle("d-none",count===0);
    document.getElementById("mobileSummary").classList.toggle("d-none",count===0);

    document.getElementById("subtotal").textContent = total;
    document.getElementById("total").textContent = total;
    document.getElementById("mobileTotal").textContent = total;
    document.getElementById("checkoutTotal").textContent = total;
}

function addCart(id) {
    cart[id] = (cart[id] || 0) + 1;
    renderCart();
}

function changeQty(id, amount) {
    cart[id] = (cart[id] || 0) + amount;

    if(cart[id] <= 0) delete cart[id];

    renderCart();
}

function checkout() {
    if(!getCount()) return;

    const canvas = bootstrap.Offcanvas.getInstance(
        document.getElementById("cartCanvas")
    );

    if(canvas) canvas.hide();

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("checkoutModal")
    ).show();
}

function generateCode() {
    return "QO-" + Math.random().toString(36)
        .substring(2,8).toUpperCase();
}

document.getElementById("checkoutForm").addEventListener("submit",function(e) {
    e.preventDefault();

    if(!this.reportValidity() || !getCount()) return;

    currentCode = generateCode();

    document.getElementById("orderCode").textContent = currentCode;

    bootstrap.Modal.getInstance(
        document.getElementById("checkoutModal")
    ).hide();

    setTimeout(() => {
        bootstrap.Modal.getOrCreateInstance(
            document.getElementById("successModal")
        ).show();
    },300);
});

function copyCode() {
    if(navigator.clipboard) {
        navigator.clipboard.writeText(currentCode);
    } else {
        alert("Kode pesanan: " + currentCode);
    }
}

function finishOrder() {
    cart = {};
    renderCart();
    renderProducts();
    document.getElementById("checkoutForm").reset();
}

document.getElementById("search").addEventListener("input",renderProducts);
document.getElementById("sort").addEventListener("change",renderProducts);

document.getElementById("categories").addEventListener("click",function(e) {
    const btn = e.target.closest("[data-cat]");
    if(!btn) return;

    activeCategory = btn.dataset.cat;

    document.querySelectorAll(".category").forEach(b =>
        b.classList.toggle("active",b===btn)
    );

    renderProducts();
});

renderProducts();
renderCart();
</script>

</body>
</html>
