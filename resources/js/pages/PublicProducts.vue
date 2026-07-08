<template>
  <v-app>
    <!-- Header / Navigation -->
    <v-app-bar elevation="1" color="white">
      <v-container class="d-flex align-center py-0">
        <!-- Logo -->
        <router-link to="/" class="d-flex align-center text-decoration-none">
          <v-img :src="'/logo.jpg'" max-height="40" max-width="120" contain />
        </router-link>

        <v-spacer />

        <!-- Desktop Menu -->
        <nav class="d-none d-md-flex align-center ga-6">
          <v-menu 
            v-for="category in categories" 
            :key="category.id"
            open-on-hover
          >
            <template v-slot:activator="{ props }">
              <v-btn 
                variant="text" 
                v-bind="props"
                class="text-none"
              >
                {{ category.name }}
                <v-icon end size="small">mdi-chevron-down</v-icon>
              </v-btn>
            </template>
            <v-list density="compact" max-width="200">
              <v-list-item
                v-for="brand in getBrandsForCategory(category.id)"
                :key="brand.id"
                :to="`/brand/${brand.id}`"
              >
                <v-list-item-title>{{ brand.name }}</v-list-item-title>
              </v-list-item>
              <v-divider />
              <v-list-item :to="`/category/${category.id}`">
                <v-list-item-title class="text-primary font-weight-medium">
                  View {{ category.name }} Products
                </v-list-item-title>
              </v-list-item>
            </v-list>
          </v-menu>
          
          <v-btn variant="text" to="/products" class="text-primary font-weight-bold">Products</v-btn>
          <v-btn variant="text" to="/contents">Blog</v-btn>
        </nav>

        <v-spacer />

        <!-- Search & Cart -->
        <div class="d-flex align-center ga-2">
          <v-btn icon variant="text" @click="showSearch = true">
            <v-icon>mdi-magnify</v-icon>
          </v-btn>
          <v-btn icon variant="text">
            <v-icon>mdi-cart-outline</v-icon>
            <v-badge 
              v-if="cartCount > 0" 
              :content="cartCount" 
              color="error" 
              floating 
            />
          </v-btn>
          <v-btn 
            v-if="!isAuthenticated" 
            variant="tonal" 
            color="primary" 
            to="/login"
          >
            Login
          </v-btn>
          <v-btn 
            v-else 
            variant="tonal" 
            color="primary" 
            to="/admin/dashboard"
          >
            Dashboard
          </v-btn>
          
          <!-- Mobile Menu Button -->
          <v-btn icon variant="text" class="d-md-none" @click="drawer = true">
            <v-icon>mdi-menu</v-icon>
          </v-btn>
        </div>
      </v-container>
    </v-app-bar>


    <!-- Mobile Navigation Drawer -->
    <v-navigation-drawer v-model="drawer" temporary location="right">
      <v-list>
        <v-list-item>
          <v-list-item-title class="font-weight-bold">Menu</v-list-item-title>
        </v-list-item>
        <v-divider />
        <v-list-item to="/">
          <v-list-item-title>Home</v-list-item-title>
        </v-list-item>
        <v-list-item to="/products">
          <v-list-item-title>All Products</v-list-item-title>
        </v-list-item>
        <v-list-item to="/contents">
          <v-list-item-title>Blog</v-list-item-title>
        </v-list-item>
      </v-list>
    </v-navigation-drawer>

    <!-- Main Content -->
    <v-main class="bg-grey-lighten-5">
      <v-container class="py-8">
        <!-- Page Title -->
        <div class="mb-6">
          <h1 class="text-h4 font-weight-bold mb-2">Our Products</h1>
          <p class="text-medium-emphasis">Browse our collection of quality products</p>
        </div>

        <v-row>
          <!-- Filters Sidebar -->
          <v-col cols="12" md="3">
            <v-card class="pa-4" elevation="2">
              <h3 class="text-subtitle-1 font-weight-bold mb-4">Filters</h3>
              
              <!-- Search -->
              <v-text-field
                v-model="filters.search"
                placeholder="Search products..."
                prepend-inner-icon="mdi-magnify"
                variant="outlined"
                density="compact"
                hide-details
                class="mb-4"
                @keyup.enter="applyFilters"
              />

              <!-- Categories -->
              <v-select
                v-model="filters.category"
                :items="categories"
                item-title="name"
                item-value="id"
                label="Category"
                variant="outlined"
                density="compact"
                hide-details
                clearable
                class="mb-4"
                @update:model-value="applyFilters"
              />

              <!-- Price Range -->
              <p class="text-subtitle-2 mb-2">Price Range</p>
              <v-range-slider
                v-model="filters.priceRange"
                :min="0"
                :max="1000"
                :step="10"
                hide-details
                class="mb-4"
                color="primary"
                @end="applyFilters"
              />
              <div class="d-flex justify-space-between text-caption mb-4">
                <span>${{ filters.priceRange[0] }}</span>
                <span>${{ filters.priceRange[1] }}</span>
              </div>

              <!-- Apply Button -->
              <v-btn 
                block 
                color="primary" 
                variant="tonal"
                @click="applyFilters"
              >
                Apply Filters
              </v-btn>
            </v-card>
          </v-col>

          <!-- Products Grid -->
          <v-col cols="12" md="9">
            <!-- Sort & Results Info -->
            <div class="d-flex justify-space-between align-center mb-4">
              <p class="text-body-2 text-medium-emphasis">
                Showing {{ products.length }} products
              </p>
              <v-select
                v-model="sortBy"
                :items="sortOptions"
                item-title="title"
                item-value="value"
                variant="outlined"
                density="compact"
                hide-details
                style="max-width: 200px"
                @update:model-value="applyFilters"
              />
            </div>

            <!-- Loading State -->
            <v-row v-if="loading">
              <v-col 
                v-for="n in 8" 
                :key="n"
                cols="12" 
                sm="6" 
                lg="4"
              >
                <v-card>
                  <v-skeleton-loader type="image, card" />
                </v-card>
              </v-col>
            </v-row>

            <!-- Products -->
            <v-row v-else-if="products.length">
              <v-col 
                v-for="product in products" 
                :key="product.id"
                cols="12" 
                sm="6" 
                lg="4"
              >
                <v-card class="product-card h-100" @click="viewProduct(product)">
                  <v-img
                    :src="product.productImages && product.productImages.length 
                      ? `/product/${product.productImages[0].image}` 
                      : '/logo.jpg'"
                    height="200"
                    cover
                  >
                    <template v-slot:placeholder>
                      <v-row class="fill-height" align="center" justify="center">
                        <v-progress-circular indeterminate color="primary" />
                      </v-row>
                    </template>
                  </v-img>
                  
                  <v-card-text>
                    <p class="text-caption text-primary mb-1">
                      {{ product.category?.name }}
                    </p>
                    <h3 class="text-subtitle-1 font-weight-medium mb-2 product-name">
                      {{ product.name }}
                    </h3>
                    <p class="text-body-2 text-medium-emphasis mb-2 product-desc">
                      {{ truncate(product.description, 80) }}
                    </p>
                    <div class="d-flex align-center justify-space-between">
                      <span class="text-h6 font-weight-bold text-primary">
                        ${{ parseFloat(product.price || 0).toFixed(2) }}
                      </span>
                      <v-btn 
                        icon 
                        size="small" 
                        color="primary" 
                        variant="tonal"
                        @click.stop="addToCart(product)"
                      >
                        <v-icon>mdi-cart-plus</v-icon>
                      </v-btn>
                    </div>
                  </v-card-text>
                </v-card>
              </v-col>
            </v-row>

            <!-- Empty State -->
            <v-card v-else class="pa-12 text-center">
              <v-icon size="64" color="grey-lighten-1">mdi-package-variant-closed</v-icon>
              <h3 class="text-h6 mt-4">No products found</h3>
              <p class="text-body-2 text-medium-emphasis mt-2">
                Try adjusting your filters or search terms
              </p>
              <v-btn 
                color="primary" 
                variant="tonal" 
                class="mt-4"
                @click="resetFilters"
              >
                Clear Filters
              </v-btn>
            </v-card>
          </v-col>
        </v-row>
      </v-container>
    </v-main>

    <!-- Footer -->
    <v-footer class="bg-grey-darken-4 py-8">
      <v-container>
        <v-row>
          <v-col cols="12" class="text-center">
            <p class="text-body-2 text-grey-lighten-1">
              &copy; {{ new Date().getFullYear() }} PNY Computer. All rights reserved.
            </p>
          </v-col>
        </v-row>
      </v-container>
    </v-footer>

    <!-- Snackbar -->
