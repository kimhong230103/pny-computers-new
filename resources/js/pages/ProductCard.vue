<template>
    <v-card
        class="product-card"
        elevation="0"
        rounded="xl"
    >
        <!-- Discount Badge -->
        <div
            v-if="discountPercent > 0"
            class="discount-badge"
        >
            -{{ discountPercent }}%
        </div>

        <!-- Favorite -->
        <v-btn
            icon
            size="36"
            variant="flat"
            class="favorite-btn"
            @click.stop="toggleFavorite"
        >
            <v-icon
                :color="favorite ? 'red' : 'grey'"
            >
                {{ favorite ? 'mdi-heart' : 'mdi-heart-outline' }}
            </v-icon>
        </v-btn>

        <!-- Product Image -->
        <router-link
            :to="`/product/${product.id}`"
            class="text-decoration-none"
        >
            <div class="image-wrapper">
                <v-img
                    :src="imageUrl"
                    height="220"
                    cover
                    class="product-image"
                >
                    <template #placeholder>
                        <div
                            class="d-flex align-center justify-center fill-height"
                        >
                            <v-progress-circular
                                indeterminate
                            />
                        </div>
                    </template>
                </v-img>
            </div>
        </router-link>

        <!-- Card Body -->
        <v-card-text class="pb-2">

            <!-- Category -->
            <div class="text-caption text-grey mb-1">
                {{ product.category?.name }}
            </div>

            <!-- Product Name -->
            <router-link
                :to="`/product/${product.id}`"
                class="product-title"
            >
                {{ product.name }}
            </router-link>

            <!-- Title -->
            <div
                class="text-body-2 text-grey-darken-1 mt-1"
                v-if="product.title"
            >
                {{ product.title }}
            </div>

            <!-- Stock -->
            <div class="mt-3">

                <v-chip
                    size="small"
                    color="success"
                    variant="tonal"
                    v-if="product.qty > 0"
                >
                    In Stock
                </v-chip>

                <v-chip
                    size="small"
                    color="error"
                    variant="tonal"
                    v-else
                >
                    Out Of Stock
                </v-chip>

            </div>

            <!-- Price -->
            <div class="mt-4 d-flex align-center">

                <div class="price">
                    $
                    {{ Number(product.price).toFixed(2) }}
                </div>

                <div
                    v-if="product.original_price"
                    class="original-price ml-2"
                >
                    $
                    {{ Number(product.original_price).toFixed(2) }}
                </div>

            </div>

            <!-- Qty -->
            <div class="text-caption mt-2 text-grey">
                {{ product.qty }} items available
            </div>

        </v-card-text>

        <v-divider />

        <!-- Actions -->
        <v-card-actions class="pa-3">

            <v-btn
                color="primary"
                block
                prepend-icon="mdi-cart-plus"
                @click="addCart"
                :disabled="product.qty <= 0"
            >
                Add To Cart
            </v-btn>

        </v-card-actions>

        <v-card-actions
            class="px-3 pt-0 pb-3"
        >

            <v-btn
                variant="text"
                color="primary"
                prepend-icon="mdi-eye-outline"
                @click="quickView"
            >
                Quick View
            </v-btn>

            <v-spacer />

            <v-btn
                icon
                variant="text"
                color="grey"
            >
                <v-icon>
                    mdi-share-variant-outline
                </v-icon>
            </v-btn>

        </v-card-actions>

    </v-card>
</template>
<script setup>
import { computed, ref } from "vue";
import { useRouter } from "vue-router";
import { useCart } from "@/stores/useCart";

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits([
    "quick-view",
    "favorite",
    "add-cart",
]);

const router = useRouter();

const { addToCart } = useCart();

const favorite = ref(false);

/*
|--------------------------------------------------------------------------
| Image
|--------------------------------------------------------------------------
*/

const imageUrl = computed(() => {
    if (
        props.product.productImages &&
        props.product.productImages.length > 0
    ) {
        return `/product/${props.product.productImages[0].image}`;
    }

    if (props.product.image) {
        return `/product/${props.product.image}`;
    }

    return "/logo.jpg";
});

