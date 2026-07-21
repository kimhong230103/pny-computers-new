<!-- pages/PublicCategory.vue - COMPLETE WITH BRAND FILTERING -->
<template>
    <HomepageLayout>
        <v-container class="py-12">
            <!-- Breadcrumb -->
            <div class="breadcrumb mb-8">
                <router-link to="/" class="breadcrumb-link">Home</router-link>
                <v-icon size="16" class="mx-2">mdi-chevron-right</v-icon>
                <span class="breadcrumb-current">{{ pageTitle }}</span>
            </div>

            <!-- Page Header -->
            <div class="mb-10">
                <h1 class="page-title mb-2">{{ pageTitle }}</h1>
                <p class="page-subtitle" v-if="filteredProducts.length">
                    {{ filteredProducts.length }} products available
                </p>
            </div>

            <!-- Filters Section -->
            <v-row class="mb-10" align="center">
                <v-col cols="12" md="6">
                    <v-select
                        v-model="selectedBrand"
                        :items="availableBrands"
                        item-title="name"
                        item-value="id"
                        label="Filter by Brand"
                        clearable
                        class="filter-select"
                    />
                </v-col>
                <v-col cols="12" md="6">
                    <v-text-field
                        v-model="searchQuery"
                        label="Search products"
                        prepend-inner-icon="mdi-magnify"
                        clearable
                        class="filter-select"
                    />
                </v-col>
            </v-row>

            <!-- Products Grid -->
            <div v-if="filteredProducts.length" class="products-grid">
                <v-row>
                    <v-col
                        v-for="product in filteredProducts"
                        :key="product.id"
                        cols="12"
                        sm="6"
                        md="4"
                        lg="3"
                    >
                        <v-card class="product-card" variant="flat">
                            <div class="product-image-wrapper">
                                <v-img
                                    :src="
                                        product.image
                                            ? `/product/${product.image}`
                                            : '/logo.jpg'
                                    "
                                    height="200"
                                    cover
                                    class="product-image"
                                />
                                <div class="product-actions">
                                    <v-btn
                                        icon
                                        size="small"
                                        class="action-btn"
                                        @click.stop="openProductModal(product)"
                                        title="Quick view"
                                    >
                                        <v-icon size="16">mdi-eye-outline</v-icon>
                                    </v-btn>
                                    <v-btn
                                        icon
                                        size="small"
                                        class="action-btn"
                                        @click.stop="addToCart(product)"
                                        title="Add to cart"
                                    >
                                        <v-icon size="16">mdi-cart-outline</v-icon>
                                    </v-btn>
                                </div>
                                <span
                                    v-if="discountPct(product) > 0"
                                    class="discount-badge"
                                >
                                    −{{ discountPct(product) }}%
                                </span>
                            </div>

                            <v-card-text class="pb-3">
                                <!-- Brand Name -->
                                <p class="brand-tag">
                                    {{
                                        brands.find(
                                            (b) => b.id === product.brand_id,
                                        )?.name || "Unknown"
                                    }}
                                </p>

                                <!-- Product Name -->
                                <h3 class="product-name">{{ product.name }}</h3>

                                <!-- Price & Actions -->
                                <div class="price-strip">
                                    <span class="price-current">
                                        ${{
                                            parseFloat(product.price || 0).toFixed(
                                                2,
                                            )
                                        }}
                                    </span>
                                    <span
                                        v-if="product.original_price"
                                        class="price-original"
                                    >
                                        ${{
                                            parseFloat(
                                                product.original_price,
                                            ).toFixed(2)
                                        }}
                                    </span>
                                    <v-spacer />
                                    <v-btn
                                        icon
                                        variant="flat"
                                        size="x-small"
                                        class="cart-btn"
                                        @click.stop="addToCart(product)"
                                    >
                                        <v-icon size="16">mdi-plus</v-icon>
                                    </v-btn>
                                </div>
                            </v-card-text>
                        </v-card>
                    </v-col>
                </v-row>
            </div>

            <!-- No Results -->
            <div v-else class="text-center py-16">
                <v-icon size="64" class="mb-4 no-results-icon">
                    mdi-package-variant-closed
                </v-icon>
                <h3 class="text-h6 mb-2">No products found</h3>
                <p class="text-body-2 text-grey mb-6">
                    Try adjusting your filters or search query
                </p>
                <v-btn
                    to="/"
                    variant="tonal"
                    class="mt-4"
                >
                    Back to Home
                </v-btn>
            </div>

            <!-- Product Detail Modal -->
            <ProductDetailModal
                v-model="showProductModal"
                :product="selectedProduct"
                @add-to-cart="handleAddToCart"
                @close="closeProductModal"
            />
        </v-container>
    </HomepageLayout>
