import { defineStore } from 'pinia';

export const useCartStore = defineStore('cart', {
    state: () => ({
        items: JSON.parse(localStorage.getItem('ssj_cart')) || [],
        isOpen: false // For cart drawer if I implement one
    }),

    getters: {
        count: (state) => state.items.reduce((acc, item) => acc + item.quantity, 0),

        total: (state) => state.items.reduce((acc, item) => acc + (item.price * item.quantity), 0),
    },

    actions: {
        addToCart(product) {
            // Use discounted price if product has active discount
            // For bundles, use the provided price (which is the bundle price)
            const price = product.is_bundle
                ? product.price
                : (product.has_active_discount && product.final_price
                    ? product.final_price
                    : product.price);

            const existingItem = this.items.find(item => {
                if (product.is_bundle) {
                    return item.id === product.id && item.is_bundle === true;
                }
                return item.id === product.id && !item.is_bundle;
            });

            if (existingItem) {
                existingItem.quantity++;
            } else {
                this.items.push({
                    id: product.id,
                    name: product.name,
                    slug: product.slug,
                    price: price,
                    original_price: product.price, // Keep original for reference
                    has_discount: product.has_active_discount || false,
                    is_bundle: product.is_bundle || false,
                    quantity: 1,
                    image: product.image || (product.images && product.images[0] ? product.images[0] : null),
                    stock: product.stock
                });
            }

            this.save();
        },

        removeFromCart(productId) {
            this.items = this.items.filter(item => item.id !== productId);
            this.save();
        },

        updateQuantity(productId, quantity) {
            const item = this.items.find(item => item.id === productId);
            if (item) {
                item.quantity = quantity;
                if (item.quantity <= 0) {
                    this.removeFromCart(productId);
                }
            }
            this.save();
        },

        clearCart() {
            this.items = [];
            this.save();
        },

        save() {
            localStorage.setItem('ssj_cart', JSON.stringify(this.items));
        }
    }
});