<v-snackbar v-model="snackbar" :timeout="2000" color="success">
      {{ snackbarText }}
    </v-snackbar>

    <!-- Product detail modal -->
    <PublicProductDetailModal
      v-model="productModalOpen"
      :product="selectedProduct"
      @addToCart="addToCart"
    />
  </v-app>
</template>


<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'

const route = useRoute()

// State
const drawer = ref(false)
const showSearch = ref(false)
const loading = ref(true)
const cartCount = ref(0)
const snackbar = ref(false)
const snackbarText = ref('')
const isAuthenticated = ref(false)

// Data
const products = ref([])
const categories = ref([])
const brands = ref([])
const categoryBrands = ref([])

// Filters
const filters = ref({
  search: '',
  category: null,
  brand: null,
  priceRange: [0, 1000]
})

const sortBy = ref('newest')

const sortOptions = [
  { title: 'Newest First', value: 'newest' },
  { title: 'Price: Low to High', value: 'price_asc' },
  { title: 'Price: High to Low', value: 'price_desc' },
  { title: 'Name: A-Z', value: 'name_asc' }
]

// Methods
const getBrandsForCategory = (categoryId) => {
  const category = categories.value.find(c => Number(c.id) === Number(categoryId))
  if (category?.brands?.length) return category.brands

  // Fallback via category_brands join table
  const brandIds = categoryBrands.value
    .filter(cb => Number(cb.category_id) === Number(categoryId))
    .map(cb => Number(cb.brand_id))

  return brands.value.filter(b => brandIds.includes(Number(b.id)))
}


