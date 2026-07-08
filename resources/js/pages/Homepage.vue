<template>
  <v-app>
    <!-- Header / Navigation -->
    <v-app-bar elevation="0" color="white" class="header-nav">
      <v-container class="d-flex align-center py-0">
        <!-- Logo -->
        <router-link to="/" class="d-flex align-center text-decoration-none">
          <v-img :src="'/logo.jpg'" max-height="45" max-width="130" contain class="logo-img" />
        </router-link>

        <v-spacer />

        <!-- Desktop Menu -->
        <nav class="d-none d-md-flex align-center ga-1">
          <v-menu 
            v-for="category in categories" 
            :key="category.id"
            open-on-hover
            :close-on-content-click="false"
          >
            <template v-slot:activator="{ props }">
              <v-btn 
                variant="text" 
                v-bind="props"
                class="text-none menu-item font-weight-medium"
              >
                {{ category.name }}
                <v-icon end size="small">mdi-chevron-down</v-icon>
              </v-btn>
            </template>
            <v-list density="compact" min-width="180" class="brand-dropdown">
              <v-list-subheader v-if="getBrandsForCategory(category.id).length">
                Select Brand
              </v-list-subheader>
              <v-list-item 
                v-for="brand in getBrandsForCategory(category.id)" 
                :key="brand.id"
                :to="`/products?category=${category.id}&brand=${brand.id}`"
                class="brand-item"
              >
                <template v-slot:prepend>
                  <v-avatar size="28" rounded="sm" class="mr-2">
                    <v-img v-if="brand.logo" :src="`/brand/${brand.logo}`" />
                    <v-icon v-else size="small">mdi-tag</v-icon>
                  </v-avatar>
                </template>
                <v-list-item-title class="text-body-2">{{ brand.name }}</v-list-item-title>
              </v-list-item>
              <v-divider v-if="getBrandsForCategory(category.id).length" class="my-1" />
              <v-list-item 
                :to="`/products?category=${category.id}`"
                class="view-all-item"
              >
                <v-list-item-title class="text-body-2 text-primary font-weight-medium">
                  View All {{ category.name }} Products
                </v-list-item-title>
              </v-list-item>
            </v-list>
          </v-menu>
          
          <v-btn variant="text" to="/products" class="text-none font-weight-medium menu-item">
            All Products
          </v-btn>
          <v-btn variant="text" to="/contents" class="text-none font-weight-medium menu-item">
            Blog
          </v-btn>
        </nav>

        <v-spacer />

        <!-- Search & Cart -->
        <div class="d-flex align-center ga-1">
          <v-btn icon variant="text" class="icon-btn" @click="showSearch = true">
            <v-icon>mdi-magnify</v-icon>
          </v-btn>
          <v-btn icon variant="text" class="icon-btn">
            <v-icon>mdi-heart-outline</v-icon>
          </v-btn>
          <v-btn icon variant="text" class="icon-btn position-relative">
            <v-icon>mdi-shopping-outline</v-icon>
            <v-badge 
              v-if="cartCount > 0" 
              :content="cartCount" 
              color="error" 
              floating 
              class="cart-badge"
            />
          </v-btn>
          <v-btn 
            v-if="!isAuthenticated" 
            variant="flat" 
            color="primary" 
            to="/login"
            class="ml-2 login-btn"
          >
            <v-icon start>mdi-login</v-icon>
            Login
          </v-btn>
          <v-btn 
            v-else 
            variant="flat" 
            color="primary" 
            to="/admin/dashboard"
            class="ml-2 login-btn"
          >
            <v-icon start>mdi-view-dashboard</v-icon>
            Dashboard
          </v-btn>
          
          <!-- Mobile Menu Button -->
          <v-btn icon variant="text" class="d-md-none icon-btn" @click="drawer = true">
            <v-icon>mdi-menu</v-icon>
          </v-btn>
        </div>
      </v-container>
    </v-app-bar>

    <!-- Mobile Navigation Drawer -->
    <v-navigation-drawer v-model="drawer" temporary location="right" width="300">
      <div class="pa-4 bg-primary">
        <div class="d-flex align-center">
          <v-img :src="'/logo.jpg'" max-height="35" max-width="100" contain />
        </div>
      </div>
      <v-list nav>
        <v-list-item class="mb-2">
          <v-list-item-title class="text-h6 font-weight-bold">Menu</v-list-item-title>
        </v-list-item>
        <v-divider class="mb-2" />
        
        <!-- Categories with sub-items -->
        <v-list-group v-for="category in categories" :key="category.id" :value="category.name">
          <template v-slot:activator="{ props }">
            <v-list-item v-bind="props" :title="category.name" />
          </template>
          <v-list-item
            v-for="brand in getBrandsForCategory(category.id)"
            :key="brand.id"
            :title="`  └ ${brand.name}`"
            :to="`/products?category=${category.id}&brand=${brand.id}`"
            class="pl-6"
          />
          <v-list-item
            :title="`  └ View All`"
            :to="`/products?category=${category.id}`"
            class="pl-6 text-primary"
          />
        </v-list-group>
        
        <v-divider class="my-2" />
        <v-list-item to="/products" title="All Products" prepend-icon="mdi-view-grid" />
        <v-list-item to="/contents" title="Blog" prepend-icon="mdi-post" />
      </v-list>
    </v-navigation-drawer>

    <!-- Search Dialog -->
    <v-dialog v-model="showSearch" max-width="600" transition="dialog-top-transition">
      <v-card class="search-card">
        <v-text-field
          v-model="searchQuery"
          placeholder="Search for products..."
          prepend-inner-icon="mdi-magnify"
          variant="solo-filled"
          flat
          hide-details
          autofocus
          class="search-input"
          @keyup.enter="search"
        />
        <v-card-actions class="pa-4 pt-0">
          <v-spacer />
          <v-btn variant="text" @click="showSearch = false">Cancel</v-btn>
          <v-btn color="primary" variant="flat" @click="search">Search</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <!-- Main Content -->
    <v-main class="main-content">
      <!-- Hero Section with Banners -->
      <section v-if="activeBanners.length" class="hero-section">
        <v-carousel 
          cycle 
          height="600" 
          hide-delimiter-background 
          show-arrows="hover"
          interval="5000"
          delimiter-icon="mdi-circle-small"
        >
          <v-carousel-item
            v-for="banner in activeBanners"
            :key="banner.id"
            :src="`/banner/${banner.image}`"
            cover
          >
            <div class="hero-overlay d-flex align-center">
              <v-container>
                <v-row justify="start">
                  <v-col cols="12" md="7" lg="6">
                    <v-slide-y-transition appear>
                      <div class="hero-content">
                        <h1 class="text-h2 text-md-h1 font-weight-bold text-white hero-title">
                          {{ banner.title || 'Welcome to PNy Computer' }}
                        </h1>
                        <p class="text-h6 text-white mt-4 hero-desc opacity-90">
                          {{ banner.description || 'Discover amazing products at great prices with premium quality' }}
                        </p>
                        <div class="mt-8">
                          <v-btn 
                            color="white" 
                            size="x-large" 
                            to="/products"
                            class="hero-btn mr-4 mb-2"
                          >
                            Shop Now
                            <v-icon end>mdi-arrow-right</v-icon>
                          </v-btn>
                          <v-btn 
                            variant="outlined" 
                            color="white" 
                            size="x-large"
                            to="/contents"
                            class="hero-btn mb-2"
                          >
                            Learn More
                          </v-btn>
                        </div>
                      </div>
                    </v-slide-y-transition>
                  </v-col>
                </v-row>
              </v-container>
            </div>
          </v-carousel-item>
        </v-carousel>
      </section>

      <!-- Features Bar -->
      <section class="features-bar py-4">
        <v-container>
          <v-row>
            <v-col cols="6" md="3" class="text-center">
              <v-icon size="36" color="primary" class="mb-2">mdi-truck-fast</v-icon>
              <h4 class="text-subtitle-2 font-weight-bold">Free Shipping</h4>
              <p class="text-caption text-medium-emphasis">On orders over $50</p>
            </v-col>
            <v-col cols="6" md="3" class="text-center">
              <v-icon size="36" color="primary" class="mb-2">mdi-shield-check</v-icon>
              <h4 class="text-subtitle-2 font-weight-bold">Secure Payment</h4>
              <p class="text-caption text-medium-emphasis">100% secure checkout</p>
            </v-col>
            <v-col cols="6" md="3" class="text-center">
              <v-icon size="36" color="primary" class="mb-2">mdi-refresh</v-icon>
              <h4 class="text-subtitle-2 font-weight-bold">Easy Returns</h4>
              <p class="text-caption text-medium-emphasis">30-day return policy</p>
            </v-col>
            <v-col cols="6" md="3" class="text-center">
              <v-icon size="36" color="primary" class="mb-2">mdi-headset</v-icon>
              <h4 class="text-subtitle-2 font-weight-bold">24/7 Support</h4>
              <p class="text-caption text-medium-emphasis">Dedicated support team</p>
            </v-col>
          </v-row>
        </v-container>
      </section>

      <!-- Categories Section -->
      <section class="py-16 categories-section">
        <v-container>
          <div class="text-center mb-12">
            <v-chip color="primary" variant="tonal" class="mb-3">Browse</v-chip>
            <h2 class="text-h3 font-weight-bold mb-3">Shop by Category</h2>
            <p class="text-body-1 text-medium-emphasis mx-auto" style="max-width: 600px;">
              Explore our wide range of products across different categories
            </p>
          </div>
          
          <v-row>
            <v-col 
              v-for="(category, index) in categories" 
              :key="category.id"
              cols="6" 
              sm="4" 
              md="3"
            >
              <v-card 
                class="category-card h-100"
                :to="`/products?category=${category.id}`"
                :style="{ animationDelay: `${index * 0.1}s` }"
              >
                <div class="category-icon-wrapper">
                  <v-icon size="52" color="primary">mdi-shape</v-icon>
                </div>
                <v-card-text class="text-center pt-0">
                  <h3 class="text-h6 font-weight-bold mb-1">{{ category.name }}</h3>
                  <p class="text-body-2 text-medium-emphasis">
                    {{ getProductCount(category.id) }} products
                  </p>
                </v-card-text>
                <div class="category-arrow">
                  <v-icon>mdi-arrow-right</v-icon>
                </div>
              </v-card>
            </v-col>
          </v-row>
        </v-container>
      </section>

      <!-- Featured Products -->
      <section class="py-16 bg-grey-lighten-5 featured-section">
        <v-container>
          <div class="d-flex flex-wrap justify-space-between align-center mb-8 ga-4">
            <div>
              <v-chip color="primary" variant="tonal" class="mb-2">Popular</v-chip>
              <h2 class="text-h3 font-weight-bold">Featured Products</h2>
              <p class="text-body-1 text-medium-emphasis mt-1">Handpicked just for you</p>
            </div>
            <v-btn variant="outlined" size="large" to="/products" class="view-all-btn">
              View All Products
              <v-icon end>mdi-arrow-right</v-icon>
            </v-btn>
          </div>
          
          <v-row v-if="featuredProducts.length">
