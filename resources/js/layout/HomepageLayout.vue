<!-- Complete HomepageLayout.vue with Brand Menu Filtering -->
<!-- FOCUS: Desktop Menu Section -->

<template>
    <v-app class="shop-app">
        <!-- Header / Navigation -->
        <v-app-bar
            elevation="0"
            color="transparent"
            height="80"
            class="header-nav"
        >
            <v-container class="d-flex align-center py-0">
                <!-- Logo -->
                <router-link
                    to="/"
                    class="d-flex align-center text-decoration-none logo-wrap"
                >
                    <v-img
                        :src="'/logo.jpg'"
                        max-height="36"
                        max-width="120"
                        contain
                        class="logo-img"
                    />
                </router-link>

                <v-spacer />

                <!-- Desktop Menu - UPDATED FOR BRAND CLICKING -->
                <div class="desktop-menu-wrapper d-none d-md-block">
                    <nav class="desktop-menu">
                        <v-menu
                            v-for="category in categories"
                            :key="category.id"
                            open-on-hover
                            :close-on-content-click="false"
                        >
                            <template #activator="{ props }">
                                <v-btn
                                    variant="text"
                                    v-bind="props"
                                    class="text-none menu-item"
                                >
                                    {{ category.name }}
                                    <v-icon size="14" class="ml-1">
                                        mdi-chevron-down
                                    </v-icon>
                                </v-btn>
                            </template>

                            <v-list density="compact" min-width="220">
                                <!-- BRANDS FOR THIS CATEGORY -->
                                <v-list-item
                                    v-for="brand in getBrandsForCategory(
                                        category.id,
                                    )"
                                    :key="brand.id"
                                    :to="`/category/${category.id}?brand=${brand.id}`"
                                    class="brand-menu-item"
                                >
                                    <v-list-item-title>
                                        {{ brand.name }}
                                    </v-list-item-title>
                                </v-list-item>

                                <v-divider />

                                <!-- VIEW ALL PRODUCTS IN CATEGORY -->
                                <v-list-item
                                    :to="`/category/${category.id}`"
                                    class="view-all-menu-item"
                                >
                                    <v-list-item-title>
                                        View All
                                    </v-list-item-title>
                                </v-list-item>
                            </v-list>
                        </v-menu>

                        <!-- Promotions -->
                        <v-btn
                            variant="text"
                            to="/discounted"
                            class="text-none menu-item menu-item-promo"
                        >
                            Promotions
                        </v-btn>

                        <!-- Blog -->
                        <v-btn
                            variant="text"
                            to="/contents"
                            class="text-none menu-item"
                        >
                            Blog
                        </v-btn>

                        <!-- About -->
                        <v-btn
                            variant="text"
                            to="/about"
                            class="text-none menu-item"
                        >
                            About
                        </v-btn>
                    </nav>
                </div>

                <v-spacer />

                <!-- Search -->
                <div class="d-none d-md-flex align-center search-inline mr-3">
                    <v-icon size="17" class="search-inline-icon"
                        >mdi-magnify</v-icon
                    >
                    <input
                        v-model="searchQuery"
                        class="search-inline-input"
                        placeholder="Search GPUs, CPUs, laptops…"
                        @keyup.enter="search"
                    />
                    <span class="search-kbd"></span>
                </div>

                <!-- Icons & Cart -->
                <div class="d-flex align-center ga-1">
                    <v-btn
                        icon
                        variant="text"
                        class="icon-btn d-md-none"
                        @click="showSearch = true"
                    >
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                    <router-link to="/cart" class="cart-link-btn">
                        <v-icon class="cart-icon">mdi-cart-outline</v-icon>
                        <v-badge
                            v-if="cartCount > 0"
                            :content="cartCount"
                            color="var(--orange)"
                            floating
                            class="cart-badge"
                        />
                    </router-link>
                    <!-- Mobile Menu Button -->
                    <v-btn
                        icon
                        variant="text"
                        class="d-md-none icon-btn"
                        @click="drawer = true"
                    >
                        <v-icon>mdi-menu</v-icon>
                    </v-btn>
                </div>
            </v-container>
        </v-app-bar>

        <!-- Main Content -->
        <v-main class="main-content">
            <slot />
        </v-main>

        <!-- Footer -->
        <v-footer class="py-16 footer-section">
            <v-container>
                <v-row>
                    <v-col cols="12" md="4" class="mb-8 mb-md-0">
                        <router-link
                            to="/"
                            class="d-flex align-center text-decoration-none mb-4"
                        >
                            <v-img
                                :src="'/logo.jpg'"
                                max-height="38"
                                max-width="130"
                                contain
                            />
                        </router-link>
                        <p class="footer-desc">
                            Your one-stop shop for computer hardware and
                            accessories — sourced, tested, and stocked.
                        </p>
                        <div class="d-flex ga-2 mt-5">
                            <v-btn
                                icon
                                variant="text"
                                size="small"
                                class="social-btn"
                                ><v-icon size="18">mdi-facebook</v-icon></v-btn
                            >
                            <v-btn
                                icon
                                variant="text"
                                size="small"
                                class="social-btn"
                                ><v-icon size="18">mdi-twitter</v-icon></v-btn
                            >
                            <v-btn
                                icon
                                variant="text"
                                size="small"
                                class="social-btn"
                                ><v-icon size="18">mdi-instagram</v-icon></v-btn
                            >
                            <v-btn
                                icon
                                variant="text"
                                size="small"
                                class="social-btn"
                                ><v-icon size="18">mdi-youtube</v-icon></v-btn
                            >
                        </div>
                    </v-col>
                    <v-col cols="6" md="3">
                        <h4 class="footer-heading">Shop</h4>

                        <v-row dense>
                            <v-col
                                cols="6"
                                v-for="category in categories"
                                :key="category.id"
                            >
                                <router-link
                                    :to="`/category/${category.id}`"
                                    class="footer-link"
                                >
                                    {{ category.name }}
                                </router-link>
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="6" md="3">
                        <h4 class="footer-heading">Contact</h4>
                        <div class="d-flex flex-column ga-3 footer-contact">
                            <p class="d-flex align-start">
                                <v-icon size="16" class="mr-2 mt-1"
                                    >mdi-map-marker-outline</v-icon
                                >123 Store Street, Phnom Penh
                            </p>
                            <p class="d-flex align-center">
                                <v-icon size="16" class="mr-2"
                                    >mdi-email-outline</v-icon
                                >info@pnycomputer.com
                            </p>
                            <p class="d-flex align-center">
                                <v-icon size="16" class="mr-2"
                                    >mdi-phone-outline</v-icon
                                >+855 12 345 678
                            </p>
                        </div>
                    </v-col>
                    <v-col cols="6" md="2">
                        <h4 class="footer-heading">Company</h4>

                        <div class="d-flex flex-column ga-2">
                            <router-link to="/about" class="footer-link">
                                About Us
                            </router-link>

                            <router-link to="/faq" class="footer-link">
                                FAQ
                            </router-link>
                        </div>
                    </v-col>
                </v-row>

                <v-divider class="my-8 footer-divider" />
                <div
                    class="d-flex flex-wrap justify-space-between align-center ga-4"
                >
                    <div class="footer-copyright">
                        &copy; {{ new Date().getFullYear() }} PNY Computer. All
                        rights reserved.
                    </div>
                    <span class="footer-powered"
                        >Powered by Laravel &amp; Vue</span
                    >
                </div>
            </v-container>
        </v-footer>

        <!-- Snackbar -->
        <v-snackbar v-model="snackbar" :timeout="2000" :color="snackbarColor">
            {{ snackbarText }}
            <template v-slot:actions>
                <v-btn variant="text" @click="snackbar = false">Close</v-btn>
            </template>
        </v-snackbar>

        <!-- Product Detail Modal -->
        <ProductDetailModal
            v-model="showProductModal"
            :product="selectedProduct"
            @add-to-cart="handleAddToCart"
            @close="closeProductModal"
        />
    </v-app>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, computed } from "vue";
