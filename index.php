<?php
include 'database.php';

// Fetch categories
$cats = $conn->query('SELECT DISTINCT name FROM categories ORDER BY name');

// Fetch products with category info
$sql = "SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id ORDER BY p.name";
$res = $conn->query($sql);

// Fallback images
$fallbackImages = [
    'https://www.rd.com/wp-content/uploads/2019/11/81sf778Q30L.jpg?w=1400',
    'https://tse3.mm.bing.net/th/id/OIP.U10T1Iri-buIFcQlv2O0-gHaEK?cb=ucfimg2&ucfimg=1&rs=1',
    'https://down-sg.img.susercontent.com/file/ph-11134207-7r98u-ltrtuqkclsog44'
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Zev Store - Products</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="style.css">
<style>
/* Basic styling for demo purposes */
.products { display:flex; flex-wrap: wrap; gap: 16px; }
.product { border:1px solid #ccc; padding:10px; width:200px; border-radius:6px; }
.product img { width:100%; height:200px; object-fit:cover; border-radius:4px; }
.toolbar { display:flex; justify-content: space-between; margin-bottom:20px; }
.page-btn { margin:0 2px; }
.dark { background:#121212; color:#eee; }
</style>
</head>
<body>
<div class="topbar">
  <div class="topbar-inner container">
    <div class="brand"><h1>Zev Store</h1></div>
    <nav class="topnav">
      <a href="index.php" class="active">Products</a>
      <a href="categories/manage_categories.php">Categories</a>
      <a href="products/add_product.php">Add Product</a>
      <a href="customers/customer_add.php">Add Customer</a>
      <a href="orders/add_order.php">Create Order</a>
      <a href="orders/order_index.php">View Orders</a>
    </nav>
    <div class="top-actions">
      <button id="dm-toggle" class="icon-btn" aria-label="Toggle dark mode">🌙</button>
    </div>
  </div>
</div>

<main class="container">
  <section class="toolbar">
    <div class="toolbar-left"><h2>Products</h2></div>
    <div class="toolbar-right">
      <input id="searchInput" type="search" placeholder="Search products..." aria-label="Search products">
      <select id="categoryFilter">
        <option value="">All Categories</option>
        <?php if ($cats && $cats->num_rows > 0): ?>
          <?php while($c = $cats->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($c['name']) ?>"><?= htmlspecialchars($c['name']) ?></option>
          <?php endwhile; ?>
        <?php endif; ?>
      </select>
    </div>
  </section>

  <section>
    <div id="productsGrid" class="products">
      <?php
      if ($res && $res->num_rows > 0):
        $seen = [];
        while($r = $res->fetch_assoc()):
          $key = mb_strtolower(trim($r['name']));
          if (isset($seen[$key])) continue;
          $seen[$key] = true;

          $img = isset($r['image']) && $r['image'] !== '' 
                 ? htmlspecialchars($r['image']) 
                 : $fallbackImages[array_rand($fallbackImages)];

          $catName = $r['category_name'] ? htmlspecialchars($r['category_name']) : 'Uncategorized';
          $price = number_format($r['price'], 2);
          $qty = isset($r['quantity']) ? (int)$r['quantity'] : 0;
      ?>
      <div class="product" data-name="<?= htmlspecialchars($r['name']) ?>" data-category="<?= $catName ?>" data-price="<?= htmlspecialchars($r['price']) ?>">
        <div class="product-media"><img src="<?= $img ?>" alt="<?= htmlspecialchars($r['name']) ?>" loading="lazy"></div>
        <div class="product-body">
          <h3><?= htmlspecialchars($r['name']) ?></h3>
          <p class="small">Category: <?= $catName ?></p>
          <p class="price">₱<?= $price ?></p>
          <p class="small">Qty: <?= $qty ?></p>
          <p class="actions">
            <a href="products/edit_product.php?id=<?= $r['product_id'] ?>">Edit</a> | 
            <a href="products/delete_product.php?id=<?= $r['product_id'] ?>" onclick="return confirm('Delete product?')">Delete</a>
          </p>
        </div>
      </div>
      <?php
        endwhile;
      else:
        echo '<p>No products found.</p>';
      endif;
      ?>
    </div>
    <div class="pagination" id="pagination"></div>
  </section>
</main>

<script>
// Product filtering, pagination & dark mode
(function(){
  const itemsPerPage = 6;
  const searchInput = document.getElementById('searchInput');
  const categoryFilter = document.getElementById('categoryFilter');
  const grid = document.getElementById('productsGrid');
  const paginationEl = document.getElementById('pagination');
  const dmToggle = document.getElementById('dm-toggle');

  const allCards = Array.from(grid.querySelectorAll('.product'));
  let filtered = allCards.slice();
  let currentPage = 1;

  function renderPage(page = 1) {
    currentPage = page;
    const start = (page-1)*itemsPerPage;
    const end = start + itemsPerPage;
    allCards.forEach(c=>c.style.display='none');
    filtered.slice(start,end).forEach(c=>c.style.display='');
    renderPagination();
  }

  function renderPagination() {
    paginationEl.innerHTML='';
    const totalPages = Math.max(1, Math.ceil(filtered.length/itemsPerPage));
    const createBtn = (text,page) => {
      const btn=document.createElement('button');
      btn.textContent=text;
      btn.className='page-btn';
      if(page) btn.addEventListener('click',()=>renderPage(page));
      else btn.disabled=true;
      if(page===currentPage) btn.classList.add('active');
      return btn;
    };
    paginationEl.appendChild(createBtn('‹', currentPage>1?currentPage-1:null));
    for(let i=Math.max(1,currentPage-3);i<=Math.min(totalPages,currentPage+3);i++){
      paginationEl.appendChild(createBtn(i,i));
    }
    paginationEl.appendChild(createBtn('›', currentPage<totalPages?currentPage+1:null));
  }

  function applyFilters() {
    const q=(searchInput.value||'').toLowerCase();
    const cat=(categoryFilter.value||'').toLowerCase();
    filtered = allCards.filter(c=>{
      const name=c.dataset.name.toLowerCase();
      const category=c.dataset.category.toLowerCase();
      return (!q||name.includes(q)||category.includes(q)) && (!cat||category===cat);
    });
    renderPage(1);
  }

  searchInput.addEventListener('input', debounce(applyFilters,200));
  categoryFilter.addEventListener('change', applyFilters);

  function debounce(fn,delay){
    let t;
    return function(){ clearTimeout(t); t=setTimeout(()=>fn.apply(this,arguments),delay); };
  }

  function setDarkMode(enabled){
    document.documentElement.classList.toggle('dark',enabled);
    localStorage.setItem('zev_dark_mode',enabled?'1':'0');
    dmToggle.textContent=enabled?'☀️':'🌙';
  }

  dmToggle.addEventListener('click',()=>setDarkMode(!document.documentElement.classList.contains('dark')));
  setDarkMode(localStorage.getItem('zev_dark_mode')==='1');

  applyFilters();
})();
</script>
</body>
</html>