<v-col 
              v-for="product in featuredProducts"
              :key="product.id"
              cols="12" 
              sm="6" 
              md="4" 
              lg="3"
            >
              <v-card class="product-card h-100" :to="`/product/${product.id}`">
                <div class="product-image-wrapper">
                  <v-img
                    :src="product.productImages && product.productImages.length 
                      ? `/product/${product.productImages[0].image}` 
                      : '/logo.jpg'"
                    height="220"
                    cover
                    class="product-image"
                  >
                    <template v-slot:placeholder>
                      <v-row class="fill-height" align="center" justify="center">
                        <v-progress-circular indeterminate color="primary" />
                      </v-row>
                    </template>
                  </v-img>
                  <div class="product-actions">
                    <v-btn 
                      icon 
                      size="small" 
                      color="white" 
                      class="action-btn"
                      @click.prevent="addToWishlist(product)"
                    >
                      <v-icon color="grey-darken-3">mdi-heart-outline</v-icon>
                    </v-btn>
                    <v-btn 
                      icon 
                      size="small" 
                      color="white" 
                      class="action-btn"
                      @click.prevent="quickView(product)"
                    >
                      <v-icon color="grey-darken-3">mdi-eye-outline</v-icon>
                    </v-btn>
                    <v-btn 
                      icon 
                      size="small" 
                      color="white" 
                      class="action-btn"
                      @click.prevent="addToCart(product)"
                    >
                      <v-icon color="grey-darken-3">mdi-cart-plus</v-icon>
                    </v-btn>
                  </div>
                </div>
                
                <v-card-text class="pb-2">
                  <p class="text-caption text-primary font-weight-medium mb-1 category-tag">
                    {{ product.category?.name }}
                  </p>
                  <h3 class="text-subtitle-1 font-weight-bold mb-2 product-name">
                    {{ product.name }}
                  </h3>
                  <p v-if="product.description" class="text-body-2 text-medium-emphasis product-desc">
                    {{ truncate(product.description, 60) }}
                  </p>
                </v-card-text>
                <v-card-actions class="pt-0 px-4 pb-4">
                  <div class="d-flex align-center justify-space-between width-100">
                    <div>
                      <span class="text-h6 font-weight-bold text-primary">
                        ${{ parseFloat(product.price || 0).toFixed(2) }}
                      </span>
                      <span v-if="product.original_price" class="text-body-2 text-medium-emphasis text-decoration-line-through ml-2">
                        ${{ parseFloat(product.original_price).toFixed(2) }}
                      </span>
                    </div>
                    <v-btn 
                      icon 
                      color="primary" 
                      variant="flat"
                      size="small"
                      @click.prevent="addToCart(product)"
                    >
                      <v-icon>mdi-cart-plus</v-icon>
                    </v-btn>
                  </div>
                </v-card-actions>
              </v-card>
            </v-col>
          </v-row>

          <div v-else class="text-center py-16">
            <v-icon size="80" color="grey-lighten-2">mdi-package-variant-closed</v-icon>
            <p class="mt-4 text-h6 text-medium-emphasis">No products available yet</p>
            <v-btn color="primary" variant="tonal" to="/products" class="mt-4">
              Browse All Products
            </v-btn>
          </div>
        </v-container>
      </section>

      <!-- Promo Banner Section -->
      <section class="py-16 promo-section">
        <v-container>
          <v-row>
            <v-col cols="12" md="6">
              <v-card class="promo-card promo-card-1" to="/products">
                <v-card-text>
                  <v-chip color="error" variant="flat" class="mb-2">Sale 20% Off</v-chip>
                  <h3 class="text-h4 font-weight-bold mb-2">Computer Accessories</h3>
                  <p class="text-body-1 mb-4">Upgrade your setup with premium accessories</p>
                  <v-btn color="white" variant="flat">
                    Shop Now
                    <v-icon end>mdi-arrow-right</v-icon>
                  </v-btn>
                </v-card-text>
              </v-card>
            </v-col>
            <v-col cols="12" md="6">
              <v-card class="promo-card promo-card-2" to="/products">
                <v-card-text>
                  <v-chip color="warning" variant="flat" class="mb-2">New Arrivals</v-chip>
                  <h3 class="text-h4 font-weight-bold mb-2">Gaming Gear</h3>
                  <p class="text-body-1 mb-4">Level up your gaming experience</p>
                  <v-btn color="white" variant="flat">
                    Shop Now
                    <v-icon end>mdi-arrow-right</v-icon>
                  </v-btn>
                </v-card-text>
              </v-card>
            </v-col>
          </v-row>
        </v-container>
      </section>

      <!-- Latest Blog Posts -->
      <section v-if="recentContents.length" class="py-16 bg-grey-lighten-5 blog-section">
        <v-container>
          <div class="text-center mb-12">
            <v-chip color="primary" variant="tonal" class="mb-3">Blog</v-chip>
            <h2 class="text-h3 font-weight-bold mb-3">Latest News & Tips</h2>
            <p class="text-body-1 text-medium-emphasis mx-auto" style="max-width: 600px;">
              Stay updated with our latest articles and shopping guides
            </p>
          </div>
          
          <v-row>
            <v-col 
              v-for="content in recentContents" 
              :key="content.id"
              cols="12" 
              md="4"
            >
              <v-card class="blog-card h-100" :to="`/content/${content.id}`">
                <v-img
                  v-if="content.image"
                  :src="`/content/${content.image}`"
                  height="200"
                  cover
                  class="blog-image"
                />
                <div v-else class="blog-placeholder">
                  <v-icon size="48" color="grey-lighten-1">mdi-post</v-icon>
                </div>
                <v-card-text>
                  <div class="d-flex align-center mb-3">
                    <v-icon size="small" class="mr-1">mdi-calendar</v-icon>
                    <span class="text-caption">{{ formatDate(content.created_at) }}</span>
                  </div>
                  <h3 class="text-subtitle-1 font-weight-bold mb-2 blog-title">
                    {{ content.title }}
                  </h3>
                  <p class="text-body-2 text-medium-emphasis blog-excerpt">
                    {{ truncate(content.description, 100) }}
                  </p>
                  <v-btn variant="text" color="primary" class="px-0 mt-2 read-more-btn">
                    Read More
                    <v-icon end size="small">mdi-arrow-right</v-icon>
                  </v-btn>
                </v-card-text>
              </v-card>
            </v-col>
          </v-row>
        </v-container>
      </section>

      <!-- Newsletter Section -->
      <section class="py-16 newsletter-section">
        <v-container>
          <v-row justify="center">
            <v-col cols="12" md="8" lg="6">
              <div class="text-center">
                <v-icon size="48" color="primary" class="mb-4">mdi-email-newsletter</v-icon>
                <h2 class="text-h4 font-weight-bold mb-3">Subscribe to Our Newsletter</h2>
                <p class="text-body-1 text-medium-emphasis mb-6">
                  Get the latest updates on new products and upcoming sales
                </p>
                <v-text-field
                  v-model="newsletterEmail"
                  placeholder="Enter your email address"
                  variant="outlined"
                  density="comfortable"
                  class="newsletter-input"
                >
                  <template v-slot:append>
                    <v-btn color="primary" variant="flat" @click="subscribeNewsletter">
                      Subscribe
                    </v-btn>
                  </template>
                </v-text-field>
                <p class="text-caption text-medium-emphasis mt-3">
                  By subscribing, you agree to our Privacy Policy
                </p>
              </div>
            </v-col>
          </v-row>
        </v-container>
      </section>
    </v-main>

    <!-- Footer -->
    <v-footer class="bg-grey-darken-4 py-16 footer-section">
      <v-container>
        <v-row>
          <v-col cols="12" md="4" class="mb-8 mb-md-0">
            <router-link to="/" class="d-flex align-center text-decoration-none mb-4">
              <v-img :src="'/logo.jpg'" max-height="50" max-width="150" contain />
            </router-link>
            <p class="text-body-2 text-grey-lighten-1 mb-4 footer-desc">
              Your one-stop shop for all computer needs. Quality products at great prices with exceptional customer service.
            </p>
            <div class="d-flex ga-2">
              <v-btn icon variant="tonal" color="grey-lighten-1" size="small">
                <v-icon>mdi-facebook</v-icon>
              </v-btn>
              <v-btn icon variant="tonal" color="grey-lighten-1" size="small">
                <v-icon>mdi-twitter</v-icon>
              </v-btn>
              <v-btn icon variant="tonal" color="grey-lighten-1" size="small">
                <v-icon>mdi-instagram</v-icon>
              </v-btn>
              <v-btn icon variant="tonal" color="grey-lighten-1" size="small">
                <v-icon>mdi-youtube</v-icon>
              </v-btn>
            </div>
          </v-col>
          <v-col cols="6" md="2">
            <h4 class="text-subtitle-1 font-weight-bold mb-4 text-white">Shop</h4>
            <div class="d-flex flex-column ga-2">
              <router-link 
                v-for="category in categories.slice(0, 5)" 
                :key="category.id"
                :to="`/products?category=${category.id}`"
                class="footer-link"
              >
                {{ category.name }}
              </router-link>
              <router-link to="/products" class="footer-link">
                All Products
              </router-link>
            </div>
          </v-col>
          <v-col cols="6" md="2">
            <h4 class="text-subtitle-1 font-weight-bold mb-4 text-white">Account</h4>
            <div class="d-flex flex-column ga-2">
              <router-link to="/login" class="footer-link">
                Login
              </router-link>
              <router-link to="/admin/dashboard" class="footer-link">
                My Account
              </router-link>
              <router-link to="/products" class="footer-link">
                Wishlist
              </router-link>
              <router-link to="/products" class="footer-link">
                Orders
              </router-link>
            </div>
          </v-col>
          <v-col cols="6" md="2">
            <h4 class="text-subtitle-1 font-weight-bold mb-4 text-white">Support</h4>
            <div class="d-flex flex-column ga-2">
              <router-link to="/contents" class="footer-link">
                FAQ
              </router-link>
              <router-link to="/contents" class="footer-link">
                Shipping
              </router-link>
              <router-link to="/contents" class="footer-link">
                Returns
              </router-link>
              <router-link to="/contents" class="footer-link">
                Contact Us
              </router-link>
            </div>
          </v-col>
          <v-col cols="6" md="2">
            <h4 class="text-subtitle-1 font-weight-bold mb-4 text-white">Contact</h4>
            <div class="d-flex flex-column ga-3 text-body-2 text-grey-lighten-1">
              <p class="d-flex align-start">
                <v-icon size="small" class="mr-2 mt-1">mdi-map-marker</v-icon>
                123 Store Street, City
              </p>
              <p class="d-flex align-center">
                <v-icon size="small" class="mr-2">mdi-email</v-icon>
                info@pnycomputer.com
              </p>
              <p class="d-flex align-center">
                <v-icon size="small" class="mr-2">mdi-phone</v-icon>
                +1 234 567 890
              </p>
            </div>
          </v-col>
        </v-row>
        <v-divider class="my-8" color="grey-darken-3" />
        <div class="d-flex flex-wrap justify-space-between align-center ga-4">
          <div class="text-body-2 text-grey-lighten-1">
            &copy; {{ new Date().getFullYear() }} PNy Computer. All rights reserved.
          </div>
          <div class="d-flex align-center ga-4">
            <v-img :src="'/visa.png'" max-height="24" max-width="40" contain v-if="false" />
            <span class="text-caption text-grey-lighten-1">Powered by Laravel & Vue</span>
          </div>
        </div>
      </v-container>
    </v-footer>

    <!-- Snackbar for notifications -->
    <v-snackbar v-model="snackbar" :timeout="2000" :color="snackbarColor">
      {{ snackbarText }}
      <template v-slot:actions>
        <v-btn variant="text" @click="snackbar = false">Close</v-btn>
      </template>
    </v-snackbar>
  </v-app>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()

