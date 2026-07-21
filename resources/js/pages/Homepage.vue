<!-- Homepage.vue -->
<template>
    <HomepageLayout>
        <section class="hero-section">
            <div class="hero-grid-lines" aria-hidden="true"></div>
            <v-container>
                <v-carousel
                    cycle
                    height="500"
                    hide-delimiter-background
                    show-arrows="hover"
                    interval="6500"
                    class="hero-carousel"
                >
                    <v-carousel-item
                        v-for="banner in heroSlides"
                        :key="banner.id"
                    >
                        <v-row align="center" class="fill-height hero-row">
                            <v-col cols="12" md="6" class="hero-copy-col">
                                <span class="hero-badge">{{ banner.tag }}</span>
                                <h1 class="hero-title">{{ banner.title }}</h1>
                                <p class="hero-desc">
                                    {{ banner.description }}
                                </p>
                                <div class="spec-ticker" aria-hidden="true">
                                    <v-icon size="14" class="mr-2"
                                        >mdi-chip</v-icon
                                    >
                                    <span class="spec-ticker-text">{{
                                        currentSpecLine
                                    }}</span>
                                    <span class="spec-cursor">▍</span>
                                </div>
                                <div class="mt-7 d-flex flex-wrap ga-3">
                                    <v-btn
                                        size="large"
                                        to="/products"
                                        class="hero-btn hero-btn-primary text-none"
                                    >
                                        Shop Now
                                        <v-icon end size="16"
                                            >mdi-arrow-right</v-icon
                                        >
                                    </v-btn>
                                    <v-btn
                                        variant="outlined"
                                        size="large"
                                        to="/contents"
                                        class="hero-btn hero-btn-ghost text-none"
                                        >Learn More</v-btn
                                    >
                                </div>
                            </v-col>
                            <v-col cols="12" md="6" class="hero-image-col">
                                <div class="hero-image-frame">
                                    <div class="hero-image-corner tl"></div>
                                    <div class="hero-image-corner br"></div>
                                    <v-img
                                        :src="banner.image"
                                        cover
                                        class="hero-image"
                                    />
                                </div>
                            </v-col>
                        </v-row>
                    </v-carousel-item>
                </v-carousel>
            </v-container>
        </section>

        <!-- Brand Strip -->
        <section v-if="brands.length" class="brand-strip">
            <v-container>
                <div class="brand-strip-eyebrow">Authorized retailer for</div>
                <div class="brand-strip-row">
                    <span
                        v-for="brand in brands.slice(0, 6)"
                        :key="brand.id"
                        class="brand-strip-name"
                        >{{ brand.name }}</span
                    >
                </div>
            </v-container>
        </section>

        <!-- Category Tiles -->
        <section class="categories-section">
            <v-container>
                <div class="section-eyebrow">Browse</div>
                <h2 class="section-title mb-8">Shop by category</h2>
                <div class="category-tile-row">
                    <router-link
                        v-for="category in categories"
                        :key="category.id"
                        :to="`/products?category=${category.id}`"
                        class="category-tile-item text-decoration-none"
                    >
                        <div class="category-tile">
                            <v-icon size="26">{{
                                categoryIcon(category.name)
                            }}</v-icon>
                        </div>
                        <span class="category-tile-label">{{
                            category.name
                        }}</span>
                    </router-link>
                </div>
            </v-container>
        </section>

        <!-- Flash Sale -->
        <section v-if="dealProducts.length" class="flash-sale-section">
            <v-container>
                <v-row align="center">
                    <v-col cols="12" md="5" class="flash-copy-col">
                        <span class="flash-tag"
                            ><v-icon size="14" class="mr-1">mdi-flash</v-icon>
                            Flash Sale</span
                        >
                        <div class="flash-timer">
                            <div
                                v-for="(unit, i) in timerUnits"
                                :key="i"
                                class="flash-timer-unit"
                            >
                                <span class="flash-timer-value">{{
                                    unit
                                }}</span>
                                <span class="flash-timer-label">{{
                                    timerLabels[i]
                                }}</span>
                            </div>
                        </div>
                        <h2 class="flash-title">Hot deals on graphics cards</h2>
                        <p class="flash-desc">
                            Unbeatable prices on the world's most powerful GPUs.
                            Limited stock, limited time.
                        </p>
                        <v-btn
                            to="/products"
                            variant="flat"
                            size="large"
                            class="flash-btn text-none"
                            >Shop the Deals
                            <v-icon end size="16">mdi-flash</v-icon></v-btn
                        >
                    </v-col>
                    <v-col cols="12" md="7" class="flash-slide-col">
                        <!-- Slider nav arrows -->
                        <button
                            type="button"
                            class="flash-nav flash-nav-prev"
                            :disabled="!canScrollPrev"
                            @click="scrollDeals(-1)"
                            aria-label="Previous deals"
                        >
                            <v-icon size="18">mdi-chevron-left</v-icon>
                        </button>
                        <button
                            type="button"
                            class="flash-nav flash-nav-next"
                            :disabled="!canScrollNext"
                            @click="scrollDeals(1)"
                            aria-label="Next deals"
                        >
                            <v-icon size="18">mdi-chevron-right</v-icon>
                        </button>

                        <div
                            ref="dealsTrack"
                            class="flash-slide-track"
                            @scroll="updateDealsScrollState"
                        >
                            <v-card
                                v-for="product in dealProducts"
                                :key="product.id"
                                class="deal-card deal-slide-item"
                                variant="flat"
                                :to="`/product/${product.id}`"
                                @click="openProductModal(product)"
                            >
                                <span class="deal-badge"
                                    >−{{ discountPct(product) }}%</span
                                >
                                <v-img
                                    :src="
                                        product.image
                                            ? `/product/${product.image}`
                                            : '/logo.jpg'
                                    "
                                    height="150"
                                    contain
                                    class="deal-image"
                                />
                                <v-card-text class="pt-2">
                                    <h4 class="deal-name">
                                        {{ product.name }}
                                    </h4>
                                    <div class="deal-price-row">
                                        <span class="deal-price-current"
                                            >${{
                                                parseFloat(
                                                    product.price || 0,
                                                ).toFixed(2)
                                            }}</span
                                        >
                                        <span
                                            v-if="product.original_price"
                                            class="deal-price-original"
                                            >${{
                                                parseFloat(
                                                    product.original_price,
                                                ).toFixed(2)
                                            }}</span
                                        >
                                    </div>
                                </v-card-text>
                            </v-card>
                        </div>
                    </v-col>
                </v-row>
            </v-container>
        </section>

        <!-- Best Selling Products -->
        <section
            v-for="category in productsByCategory"
            :key="category.id"
            class="py-16 featured-section"
        >
            <v-container v-if="category.products.length">
                <div
                    class="d-flex justify-space-between align-center mb-8 brandborder"
                >
                    <div>
                        <h3 class="section-title section-titlep mb-0">
                            {{ category.name }}
                        </h3>
                    </div>
                    <v-btn
                        variant="text"
                        :to="`/products?category=${category.id}`"
                        class="text-none"
                        >View All <v-icon end>mdi-arrow-right</v-icon></v-btn
                    >
                </div>
                <v-row>
                    <v-col
                        v-for="product in category.products"
                        :key="product.id"
                        cols="12"
                        sm="6"
                        md="3"
                    >
                        <v-card
                            class="product-card"
                            variant="flat"
                            :to="`/product/${product.id}`"
                            @click="openProductModal(product)"
                        >
                            <div class="product-image-wrapper">
                                <v-img
                                    :src="
                                        product.image
                                            ? `/product/${product.image}`
                                            : '/logo.jpg'
                                    "
                                    height="180"
                                    cover
                                    class="product-image"
                                >
                                    <template #placeholder
                                        ><v-row
                                            class="fill-height"
                                            align="center"
                                            justify="center"
                                            ><v-progress-circular
                                                indeterminate
                                                size="22" /></v-row
                                    ></template>
                                </v-img>
                                <div class="product-actions">
                                    <v-btn
                                        icon
                                        size="small"
                                        class="action-btn"
                                        @click.stop="openProductModal(product)"
                                        ><v-icon size="16"
                                            >mdi-eye-outline</v-icon
                                        ></v-btn
                                    >
                                    <v-btn
                                        icon
                                        size="small"
                                        class="action-btn"
                                        @click.stop="addToCart(product)"
                                        ><v-icon size="16"
                                            >mdi-cart-outline</v-icon
                                        ></v-btn
                                    >
                                </div>
                            </div>
                            <v-card-text class="pb-3">
                                <p class="category-tag">
                                    {{ product.category?.name }}
                                </p>
                                <h3 class="product-name">{{ product.name }}</h3>
                                <div class="price-strip">
                                    <span class="price-strip-current"
                                        >${{
                                            parseFloat(
                                                product.price || 0,
                                            ).toFixed(2)
                                        }}</span
                                    >
                                    <span
                                        v-if="product.original_price"
                                        class="price-strip-original"
                                        >${{
                                            parseFloat(
                                                product.original_price,
                                            ).toFixed(2)
                                        }}</span
                                    >
                                    <v-spacer />
                                    <v-btn
                                        icon
                                        variant="flat"
                                        size="x-small"
                                        class="cart-add-btn"
                                        @click.prevent="addToCart(product)"
                                        ><v-icon size="16"
                                            >mdi-plus</v-icon
                                        ></v-btn
                                    >
                                </div>
                            </v-card-text>
                        </v-card>
                    </v-col>
                </v-row>
            </v-container>
        </section>

        <!-- Latest Blog Posts -->
        <section v-if="recentContents.length" class="py-16 blog-section">
            <v-container>
                <div class="section-head mb-10 text-center mx-auto">
                    <div class="section-eyebrow">From the team</div>
                    <h2 class="section-title">Latest news &amp; guides</h2>
                    <p class="section-sub">
                        Build guides, comparisons, and updates from the PNY
                        Computer team.
                    </p>
                </div>
                <v-row>
                    <v-col
                        v-for="content in recentContents"
                        :key="content.id"
                        cols="12"
                        md="4"
                    >
                        <v-card
                            class="blog-card"
                            variant="flat"
                            :to="`/content/${content.id}`"
                        >
                            <v-img
                                v-if="content.image"
                                :src="`/content/${content.image}`"
                                height="190"
                                cover
                                class="blog-image"
                            />
                            <div v-else class="blog-placeholder">
                                <v-icon size="36"
                                    >mdi-file-document-outline</v-icon
                                >
                            </div>
                            <v-card-text>
                                <span class="blog-date">{{
                                    formatDate(content.created_at)
                                }}</span>
                                <h3 class="blog-title">{{ content.title }}</h3>
                                <p class="blog-excerpt">
                                    {{ truncate(content.description, 100) }}
                                </p>
                                <span class="read-more-btn"
                                    >Read article
                                    <v-icon end size="14"
                                        >mdi-arrow-right</v-icon
                                    ></span
                                >
                            </v-card-text>
                        </v-card>
                    </v-col>
                </v-row>
            </v-container>
        </section>

        <!-- Newsletter -->
        <section class="py-16 newsletter-section">
            <div class="newsletter-grid-lines" aria-hidden="true"></div>
            <v-container>
                <v-row justify="center">
                    <v-col cols="12" md="8" lg="6">
                        <div class="text-center">
                            <v-icon size="22" class="newsletter-icon"
                                >mdi-email-fast-outline</v-icon
                            >
                            <h2 class="newsletter-title">
                                Get restock &amp; price-drop alerts
                            </h2>
                            <p class="newsletter-sub">
                                New arrivals and upcoming sales, straight to
                                your inbox.
                            </p>
                            <v-text-field
                                v-model="newsletterEmail"
                                placeholder="you@email.com"
                                variant="outlined"
                                density="comfortable"
                                class="newsletter-input"
                                hide-details
                            >
                                <template v-slot:append>
                                    <v-btn
                                        variant="flat"
                                        class="newsletter-btn text-none"
                                        @click="subscribeNewsletter"
                                        >Subscribe</v-btn
                                    >
                                </template>
                            </v-text-field>
                            <p class="newsletter-fine">
                                By subscribing, you agree to our Privacy Policy.
                            </p>
                        </div>
                    </v-col>
                </v-row>
            </v-container>
        </section>

        <!-- Modal (ដាក់នៅទីនេះ ដើម្បីឱ្យ Layout ទទួលយក Emit របស់វាផងដែរ) -->
        <ProductDetailModal
            v-model="showProductModal"
            :product="selectedProduct"
            @add-to-cart="handleAddToCart"
            @close="closeProductModal"
        />
    </HomepageLayout>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, computed, watch, nextTick } from "vue";
