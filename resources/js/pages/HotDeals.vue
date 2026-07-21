<template>
    <div class="light bg-background text-on-background font-body-md">
        <!-- Top Navigation Bar -->
        <header
            class="bg-surface/95 sticky top-0 border-b border-outline-variant/30 backdrop-blur-md shadow-sm z-50"
        >
            <nav
                class="flex justify-between items-center w-full px-margin-desktop max-w-container-max mx-auto h-20"
            >
                <!-- Brand Logo -->
                <div class="flex items-center gap-stack-md">
                    <img
                        alt="PNY Computer Logo"
                        class="h-10 object-contain"
                        src="/logo.jpg"
                    />
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center space-x-gutter">
                    <a
                        class="text-on-surface-variant hover:text-primary transition-colors duration-200 font-label-md text-label-md cursor-pointer"
                        @click="currentPage = 'categories'"
                        >Categories</a
                    >
                    <a
                        class="text-primary border-b-2 border-primary pb-1 font-label-md text-label-md cursor-pointer"
                        @click="currentPage = 'promotions'"
                        >Promotions</a
                    >
                    <a
                        class="text-on-surface-variant hover:text-primary transition-colors duration-200 font-label-md text-label-md cursor-pointer"
                        @click="currentPage = 'support'"
                        >Support</a
                    >
                    <a
                        class="text-on-surface-variant hover:text-primary transition-colors duration-200 font-label-md text-label-md cursor-pointer"
                        @click="currentPage = 'about'"
                        >About Us</a
                    >
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-gutter">
                    <div class="hidden lg:flex relative items-center">
                        <span
                            class="material-symbols-outlined absolute left-3 text-outline"
                            >search</span
                        >
                        <input
                            class="pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent outline-none w-64 transition-all"
                            placeholder="Search tech..."
                            type="text"
                            v-model="searchQuery"
                        />
                    </div>
                    <div class="flex items-center gap-4">
                        <button
                            class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full transition-colors"
                            @click="toggleWishlist"
                        >
                            favorite
                        </button>
                        <button
                            class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full transition-colors relative"
                        >
                            shopping_cart
                            <span
                                v-if="cartCount > 0"
                                class="absolute top-0 right-0 w-4 h-4 bg-secondary text-white text-[10px] flex items-center justify-center rounded-full"
                                >{{ cartCount }}</span
                            >
                        </button>
                        <button
                            class="bg-primary text-white px-6 py-2 rounded-lg font-label-md text-label-md hover:bg-primary-container transition-all active:scale-95"
                            @click="login"
                        >
                            Login
                        </button>
                    </div>
                </div>
            </nav>
        </header>

        <main class="min-h-screen">
            <!-- Hero Promotional Section -->
            <section
                class="relative overflow-hidden bg-on-background py-stack-lg"
            >
                <div
                    class="relative z-10 px-margin-desktop max-w-container-max mx-auto"
                >
                    <div
                        class="flex flex-col md:flex-row items-center gap-stack-lg"
                    >
                        <div class="flex-1 text-center md:text-left">
                            <span
                                class="inline-block bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full font-label-sm text-label-sm uppercase tracking-wider mb-4 countdown-pulse"
                            >
                                Limited Time: Ends in {{ countdown }}
                            </span>
                            <h1
                                class="font-display-lg text-display-lg text-white mb-4"
                            >
                                Hot Deals
                            </h1>
                            <p
                                class="font-body-lg text-body-lg text-surface-variant/80 max-w-xl mb-stack-md"
                            >
                                The tech hub's most aggressive discounts. From
                                high-performance GPUs to professional
                                workstations, save up to 60% on premium PNY
                                hardware.
                            </p>
                            <div
                                class="flex flex-wrap gap-4 justify-center md:justify-start"
                            >
                                <button
                                    class="bg-[#F97316] text-white px-8 py-3 rounded-xl font-headline-sm text-[16px] hover:shadow-lg hover:shadow-orange-500/20 transition-all active:scale-95"
                                    @click="shopAllSales"
                                >
                                    Shop All Sales
                                </button>
                                <button
                                    class="border border-white/30 text-white px-8 py-3 rounded-xl font-label-md text-label-md hover:bg-white/10 transition-all"
                                    @click="viewDailyDrops"
                                >
                                    View Daily Drops
                                </button>
                            </div>
                        </div>

                        <!-- Deal of the Day Card -->
                        <div class="flex-1 w-full max-w-md">
                            <div
                                class="bg-white/10 backdrop-blur-xl border border-white/20 p-stack-md rounded-2xl"
                            >
                                <div
                                    class="flex justify-between items-center mb-4"
                                >
                                    <h3
                                        class="text-white font-headline-sm text-headline-sm"
                                    >
                                        Deal of the Day
                                    </h3>
                                    <span
                                        class="bg-secondary text-white px-2 py-1 rounded text-xs font-bold"
                                        >{{ dealOfDay.discount }}</span
                                    >
                                </div>
                                <div
                                    class="relative aspect-video rounded-lg overflow-hidden bg-surface-container-low mb-4"
                                >
                                    <img
                                        class="w-full h-full object-cover"
                                        :src="dealOfDay.image"
                                        :alt="dealOfDay.name"
                                    />
                                </div>
                                <h4
                                    class="text-white font-label-md text-label-md mb-2"
                                >
                                    {{ dealOfDay.name }}
                                </h4>
                                <div class="flex items-baseline gap-2">
                                    <span
                                        class="text-2xl font-bold text-[#F97316]"
                                        >{{ dealOfDay.salePrice }}</span
                                    >
                                    <span
                                        class="text-surface-variant/50 line-through text-sm"
                                        >{{ dealOfDay.originalPrice }}</span
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Filters & Sorting -->
            <section
                class="sticky top-20 z-40 bg-surface border-b border-outline-variant/30 py-4 shadow-sm"
            >
                <div
                    class="px-margin-desktop max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center gap-4"
                >
                    <div
                        class="flex items-center gap-4 overflow-x-auto w-full md:w-auto pb-2 md:pb-0"
                    >
                        <button
                            v-for="category in filterCategories"
                            :key="category"
                            @click="selectedFilter = category"
                            :class="[
                                'px-4 py-2 rounded-full font-label-sm text-label-sm flex items-center gap-2 whitespace-nowrap transition-colors',
                                selectedFilter === category
                                    ? 'bg-primary-container text-on-primary-container'
                                    : 'border border-outline-variant text-on-surface-variant hover:bg-surface-container-low',
                            ]"
                        >
                            {{ category }}
                            <span
                                v-if="selectedFilter === category"
                                class="material-symbols-outlined text-[16px]"
                                >close</span
                            >
                        </button>
                    </div>

                    <div
                        class="flex items-center gap-stack-md w-full md:w-auto justify-between md:justify-end"
                    >
                        <span
                            class="text-label-sm font-label-sm text-outline hidden lg:block"
                            >Sort By:</span
                        >
                        <select
                            v-model="sortBy"
                            class="bg-transparent border border-outline-variant rounded-lg text-label-md font-label-md py-2 pl-4 pr-10 focus:ring-2 focus:ring-primary outline-none cursor-pointer"
                        >
                            <option value="discount">Highest Discount</option>
                            <option value="price-low">
                                Price: Low to High
                            </option>
                            <option value="price-high">
                                Price: High to Low
                            </option>
                            <option value="popular">Most Popular</option>
                        </select>
                        <div
                            class="flex border border-outline-variant rounded-lg p-1"
                        >
                            <button
                                @click="viewMode = 'grid'"
                                :class="[
                                    'p-1 rounded',
                                    viewMode === 'grid'
                                        ? 'bg-surface-container-high text-primary'
                                        : 'text-outline',
                                ]"
                            >
                                <span class="material-symbols-outlined"
                                    >grid_view</span
                                >
                            </button>
                            <button
                                @click="viewMode = 'list'"
                                :class="[
                                    'p-1 rounded',
                                    viewMode === 'list'
                                        ? 'bg-surface-container-high text-primary'
                                        : 'text-outline',
                                ]"
                            >
                                <span class="material-symbols-outlined"
                                    >view_list</span
                                >
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Product Grid -->
            <section
                class="py-stack-lg px-margin-desktop max-w-container-max mx-auto"
            >
                <div
                    class="grid gap-stack-md"
                    :class="
                        viewMode === 'grid'
                            ? 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4'
                            : 'grid-cols-1'
                    "
                >
                    <div
                        v-for="product in paginatedProducts"
                        :key="product.id"
                        class="group bg-surface-container-lowest border border-outline-variant/30 rounded-xl overflow-hidden hover:shadow-xl transition-all duration-300 flex flex-col"
                    >
                        <div
                            class="relative bg-surface-container-low aspect-square overflow-hidden"
                        >
                            <img
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                :src="product.image"
                                :alt="product.name"
                            />
                            <div
                                class="absolute top-3 left-3 bg-secondary text-white font-bold px-2 py-1 rounded-lg text-sm shadow-md"
                            >
                                {{ product.discount }}
                            </div>
                            <button
                                class="absolute top-3 right-3 w-10 h-10 bg-white/80 backdrop-blur text-outline hover:text-secondary rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity"
                                @click="toggleProductWishlist(product.id)"
                            >
                                <span class="material-symbols-outlined"
                                    >favorite</span
                                >
                            </button>
                        </div>

                        <div class="p-stack-md flex-1 flex flex-col">
                            <div class="flex justify-between items-start mb-2">
                                <span
                                    class="text-[10px] font-bold text-outline uppercase tracking-widest"
                                    >{{ product.category }}</span
                                >
                                <div class="flex text-amber-400">
                                    <span
                                        class="material-symbols-outlined text-[14px]"
                                        style="
                                            font-variation-settings: &quot;FILL&quot;
                                                1;
                                        "
                                        >star</span
                                    >
                                    <span
                                        class="text-[12px] text-on-surface ml-1"
                                        >{{ product.rating }}</span
                                    >
                                </div>
                            </div>
                            <h3
                                class="font-headline-sm text-[16px] text-on-background mb-stack-xs group-hover:text-primary transition-colors"
                            >
                                {{ product.name }}
                            </h3>
                            <p
                                class="text-body-sm text-outline mb-stack-md line-clamp-2"
                            >
                                {{ product.description }}
                            </p>
                            <div class="mt-auto">
                                <div
                                    class="flex items-baseline gap-2 mb-stack-md"
                                >
                                    <span
                                        class="text-xl font-bold text-on-background"
                                        >{{ product.salePrice }}</span
                                    >
                                    <span
                                        class="text-sm text-outline line-through"
                                        >{{ product.originalPrice }}</span
                                    >
                                </div>
                                <button
                                    @click="addToCart(product)"
                                    :class="[
                                        'w-full py-3 rounded-lg font-label-md text-label-md transition-colors flex items-center justify-center gap-2',
                                        cartItems.includes(product.id)
                                            ? 'bg-green-600 text-white'
                                            : 'bg-[#F97316] text-white hover:bg-orange-600',
                                    ]"
                                >
                                    <span
                                        class="material-symbols-outlined text-[20px]"
                                        >{{
                                            cartItems.includes(product.id)
                                                ? "check"
                                                : "shopping_cart"
                                        }}</span
                                    >
                                    {{
                                        cartItems.includes(product.id)
                                            ? "Added"
                                            : "Add to Cart"
                                    }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div
                    class="mt-stack-lg flex flex-col md:flex-row items-center justify-between border-t border-outline-variant/30 pt-stack-md gap-4"
                >
                    <span class="text-body-sm text-outline"
                        >Showing {{ startItem }} to {{ endItem }} of
                        {{ totalProducts }} products</span
                    >
                    <div class="flex items-center gap-2">
                        <button
                            @click="currentPage = Math.max(1, currentPage - 1)"
                            :disabled="currentPage === 1"
                            class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant text-outline hover:bg-surface-container-low transition-colors disabled:opacity-50"
                        >
                            <span class="material-symbols-outlined"
                                >chevron_left</span
                            >
                        </button>

                        <button
                            v-for="page in totalPages"
                            :key="page"
                            v-show="isPageVisible(page)"
                            @click="currentPage = page"
                            :class="[
                                'w-10 h-10 flex items-center justify-center rounded-lg font-label-md transition-colors',
                                currentPage === page
                                    ? 'bg-primary text-white'
                                    : 'border border-outline-variant text-on-surface-variant hover:bg-surface-container-low',
                            ]"
                        >
                            {{ page }}
                        </button>

                        <span v-if="totalPages > 5" class="px-2 text-outline"
                            >...</span
                        >

                        <button
                            @click="
                                currentPage = Math.min(
                                    totalPages,
                                    currentPage + 1,
                                )
                            "
                            :disabled="currentPage === totalPages"
                            class="w-10 h-10 flex items-center justify-center rounded-lg border border-outline-variant text-outline hover:bg-surface-container-low transition-colors disabled:opacity-50"
                        >
                            <span class="material-symbols-outlined"
                                >chevron_right</span
                            >
                        </button>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-body-sm text-outline">View:</span>
                        <select
                            v-model.number="itemsPerPage"
                            class="bg-transparent border border-outline-variant rounded-lg text-label-sm font-label-sm py-1 pl-2 pr-8 focus:ring-1 focus:ring-primary outline-none"
                        >
                            <option :value="12">12 per page</option>
                            <option :value="24">24 per page</option>
                            <option :value="48">48 per page</option>
                        </select>
                    </div>
                </div>
            </section>

            <!-- Newsletter Section -->
            <section
                class="bg-surface-container py-stack-lg border-t border-outline-variant/30"
            >
                <div
                    class="px-margin-desktop max-w-container-max mx-auto text-center"
                >
                    <h2
                        class="font-headline-md text-headline-md text-on-background mb-2"
                    >
                        Never Miss a Drop
                    </h2>
                    <p
                        class="text-body-md text-on-surface-variant mb-stack-md max-w-2xl mx-auto"
                    >
                        Get early access to flash sales and exclusive discounts
                        on the latest hardware releases.
                    </p>
                    <form
                        @submit.prevent="subscribeNewsletter"
                        class="flex flex-col sm:flex-row gap-stack-xs max-w-lg mx-auto"
                    >
                        <input
                            v-model="newsletterEmail"
                            class="flex-1 px-4 py-3 bg-white border border-outline-variant rounded-xl focus:ring-2 focus:ring-primary outline-none transition-all"
                            placeholder="Enter your email address"
                            type="email"
                            required
                        />
                        <button
                            class="bg-primary text-white px-8 py-3 rounded-xl font-label-md text-label-md hover:bg-primary-container transition-all"
                            type="submit"
                        >
                            Subscribe Now
                        </button>
                    </form>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer
            class="bg-inverse-surface dark:bg-surface-container-lowest full-width bottom-0"
        >
            <div
                class="grid grid-cols-1 md:grid-cols-4 gap-stack-lg px-margin-desktop py-stack-lg max-w-container-max mx-auto"
            >
                <div class="flex flex-col gap-4">
                    <span
                        class="font-headline-sm text-headline-sm text-surface-bright"
                        >PNY Computer</span
                    >
                    <p
                        class="text-surface-variant/80 font-body-sm text-body-sm pr-4"
                    >
                        Providing the industry with professional-grade
                        components and high-performance computing solutions for
                        over 35 years.
                    </p>
                    <div class="flex gap-4 mt-2">
                        <a
                            class="text-surface-variant/80 hover:text-surface-bright transition-colors cursor-pointer"
                            ><span class="material-symbols-outlined"
                                >share</span
                            ></a
                        >
                        <a
                            class="text-surface-variant/80 hover:text-surface-bright transition-colors cursor-pointer"
                            ><span class="material-symbols-outlined"
                                >public</span
                            ></a
                        >
                        <a
                            class="text-surface-variant/80 hover:text-surface-bright transition-colors cursor-pointer"
                            ><span class="material-symbols-outlined"
                                >video_library</span
                            ></a
                        >
                    </div>
                </div>

                <div class="flex flex-col gap-4">
                    <span
                        class="font-label-sm text-label-sm uppercase text-primary-fixed tracking-widest"
                        >Quick Links</span
                    >
                    <ul class="flex flex-col gap-2">
                        <li>
                            <a
                                class="font-body-sm text-body-sm text-surface-variant/80 hover:text-surface-bright hover:translate-x-1 transition-transform inline-block cursor-pointer"
                                >Flash Sales</a
                            >
                        </li>
                        <li>
                            <a
                                class="font-body-sm text-body-sm text-surface-variant/80 hover:text-surface-bright hover:translate-x-1 transition-transform inline-block cursor-pointer"
                                >Bestsellers</a
                            >
                        </li>
                        <li>
                            <a
                                class="font-body-sm text-body-sm text-surface-variant/80 hover:text-surface-bright hover:translate-x-1 transition-transform inline-block cursor-pointer"
                                >New Arrivals</a
                            >
                        </li>
                        <li>
                            <a
                                class="font-body-sm text-body-sm text-surface-variant/80 hover:text-surface-bright hover:translate-x-1 transition-transform inline-block cursor-pointer"
                                >Refurbished</a
                            >
                        </li>
                    </ul>
                </div>

                <div class="flex flex-col gap-4">
                    <span
                        class="font-label-sm text-label-sm uppercase text-primary-fixed tracking-widest"
                        >Support</span
                    >
                    <ul class="flex flex-col gap-2">
                        <li>
                            <a
                                class="font-body-sm text-body-sm text-surface-variant/80 hover:text-surface-bright hover:translate-x-1 transition-transform inline-block cursor-pointer"
                                >Contact Info</a
                            >
                        </li>
                        <li>
                            <a
                                class="font-body-sm text-body-sm text-surface-variant/80 hover:text-surface-bright hover:translate-x-1 transition-transform inline-block cursor-pointer"
                                >Technical Support</a
                            >
                        </li>
                        <li>
                            <a
                                class="font-body-sm text-body-sm text-surface-variant/80 hover:text-surface-bright hover:translate-x-1 transition-transform inline-block cursor-pointer"
                                >Drivers & Software</a
                            >
                        </li>
                        <li>
                            <a
                                class="font-body-sm text-body-sm text-surface-variant/80 hover:text-surface-bright hover:translate-x-1 transition-transform inline-block cursor-pointer"
                                >Warranty Registration</a
                            >
                        </li>
                    </ul>
                </div>

                <div class="flex flex-col gap-4">
                    <span
                        class="font-label-sm text-label-sm uppercase text-primary-fixed tracking-widest"
                        >Newsletter</span
                    >
                    <p
                        class="text-surface-variant/80 font-body-sm text-body-sm"
                    >
                        Sign up for product updates and tech news.
                    </p>
                    <div
                        class="flex border-b border-surface-variant/30 pb-2 mt-2"
                    >
                        <input
                            class="bg-transparent border-none text-surface-bright placeholder:text-surface-variant/50 focus:ring-0 w-full p-0"
                            placeholder="Your Email"
                            type="text"
                        />
                        <button
                            class="text-surface-bright material-symbols-outlined"
                        >
                            arrow_forward
                        </button>
                    </div>
                </div>
            </div>

            <div
                class="border-t border-surface-variant/10 px-margin-desktop py-6 max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center gap-4"
            >
                <span
                    class="font-label-sm text-label-sm text-surface-variant/60"
                    >© 2024 PNY Computer. All rights reserved.</span
                >
                <div class="flex gap-stack-md">
                    <a
                        class="font-label-sm text-label-sm text-surface-variant/60 hover:text-surface-bright cursor-pointer"
                        >Terms of Service</a
                    >
                    <a
                        class="font-label-sm text-label-sm text-surface-variant/60 hover:text-surface-bright cursor-pointer"
                        >Privacy Policy</a
                    >
                </div>
            </div>
        </footer>
    </div>
