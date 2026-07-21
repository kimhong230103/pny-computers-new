<!-- ProductDetailModal.vue -->
<template>
    <v-dialog
    v-model="dialog"
    max-width="900"
    transition="dialog-bottom-transition"
>
        <v-card class="product-modal-card" elevation="24">
            <v-card-text class="pa-0">
                <v-row class="ma-0 modal-row">
                    <!-- Left: Image Gallery -->
                    <v-col cols="12" md="5" class="pa-0 modal-gallery-col">
                        <div class="gallery-wrapper">
                            <div class="gallery-main">
                                <v-img
                                    :src="mainImage"
                                    cover
                                    class="gallery-image"
                                    aspect-ratio="1"
                                >
                                    <template v-slot:placeholder>
                                        <div class="image-placeholder">
                                            <v-progress-circular
                                                indeterminate
                                                size="32"
                                            />
                                        </div>
                                    </template>
                                </v-img>
                                <!-- Brand Store Badge -->
                                <!-- <div v-if="product.category" class="brand-store-badge">
                  <v-icon size="14" class="mr-1">mdi-store</v-icon>
                  {{ product.category.name }} Store
                </div> -->
                                <!-- Discount Badge -->
                                <div v-if="hasDiscount" class="discount-badge">
                                    −{{ discountPercent }}% OFF
                                </div>
                            </div>
                        </div>
                    </v-col>

                    <!-- Right: Product Info -->
                    <v-col
                        cols="12"
                        md="7"
                        class="pa-0 modal-info-col mt-3 p-5"
                    >
                        <div class="info-wrapper">
                            <v-btn
                                icon
                                variant="text"
                                class="modal-close-btn"
                                @click="close"
                            >
                                <v-icon size="20">mdi-close</v-icon>
                            </v-btn>

                            <div class="category-tag">
                                {{ product.category?.name || "Products" }}
                            </div>

                            <h2 class="product-title">{{ product.name }}</h2>

                            <p v-if="product.title" class="product-subtitle">
                                {{ product.title }}
                            </p>

                            <!-- Price with original and discount -->
                            <div class="price-wrap">
                                <span class="price-current"
                                    >${{ formattedPrice }}</span
                                >
                                <span v-if="hasDiscount" class="price-original">
                                    ${{ formattedOriginalPrice }}
                                </span>
                                <span v-if="hasDiscount" class="price-save">
                                    {{ discountPercent }}% OFF
                                </span>
                            </div>

                            <!-- Stock Status with quantity -->
                            <div class="stock-status">
                                <span
                                    class="stock-indicator"
                                    :class="
                                        product.qty > 0
                                            ? 'in-stock'
                                            : 'out-of-stock'
                                    "
                                >
                                    <span class="stock-dot"></span>
                                    {{
                                        product.qty > 0
                                            ? `In Stock - ${product.qty} units available`
                                            : "Out of Stock"
                                    }}
                                </span>
                            </div>

                            <!-- Telegram Button (full width) - ឥឡូវនេះជាប៊ូតុងតែមួយគត់ -->
                            <div class="telegram-wrap">
                                <v-btn
                                    size="large"
                                    variant="outlined"
                                    class="telegram-btn text-none"
                                    @click="goToTelegram"
                                >
                                    <v-icon size="20" class="mr-2"
                                        >mdi-cart</v-icon
                                    >
                                    Go to telegram
                                </v-btn>
                            </div>

                            <div class="delivery-wrap">
                                <div class="delivery-item">
                                    <v-icon size="16" color="green"
                                        >mdi-truck-fast</v-icon
                                    >
                                    <span>Free Delivery</span>
                                </div>
                                <div class="delivery-item">
                                    <v-icon size="16" color="blue"
                                        >mdi-shield-check</v-icon
                                    >
                                    <span>2 Year Warranty</span>
                                </div>
                                <div class="delivery-item">
                                    <v-icon size="16" color="orange"
                                        >mdi-credit-card</v-icon
                                    >
                                    <span>Orders over $500</span>
                                </div>
                            </div>

                            <div class="description-section">
                                <h4 class="description-title">Description</h4>
                                <p
                                    class="product-description"
                                    v-html="product.description"
                                ></p>
                            </div>
                        </div>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script setup>