// Create a custom axios instance for public API calls
const publicAxios = axios.create({
  baseURL: window.location.origin,
  headers: {
    'Accept': 'application/json'
  }
})

// State
const drawer = ref(false)
const showSearch = ref(false)
const searchQuery = ref('')
const cartCount = ref(0)
const wishlistCount = ref(0)
const snackbar = ref(false)
const snackbarText = ref('')
const snackbarColor = ref('success')
const newsletterEmail = ref('')

// Data
const categories = ref([])
const products = ref([])
const brands = ref([])
const banners = ref([])
const contents = ref([])
const categoryBrands = ref([])
const isAuthenticated = ref(false)

// Computed
const activeBanners = computed(() => {
  return banners.value.filter(b => b.status === 1 || b.status === true)
})

const featuredProducts = computed(() => {
  // Get products with status 1 (active) or no status field
  const activeProducts = products.value.filter(p => p.status === 1 || p.status === undefined || p.status === null)
  return activeProducts.slice(0, 8)
})

const recentContents = computed(() => {
  return contents.value.slice(0, 3)
})

// Methods
const getBrandsForCategory = (categoryId) => {
  // First, try to get brands from category-brands relationship
  const category = categories.value.find(c => c.id === categoryId)
  if (category && category.brands && category.brands.length > 0) {
    return category.brands
  }
  
  // Fallback: find brands through category_brands table
  const categoryBrandIds = categoryBrands.value
    .filter(cb => cb.category_id === categoryId)
    .map(cb => cb.brand_id)
  
  return brands.value.filter(b => categoryBrandIds.includes(b.id))
}

