<!-- M-PESA Payment Modal -->
<div id="mpesaModal" class="fixed inset-0 bg-black/70 z-50 hidden items-center justify-center">
    <div class="bg-[#0f172a] rounded-2xl p-6 max-w-md w-full mx-4 border border-orange-500/20">
        <div class="text-center mb-4">
            <div class="w-16 h-16 bg-orange-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-mobile-alt text-orange-500 text-3xl"></i>
            </div>
            <h2 class="text-xl font-bold text-white">Lipa Na M-PESA</h2>
            <p class="text-gray-400 text-sm mt-1">Enter your M-PESA phone number</p>
        </div>

        <form id="mpesaPaymentForm">
            @csrf
            <input type="hidden" id="mpesaOrderId" name="order_id">
            <input type="hidden" id="mpesaAmount" name="amount">

            <div class="mb-4">
                <label class="block text-gray-300 mb-2">M-PESA Phone Number</label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-gray-400">+254</span>
                    <input type="tel"
                        id="mpesaPhone"
                        name="phone_number"
                        class="w-full pl-14 pr-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-orange-500 focus:outline-none"
                        placeholder="712345678"
                        required>
                </div>
                <p class="text-gray-500 text-xs mt-1">Enter the phone number registered with M-PESA</p>
            </div>

            <div class="mb-4 p-3 bg-gray-800/50 rounded-lg">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-400">Amount to Pay:</span>
                    <span class="text-orange-500 font-bold text-xl" id="modalAmount">KSh 0.00</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">You will receive:</span>
                    <span class="text-white">STK Push on your phone</span>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="closeMpesaModal()"
                    class="flex-1 bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button type="submit"
                    class="flex-1 bg-gradient-to-r from-orange-500 to-orange-600 text-white px-4 py-2 rounded-lg hover:scale-105 transition">
                    <i class="fas fa-credit-card mr-2"></i>Pay Now
                </button>
            </div>
        </form>

        <div class="mt-4 text-center">
            <p class="text-gray-500 text-xs">
                <i class="fas fa-lock mr-1"></i> Secured by Safaricom M-PESA
            </p>
        </div>
    </div>
</div>

<!-- Payment Status Modal -->
<div id="paymentStatusModal" class="fixed inset-0 bg-black/70 z-50 hidden items-center justify-center">
    <div class="bg-[#0f172a] rounded-2xl p-6 max-w-md w-full mx-4 border border-orange-500/20">
        <div class="text-center" id="paymentStatusContent">
            <div class="w-16 h-16 bg-orange-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-spinner fa-spin text-orange-500 text-3xl"></i>
            </div>
            <h2 class="text-xl font-bold text-white mb-2">Processing Payment</h2>
            <p class="text-gray-400 mb-4">Please check your phone for the M-PESA prompt</p>
            <div class="w-full bg-gray-700 rounded-full h-2 mb-4">
                <div class="bg-orange-500 h-2 rounded-full animate-pulse" style="width: 60%"></div>
            </div>
            <button onclick="checkPaymentStatus()" class="bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700 transition">
                <i class="fas fa-sync-alt mr-2"></i>Check Status
            </button>
        </div>
    </div>
</div>

<script>
    let currentTransactionId = null;
    let statusCheckInterval = null;

    document.getElementById('mpesaPaymentForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const orderId = document.getElementById('mpesaOrderId').value;
        const phoneNumber = document.getElementById('mpesaPhone').value;
        const amount = document.getElementById('mpesaAmount').value;

        // Validate phone number
        if (!phoneNumber || phoneNumber.length < 9) {
            showToast('Please enter a valid phone number', 'error');
            return;
        }

        // Close modal and show processing
        closeMpesaModal();
        showPaymentProcessing();

        try {
            const response = await fetch(`/payments/mpesa/initiate/${orderId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    phone_number: phoneNumber,
                    amount: amount
                })
            });

            const data = await response.json();

            if (data.success) {
                currentTransactionId = data.transaction_id;
                showToast(data.message, 'success');

                // Start checking status
                startStatusCheck();
            } else {
                closePaymentStatusModal();
                showToast(data.message, 'error');
            }
        } catch (error) {
            closePaymentStatusModal();
            showToast('Failed to initiate payment', 'error');
        }
    });

    function showMpesaModal(orderId, amount) {
        document.getElementById('mpesaOrderId').value = orderId;
        document.getElementById('mpesaAmount').value = amount;
        document.getElementById('modalAmount').innerHTML = `KSh ${parseFloat(amount).toLocaleString('en-KE', {minimumFractionDigits: 2})}`;
        document.getElementById('mpesaModal').classList.remove('hidden');
        document.getElementById('mpesaModal').style.display = 'flex';
    }

    function closeMpesaModal() {
        document.getElementById('mpesaModal').classList.add('hidden');
        document.getElementById('mpesaModal').style.display = 'none';
        document.getElementById('mpesaPhone').value = '';
    }

    function showPaymentProcessing() {
        document.getElementById('paymentStatusModal').classList.remove('hidden');
        document.getElementById('paymentStatusModal').style.display = 'flex';
    }

    function closePaymentStatusModal() {
        if (statusCheckInterval) {
            clearInterval(statusCheckInterval);
            statusCheckInterval = null;
        }
        document.getElementById('paymentStatusModal').classList.add('hidden');
        document.getElementById('paymentStatusModal').style.display = 'none';
        currentTransactionId = null;
    }

    function startStatusCheck() {
        let attempts = 0;
        const maxAttempts = 30; // 30 * 3 seconds = 90 seconds max

        statusCheckInterval = setInterval(async () => {
            attempts++;

            if (!currentTransactionId) {
                clearInterval(statusCheckInterval);
                return;
            }

            try {
                const response = await fetch(`/payments/mpesa/status/${currentTransactionId}`);
                const data = await response.json();

                if (data.completed) {
                    clearInterval(statusCheckInterval);
                    closePaymentStatusModal();
                    showToast(data.message, 'success');
                    setTimeout(() => location.reload(), 2000);
                } else if (attempts >= maxAttempts) {
                    clearInterval(statusCheckInterval);
                    closePaymentStatusModal();
                    showToast('Payment taking too long. Please check your order status later.', 'warning');
                }
            } catch (error) {
                console.error('Status check error:', error);
            }
        }, 3000);
    }

    async function checkPaymentStatus() {
        if (!currentTransactionId) return;

        try {
            const response = await fetch(`/payments/mpesa/status/${currentTransactionId}`);
            const data = await response.json();

            if (data.completed) {
                if (statusCheckInterval) clearInterval(statusCheckInterval);
                closePaymentStatusModal();
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 2000);
            } else {
                showToast('Payment still processing. Please wait...', 'info');
            }
        } catch (error) {
            showToast('Error checking payment status', 'error');
        }
    }
</script>