import { useRouter } from "vue-router";
import axios from "axios";
import ProductDetailModal from "./ProductDetailModal.vue";
import HomepageLayout from "../layout/HomepageLayout.vue";
import { useCart } from "../stores/useCart";

const router = useRouter();

// ប្រើ Axios ដើម្បីទាញទិន្នន័យដោយខ្លួនឯង
const publicAxios = axios.create({
    baseURL: window.location.origin,
    headers: { Accept: "application/json" },
});

const { addToCart } = useCart();
// State
const categories = ref([]);
const products = ref([]);
const brands = ref([]);
const banners = ref([]);
const contents = ref([]);
const categoryBrands = ref([]);
const isAuthenticated = ref(false);

const newsletterEmail = ref("");
const showProductModal = ref(false);
const selectedProduct = ref(null);

// Flash sale slider
const dealsTrack = ref(null);
const canScrollPrev = ref(false);
const canScrollNext = ref(false);

const updateDealsScrollState = () => {
    const el = dealsTrack.value;
    if (!el) return;
    canScrollPrev.value = el.scrollLeft > 4;
    canScrollNext.value =
        el.scrollLeft + el.clientWidth < el.scrollWidth - 4;
};

const scrollDeals = (direction) => {
    const el = dealsTrack.value;
    if (!el) return;
    const card = el.querySelector(".deal-slide-item");
    const step = card ? card.offsetWidth + 16 : 260;
    el.scrollBy({ left: direction * step, behavior: "smooth" });
};