import { useRouter } from "vue-router";
import axios from "axios";
import ProductDetailModal from "@/pages/ProductDetailModal.vue";
import { useCart } from "../stores/useCart";

const router = useRouter();

const publicAxios = axios.create({
    baseURL: window.location.origin,
    headers: { Accept: "application/json" },
});

const { cartCount, addToCart: addToCartStore } = useCart();

// State
const drawer = ref(false);
const showSearch = ref(false);
const searchQuery = ref("");
const snackbar = ref(false);
const snackbarText = ref("");
const snackbarColor = ref("success");
const newsletterEmail = ref("");
const showProductModal = ref(false);
const selectedProduct = ref(null);

// Data
const categories = ref([]);
const products = ref([]);
const brands = ref([]);
const banners = ref([]);
const contents = ref([]);
const categoryBrands = ref([]);

// Timer
const now = ref(Date.now());
let timerHandle = null;
const saleEndsAt = ref(Date.now() + 1000 * 60 * 60 * 47);

const timerUnits = computed(() => {
    const diff = Math.max(0, saleEndsAt.value - now.value);
    const totalSeconds = Math.floor(diff / 1000);
    const days = Math.floor(totalSeconds / 86400);
    const hours = Math.floor((totalSeconds % 86400) / 3600);
    const minutes = Math.floor((totalSeconds % 3600) / 60);
    const seconds = totalSeconds % 60;
    const pad = (n) => String(n).padStart(2, "0");
    return [pad(days), pad(hours), pad(minutes), pad(seconds)];
});

