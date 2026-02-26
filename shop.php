<?php  
require_once("db/config.php");  

$sql = "SELECT products.*, product_categories.name AS category_name
        FROM products
        LEFT JOIN product_categories  
        ON products.category_id = product_categories.id  
        WHERE products.status='available'
        ORDER BY products.id DESC";  

$stmt = $pdo->query($sql);  
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);  

$catSql = "SELECT * FROM product_categories ORDER BY name ASC";
$catStmt = $pdo->query($catSql);
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Salon Shop</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://kit.fontawesome.com/yourkit.js" crossorigin="anonymous"></script>
</head>

<body class="bg-gray-100 overflow-x-hidden">

<?php include 'nav/header.php'; ?>

<!-- HERO -->
<section class="w-full min-h-[80vh] md:min-h-screen flex items-center bg-black relative">

<div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 items-center gap-8 px-4 sm:px-6 lg:px-8 py-20">

<!-- LEFT IMAGE -->
<div class="order-1 md:order-none">
<img src="images/facescrab.webp"
class="w-full h-64 sm:h-80 md:h-[500px] object-cover rounded-xl shadow-2xl">
</div>

<!-- RIGHT CONTENT -->
<div class="text-white">

<!-- SEARCH + FILTER -->
<div class="flex flex-col sm:flex-row gap-4 mb-6">

<!-- SEARCH INPUT -->
<div class="relative w-full">
<input 
type="text"
id="productSearch"
placeholder="Search products..."
class="w-full pl-12 pr-4 py-3 rounded-full text-black focus:outline-none focus:ring-2 focus:ring-pink-500 shadow-lg text-sm sm:text-base">

<i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-500"></i>

<!-- Suggestions -->
<div id="suggestions"
class="absolute top-full mt-2 left-0 bg-white text-black w-full rounded-xl shadow-xl hidden max-h-72 overflow-y-auto z-50 border text-sm">
</div>
</div>

<!-- CATEGORY FILTER -->
<select id="categoryFilter"
class="w-full sm:w-60 px-4 py-3 rounded-full text-black focus:outline-none shadow-lg text-sm sm:text-base">
<option value="all">All Categories</option>
<?php foreach($categories as $cat): ?>
<option value="<?php echo strtolower($cat['name']); ?>">
<?php echo $cat['name']; ?>
</option>
<?php endforeach; ?>
</select>

</div>

<h1 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-4"
style="font-family:'Lucida Calligraphy', cursive;">
Premium Products
</h1>

<p class="text-gray-300 text-sm sm:text-base leading-relaxed">
Explore our curated collection of premium hair, nail, and beauty products. 
Each item is professionally selected and trusted by our expert stylists. 
Elevate your grooming routine with quality products designed for superior results and lasting satisfaction.
</p>

</div>
</div>
</section>


<!-- PRODUCTS -->
<section class="relative md:-mt-40 z-20 py-10 px-4 sm:px-6">

<div class="max-w-6xl mx-auto">
<div class="bg-white rounded-3xl shadow-2xl p-4 sm:p-6">

<div id="productGrid" 
class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-6">

<?php foreach($products as $product): ?>
<div class="product-card bg-white rounded-xl shadow hover:shadow-xl transition-all duration-300 p-4"
     data-name="<?php echo strtolower($product['name']); ?>"
     data-description="<?php echo strtolower($product['description']); ?>"
     data-category="<?php echo strtolower($product['category_name']); ?>"
     data-image="images/<?php echo $product['image']; ?>">

<img src="images/<?php echo $product['image']; ?>"
class="h-74 sm:h-62 md:h-70 w-full object-cover rounded-lg">

<h3 class="mt-4 font-bold text-base sm:text-lg">
<?php echo $product['name']; ?>
</h3>

<p class="text-xs sm:text-sm text-gray-500">
<?php echo $product['category_name']; ?>
</p>

<p class="text-gray-600 text-sm mt-2 line-clamp-2">
<?php echo $product['description']; ?>
</p>

<div class="mt-4 text-pink-600 font-bold text-base sm:text-lg">
Ksh <?php echo number_format($product['price']); ?>
</div>

</div>
<?php endforeach; ?>

</div>

<p id="noResults"
class="hidden text-center text-gray-500 mt-6 text-lg">
No products found.
</p>

</div>
</div>
</section>

</body>
</html>


<script>
const searchInput = document.getElementById("productSearch");
const categoryFilter = document.getElementById("categoryFilter");
const products = document.querySelectorAll(".product-card");
const suggestions = document.getElementById("suggestions");
const noResults = document.getElementById("noResults");

function filterProducts() {
    const searchValue = searchInput.value.toLowerCase();
    const categoryValue = categoryFilter.value;
    let visibleCount = 0;

    products.forEach(product => {
        const name = product.dataset.name;
        const desc = product.dataset.description;
        const category = product.dataset.category;

        const matchesSearch = name.includes(searchValue) || desc.includes(searchValue);
        const matchesCategory = categoryValue === "all" || category === categoryValue;

        if (matchesSearch && matchesCategory) {
            product.style.display = "block";
            visibleCount++;
        } else {
            product.style.display = "none";
        }
    });

    noResults.classList.toggle("hidden", visibleCount !== 0);
}

searchInput.addEventListener("keyup", function() {
    filterProducts();
    showSuggestions();
});

categoryFilter.addEventListener("change", filterProducts);


function showSuggestions() {
    const value = searchInput.value.toLowerCase();
    suggestions.innerHTML = "";

    if (value === "") {
        suggestions.classList.add("hidden");
        return;
    }

    let count = 0;

    products.forEach(product => {
        if (count >= 8) return;

        const name = product.dataset.name;

        if (name.includes(value)) {

            const item = document.createElement("div");
            item.className = "flex items-center gap-3 px-3 py-2 hover:bg-gray-100 cursor-pointer text-sm border-b";

            item.innerHTML = `
                <img src="${product.dataset.image}" 
                     class="w-10 h-10 object-cover rounded-md">

                <div class="flex flex-col leading-tight">
                    <span class="font-semibold text-gray-800">
                        ${product.querySelector("h3").innerText}
                    </span>
                    <span class="text-xs text-gray-500 capitalize">
                        ${product.dataset.category}
                    </span>
                </div>
            `;

            item.onclick = function() {
                searchInput.value = product.querySelector("h3").innerText;
                suggestions.classList.add("hidden");
                filterProducts();
            };

            suggestions.appendChild(item);
            count++;
        }
    });

    suggestions.classList.toggle("hidden", count === 0);
}

document.addEventListener("click", function(e){
    if(!searchInput.contains(e.target)){
        suggestions.classList.add("hidden");
    }
});
</script>

</body>
</html>