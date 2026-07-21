
import { ref, computed, watch } from 'vue';
import Cookies from 'js-cookie';

const rawCookie = Cookies.get('shopping_cart');
let initialCart = [];

if (rawCookie) {
    try { 
        initialCart = JSON.parse(rawCookie);
        if (!Array.isArray(initialCart)) {
            initialCart = [];
        }
    } catch (e) { 
        console.error('Failed to parse cart cookie:', e);
        initialCart = []; 
    }
}

const cartItems = ref(initialCart.length > 0 ? initialCart : []);

export function useCart() {
    const cartCount = computed(() => {
        if (!cartItems.value || !Array.isArray(cartItems.value)) {
            return 0;
        }
        return cartItems.value.length;
    });

    const addToCart = (product) => {

        if (!cartItems.value || !Array.isArray(cartItems.value)) {
            cartItems.value = [];
        }

        const newProduct = {
            ...product,
            quantity: product.quantity || 1,
            id: product.id || Date.now(),
        };

        cartItems.value.push(newProduct);
        return newProduct;
    };

  
    const removeFromCart = (index) => {
        if (!cartItems.value || !Array.isArray(cartItems.value)) {
            return;
        }
        
        if (typeof index === 'number' && index >= 0 && index < cartItems.value.length) {
            cartItems.value.splice(index, 1);
        }
    };


    const clearCart = () => {
        cartItems.value = [];
    };

    watch(
        cartItems,
        (newCart) => {
            if (newCart && Array.isArray(newCart) && newCart.length > 0) {
                try {
                    Cookies.set('shopping_cart', JSON.stringify(newCart), { expires: 7 });
                } catch (e) {
                    console.error('Failed to save cart to cookie:', e);
                }
            } else {
                // Clear cookie if cart is empty
                Cookies.remove('shopping_cart');
            }
        },
        { deep: true }
    );

    return {
        cartItems,
        cartCount,
        addToCart,
        removeFromCart,
        clearCart,
    };
}