const timerLabels = ["Days", "Hrs", "Min", "Sec"];

// Spec ticker
const specLines = [
    "RTX 4090 · 24GB GDDR6X · 2.52GHz boost",
    "Ryzen 9 7950X · 16C/32T · 5.7GHz",
    "DDR5-6000 · CL30 · 32GB kit",
    "NVMe Gen4 · 7,300MB/s read",
    "240Hz QHD · 0.5ms response",
];
const specIndex = ref(0);
const currentSpecLine = computed(() => specLines[specIndex.value]);
let specHandle = null;

// Computed
const activeBanners = computed(() =>
    banners.value.filter((b) => b.status === 1 || b.status === true),
);

const heroSlides = computed(() => {
    if (activeBanners.value.length) {
        return activeBanners.value.map((b, i) => ({
            id: b.id,
            tag: i === 0 ? "New Arrival" : "Featured",
            title: b.title || "Power Through Every Build",
            description:
                b.description ||
                "Genuine components, competitive prices, and local support for gamers, creators, and builders across Cambodia.",
            image: b.image ? `/banner/${b.image}` : "/logo.jpg",
        }));
    }
    return [
        {
            id: "default",
            tag: "New Arrival",
            title: "Power Through Every Build",
            description:
                "Genuine components, competitive prices, and local support for gamers, creators, and builders across Cambodia.",
            image: "/logo.jpg",
        },
    ];
});

const dealProducts = computed(() => {
    return products.value.filter(
        (p) =>
            p.original_price &&
            parseFloat(p.original_price) > parseFloat(p.price || 0),
    );
});

const recentContents = computed(() => contents.value.slice(0, 3));

const productsByCategory = computed(() => {
    return categories.value
        .map((category) => ({
            ...category,
            products: products.value.filter(
                (product) => product.category_id === category.id,
            ),
        }))
        .filter((category) => category.products.length > 0);
});

// Methods
const discountPct = (product) => {
    const price = parseFloat(product.price || 0);
    const original = parseFloat(product.original_price || 0);
    if (!original) return 0;
    return Math.round(((original - price) / original) * 100);
};