import { ref, computed, watch } from "vue";

const props = defineProps({
    modelValue: {
        type: Boolean,
        default: false,
    },
    product: {
        type: Object,
        default: () => ({}),
    },
});

const emit = defineEmits(["update:modelValue", "close"]);

const dialog = computed({
    get: () => props.modelValue,
    set: (value) => emit("update:modelValue", value),
});

const close = () => {
    emit("update:modelValue", false);
    emit("close");
    quantity.value = 1;
};
// const close = () => {
//     console.log("close clicked");

//     emit("update:modelValue", false);
//     emit("close");
// };
const quantity = ref(1);

const mainImage = computed(() => {
    if (props.product.image) {
        return `/product/${props.product.image}`;
    }
    return "/logo.jpg";
});

const formattedPrice = computed(() => {
    return parseFloat(props.product.price || 0).toFixed(2);
});

const formattedOriginalPrice = computed(() => {
    if (props.product.original_price) {
        return parseFloat(props.product.original_price).toFixed(2);
    }
    return null;
});

const hasDiscount = computed(() => {
    if (!props.product.original_price) return false;
    const price = parseFloat(props.product.price || 0);
    const original = parseFloat(props.product.original_price);
    return original > price;
});

const discountPercent = computed(() => {
    if (!hasDiscount.value) return 0;
    const price = parseFloat(props.product.price || 0);
    const original = parseFloat(props.product.original_price);
    return Math.round(((original - price) / original) * 100);
});

// Telegram link
const telegramLink = computed(() => {
    return props.product.telegram_link || "https://t.me/Him_Kimhong";
});

const goToTelegram = () => {
    window.open(telegramLink.value, "_blank");
};


watch(
    () => props.modelValue,
    (newVal) => {
        dialog.value = newVal;
        if (newVal) {
            quantity.value = 1;
        }
    },
);

// watch(dialog, (newVal) => {
//     if (!newVal) {
//         emit("update:modelValue", false);
//     }
// });
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap");

.product-modal-card {
    position: relative;
    border-radius: 16px !important;
    overflow: hidden;
    max-height: 90vh;
    background: #ffffff !important;
    padding: 25px;
}

.modal-row {
    max-height: 90vh;
    overflow-y: auto;
}

.modal-gallery-col {
    min-height: 400px;
}

.gallery-wrapper {
    padding: 24px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.gallery-main {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    background: #ffffff;
}

.gallery-image {
    border-radius: 12px;
}

.image-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f0f0;
}

/* .brand-store-badge {
  position: absolute;
  top: 5px;
  left: 5px;
  background: rgba(0, 0, 0, 0.7);
  backdrop-filter: blur(8px);
  color: #ffffff;
  font-size: 12px;
  font-weight: 600;
  padding: 6px 14px;
  border-radius: 6px;
  z-index: 2;
  display: flex;
  align-items: center;
} */

.discount-badge {
    position: absolute;
    bottom: 16px;
    left: 16px;
    background: #ff5a1f;
    color: #ffffff;
    font-family: "JetBrains Mono", monospace;
    font-size: 14px;
    font-weight: 700;
    padding: 4px 14px;
    border-radius: 6px;
    z-index: 2;
}

/* លុប .gallery-actions ចេញ */

.modal-info-col {
    padding: 32px 36px 32px 32px;
    max-height: 100vh;
    overflow-y: auto;
    position: relative;
    width: 100%;
}

.info-wrapper {
    height: 100%;
    display: flex;
    flex-direction: column;
    padding: 10px;
}

.modal-close-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 9999;
}

