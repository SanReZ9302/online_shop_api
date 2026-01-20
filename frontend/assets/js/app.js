fetch("load_product.php")
  .then(response => response.json())
  .then(products => {
    const container = document.getElementById("products");

    if (!products || products.length === 0) {
      container.innerHTML = "<p>No products available</p>";
      return;
    }

    products.forEach(p => {
      container.innerHTML += `
        <div class="card">
          <h3>${p.name}</h3>
          <p>Rp ${Number(p.price).toLocaleString()}</p>
          <button onclick="addToCart(${p.id})">Add to Cart</button>
        </div>
      `;
    });
  })
  .catch(err => {
    document.getElementById("products").innerHTML =
      "<p>Failed to load products</p>";
  });

function addToCart(id) {
  fetch("../api-requestor/cart_add.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: `product_id=${id}&quantity=1`
  })
  .then(res => res.json())
  .then(data => alert("Added"));
}

