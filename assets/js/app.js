// Toggle mega menu
document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('btnAllCategories');
  const menu = document.getElementById('megaMenu');
  if (toggle && menu) {
    toggle.addEventListener('click', (e) => {
      e.preventDefault();
      const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', !isExpanded);
      menu.hidden = isExpanded;
      if (!isExpanded) {
        window.scrollTo({top: 0, behavior: 'smooth'});
      }
    });
  }

  // Simple client-side validation hint
  document.querySelectorAll('form[data-validate]').forEach(form => {
    form.addEventListener('submit', () => {
      form.querySelectorAll('[required]').forEach(el => {
        if (!el.value.trim()) el.classList.add('invalid');
      });
    });
    form.querySelectorAll('input, textarea').forEach(el => {
      el.addEventListener('input', () => el.classList.remove('invalid'));
    });
  });

  // Function to render products (placeholder)
  window.renderProducts = function(container, products, title) {
    if (!products || products.length === 0) {
      container.innerHTML = '<p>No products available.</p>';
      return;
    }

    let html = `<h3>${title}</h3><div class="grid">`;
    products.forEach(product => {
      const originalPriceHtml = product.originalPrice ? `<p class="original-price">${product.originalPrice}</p>` : '';
      html += `
        <div class="product-card">
          <img src="${product.image}" alt="${product.name}" onerror="this.src='https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=300&h=300&fit=crop'">
          <h4>${product.name}</h4>
          ${originalPriceHtml}
          <p class="price">${product.price}</p>
          <button class="btn add-to-cart-btn" data-name="${product.name}" data-price="${product.price.replace('€', '')}" data-image="${product.image}">Add to Cart</button>
        </div>
      `;
    });
    html += '</div>';
    container.innerHTML = html;

    // Add event listeners for add to cart buttons
    container.querySelectorAll('.add-to-cart-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const name = this.getAttribute('data-name');
        const price = this.getAttribute('data-price');
        const image = this.getAttribute('data-image');

        addToCart(name, price, image);
      });
    });
  };

  // Function to add item to cart
  window.addToCart = function(productName, productPrice, productImage) {
    const formData = new FormData();
    formData.append('product_name', productName);
    formData.append('product_price', productPrice);
    formData.append('product_image', productImage);

    fetch('add_to_cart.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Update cart count in header
        const cartBadge = document.getElementById('cartCount');
        if (cartBadge) {
          cartBadge.textContent = data.cart_count;
        }
        alert('Product added to cart!');
      } else {
        alert('Error: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Error adding product to cart');
    });
  };

  // Function to update cart item quantity
  window.updateQuantity = function(itemId, newQty) {
    const formData = new FormData();
    formData.append('action', 'update_quantity');
    formData.append('item_id', itemId);
    formData.append('quantity', newQty);

    fetch('update_cart.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Reload page to show updated cart
        window.location.reload();
      } else {
        alert('Error: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Error updating cart');
    });
  };

  // Function to remove cart item
  window.removeItem = function(itemId) {
    if (!confirm('Remove this item from cart?')) return;

    const formData = new FormData();
    formData.append('action', 'remove_item');
    formData.append('item_id', itemId);

    fetch('update_cart.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Reload page to show updated cart
        window.location.reload();
      } else {
        alert('Error: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Error removing item');
    });
  };
});