.modal-close-btn:hover {
    color: #0b0f17 !important;
    background: rgba(0, 0, 0, 0.05) !important;
}

.category-tag {
    font-size: 13px;
    color: #8a90a3;
    font-weight: 500;
    margin-bottom: 6px;
}

.product-title {
    font-family: "Space Grotesk", sans-serif;
    font-size: clamp(1.2rem, 1.8vw, 1.6rem);
    font-weight: 700;
    color: #0b0f17;
    line-height: 1.4;
    margin: 0 0 6px;
}

.product-subtitle {
    font-size: 14px;
    color: #545b70;
    margin: 0 0 12px;
    line-height: 1.6;
}

.price-wrap {
    display: flex;
    align-items: baseline;
    gap: 12px;
    margin-bottom: 10px;
    flex-wrap: wrap;
}

.price-current {
    font-family: "JetBrains Mono", monospace;
    font-size: 26px;
    font-weight: 700;
    color: #0b0f17;
}

.price-original {
    font-family: "JetBrains Mono", monospace;
    font-size: 16px;
    color: #8a90a3;
    text-decoration: line-through;
}

.price-save {
    font-family: "JetBrains Mono", monospace;
    font-size: 13px;
    font-weight: 600;
    color: #ff5a1f;
    background: rgba(255, 90, 31, 0.1);
    padding: 2px 12px;
    border-radius: 100px;
}

.stock-status {
    margin-bottom: 16px;
}

.stock-indicator {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 500;
}

.stock-indicator.in-stock {
    color: #2ecc71;
}

.stock-indicator.out-of-stock {
    color: #e74c3c;
}

.stock-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

.in-stock .stock-dot {
    background: #2ecc71;
}

.out-of-stock .stock-dot {
    background: #e74c3c;
}

/* Telegram Button */
.telegram-wrap {
    /* margin-bottom: 16px; */
    margin: 0 auto;
    width: 100%;
}

.telegram-btn {
    border: 1.5px solid #0088cc !important;
    color: #0088cc !important;
    border-radius: 8px;
    width: 90%;
    min-height: 44px;
    font-weight: 600;
    background: rgba(0, 136, 204, 0.04) !important;
}

.telegram-btn:hover {
    background: rgba(0, 136, 204, 0.12) !important;
    border-color: #006699 !important;
    color: #006699 !important;
}

.delivery-wrap {
    display: flex;
    margin-top: 10px;
    gap: 16px;
    padding: 14px 0;
    border-top: 1px solid #e2e5ea;
    border-bottom: 1px solid #e2e5ea;
    margin-bottom: 16px;
    flex-wrap: wrap;
}

.delivery-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #545b70;
}

.delivery-item span {
    font-weight: 500;
}

.description-section {
    margin-bottom: 16px;
}

.description-title {
    font-family: "Space Grotesk", sans-serif;
    font-size: 14px;
    font-weight: 600;
    color: #0b0f17;
    margin-bottom: 6px;
}

.product-description {
    font-size: 13.5px;
    line-height: 1.8;
    color: #545b70;
    margin: 0;
}

@media (max-width: 959px) {
    .modal-gallery-col {
        min-height: 280px;
        max-height: 350px;
    }

    .modal-info-col {
        padding: 24px 24px 24px 24px;
    }

    .product-modal-card {
        max-height: 98vh;
    }

    .modal-row {
        max-height: 98vh;
    }

    .telegram-btn {
        width: 100%;
    }

    .delivery-wrap {
        flex-direction: column;
        gap: 8px;
    }
}

@media (max-width: 600px) {
    .modal-gallery-col {
        min-height: 200px;
        max-height: 250px;
    }

    .gallery-wrapper {
        padding: 16px;
    }

    .modal-info-col {
        padding: 16px 18px 18px 18px;
    }

    .price-current {
        font-size: 20px;
    }

    .product-title {
        font-size: 1.1rem;
    }
}
</style>
