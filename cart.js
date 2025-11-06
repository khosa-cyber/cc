let cart = JSON.parse(localStorage.getItem("cart")) || [];

function displayCart() {
  let cartItems = document.getElementById("cartItems");
  cartItems.innerHTML = "";
  let total = 0;

  cart.forEach((item, index) => {
    let subTotal = item.price * item.qty;
    total += subTotal;

    cartItems.innerHTML += `
      <tr>
        <td><img src="${item.img}" width="50"> ${item.name}</td>
        <td>₹${item.price}</td>
        <td>
          <button onclick="updateQty(${index}, -1)">➖</button>
          ${item.qty}
          <button onclick="updateQty(${index}, 1)">➕</button>
        </td>
        <td>₹${subTotal}</td>
        <td><button onclick="removeItem(${index})">❌</button></td>
      </tr>
    `;
  });

  document.getElementById("grandTotal").textContent = total;
  localStorage.setItem("cart", JSON.stringify(cart));
}

function updateQty(index, change) {
  cart[index].qty += change;
  if(cart[index].qty <= 0) cart.splice(index,1);
  displayCart();
}

function removeItem(index) {
  cart.splice(index,1);
  displayCart();
}

window.onload = displayCart;