const getProductCount = (categoryId) => {
  return products.value.filter(p => p.category_id === categoryId).length
}

const truncate = (text, length) => {
  if (!text) return ''
  return text.length > length ? text.substring(0, length) + '...' : text
}

const formatDate = (date) => {
  if (!date) return ''
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}

const addToCart = (product) => {
  cartCount.value++
  snackbarText.value = `${product.name} added to cart!`
  snackbarColor.value = 'success'
  snackbar.value = true
}

const addToWishlist = (product) => {
  wishlistCount.value++
  snackbarText.value = `${product.name} added to wishlist!`
  snackbarColor.value = 'info'
  snackbar.value = true
}

const quickView = (product) => {
  snackbarText.value = `Quick view: ${product.name}`
  snackbarColor.value = 'info'
  snackbar.value = true
}

const search = () => {
  if (searchQuery.value) {
    router.push({ path: '/products', query: { search: searchQuery.value } })
    showSearch.value = false
  }
}

const subscribeNewsletter = () => {
  if (newsletterEmail.value) {
    snackbarText.value = 'Thank you for subscribing!'
    snackbarColor.value = 'success'
    snackbar.value = true
    newsletterEmail.value = ''
  }
}

// Fetch data
const fetchData = async () => {
  try {
    // Get CSRF token
   
    
    const [categoriesRes, productsRes, brandsRes, bannersRes, contentsRes, categoryBrandsRes] = await Promise.all([
      publicAxios.get('/categories'),
      publicAxios.get('/products'),
      publicAxios.get('/brands'),
      publicAxios.get('/banners'),
      publicAxios.get('/contents'),
      publicAxios.get('/category-brands'),
    ])
    
    categories.value = categoriesRes.data.data || categoriesRes.data || []
    products.value = productsRes.data.data || productsRes.data || []
    brands.value = brandsRes.data.data || brandsRes.data || []
    banners.value = bannersRes.data.data || bannersRes.data || []
    contents.value = contentsRes.data.data || contentsRes.data || []
    categoryBrands.value = categoryBrandsRes.data.data || categoryBrandsRes.data || []
    
    // Check auth separately - don't throw error if not authenticated
    try {
      const authRes = await publicAxios.get('/api/auth/me')
      isAuthenticated.value = !!authRes.data
    } catch (authError) {
      // User not authenticated - that's fine for public homepage
      isAuthenticated.value = false
    }
  } catch (e) {
    console.error('Failed to fetch homepage data:', e)
  }
}