const categoryIconMap = {
    laptop: "mdi-laptop",
    laptops: "mdi-laptop",
    component: "mdi-memory",
    components: "mdi-memory",
    peripheral: "mdi-mouse",
    peripherals: "mdi-mouse",
    network: "mdi-router-wireless",
    networking: "mdi-router-wireless",
    storage: "mdi-harddisk",
    gaming: "mdi-controller-classic",
};

const categoryIcon = (name) => {
    if (!name) return "mdi-shape-outline";
    const key = name.trim().toLowerCase();
    return categoryIconMap[key] || "mdi-shape-outline";
};

const getBrandsForCategory = (categoryId) => {
    const category = categories.value.find((c) => c.id === categoryId);
    if (category && category.brands && category.brands.length > 0) {
        return category.brands;
    }
    const categoryBrandIds = categoryBrands.value
        .filter((cb) => cb.category_id === categoryId)
        .map((cb) => cb.brand_id);
    return brands.value.filter((b) => categoryBrandIds.includes(b.id));
};

const truncate = (text, length) => {
    if (!text) return "";
    return text.length > length ? text.substring(0, length) + "..." : text;
};

const formatDate = (date) => {
    if (!date) return "";
    return new Date(date).toLocaleDateString("en-US", {
        year: "numeric",
        month: "short",
        day: "numeric",
    });
};

const addToCart = (product) => {
    addToCartStore(product);
    snackbarText.value = `${product.name} added to cart!`;
    snackbarColor.value = "success";
    snackbar.value = true;
};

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
    snackbarText.value = `${quantity} × ${product.name} added to cart!`;
    snackbarColor.value = "success";
    snackbar.value = true;
};

const search = () => {
    if (searchQuery.value) {
        router.push({
            path: "/products",
            query: { search: searchQuery.value },
        });
        showSearch.value = false;
    }
};

const subscribeNewsletter = () => {
    if (newsletterEmail.value) {
        snackbarText.value = "Thank you for subscribing!";
        snackbarColor.value = "success";
        snackbar.value = true;
        newsletterEmail.value = "";
    }
};

// Fetch Data
const fetchData = async () => {
    try {
        const [
            categoriesRes,
            productsRes,
            brandsRes,
            bannersRes,
            contentsRes,
            categoryBrandsRes,
        ] = await Promise.all([
            publicAxios.get("/categories"),
            publicAxios.get("/products"),
            publicAxios.get("/brands"),
            publicAxios.get("/banners"),
            publicAxios.get("/contents"),
            publicAxios.get("/category-brands"),
        ]);

        categories.value = categoriesRes.data.data || categoriesRes.data || [];
        products.value = productsRes.data.data || productsRes.data || [];
        brands.value = brandsRes.data.data || brandsRes.data || [];
        banners.value = bannersRes.data.data || bannersRes.data || [];
        contents.value = contentsRes.data.data || contentsRes.data || [];
        categoryBrands.value =
            categoryBrandsRes.data.data || categoryBrandsRes.data || [];
    } catch (e) {
        console.error("Failed to fetch homepage data:", e);
    }
};

// Lifecycle
onMounted(() => {
    fetchData();
    timerHandle = setInterval(() => {
        now.value = Date.now();
    }, 1000);
    specHandle = setInterval(() => {
        specIndex.value = (specIndex.value + 1) % specLines.length;
    }, 2600);
});

onBeforeUnmount(() => {
    if (timerHandle) clearInterval(timerHandle);
    if (specHandle) clearInterval(specHandle);
});
</script>

<style scoped>
/* (All existing styles remain the same) */
@import url("https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap");

.shop-app {
    --ink: #0b0f17;
    --ink-soft: #1e293b;
    --orange: #ff5a1f;
    --orange-dark: #e0440c;
    --orange-tint: rgba(255, 90, 31, 0.1);
    --teal: #00c2a8;
    --teal-tint: rgba(0, 194, 168, 0.12);
    --paper: #f7f8fa;
    --surface: #ffffff;
    --steel: #545b70;
    --steel-mute: #8a90a3;
    --line: #e2e5ea;

    font-family: "Inter", sans-serif;
    background: var(--paper);
    color: var(--ink);
}

