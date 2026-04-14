// Real-time Stock Manager
(function () {
    let productElements = {};
    let pollingInterval = null;
    let isPolling = false;

    function scanProducts() {
        const elements = document.querySelectorAll('[data-product-id]');
        for (let i = 0; i < elements.length; i++) {
            const element = elements[i];
            const id = element.getAttribute('data-product-id');
            if (!productElements[id]) {
                productElements[id] = [];
            }
            if (productElements[id].indexOf(element) === -1) {
                productElements[id].push(element);
            }
        }
    }

    function updateProductDisplay(productId, data) {
        const elements = productElements[productId];
        if (!elements) return;

        for (let i = 0; i < elements.length; i++) {
            const element = elements[i];

            // Update stock quantity
            const qtySpan = element.querySelector('.stock-quantity');
            if (qtySpan) {
                qtySpan.textContent = data.available_stock;
            }

            // Update stock badge
            const badge = element.querySelector('.stock-badge');
            if (badge) {
                const newClass = data.available_stock <= 0 ? 'bg-red-500' : (data.available_stock <= 5 ? 'bg-yellow-500' : 'bg-green-500');
                const newIcon = data.available_stock <= 0 ? 'fa-times-circle' : (data.available_stock <= 5 ? 'fa-exclamation-triangle' : 'fa-check-circle');
                const newText = data.available_stock <= 0 ? 'Out of Stock' : (data.available_stock <= 5 ? 'Low Stock' : 'In Stock');

                badge.className = `stock-badge inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${newClass} bg-opacity-20`;
                badge.innerHTML = `<i class="fas ${newIcon} mr-1"></i><span class="stock-text">${newText}</span>`;
            }

            // Update add to cart button
            const addBtn = element.querySelector('.add-to-cart-btn');
            if (addBtn) {
                const btnSpan = addBtn.querySelector('.btn-text');
                if (data.available_stock <= 0) {
                    addBtn.disabled = true;
                    if (btnSpan) btnSpan.textContent = 'Out of Stock';
                } else if (addBtn.disabled) {
                    addBtn.disabled = false;
                    if (btnSpan) btnSpan.textContent = 'Add to Cart';
                }
            }
        }
    }

    function fetchAllStocks() {
        if (isPolling) return;
        isPolling = true;

        const ids = Object.keys(productElements);
        if (ids.length === 0) {
            isPolling = false;
            return;
        }

        fetch('/api/stock/batch', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ product_ids: ids })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.stocks) {
                    for (const id in data.stocks) {
                        updateProductDisplay(id, data.stocks[id]);
                    }
                }
            })
            .catch(error => console.error('Stock fetch error:', error))
            .finally(() => {
                isPolling = false;
            });
    }

    function startPolling() {
        if (pollingInterval) clearInterval(pollingInterval);
        pollingInterval = setInterval(fetchAllStocks, 3000);
        fetchAllStocks();
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function () {
        scanProducts();
        startPolling();

        const observer = new MutationObserver(function () {
            setTimeout(scanProducts, 100);
        });
        observer.observe(document.body, { childList: true, subtree: true });
    });
})();