</template>

<script setup>
import { ref, computed, onMounted, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import axios from "axios";
import ProductDetailModal from "@/pages/ProductDetailModal.vue";
import HomepageLayout from "@/layout/HomepageLayout.vue";
import { useCart } from "@/stores/useCart";

const route = useRoute();
const router = useRouter();
const { addToCart: addToCartStore } = useCart();

const publicAxios = axios.create({
    baseURL: window.location.origin,
    headers: { Accept: "application/json" },
});

// ========== STATE ==========
const products = ref([]);
const categories = ref([]);
const brands = ref([]);
const selectedBrand = ref(null);
const searchQuery = ref("");
const showProductModal = ref(false);
const selectedProduct = ref(null);

// ========== ROUTE PARAMS ==========
const categoryId = computed(() => {
    return parseInt(route.params.categoryId);
});

const categoryName = computed(() => {
    const category = categories.value.find((c) => c.id === categoryId.value);
    return category?.name || "Products";
});

// ========== BRAND FILTERING FROM QUERY PARAM ==========
// When menu item clicks "Asus", URL becomes /category/1?brand=5
// This extracts the brand=5 from the URL
const initializeBrandFilter = () => {
    const brandId = route.query.brand;
    if (brandId) {
        selectedBrand.value = parseInt(brandId);
    } else {
        selectedBrand.value = null;
    }
};

// ========== AVAILABLE BRANDS IN THIS CATEGORY ==========
const availableBrands = computed(() => {
    // Get all products in this category
    const categoryProducts = products.value.filter(
        (p) => p.category_id === categoryId.value,
    );

    // Get unique brand IDs
    const brandIds = [...new Set(categoryProducts.map((p) => p.brand_id))];

    // Return brands that are in this category
    return brands.value.filter((b) => brandIds.includes(b.id));
});

// ========== FILTERED PRODUCTS ==========
const filteredProducts = computed(() => {
    let filtered = products.value.filter(
        (p) => p.category_id === categoryId.value,
    );

    // Filter by brand if selected
    if (selectedBrand.value) {
        filtered = filtered.filter((p) => p.brand_id === selectedBrand.value);
    }

    // Filter by search query
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        filtered = filtered.filter(
            (p) =>
                p.name.toLowerCase().includes(query) ||
                p.description?.toLowerCase().includes(query),
        );
    }

    return filtered;
});

// ========== PAGE TITLE ==========
const pageTitle = computed(() => {
    if (selectedBrand.value) {
        const brand = brands.value.find((b) => b.id === selectedBrand.value);
        return `${brand?.name || ""} ${categoryName.value}`.trim();
    }
    return categoryName.value;
});

// ========== METHODS ==========
const discountPct = (product) => {
    const price = parseFloat(product.price || 0);
    const original = parseFloat(product.original_price || 0);
    if (!original) return 0;
    return Math.round(((original - price) / original) * 100);
};

// Update URL when brand filter changes (dropdown)
const updateQueryParams = () => {
    const query = {};
    if (selectedBrand.value) {
        query.brand = selectedBrand.value;
    }

    router.push({
        name: "PublicCategory",
        params: { categoryId: categoryId.value },
        query,
    });
};

// Watch for dropdown changes
watch(selectedBrand, () => {
    updateQueryParams();
});

// Watch for search changes
watch(searchQuery, () => {
    // Search doesn't change URL, just filters locally
});

const openProductModal = (product) => {
    selectedProduct.value = product;
    showProductModal.value = true;
};

const closeProductModal = () => {
    showProductModal.value = false;
    selectedProduct.value = null;
};

const handleAddToCart = ({ product, quantity }) => {
    for (let i = 0; i < quantity; i++) {
        addToCartStore(product);
    }
};

const addToCart = (product) => {
    addToCartStore(product);
};