.shop-app :deep(h1),
.shop-app :deep(h2),
.shop-app :deep(h3),
.shop-app :deep(h4) {
    font-family: "Space Grotesk", sans-serif;
}

.mono {
    font-family: "JetBrains Mono", monospace;
}

/* Header */
.header-nav {
    background: rgba(255, 255, 255, 0.92) !important;
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--line);
}

.menu-item {
    color: var(--ink-soft) !important;
    font-size: 14px;
    font-weight: 500;
    transition: color 0.2s ease;
}

.menu-item:hover {
    color: var(--orange) !important;
}

.menu-item-promo {
    color: var(--orange) !important;
    font-weight: 600;
}

/* Brand menu items - ADD STYLING FOR CLICKED STATE */
.brand-menu-item {
    transition: background-color 0.2s ease !important;
}

.brand-menu-item:hover {
    background-color: var(--orange-tint) !important;
}

.brand-menu-item :deep(.v-list-item-title) {
    color: var(--ink-soft);
    font-size: 14px;
}

.view-all-menu-item :deep(.v-list-item-title) {
    color: var(--orange-dark);
    font-weight: 600;
}

.search-inline {
    background: var(--paper);
    border: 1px solid var(--line);
    border-radius: 10px;
    padding: 8px 14px;
}

.search-inline-icon {
    color: var(--steel-mute);
    margin-right: 8px;
}

.search-inline-input {
    border: none;
    outline: none;
    background: transparent;
    font-size: 13.5px;
    width: 100%;
    color: var(--ink);
}

.search-inline-input::placeholder {
    color: var(--steel-mute);
}

.cart-link-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    position: relative;
    color: var(--ink-soft) !important;
    text-decoration: none;
    transition: color 0.2s ease;
}

.cart-link-btn:hover {
    color: var(--orange) !important;
}

.cart-link-btn .cart-icon {
    font-size: 24px;
}

.icon-btn {
    color: var(--ink-soft) !important;
}

.icon-btn:hover {
    color: var(--orange) !important;
}

.cart-badge {
    font-size: 10px;
    background: var(--orange) !important;
}

/* Desktop Menu Wrapper */
.desktop-menu-wrapper {
    overflow-x: auto;
    overflow-y: hidden;
    scrollbar-width: none;
}

.desktop-menu-wrapper::-webkit-scrollbar {
    display: none;
}

.desktop-menu {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: nowrap;
    width: max-content;
    min-width: 100%;
}

/* Footer */
.footer-section {
    background: var(--ink) !important;
}

.footer-desc {
    max-width: 300px;
    line-height: 1.7;
    color: rgba(255, 255, 255, 0.5);
    font-size: 13.5px;
}

.social-btn {
    color: rgba(255, 255, 255, 0.55) !important;
    border: 1px solid rgba(255, 255, 255, 0.15) !important;
    border-radius: 8px !important;
}

.social-btn:hover {
    color: var(--orange) !important;
    border-color: var(--orange) !important;
}

.footer-heading {
    font-size: 12px;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.85);
    font-weight: 700;
    margin-bottom: 18px;
}

.footer-link {
    color: rgba(255, 255, 255, 0.5);
    text-decoration: none;
    transition: color 0.2s ease;
    font-size: 13.5px;
    cursor: pointer;
}

.footer-link:hover {
    color: var(--orange);
}

.footer-contact {
    color: rgba(255, 255, 255, 0.5);
    font-size: 13.5px;
}

.footer-divider {
    border-color: rgba(255, 255, 255, 0.1) !important;
}

.footer-copyright {
    font-size: 12.5px;
    color: rgba(255, 255, 255, 0.35);
}

.footer-powered {
    font-family: "JetBrains Mono", monospace;
    font-size: 11px;
    color: rgba(255, 255, 255, 0.3);
}
</style>