</template>

<script>
import { ref, computed, onMounted } from "vue";

export default {
    name: "HotDeals",
    setup() {
        const currentPage = ref(1);
        const itemsPerPage = ref(12);
        const searchQuery = ref("");
        const selectedFilter = ref("All Deals");
        const sortBy = ref("discount");
        const viewMode = ref("grid");
        const countdown = ref("04:22:15");
        const cartItems = ref([]);
        const wishlistItems = ref([]);
        const newsletterEmail = ref("");
        const currentNavPage = ref("promotions");

        const filterCategories = ref([
            "All Deals",
            "Graphics Cards",
            "SSD Storage",
            "Memory (RAM)",
        ]);

        const products = ref([
            {
                id: 1,
                name: "EliteX-PRO 2TB Portable SSD",
                category: "Storage",
                image: "https://lh3.googleusercontent.com/aida-public/AB6AXuCQ-2t_jEXlQoJcMDlvDTt8D8sfBt5s2GHNVb7HTK-GE1t_aWc2lWMMwe4BmtkKNP373ywzxLRq68drYoCw_xbVJzyGNzyGelSDTSTVvvOOMsc7iPlkskccxylRW7SY-cbqTx-XdQmIUmEIJl5o-vd9KZ2yuhbNCyGAuBdjhfLU_wyWD8LhMTWyt-7tJZF40XDrPRFMF1BucoSsD-ZNyOfFrmSh6C7HTidM2FgkWt1n8Kan1NJ2wx3m",
                description:
                    "Ultra-fast 2000MB/s read speeds, USB 3.2 Gen 2x2. Perfect for creative professionals.",
                originalPrice: "$199.99",
                salePrice: "$129.99",
                discount: "-35%",
                rating: 4.9,
            },
            {
                id: 2,
                name: "XLR8 Gaming 32GB DDR5 6000MHz",
                category: "Memory",
                image: "https://lh3.googleusercontent.com/aida-public/AB6AXuCBXUmwkuBugxm1yT2avTXtlaCxhhFHHwQMEYlE9UmBDOhYau2BruMqV9YNXMMH80OWfkcYShCyjzzTwFS5wrDnzQ43PI1U3STeusT4SdhErhPYFGxMLb5ARiIe48ZSdIDXhlAt5E-GK0sSzk6CvvuwDgaQ6ukK7sw5pTW1q1e7bUrm0rA9jRrBDdcz1A7yKLlDusLvxBxdR_flHuNavuqj2G6egxxcko7IwI6PmbI4bX8NPLhILeCD",
                description:
                    "High-performance RGB desktop memory. Epic performance for hardcore gamers.",
                originalPrice: "$169.00",
                salePrice: "$84.50",
                discount: "-50%",
                rating: 4.8,
            },
            {
                id: 3,
                name: "NVIDIA RTX A4000 16GB GDDR6",
                category: "Workstation",
                image: "https://lh3.googleusercontent.com/aida-public/AB6AXuBmMEQOkIiZRjAAHKXMhWXT4IAoHt5EBrYmSf13cf61StNYHZqYrJphw93UE1oyYo9dpNyET6VNA3_3cUF79ltdIXOeecMPpVFmgbmk-pC6rbQ03eSUQ-LFG4VT003Mb59p14hk7wFcSUizsbAMDquCCLGvAOii1-v9yGQUPnW_pMuWcnbY5cKSca7Vwpth8LhKndsLSumIQeBT6wAR3Tb8AKKFLPWWVEWttiBH3JZnOGBMfCWI2iqR",
                description:
                    "The most powerful single-slot GPU for professional workflows and AI development.",
                originalPrice: "$1,099.00",
                salePrice: "$929.00",
                discount: "-15%",
                rating: 5.0,
            },
            {
                id: 4,
                name: "Attache 4 USB 3.1 - 256GB",
                category: "Accessories",
                image: "https://lh3.googleusercontent.com/aida-public/AB6AXuC64dReLU7o_k3am4cQYrV5xbNTXM3bigwffEwDfhrnpjSyH_b4fQ9Sc9bJvUud2v8hPsM_ICt9upVkB3JJcBytcUA7tOOoortVk3L4BAVVqztzoFZq1Ah3xMmBp4TXmVrYufdNgg9_LxgQfUe0KValfY4mv8dq-4Qxzi4aSqou8ZEU-uiXn5Vz7WAyHgmJ8S0rMfkPbqLRG8VvdErRx5z8GAn51j74Tn4jSlyezeF3WpuTRY3CZgVq",
                description:
                    "Reliable storage for your digital life. Compact design with sliding cap protection.",
                originalPrice: "$49.99",
                salePrice: "$18.99",
                discount: "-60%",
                rating: 4.7,
            },
            {
                id: 5,
                name: "PNY CS1030 1TB M.2",
                category: "Internal SSD",
                image: "https://lh3.googleusercontent.com/aida-public/AB6AXuCrrVBMyuYSHI6Rn5qiuecp1p7fbQt_7eZ1cQ_X_hD4dCIQPTDiYinsdRb8dfVPt0rPI-4wdNS-gecZxAmuuZu1KQgMRNTYxgG_KwnDd5LLFmOLX2phPyLo2siIg2DA5cRUbVhv7inCKFWz6zXQ2aVQmk-dZgRkT9Xqjo04eZpsnh-Zs55gY8fPyTtzgFKeo9HHkkJ1bz9wX4CBGwcaq7jI9X2dCbJ1qdjrg47Nh7sgdDAwOWrVf7B4",
                description: "Fast NVMe storage for enhanced performance.",
                originalPrice: "$69.99",
                salePrice: "$54.99",
                discount: "-20%",
                rating: 4.6,
            },
            {
                id: 6,
                name: "PNY Elite 512GB microSDXC",
                category: "Flash Cards",
                image: "https://lh3.googleusercontent.com/aida-public/AB6AXuBZxFOR_rT3ce6zMcEzcHOpK-FFq9lGo5ow1NMc8PB3JPdNtGW7TpUJrB0-a8F9WkEzKelMZZvD0ompQTD4zgvlfbPJ3Kdd9tlS2_D4stScqAjugBJnJsbRhYk0zWJ56qVOyEC7f-cnf85-3zwmHARcnoinNLjQWvRIf4EmzkieODUW9OhKrRiOdNJD7diogsfFk9QriSMeU0BWeTGPXGoUF5akKmKkklMiXlw0wGWhmwna2l67S9J1",
                description:
                    "High-speed microSD card for mobile devices and cameras.",
                originalPrice: "$49.99",
                salePrice: "$34.99",
                discount: "-30%",
                rating: 4.5,
            },
            {
                id: 7,
                name: "PNY RTX 3060 12GB XLR8",
                category: "GPU",
                image: "https://lh3.googleusercontent.com/aida-public/AB6AXuBkRsXV8gmJyIwr0kdNIZQFhBpW1-kJQR2S-g_MAicN8eIi4hopc33GccrAzoP5NQprQqxZAjYlZMcvQrr5RnmCrcBqeHxwFRG7QdyKaF2uEwdyk5jXhr561I-p7mTIxgDwyw2Xc6xNtT-5WXX0AS2Ah7H1m4T7fH4lugfpNQpGtTIGN7dH3_6yhzIrslEtDPlgxpZIalT8_rErjiSSJNRS-12CjCx2t1OUX2dI-fNPKWyyoZdyU8Ww",
                description: "Excellent 1080p and 1440p gaming performance.",
                originalPrice: "$399.99",
                salePrice: "$299.99",
                discount: "-25%",
                rating: 4.8,
            },
            {
                id: 8,
                name: "Performance 16GB DDR4 3200MHz",
                category: "Laptop RAM",
                image: "https://lh3.googleusercontent.com/aida-public/AB6AXuAxXrE-LWcCWfS3RsgrwbDcBHkFapkb1moKDgsvNwRxeftKjcxvDAxj1UagFMHMyDWSzw8AgPXg8IeHwcdnCcrKwNzuh_9QqzLpYHjqutGTwz1Jn-v792HQGBW03JYmHLSa9ge9PN96qycRNMfCAwcFyQ7N4ssVwuzO2FP-Fch_HCFetdCpqy_E1FEOXNPhtNuyRuqcI8Tf3AN137jv96eUDCvLtQxX-pYE-ZN-7HT5jwbf",
                description:
                    "Reliable laptop memory for multitasking and productivity.",
                originalPrice: "$64.99",
                salePrice: "$38.99",
                discount: "-40%",
                rating: 4.4,
            },
        ]);

        const dealOfDay = ref({
            name: "PNY GeForce RTX 4080 16GB XLR8",
            image: "https://lh3.googleusercontent.com/aida-public/AB6AXuCUsOhzeLeS69-fBj7jiXH-Xo6IcfavhB3JTtGjUb5nXaTbqb17RZU4pS1ZiR3MLEWW5Kn5KZArFjI-Mp6xbMPA5Fj7HaJYXwMhPxbDBQOjdrJlZERLTq58DJyVvAvJ2LArUGRir155c3hZ8esNMMV4RFWpoz8G5uIYhud276izRa76NS_CTy56-YHw292io9Iyl42-0QiFMu52I3GzcW2Obs-A6n6JZhfF1HF19tZ6pjg4fYHDOQGr",
            salePrice: "$899.99",
            originalPrice: "$1,199.99",
            discount: "-45% OFF",
        });

        const paginatedProducts = computed(() => {
            const filtered = products.value.filter((p) => {
                const matchesSearch = p.name
                    .toLowerCase()
                    .includes(searchQuery.value.toLowerCase());
                const matchesFilter =
                    selectedFilter.value === "All Deals" ||
                    p.category === selectedFilter.value;
                return matchesSearch && matchesFilter;
            });

            let sorted = [...filtered];
            if (sortBy.value === "price-low") {
                sorted.sort(
                    (a, b) =>
                        parseFloat(a.salePrice.replace("$", "")) -
                        parseFloat(b.salePrice.replace("$", "")),
                );
            } else if (sortBy.value === "price-high") {
                sorted.sort(
                    (a, b) =>
                        parseFloat(b.salePrice.replace("$", "")) -
                        parseFloat(a.salePrice.replace("$", "")),
                );
            } else if (sortBy.value === "popular") {
                sorted.sort((a, b) => b.rating - a.rating);
            }

            const start = (currentPage.value - 1) * itemsPerPage.value;
            const end = start + itemsPerPage.value;
            return sorted.slice(start, end);
        });

        const totalProducts = computed(() => {
            return products.value.filter((p) => {
                const matchesFilter =
                    selectedFilter.value === "All Deals" ||
                    p.category === selectedFilter.value;
                return matchesFilter;
            }).length;
        });

        const totalPages = computed(() => {
            return Math.ceil(totalProducts.value / itemsPerPage.value);
        });

        const startItem = computed(() => {
            return (currentPage.value - 1) * itemsPerPage.value + 1;
        });

        const endItem = computed(() => {
            return Math.min(
                currentPage.value * itemsPerPage.value,
                totalProducts.value,
            );
        });

        const cartCount = computed(() => cartItems.value.length);

        const isPageVisible = (page) => {
            if (totalPages.value <= 5) return true;
            if (page <= 3) return true;
            if (page > totalPages.value - 3) return true;
            if (Math.abs(page - currentPage.value) <= 1) return true;
            return false;
        };

        const addToCart = (product) => {
            if (!cartItems.value.includes(product.id)) {
                cartItems.value.push(product.id);
                setTimeout(() => {
                    cartItems.value = cartItems.value.filter(
                        (id) => id !== product.id,
                    );
                }, 2000);
            }
        };

        const toggleProductWishlist = (productId) => {
            const index = wishlistItems.value.indexOf(productId);
            if (index > -1) {
                wishlistItems.value.splice(index, 1);
            } else {
                wishlistItems.value.push(productId);
            }
        };

        const toggleWishlist = () => {
            console.log("Wishlist toggled");
        };

        const shopAllSales = () => {
            selectedFilter.value = "All Deals";
            currentPage.value = 1;
        };

        const viewDailyDrops = () => {
            console.log("View Daily Drops");
        };

        const login = () => {
            console.log("Login clicked");
        };

        const subscribeNewsletter = () => {
            if (newsletterEmail.value) {
                console.log("Subscribed with email:", newsletterEmail.value);
                newsletterEmail.value = "";
            }
        };

        onMounted(() => {
            let secondsLeft = 15735;
            setInterval(() => {
                secondsLeft--;
                const hours = Math.floor(secondsLeft / 3600);
                const minutes = Math.floor((secondsLeft % 3600) / 60);
                const seconds = secondsLeft % 60;
                countdown.value = `${String(hours).padStart(2, "0")}:${String(
                    minutes,
                ).padStart(2, "0")}:${String(seconds).padStart(2, "0")}`;
            }, 1000);
        });

        return {
            currentPage,
            itemsPerPage,
            searchQuery,
            selectedFilter,
            sortBy,
            viewMode,
            countdown,
            cartItems,
            wishlistItems,
            newsletterEmail,
            currentNavPage,
            filterCategories,
            products,
            dealOfDay,
            paginatedProducts,
            totalProducts,
            totalPages,
            startItem,
            endItem,
            cartCount,
            isPageVisible,
            addToCart,
            toggleProductWishlist,
            toggleWishlist,
            shopAllSales,
            viewDailyDrops,
            login,
            subscribeNewsletter,
        };
    },
};
</script>

<style scoped>
.light {
    color-scheme: light;
}

.material-symbols-outlined {
    font-variation-settings:
        "FILL" 0,
        "wght" 400,
        "GRAD" 0,
        "opsz" 24;
    font-family: "Material Symbols Outlined";
    font-weight: normal;
    font-style: normal;
    font-size: 24px;
    display: inline-block;
    line-height: 1;
    text-transform: none;
    letter-spacing: normal;
    word-wrap: normal;
    white-space: nowrap;
    direction: ltr;
}

.countdown-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    0%,
    100% {
        opacity: 1;
    }
    50% {
        opacity: 0.7;
    }
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