onMounted(() => {
  fetchData()
})
</script>

<style scoped>
/* Header Styles */
.header-nav {
  border-bottom: 1px solid rgba(0, 0, 0, 0.05) !important;
}

.logo-img {
  transition: transform 0.3s ease;
}

.logo-img:hover {
  transform: scale(1.05);
}

.menu-item {
  position: relative;
  transition: color 0.3s ease;
}

.menu-item::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 50%;
  width: 0;
  height: 2px;
  background: rgb(var(--v-theme-primary));
  transition: all 0.3s ease;
  transform: translateX(-50%);
}

.menu-item:hover::after {
  width: 60%;
}

.icon-btn {
  transition: transform 0.2s ease, background 0.2s ease;
}

.icon-btn:hover {
  transform: scale(1.1);
  background: rgba(var(--v-theme-primary), 0.1);
}

.login-btn {
  text-transform: none;
  letter-spacing: 0;
}

.cart-badge {
  font-size: 10px;
}

/* Brand Dropdown */
.brand-dropdown {
  border-radius: 12px !important;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12) !important;
  overflow: hidden;
}

.brand-item {
  border-radius: 8px;
  margin: 2px 4px;
  transition: all 0.2s ease;
}

.brand-item:hover {
  background: rgba(var(--v-theme-primary), 0.08);
}

