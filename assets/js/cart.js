/**
 * Crispy Chicken - Cart Management Module (Per-User & Session Scoped)
 */
(function() {
    const GUEST_STORAGE_KEY = 'crispy_cart_guest';
    const LEGACY_STORAGE_KEY = 'crispy_cart_items';

    const Cart = {
        getStorageConfig() {
            const isLogged = typeof crispyData !== 'undefined' && Boolean(crispyData.isLoggedIn) && Boolean(crispyData.userId);
            const userId = isLogged ? crispyData.userId : null;

            if (isLogged && userId) {
                return {
                    storage: localStorage,
                    key: `crispy_cart_user_${userId}`,
                    isUser: true,
                };
            }

            return {
                storage: sessionStorage,
                key: GUEST_STORAGE_KEY,
                isUser: false,
            };
        },

        getItems() {
            try {
                const config = this.getStorageConfig();
                const data = config.storage.getItem(config.key);
                return data ? JSON.parse(data) : [];
            } catch (e) {
                console.error('Error reading cart:', e);
                return [];
            }
        },

        saveItems(items) {
            try {
                const config = this.getStorageConfig();
                config.storage.setItem(config.key, JSON.stringify(items));
                this.updateUI();
                window.dispatchEvent(new CustomEvent('crispy:cart-updated', { detail: { items } }));
            } catch (e) {
                console.error('Error saving cart:', e);
            }
        },

        addItem(product) {
            const items = this.getItems();
            const existingIndex = items.findIndex(item => item.id === product.id);

            if (existingIndex > -1) {
                items[existingIndex].quantity += (product.quantity || 1);
            } else {
                items.push({
                    id: product.id,
                    title: product.title,
                    price: parseFloat(product.price) || 0,
                    image: product.image || '',
                    quantity: product.quantity || 1
                });
            }

            this.saveItems(items);
            this.showToast(`"${product.title}" added to your order!`);
        },

        removeItem(productId) {
            const items = this.getItems().filter(item => item.id !== productId);
            this.saveItems(items);
        },

        updateQuantity(productId, quantity) {
            let items = this.getItems();
            const index = items.findIndex(item => item.id === productId);

            if (index > -1) {
                if (quantity <= 0) {
                    items.splice(index, 1);
                } else {
                    items[index].quantity = quantity;
                }
                this.saveItems(items);
            }
        },

        clear() {
            this.saveItems([]);
        },

        getTotalCount() {
            return this.getItems().reduce((sum, item) => sum + item.quantity, 0);
        },

        getSubtotal() {
            return this.getItems().reduce((sum, item) => sum + (item.price * item.quantity), 0);
        },

        updateUI() {
            const totalCount = this.getTotalCount();
            const badges = document.querySelectorAll('.cart-count-badge');
            
            badges.forEach(badge => {
                badge.textContent = totalCount;
                if (totalCount > 0) {
                    badge.classList.remove('hidden');
                    badge.style.display = 'flex';
                } else {
                    badge.style.display = 'none';
                }
            });
        },

        showToast(message) {
            let toast = document.getElementById('crispy-toast');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'crispy-toast';
                toast.className = 'fixed bottom-6 right-6 z-50 bg-inverse-surface text-inverse-on-surface px-6 py-3 rounded-xl shadow-lg font-label-bold text-sm flex items-center gap-3 transition-all duration-300 transform translate-y-20 opacity-0';
                document.body.appendChild(toast);
            }

            toast.innerHTML = `
                <span class="material-symbols-outlined text-primary-fixed" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                <span>${message}</span>
            `;

            toast.classList.remove('translate-y-20', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');

            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3000);
        },

        /**
         * Migrates guest items into user cart when logging in, and cleans legacy keys
         */
        syncSessionOnLoad() {
            try {
                // Clean legacy global key if present
                if (localStorage.getItem(LEGACY_STORAGE_KEY)) {
                    localStorage.removeItem(LEGACY_STORAGE_KEY);
                }

                const config = this.getStorageConfig();

                // If user is logged in and had items in guest session, merge them
                if (config.isUser) {
                    const guestData = sessionStorage.getItem(GUEST_STORAGE_KEY);
                    if (guestData) {
                        const guestItems = JSON.parse(guestData);
                        if (Array.isArray(guestItems) && guestItems.length > 0) {
                            const userItems = this.getItems();
                            
                            guestItems.forEach(gItem => {
                                const exists = userItems.find(u => u.id === gItem.id);
                                if (exists) {
                                    exists.quantity += gItem.quantity;
                                } else {
                                    userItems.push(gItem);
                                }
                            });

                            config.storage.setItem(config.key, JSON.stringify(userItems));
                        }
                        sessionStorage.removeItem(GUEST_STORAGE_KEY);
                    }
                }
            } catch (e) {
                console.error('Error syncing cart session:', e);
            }
        },

        init() {
            this.syncSessionOnLoad();
            this.updateUI();

            // Click delegation for Add to Cart buttons
            document.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-add-to-cart]');
                if (!btn) return;

                e.preventDefault();
                const id = btn.dataset.id || 'item-' + Date.now();
                const title = btn.dataset.title || 'Crispy Chicken Item';
                const price = parseFloat(btn.dataset.price) || 0;
                const image = btn.dataset.image || '';

                this.addItem({ id, title, price, image, quantity: 1 });
            });
        }
    };

    window.CrispyCart = Cart;
    document.addEventListener('DOMContentLoaded', () => Cart.init());
})();