// Countdown timer (flash sale)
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

// Signature spec ticker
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

// Computed Properties (ប្រើ refs ជំនួស props)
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
                "Genuine components, competitive prices, and local support for gamers...",
            image: b.image ? `/banner/${b.image}` : "/logo.jpg",
        }));
    }
    return [
        {
            id: "default",
            tag: "New Arrival",
            title: "Power Through Every Build",
            description: "Genuine components...",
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

// Category Icons Map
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

// Methods
const categoryIcon = (name) => {
    if (!name) return "mdi-shape-outline";
    return categoryIconMap[name.trim().toLowerCase()] || "mdi-shape-outline";
};

const discountPct = (product) => {
    const price = parseFloat(product.price || 0);
    const original = parseFloat(product.original_price || 0);
    if (!original) return 0;
    return Math.round(((original - price) / original) * 100);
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


const handleAddToCart = ({ product, quantity }) => {
    for (let i = 0; i < quantity; i++) {
        addToCart(product);
    }
};

// Modal Logic
const openProductModal = (product) => {
    selectedProduct.value = product;
    showProductModal.value = true;
};

const closeProductModal = () => {
    console.log(showProductModal.value);
    showProductModal.value = false;
    // selectedProduct.value = null;
};

const subscribeNewsletter = () => {
    if (newsletterEmail.value) {
        alert("Thank you for subscribing!");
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

        try {
            const authRes = await publicAxios.get("/api/auth/me");
            isAuthenticated.value = !!authRes.data;
        } catch (authError) {
            isAuthenticated.value = false;
        }
    } catch (e) {
        console.error("Failed to fetch homepage data:", e);
    }
};


onMounted(() => {
    fetchData();
    timerHandle = setInterval(() => {
        now.value = Date.now();
    }, 1000);
    specHandle = setInterval(() => {
        specIndex.value = (specIndex.value + 1) % specLines.length;
    }, 2600);
    window.addEventListener("resize", updateDealsScrollState);
});

watch(dealProducts, () => {
    nextTick(updateDealsScrollState);
});

onBeforeUnmount(() => {
    if (timerHandle) clearInterval(timerHandle);
    if (specHandle) clearInterval(specHandle);
    window.removeEventListener("resize", updateDealsScrollState);
});
</script>

<style scoped>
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

/* 
   យកតែ CSS របស់ Content នៅទីនេះ 
   (ដោយសារនៅក្នុង Layout មាន CSS ដើមរបស់ Header, Footer, Drawer, Snackbar រួចហើយ) 
*/

/* Hero */
.hero-section {
    background: var(--ink);
    padding: 30px 0 10px;
    position: relative;
    overflow: hidden;
}
.hero-grid-lines {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
    background-size: 44px 44px;
    pointer-events: none;
    mask-image: radial-gradient(ellipse at 30% 40%, black 0%, transparent 70%);
}
.hero-carousel :deep(.v-window) {
    height: 100%;
}
.hero-row {
    padding: 0 8px;
    position: relative;
    z-index: 1;
}
.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--orange-tint);
    color: var(--orange);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    font-family: "JetBrains Mono", monospace;
    padding: 7px 14px;
    border-radius: 100px;
    border: 1px solid rgba(255, 90, 31, 0.35);
    margin-bottom: 22px;
}
.hero-badge::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--orange);
    flex-shrink: 0;
    animation: dotPulse 1.8s ease-in-out infinite;
}
@keyframes dotPulse {
    0%,
    100% {
        opacity: 1;
    }
    50% {
        opacity: 0.35;
    }
}
.hero-title {
    font-size: clamp(2rem, 3.6vw, 2.9rem);
    font-weight: 700;
    line-height: 1.12;
    color: #ffffff;
    letter-spacing: -0.8px;
}
.hero-desc {
    font-size: 1rem;
    line-height: 1.65;
    color: rgba(255, 255, 255, 0.6);
    margin-top: 16px;
    max-width: 440px;
}
.spec-ticker {
    display: inline-flex;
    align-items: center;
    margin-top: 26px;
    padding: 10px 16px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-left: 2px solid var(--teal);
    border-radius: 6px;
    color: rgba(255, 255, 255, 0.75);
}
.spec-ticker-text {
    font-family: "JetBrains Mono", monospace;
    font-size: 12.5px;
    letter-spacing: 0.2px;
}
.spec-cursor {
    color: var(--teal);
    margin-left: 3px;
    animation: cursorBlink 1s steps(1) infinite;
}
@keyframes cursorBlink {
    0%,
    50% {
        opacity: 1;
    }
    50.01%,
    100% {
        opacity: 0;
    }
}
.hero-btn {
    letter-spacing: 0;
    font-weight: 600;
    border-radius: 8px;
    padding: 0 26px !important;
}
.hero-btn-primary {
    background: var(--orange) !important;
    color: #ffffff !important;
    box-shadow: 0 10px 24px rgba(255, 90, 31, 0.3);
}
.hero-btn-primary:hover {
    background: var(--orange-dark) !important;
    transform: translateY(-2px);
}
.hero-btn-ghost {
    color: #ffffff !important;
    border: 1.5px solid rgba(255, 255, 255, 0.3) !important;
    background: transparent !important;
}
.hero-image-col {
    display: flex;
    justify-content: center;
    position: relative;
    z-index: 1;
}
.hero-image-frame {
    width: 100%;
    max-width: 440px;
    border-radius: 16px;
    overflow: hidden;
    background: #232b3d;
    position: relative;
    box-shadow: 0 30px 70px -20px rgba(0, 0, 0, 0.6);
}
.hero-image-corner {
    position: absolute;
    width: 22px;
    height: 22px;
    border-color: var(--teal);
    z-index: 2;
    pointer-events: none;
}
.hero-image-corner.tl {
    top: 10px;
    left: 10px;
    border-top: 2px solid var(--teal);
    border-left: 2px solid var(--teal);
}
.hero-image-corner.br {
    bottom: 10px;
    right: 10px;
    border-bottom: 2px solid var(--teal);
    border-right: 2px solid var(--teal);
}
.hero-image {
    aspect-ratio: 4 / 3;
}