const truncate = (text, length) => {
  if (!text) return ''
  return text.length > length ? text.substring(0, length) + '...' : text
}

const fetchProducts = async () => {
  loading.value = true
  try {
    const params = {
      ...(filters.value.category && { category_id: filters.value.category }),
      ...(filters.value.search && { search: filters.value.search })
    }
    
    const { data } = await axios.get('/api/products', { params })
    let productsData = data.data || data
    
    // Filter by price
    productsData = productsData.filter(p => {
      const price = parseFloat(p.price || 0)
      return price >= filters.value.priceRange[0] && price <= filters.value.priceRange[1]
    })
    
    // Sort
    if (sortBy.value === 'price_asc') {
      productsData.sort((a, b) => (a.price || 0) - (b.price || 0))
    } else if (sortBy.value === 'price_desc') {
      productsData.sort((a, b) => (b.price || 0) - (a.price || 0))
    } else if (sortBy.value === 'name_asc') {
      productsData.sort((a, b) => a.name.localeCompare(b.name))
    }
    
    products.value = productsData
  } catch (e) {
    console.error('Failed to fetch products:', e)
  } finally {
    loading.value = false
  }
}

const fetchCategories = async () => {
  try {
    const { data } = await axios.get('/api/categories')
    categories.value = data.data || data
  } catch (e) {
    console.error('Failed to fetch categories:', e)
  }
}

const fetchData = async () => {
  await Promise.all([fetchProducts(), fetchCategories()])
  
  // Check auth
  try {
    const { data } = await axios.get('/api/auth/me')
    isAuthenticated.value = !!data
  } catch (e) {
    isAuthenticated.value = false
  }
}

const applyFilters = () => {
  fetchProducts()
}

const resetFilters = () => {
  filters.value = {
    search: '',
    category: null,
    brand: null,
    priceRange: [0, 1000]
  }
  sortBy.value = 'newest'
  fetchProducts()
}

import PublicProductDetailModal from './PublicProductDetailModal.vue'

const productModalOpen = ref(false)
const selectedProduct = ref(null)

const viewProduct = (product) => {
  selectedProduct.value = product
  productModalOpen.value = true
}


const addToCart = (product) => {
  cartCount.value++
  snackbarText.value = `${product.name} added to cart!`
  snackbar.value = true
}

onMounted(() => {
  // Check for query params
  if (route.query.category) {
    filters.value.category = parseInt(route.query.category)
  }
  if (route.query.search) {
    filters.value.search = route.query.search
  }
  
  fetchData()
})
</script>

<style scoped>
.product-card {
  cursor: pointer;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.product-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 16px rgba(0,0,0,0.1) !important;
}

.product-name {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.product-desc {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>