.view-all-item {
  border-radius: 8px;
  margin: 2px 4px;
}

.view-all-item:hover {
  background: rgba(var(--v-theme-primary), 0.12);
}

/* Hero Section */
.hero-section {
  position: relative;
}

.hero-overlay {
  background: linear-gradient(to right, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 60%, rgba(0,0,0,0.1) 100%);
  height: 100%;
  width: 100%;
  position: absolute;
}

.hero-content {
  animation: fadeInUp 0.8s ease-out;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.hero-title {
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
  line-height: 1.2;
}

.hero-desc {
  text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
}

.hero-btn {
  text-transform: none;
  letter-spacing: 0;
  font-weight: 600;
}

/* Features Bar */
.features-bar {
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
  border-top: 1px solid rgba(0, 0, 0, 0.05);
  border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

/* Categories Section */
.categories-section {
  background: white;
}

.category-card {
  position: relative;
  overflow: hidden;
  border-radius: 16px !important;
  transition: all 0.4s ease;
  animation: fadeInUp 0.6s ease-out backwards;
}

.category-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1) !important;
}

.category-card:hover .category-icon-wrapper {
  transform: scale(1.1);
  background: rgb(var(--v-theme-primary));
}

.category-card:hover .category-icon-wrapper .v-icon {
  color: white !important;
}