// ========== DATA FETCHING ==========
const fetchData = async () => {
    try {
        const [categoriesRes, productsRes, brandsRes] = await Promise.all([
            publicAxios.get("/categories"),
            publicAxios.get("/products"),
            publicAxios.get("/brands"),
        ]);

        categories.value = categoriesRes.data.data || categoriesRes.data || [];
        products.value = productsRes.data.data || productsRes.data || [];
        brands.value = brandsRes.data.data || brandsRes.data || [];

        // After data loads, apply brand filter from URL
        initializeBrandFilter();
    } catch (error) {
        console.error("Failed to fetch category data:", error);
    }
};

// ========== LIFECYCLE ==========
onMounted(() => {
    fetchData();
});

// Watch for route query changes (back button, URL changes)
watch(
    () => route.query,
    () => {
        initializeBrandFilter();
    },
);
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap");

:root {
    --ink: #0b0f17;
    --ink-soft: #1e293b;
    --orange: #ff5a1f;
    --orange-dark: #e0440c;
    --orange-tint: rgba(255, 90, 31, 0.1);
    --paper: #f7f8fa;
    --surface: #ffffff;
    --steel: #545b70;
    --steel-mute: #8a90a3;
    --line: #e2e5ea;
    --teal: #00c2a8;
}

/* Breadcrumb */
.breadcrumb {
    display: flex;
    align-items: center;
    font-size: 13px;
    color: var(--steel);
}

.breadcrumb-link {
    color: var(--steel);
    text-decoration: none;
    transition: color 0.2s ease;
}

.breadcrumb-link:hover {
    color: var(--orange);
}

.breadcrumb-current {
    font-weight: 600;
    color: var(--ink);
}

/* Page Header */
.page-title {
    font-family: "Space Grotesk", sans-serif;
    font-size: clamp(1.8rem, 3vw, 2.4rem);
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -0.5px;
}

.page-subtitle {
    color: var(--steel);
    font-size: 14.5px;
}

/* Filters */
.filter-select {
    background: var(--surface);
}

.filter-select :deep(.v-field) {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 8px;
}

/* Products Grid */
.products-grid {
    margin-bottom: 40px;
}

.product-card {
    border-radius: 14px !important;
    overflow: hidden;
    background: var(--surface) !important;
    border: 1px solid var(--line);
    transition:
        transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.28s ease,
        border-color 0.28s ease;
    cursor: pointer;
    height: 100%;
}

.product-card:hover {
    transform: translateY(-6px);
    border-color: var(--orange);
    box-shadow: 0 20px 40px -8px rgba(11, 15, 23, 0.16) !important;
}

.product-card:hover .product-actions {
    opacity: 1;
    transform: translateY(0);
}

.product-image-wrapper {
    position: relative;
    background: var(--paper);
}

.product-image {
    aspect-ratio: 1;
}

.product-actions {
    position: absolute;
    top: 10px;
    right: 10px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    opacity: 0;
    transform: translateY(-8px);
    transition: all 0.25s ease;
}

.action-btn {
    background: #ffffff !important;
    color: var(--ink) !important;
    border-radius: 8px !important;
    box-shadow: 0 2px 10px rgba(11, 15, 23, 0.15) !important;
}

.action-btn:hover {
    background: var(--orange) !important;
    color: #ffffff !important;
}

.discount-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    background: var(--orange);
    color: #ffffff;
    font-size: 10.5px;
    font-weight: 700;
    font-family: "JetBrains Mono", monospace;
    padding: 4px 9px;
    border-radius: 5px;
    z-index: 1;
}

.brand-tag {
    text-transform: uppercase;
    letter-spacing: 0.6px;
    font-size: 10.5px;
    color: var(--teal);
    font-weight: 700;
    margin-bottom: 4px;
    font-family: "JetBrains Mono", monospace;
}

.product-name {
    font-family: "Space Grotesk", sans-serif;
    font-size: 14.5px;
    font-weight: 600;
    color: var(--ink);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
    min-height: 40px;
    margin-bottom: 8px;
}

.price-strip {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px dashed var(--line);
    font-family: "JetBrains Mono", monospace;
}

.price-current {
    font-size: 15.5px;
    font-weight: 600;
    color: var(--ink);
}

.price-original {
    font-size: 12px;
    color: var(--steel-mute);
    text-decoration: line-through;
}

.cart-btn {
    background: var(--ink) !important;
    color: #ffffff !important;
    border-radius: 6px !important;
}

.cart-btn:hover {
    background: var(--orange) !important;
}

/* No Results */
.no-results-icon {
    color: var(--steel-mute);
}

@media (max-width: 960px) {
    .page-title {
        font-size: 1.8rem;
    }
}
</style>