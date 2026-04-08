// Real-time stock updates
class StockManager {
    constructor() {
        this.init();
    }

    init() {
        this.watchStockChanges();
        this.setupAutoRefresh();
    }

    watchStockChanges() {
        // Listen for stock update events
        window.addEventListener('stockUpdated', (event) => {
            this.updateProductStock(event.detail);
        });
    }

    setupAutoRefresh() {
        // Auto-refresh stock every 30 seconds
        setInterval(() => {
            this.refreshStock();
        }, 30000);
    }

    refreshStock() {
        fetch('/api/stock/updates')
            .then(response => response.json())
            .then(data => {
                Object.keys(data).forEach(productId => {
                    this.updateProductDisplay(productId, data[productId]);
                });
            });
    }

    updateProductStock(stockData) {
        const productCard = document.querySelector(`.product-card[data-product-id="${stockData.product_id}"]`);
        if (productCard) {
            const stockElement = productCard.querySelector('.stock-quantity');
            if (stockElement) {
                stockElement.textContent = stockData.quantity;
            }

            // Update stock badge
            const badgeElement = productCard.querySelector('.stock-badge');
            if (badgeElement && stockData.status) {
                badgeElement.className = `stock-badge inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${stockData.status.class}`;
                badgeElement.innerHTML = `<i class="fas ${stockData.status.icon} mr-1"></i>${stockData.status.text}`;
            }
        }
    }

    updateProductDisplay(productId, stockData) {
        const elements = document.querySelectorAll(`[data-product-id="${productId}"] .stock-display`);
        elements.forEach(element => {
            element.innerHTML = `
                <i class="fas fa-box mr-1"></i> Stock: ${stockData.quantity}
            `;
        });
    }
}

// Initialize stock manager
const stockManager = new StockManager();