.category-card:hover .category-arrow {
  opacity: 1;
  transform: translateX(0);
}

.category-icon-wrapper {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 24px;
  background: linear-gradient(135deg, rgba(var(--v-theme-primary), 0.1) 0%, rgba(var(--v-theme-primary), 0.05) 100%);
  border-radius: 50%;
  margin: 20px auto 10px;
  width: 90px;
  height: 90px;
  transition: all 0.4s ease;
}

.category-arrow {
  position: absolute;
  right: 16px;
  top: 50%;
  transform: translateX(10px) translateY(-50%);
  opacity: 0;
  transition: all 0.3s ease;
  color: rgb(var(--v-theme-primary));
}

/* Featured Products */
.featured-section {
  background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
}

.view-all-btn {
  text-transform: none;
  letter-spacing: 0;
}

.product-card {
  border-radius: 16px !important;
  overflow: hidden;
  transition: all 0.4s ease;
}

.product-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12) !important;
}

.product-card:hover .product-image {
  transform: scale(1.05);
}

.product-card:hover .product-actions {
  opacity: 1;
  transform: translateY(0);
}

.product-image-wrapper {
  position: relative;
  overflow: hidden;
}

.product-image {
  transition: transform 0.5s ease;
}

.product-actions {
  position: absolute;
  top: 10px;
  right: 10px;
  display: flex;
  flex-direction: column;
  gap: 8px;
  opacity: 0;
  transform: translateY(-10px);
  transition: all 0.3s ease;
}

