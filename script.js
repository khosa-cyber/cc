let products = [
  {id:1, name:"Cheese Pizza", price:299, img:"file:///C:/Users/acer/Pictures/pizza.jpg"},
  {id:2, name:"Veg Burger", price:199, img:"file:///C:/Users/acer/Pictures/bur.jpg"},
  {id:3, name:"Pasta Alfredo", price:249, img:"file:///C:/Users/acer/Pictures/pas.jpg"},
  {id:4, name:"Fresh Salad", price:149, img:"file:///C:/Users/acer/Pictures/fresh.jpg"},
  {id:5, name:"Cold Coffee", price:99, img:"file:///C:/Users/acer/Pictures/coffe.jpg"},
  {id:6, name:"Chocolate Cake", price:199, img:"file:///C:/Users/acer/Pictures/cho.jpg"}
];

let cart = [];

function displayProducts() {
  let container = document.getElementById("product-list");
  container.innerHTML = "";
  products.forEach(p => {
    container.innerHTML += `
      <div class="product">
        <img src="${p.img}" alt="${p.name}">
        <h3>${p.name}</h3>
        <p>₹${p.price}</p>
        <button onclick="addToCart(${p.id})">Add to Cart</button>
      </div>`;
  });
}

function addToCart(id) {
  let item = products.find(p => p.id === id);
  let cartItem = cart.find(c => c.id === id);
  if(cartItem) {
    cartItem.qty++;
  } else {
    cart.push({...item, qty:1});
  }
  updateCartCount();
}

function updateCartCount() {
  document.getElementById("cart-count").textContent = cart.reduce((a,c)=>a+c.qty,0);
}

function openCart() {
  document.getElementById("cart-modal").style.display = "flex";
  displayCart();
}

function closeCart() {
  document.getElementById("cart-modal").style.display = "none";
}

function displayCart() {
  let cartItems = document.getElementById("cart-items");
  cartItems.innerHTML = "";
  let total = 0;
  cart.forEach(item => {
    total += item.price * item.qty;
    cartItems.innerHTML += `<li>${item.name} x ${item.qty} - ₹${item.price*item.qty}</li>`;
  });
  document.getElementById("cart-total").textContent = total;
}

function checkout() {
  alert("Thank you for your order! Total: ₹" + cart.reduce((a,c)=>a+c.price*c.qty,0));
  cart = [];
  updateCartCount();
  closeCart();
}

function searchProducts() {
  let query = document.getElementById("searchInput").value.toLowerCase();
  let filtered = products.filter(p => p.name.toLowerCase().includes(query));
  let container = document.getElementById("product-list");
  container.innerHTML = "";
  filtered.forEach(p => {
    container.innerHTML += `
      <div class="product">
        <img src="${p.img}" alt="${p.name}">
        <h3>${p.name}</h3>
        <p>₹${p.price}</p>
        <button onclick="addToCart(${p.id})">Add to Cart</button>
      </div>`;
  });
}

window.onload = displayProducts;
