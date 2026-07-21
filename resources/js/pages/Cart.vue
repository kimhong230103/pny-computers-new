<template>
    <HomepageLayout>
        <v-container class="py-10">
            <h1 class="text-h4 font-weight-bold mb-6">កន្ត្រករបស់អ្នក</h1>
            <v-card v-if="cartItems.length" variant="flat" class="pa-4">
                <v-list>
                    <v-list-item v-for="(item, index) in cartItems" :key="item.id || index">
                        <v-list-item-content>
                            <v-list-item-title>{{ item.name }}</v-list-item-title>
                            <v-list-item-subtitle>
                                តម្លៃ: ${{ parseFloat(item.price || 0).toFixed(2) }}
                            </v-list-item-subtitle>
                        </v-list-item-content>
                        <template v-slot:append>
                            <v-btn icon size="small" color="error" @click="removeItem(index)">
                                <v-icon>mdi-delete</v-icon>
                            </v-btn>
                        </template>
                    </v-list-item>
                </v-list>
                <v-divider class="my-4" />
                <div class="d-flex justify-space-between align-center">
                    <span class="text-h6">សរុប: ${{ total.toFixed(2) }}</span>
                    <v-btn color="primary" @click="checkout">បញ្ជាទិញ</v-btn>
                </div>
            </v-card>
            <v-card v-else variant="flat" class="pa-8 text-center">
                <v-icon size="64" color="grey">mdi-cart-outline</v-icon>
                <p class="text-h6 mt-4">កន្ត្រករបស់អ្នកនៅទទេ</p>
                <v-btn to="/products" variant="text">ទៅកាន់ទំព័រផលិតផល</v-btn>
            </v-card>
        </v-container>
    </HomepageLayout>
</template>

<script setup>
import { computed } from 'vue';
import { useCart } from '../stores/useCart';
import HomepageLayout from '../layout/HomepageLayout.vue';

const { cartItems, removeFromCart, clearCart } = useCart();

const total = computed(() => {
    return cartItems.value.reduce((sum, item) => {
        return sum + parseFloat(item.price || 0);
    }, 0);
});

const removeItem = (index) => {
    removeFromCart(index);
};

const checkout = () => {
    // អនុវត្តការបញ្ជាទិញ (ឧ. បញ្ជូនទៅកាន់ checkout)
    alert('អរគុណសម្រាប់ការបញ្ជាទិញ!');
    clearCart();
};
</script>