/* Brand Strip */
.brand-strip {
    background: var(--surface);
    border-bottom: 1px solid var(--line);
    padding: 22px 0;
}
.brand-strip-eyebrow {
    font-family: "JetBrains Mono", monospace;
    font-size: 10.5px;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--steel-mute);
    text-align: center;
    margin-bottom: 14px;
}
.brand-strip-row {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}
.brand-strip-name {
    font-size: 15px;
    font-weight: 700;
    letter-spacing: 1.5px;
    color: var(--steel-mute);
    text-transform: uppercase;
}

/* Sections Header */
.section-eyebrow {
    font-family: "JetBrains Mono", monospace;
    font-size: 11px;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--orange-dark);
    margin-bottom: 8px;
}
.section-title {
    font: 1.5em sans-serif;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -0.4px;
}
.brandborder {
    border-bottom: 2px solid var(--orange);
}
.brandborder:hover {
    color: var(--orange);
}
.section-sub {
    color: var(--steel);
    font-size: 15px;
    margin-top: 8px;
    max-width: 460px;
}

/* Categories */
.categories-section {
    background: var(--surface);
    padding: 46px 0;
}
.category-tile-row {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
}
.category-tile-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    flex: 1 1 120px;
}
.category-tile {
    width: 80px;
    height: 72px;
    clip-path: polygon(25% 0%, 75% 0%, 100% 50%, 75% 100%, 25% 100%, 0% 50%);
    background: var(--paper);
    border: 1px solid var(--line);
    color: var(--ink-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.category-tile-item:hover .category-tile {
    background: var(--ink);
    color: var(--orange);
    transform: translateY(-4px);
}
.category-tile-label {
    font-size: 13.5px;
    font-weight: 600;
    color: var(--ink);
    transition: color 0.2s ease;
}
.category-tile-item:hover .category-tile-label {
    color: var(--orange-dark);
}

/* Flash Sale */
.flash-sale-section {
    background: var(--ink);
    padding: 56px 0;
    position: relative;
    overflow: hidden;
}
.flash-sale-section::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image: radial-gradient(
        circle at 1px 1px,
        rgba(255, 255, 255, 0.05) 1px,
        transparent 0
    );
    background-size: 22px 22px;
    pointer-events: none;
}
.flash-sale-section .v-container {
    position: relative;
    z-index: 1;
}
.flash-copy-col {
    padding-right: 28px;
}
.flash-tag {
    display: inline-flex;
    align-items: center;
    background: var(--orange);
    color: #ffffff;
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    padding: 6px 14px;
    border-radius: 100px;
    margin-bottom: 18px;
}
.flash-timer {
    display: flex;
    gap: 10px;
    margin-bottom: 24px;
}
.flash-timer-unit {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.1);
    color: #ffffff;
    padding: 10px 14px;
    border-radius: 8px;
    min-width: 56px;
}
.flash-timer-value {
    font-family: "JetBrains Mono", monospace;
    font-weight: 600;
    font-size: 19px;
    letter-spacing: 0.5px;
    font-variant-numeric: tabular-nums;
}
.flash-timer-label {
    font-size: 9.5px;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.45);
}
.flash-title {
    font-size: clamp(1.6rem, 2.6vw, 2.1rem);
    font-weight: 700;
    color: #ffffff;
    line-height: 1.2;
    margin-bottom: 14px;
}
.flash-desc {
    color: rgba(255, 255, 255, 0.55);
    font-size: 14.5px;
    line-height: 1.6;
    margin-bottom: 24px;
    max-width: 420px;
}
.flash-btn {
    background: var(--orange) !important;
    color: #ffffff !important;
    border-radius: 8px;
    font-weight: 600;
    padding: 0 26px !important;
}
.flash-btn:hover {
    background: var(--orange-dark) !important;
}
.deal-card {
    position: relative;
    border-radius: 14px !important;
    background: #ffffff !important;
    overflow: hidden;
    height: 100%;
    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease;
}
.deal-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 22px 44px rgba(0, 0, 0, 0.4) !important;
}