.action-btn {
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15) !important;
}

.action-btn:hover {
  background: rgb(var(--v-theme-primary)) !important;
}

.action-btn:hover .v-icon {
  color: white !important;
}

.category-tag {
  text-transform: uppercase;
  letter-spacing: 0.5px;
  font-size: 11px !important;
}

.product-name {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  line-height: 1.4;
}

.product-desc {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.width-100 {
  width: 100%;
}

/* Promo Section */
.promo-section {
  background: white;
}

.promo-card {
  border-radius: 20px !important;
  overflow: hidden;
  position: relative;
  min-height: 220px;
  display: flex;
  align-items: center;
}

.promo-card-1 {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.promo-card-2 {
  background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.promo-card .v-card-text {
  position: relative;
  z-index: 1;
}

/* Blog Section */
.blog-section {
  background: #f8f9fa;
}

.blog-card {
  border-radius: 16px !important;
  overflow: hidden;
  transition: all 0.4s ease;
}

.blog-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1) !important;
}

.blog-card:hover .blog-image {
  transform: scale(1.05);
}

.blog-image {
  transition: transform 0.5s ease;
}

.blog-placeholder {
  height: 200px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
}

.blog-title {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.blog-excerpt {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.read-more-btn {
  text-transform: none;
  letter-spacing: 0;
}

/* Newsletter Section */
.newsletter-section {
  background: linear-gradient(135deg, rgba(var(--v-theme-primary), 0.05) 0%, rgba(var(--v-theme-primary), 0.1) 100%);
}

.newsletter-input {
  max-width: 500px;
  margin: 0 auto;
}

/* Search Card */
.search-card {
  border-radius: 16px !important;
  overflow: hidden;
}

.search-input {
  border-radius: 0;
}

/* Footer */
.footer-section {
  background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%) !important;
}

.footer-desc {
  max-width: 300px;
  line-height: 1.7;
}

.footer-link {
  color: rgb(158, 158, 158);
  text-decoration: none;
  transition: color 0.3s ease;
  font-size: 14px;
}

.footer-link:hover {
  color: white;
}

/* Responsive */
@media (max-width: 960px) {
  .hero-overlay {
    background: linear-gradient(to bottom, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.4) 100%);
  }
  
  .hero-title {
    font-size: 2rem !important;
  }
  
  .hero-content {
    text-align: center;
  }
  
  .hero-content .v-row {
    justify-content: center !important;
  }
}
</style>

