/**
 * Crispy Chicken - Checkout Controller (with GSAP Transitions)
 */
document.addEventListener('DOMContentLoaded', () => {
    const itemsContainer = document.getElementById('checkout-items-container');
    const emptyNotice = document.getElementById('checkout-empty-notice');
    const submitBtn = document.getElementById('btn-submit-order');
    const checkoutForm = document.getElementById('checkout-form');
    const subtotalEl = document.getElementById('checkout-subtotal');
    const deliveryFeeEl = document.getElementById('checkout-delivery-fee');
    const totalEl = document.getElementById('checkout-total');
    const feedbackEl = document.getElementById('checkout-feedback');
    const checkoutMain = document.getElementById('checkout-main');

    let deliveryFee = 5.90;

    // GSAP Initial Reveal
    if (typeof gsap !== 'undefined' && checkoutMain) {
        gsap.from(checkoutMain, {
            opacity: 0,
            y: 20,
            duration: 0.6,
            ease: 'power3.out'
        });
    }

    function renderOrderSummary() {
        if (!window.CrispyCart) return;

        const items = window.CrispyCart.getItems();
        
        if (!items || items.length === 0) {
            if (itemsContainer) itemsContainer.innerHTML = '';
            if (emptyNotice) emptyNotice.classList.remove('hidden');
            if (submitBtn) submitBtn.disabled = true;
            if (subtotalEl) subtotalEl.textContent = '$0.00';
            if (totalEl) totalEl.textContent = '$0.00';
            return;
        }

        if (emptyNotice) emptyNotice.classList.add('hidden');
        if (submitBtn) submitBtn.disabled = false;

        let subtotal = 0;
        let html = '';

        items.forEach(item => {
            const itemTotal = item.price * item.quantity;
            subtotal += itemTotal;

            html += `
                <div class="checkout-item-row flex gap-4 items-center py-3 border-b border-dashed border-outline-variant">
                    <div class="w-16 h-16 rounded-lg bg-surface-container-highest flex-shrink-0 relative overflow-hidden">
                        ${item.image ? `<img src="${item.image}" alt="${item.title}" class="object-cover w-full h-full">` : '<div class="w-full h-full flex items-center justify-center text-2xl">🍗</div>'}
                    </div>
                    <div class="flex-grow">
                        <h3 class="font-label-bold text-label-bold text-on-surface line-clamp-1">${item.title}</h3>
                        <div class="flex items-center gap-2 mt-1">
                            <button type="button" class="btn-qty-minus text-xs bg-surface-container hover:bg-surface-variant w-5 h-5 rounded flex items-center justify-center font-bold" data-id="${item.id}">-</button>
                            <span class="font-label-sm text-xs text-on-surface-variant font-bold">${item.quantity}</span>
                            <button type="button" class="btn-qty-plus text-xs bg-surface-container hover:bg-surface-variant w-5 h-5 rounded flex items-center justify-center font-bold" data-id="${item.id}">+</button>
                            <button type="button" class="btn-remove-item text-xs text-error hover:underline ml-2" data-id="${item.id}">Remove</button>
                        </div>
                    </div>
                    <div class="font-label-bold text-label-bold text-on-surface whitespace-nowrap">
                        $${itemTotal.toFixed(2)}
                    </div>
                </div>
            `;
        });

        if (itemsContainer) itemsContainer.innerHTML = html;

        // Update Totals
        const total = subtotal + deliveryFee;
        if (subtotalEl) subtotalEl.textContent = `$${subtotal.toFixed(2)}`;
        if (deliveryFeeEl) deliveryFeeEl.textContent = `$${deliveryFee.toFixed(2)}`;
        if (totalEl) totalEl.textContent = `$${total.toFixed(2)}`;

        // Add quantity & remove events
        itemsContainer.querySelectorAll('.btn-qty-plus').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const current = window.CrispyCart.getItems().find(i => i.id === id);
                if (current) window.CrispyCart.updateQuantity(id, current.quantity + 1);
            });
        });

        itemsContainer.querySelectorAll('.btn-qty-minus').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const current = window.CrispyCart.getItems().find(i => i.id === id);
                if (current) window.CrispyCart.updateQuantity(id, current.quantity - 1);
            });
        });

        itemsContainer.querySelectorAll('.btn-remove-item').forEach(btn => {
            btn.addEventListener('click', () => {
                const row = btn.closest('.checkout-item-row');
                if (typeof gsap !== 'undefined' && row) {
                    gsap.to(row, {
                        opacity: 0,
                        x: -20,
                        duration: 0.25,
                        onComplete: () => {
                            window.CrispyCart.removeItem(btn.dataset.id);
                        }
                    });
                } else {
                    window.CrispyCart.removeItem(btn.dataset.id);
                }
            });
        });
    }

    // Listen to cart updates
    window.addEventListener('crispy:cart-updated', () => {
        renderOrderSummary();
    });

    // 2. Delivery Method Selection (Standard vs Express)
    const deliveryInputs = document.querySelectorAll('input[name="delivery_method"]');
    deliveryInputs.forEach(input => {
        input.addEventListener('change', () => {
            deliveryInputs.forEach(inp => {
                const parent = inp.closest('label');
                if (inp.checked) {
                    parent.classList.add('border-primary', 'bg-surface-container-low');
                    parent.classList.remove('border-surface-variant');
                    deliveryFee = (inp.value === 'fast') ? 9.90 : 5.90;
                } else {
                    parent.classList.remove('border-primary', 'bg-surface-container-low');
                    parent.classList.add('border-surface-variant');
                }
            });
            renderOrderSummary();
        });
    });

    // 3. Payment Method Selection
    const paymentInputs = document.querySelectorAll('input[name="payment_method"]');
    const creditCardFields = document.getElementById('credit-card-fields');

    paymentInputs.forEach(input => {
        input.addEventListener('change', () => {
            paymentInputs.forEach(inp => {
                const parent = inp.closest('label');
                const icon = parent.querySelector('.material-symbols-outlined');
                if (inp.checked) {
                    parent.classList.add('border-primary', 'bg-surface-container-low');
                    parent.classList.remove('border-surface-variant');
                    if (icon) icon.classList.add('text-primary');
                } else {
                    parent.classList.remove('border-primary', 'bg-surface-container-low');
                    parent.classList.add('border-surface-variant');
                    if (icon) icon.classList.remove('text-primary');
                }
            });

            if (creditCardFields) {
                if (input.value === 'credit') {
                    creditCardFields.style.display = 'block';
                    if (typeof gsap !== 'undefined') {
                        gsap.fromTo(creditCardFields, { opacity: 0, height: 0 }, { opacity: 1, height: 'auto', duration: 0.35 });
                    }
                } else {
                    creditCardFields.style.display = 'none';
                }
            }
        });
    });

    // 4. Submit Order via AJAX with Fluid GSAP Transition
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const items = window.CrispyCart.getItems();
            if (!items || items.length === 0) {
                alert('Your cart is empty!');
                return;
            }

            if (feedbackEl) {
                feedbackEl.classList.add('hidden');
                feedbackEl.textContent = '';
            }

            submitBtn.disabled = true;
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = `
                <span class="inline-block animate-spin mr-2">⏳</span>
                <span>Placing Your Order...</span>
            `;

            const formData = new FormData(checkoutForm);
            formData.append('action', 'crispy_create_order');
            formData.append('nonce', typeof crispyData !== 'undefined' ? crispyData.nonce : '');
            formData.append('items', JSON.stringify(items));

            try {
                const response = await fetch(typeof crispyData !== 'undefined' ? crispyData.ajaxUrl : '/wp-admin/admin-ajax.php', {
                    method: 'POST',
                    body: formData,
                });
                const res = await response.json();

                if (res.success) {
                    window.CrispyCart.clear();

                    // Fluid GSAP Exit Animation before navigating to processing page
                    if (typeof gsap !== 'undefined' && checkoutMain) {
                        gsap.to(checkoutMain, {
                            opacity: 0,
                            y: -30,
                            scale: 0.98,
                            duration: 0.45,
                            ease: 'power2.inOut',
                            onComplete: () => {
                                window.location.href = res.data.redirect_url;
                            }
                        });
                    } else {
                        window.location.href = res.data.redirect_url;
                    }
                } else {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                    if (feedbackEl) {
                        feedbackEl.className = 'p-4 rounded-lg bg-red-100 text-red-800 text-sm font-label-bold text-center block mb-4';
                        feedbackEl.textContent = res.data.message || 'Error processing order.';
                    }
                }
            } catch (err) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
                if (feedbackEl) {
                    feedbackEl.className = 'p-4 rounded-lg bg-red-100 text-red-800 text-sm font-label-bold text-center block mb-4';
                    feedbackEl.textContent = 'Connection error with the server.';
                }
            }
        });
    }

    // Initial render
    renderOrderSummary();
});
