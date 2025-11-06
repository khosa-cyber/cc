let cart = JSON.parse(localStorage.getItem("cart")) || [];

function loadSummary() {
  let summary = document.getElementById("summaryItems");
  let total = 0;
  summary.innerHTML = "";

  cart.forEach(item => {
    let subTotal = item.price * item.qty;
    total += subTotal;
    summary.innerHTML += `<li>${item.name} x ${item.qty} = ₹${subTotal}</li>`;
  });

  document.getElementById("summaryTotal").textContent = total;
}

document.getElementById("checkoutForm").addEventListener("submit", function(e){
  e.preventDefault();
  let name = document.getElementById("name").value;
  let phone = document.getElementById("phone").value;
  let address = document.getElementById("address").value;
  let payment = document.querySelector('input[name="payment"]:checked').value;

  if(cart.length === 0) {
    alert("Your cart is empty!");
    return;
  }

  let order = {name, phone, address, payment, cart, total: document.getElementById("summaryTotal").textContent};
  
  localStorage.setItem("lastOrder", JSON.stringify(order));
  localStorage.removeItem("cart");
  
  window.location.href = "order-success.html";
});

window.onload = loadSummary;