/* Flash sale slider */
.flash-slide-col {
    position: relative;
}
.flash-slide-track {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    padding: 4px 4px 12px;
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.flash-slide-track::-webkit-scrollbar {
    display: none;
}
.deal-slide-item {
    flex: 0 0 auto;
    width: 220px;
    scroll-snap-align: start;
}
.flash-nav {
    position: absolute;
    top: -52px;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 1px solid rgba(255, 255, 255, 0.25);
    background: rgba(255, 255, 255, 0.08);
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    z-index: 2;
}
.flash-nav:hover:not(:disabled) {
    background: var(--orange);
    border-color: var(--orange);
}
.flash-nav:disabled {
    opacity: 0.3;
    cursor: not-allowed;
}
.flash-nav-prev {
    right: 46px;
}
.flash-nav-next {
    right: 4px;
}

@media (max-width: 600px) {
    .deal-slide-item {
        width: 160px;
    }
    .flash-nav {
        top: -46px;
    }
}

.deal-badge {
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
.deal-image {
    background: var(--paper);
    padding: 12px;
}
.deal-name {
    font-size: 14px;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 6px;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.deal-price-row {
    display: flex;
    align-items: baseline;
    gap: 8px;
    font-family: "JetBrains Mono", monospace;
}
.deal-price-current {
    font-size: 15.5px;
    font-weight: 600;
    color: var(--orange-dark);
}
.deal-price-original {
    font-size: 12px;
    color: var(--steel-mute);
    text-decoration: line-through;
}

/* Featured Products */
.featured-section {
    background: var(--paper);
}
.product-card {
    flex: 0 0 260px;
    scroll-snap-align: start;
    border-radius: 14px !important;
    overflow: hidden;
    background: var(--surface) !important;
    border: 1px solid var(--line);
    transition:
        transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
        box-shadow 0.28s ease,
        border-color 0.28s ease;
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
.category-tag {
    text-transform: uppercase;
    letter-spacing: 0.6px;
    font-size: 10.5px;
    color: var(--teal);
    font-weight: 700;
    margin-bottom: 4px;
}
.product-name {
    font-size: 14.5px;
    font-weight: 600;
    color: var(--ink);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
    min-height: 40px;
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
.price-strip-current {
    font-size: 15.5px;
    font-weight: 600;
    color: var(--ink);
}
.price-strip-original {
    font-size: 12px;
    color: var(--steel-mute);
    text-decoration: line-through;
}
.cart-add-btn {
    background: var(--ink) !important;
    color: #ffffff !important;
    border-radius: 6px !important;
}
.cart-add-btn:hover {
    background: var(--orange) !important;
}

/* Blog */
.blog-section {
    background: var(--surface);
}
.blog-card {
    border-radius: 12px !important;
    overflow: hidden;
    background: var(--surface) !important;
    border: 1px solid var(--line);
    transition: all 0.25s ease;
}
.blog-card:hover {
    transform: translateY(-4px);
    border-color: var(--ink);
    box-shadow: 0 16px 32px rgba(11, 15, 23, 0.08) !important;
}
.blog-placeholder {
    height: 190px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--paper);
    color: var(--steel-mute);
}
.blog-date {
    font-family: "JetBrains Mono", monospace;
    font-size: 11px;
    letter-spacing: 0.3px;
    color: var(--orange-dark);
    display: block;
    margin-bottom: 8px;
}
.blog-title {
    font-size: 15.5px;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 8px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.blog-excerpt {
    font-size: 13px;
    color: var(--steel);
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.read-more-btn {
    display: inline-flex;
    align-items: center;
    color: var(--ink);
    font-size: 13px;
    font-weight: 600;
    margin-top: 12px;
}

/* Newsletter */
.newsletter-section {
    background: var(--ink-soft);
    position: relative;
    overflow: hidden;
}
.newsletter-grid-lines {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
    background-size: 40px 40px;
    pointer-events: none;
}
.newsletter-section .v-container {
    position: relative;
    z-index: 1;
}
.newsletter-icon {
    color: var(--teal);
    margin-bottom: 12px;
}
.newsletter-title {
    font-size: clamp(1.5rem, 2.4vw, 2rem);
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 10px;
}
.newsletter-sub {
    color: rgba(255, 255, 255, 0.6);
    margin-bottom: 28px;
}
.newsletter-input {
    max-width: 480px;
    margin: 0 auto;
}
.newsletter-input :deep(.v-field) {
    background: rgba(255, 255, 255, 0.07);
    border-radius: 10px;
}
.newsletter-input :deep(input) {
    color: #ffffff;
    font-family: "JetBrains Mono", monospace;
    font-size: 13.5px;
}
.newsletter-btn {
    background: var(--orange) !important;
    color: #ffffff !important;
    border-radius: 8px;
}
.newsletter-btn:hover {
    background: var(--orange-dark) !important;
}
.newsletter-fine {
    font-size: 12px;
    color: rgba(255, 255, 255, 0.35);
    margin-top: 14px;
}

@media (max-width: 960px) {
    .hero-copy-col {
        text-align: center;
    }
    .hero-desc {
        margin-left: auto;
        margin-right: auto;
    }
    .spec-ticker {
        margin-left: auto;
        margin-right: auto;
    }
    .hero-row .v-row,
    .hero-row {
        justify-content: center;
    }
    .flash-copy-col {
        padding-right: 0;
        text-align: center;
        margin-bottom: 24px;
    }
    .flash-timer,
    .flash-tag {
        justify-content: center;
        display: flex;
    }
    .category-tile-row {
        justify-content: center;
    }
    .section-head {
        text-align: center;
        margin-left: auto;
        margin-right: auto;
    }
}
</style>