/*
|--------------------------------------------------------------------------
| Discount
|--------------------------------------------------------------------------
*/

const discountPercent = computed(() => {
    const original = Number(props.product.original_price || 0);
    const price = Number(props.product.price || 0);

    if (!original || original <= price) {
        return 0;
    }

    return Math.round(((original - price) / original) * 100);
});

/*
|--------------------------------------------------------------------------
| Stock
|--------------------------------------------------------------------------
*/

const inStock = computed(() => {
    return Number(props.product.qty) > 0;
});

/*
|--------------------------------------------------------------------------
| Add To Cart
|--------------------------------------------------------------------------
*/

const addCart = () => {
    if (!inStock.value) return;

    addToCart(props.product);

    emit("add-cart", props.product);
};

/*
|--------------------------------------------------------------------------
| Quick View
|--------------------------------------------------------------------------
*/

const quickView = () => {
    emit("quick-view", props.product);
};

/*
|--------------------------------------------------------------------------
| Favorite
|--------------------------------------------------------------------------
*/

const toggleFavorite = () => {
    favorite.value = !favorite.value;

    emit("favorite", {
        product: props.product,
        favorite: favorite.value,
    });
};

/*
|--------------------------------------------------------------------------
| Product Detail
|--------------------------------------------------------------------------
*/

const goDetail = () => {
    router.push(`/product/${props.product.id}`);
};
</script>
<style scoped>
.product-card {
    position: relative;
    overflow: hidden;
    transition: all .3s ease;
    border: 1px solid #eeeeee;
    background: #fff;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 18px 40px rgba(0,0,0,.12);
}

/* ---------------- Image ---------------- */

.image-wrapper{
    overflow:hidden;
    background:#fafafa;
}

.product-image{
    transition:transform .45s ease;
}

.product-card:hover .product-image{
    transform:scale(1.08);
}

/* ---------------- Badge ---------------- */

.discount-badge{
    position:absolute;
    top:14px;
    left:14px;
    z-index:10;

    background:#ef4444;
    color:#fff;

    padding:6px 12px;

    border-radius:999px;

    font-size:13px;
    font-weight:700;
}

/* ---------------- Favorite ---------------- */

.favorite-btn{
    position:absolute;
    right:14px;
    top:14px;

    z-index:11;

    background:white !important;

    box-shadow:0 4px 12px rgba(0,0,0,.12);
}

.favorite-btn:hover{
    transform:scale(1.08);
}

/* ---------------- Title ---------------- */

.product-title{
    display:block;

    margin-top:8px;

    color:#222;
    text-decoration:none;

    font-size:18px;
    font-weight:700;

    line-height:1.4;

    overflow:hidden;
    display:-webkit-box;
    -webkit-line-clamp:2;
    -webkit-box-orient:vertical;
}

.product-title:hover{
    color:#1976d2;
}

/* ---------------- Price ---------------- */

.price{
    color:#1976d2;
    font-size:24px;
    font-weight:bold;
}

.original-price{
    color:#999;

    font-size:15px;

    text-decoration:line-through;
}

/* ---------------- Card Action ---------------- */

.v-card-actions{
    gap:8px;
}

/* ---------------- Button ---------------- */

:deep(.v-btn){
    text-transform:none;
    font-weight:600;
}

/* ---------------- Responsive ---------------- */

@media(max-width:960px){

.product-image{
    height:190px !important;
}

.product-title{
    font-size:16px;
}

.price{
    font-size:20px;
}

}

@media(max-width:600px){

.product-image{
    height:170px !important;
}

.product-title{
    font-size:15px;
}

.discount-badge{
    font-size:11px;
    padding:4px 10px;
}

.favorite-btn{
    width:34px;
    height:34px;
}

.price{
    font-size:18px;
}

}

/* ---------------- Animation ---------------- */

.product-card,
.favorite-btn,
.product-image,
.v-btn{
    transition:.3s;
}
</style>