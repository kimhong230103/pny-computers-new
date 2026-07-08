<template>
  <v-app>
    <v-main class="bg-grey-lighten-5">
      <v-container class="py-8">
        <div class="mb-6">
          <h1 class="text-h4 font-weight-bold mb-2">Discounted Products</h1>
          <p class="text-medium-emphasis">Only products with a discount</p>
        </div>

        <v-row>
          <v-col cols="12">
            <v-card class="pa-4" elevation="2">
              <v-row>
                <v-col cols="12" sm="4">
                  <v-text-field
                    v-model="filters.search"
                    placeholder="Search products..."
                    prepend-inner-icon="mdi-magnify"
                    variant="outlined"
                    density="compact"
                    hide-details
                    @keyup.enter="applyFilters"
                  />
                </v-col>

                <v-col cols="12" sm="3">
                  <v-select
                    v-model="sortBy"
                    :items="sortOptions"
                    item-title="title"
                    item-value="value"
                    label="Sort"
                    variant="outlined"
                    density="compact"
                    hide-details
                    @update:model-value="applyFilters"
                  />
                </v-col>

                <v-col cols="12" sm="5" class="d-flex align-center">
                  <v-btn class="me-2" color="primary" variant="tonal" @click="applyFilters">
                    Apply
                  </v-btn>
                  <v-btn color="secondary" variant="outlined" @click="resetFilters">
                    Clear
                  </v-btn>
                </v-col>
              </v-row>

              <v-row v-if="loading" class="mt-2">
                <v-col v-for="n in 8" :key="n" cols="12" sm="6" lg="3">
                  <v-skeleton-loader type="image, card" />
                </v-col>
              </v-row>

              <v-row v-else-if="products.length">
                <v-col v-for="product in products" :key="product.id" cols="12" sm="6" lg="3">
                  <v-card class="product-card h-100">
                    <v-img
                      :src="product.productImages && product.productImages.length
                        ? `/product/${product.productImages[0].image}`
                        : '/logo.jpg'"
                      height="200"
                      cover
                    />

                    <v-card-text>
                      <div class="d-flex align-center justify-space-between mb-1">
                        <p class="text-caption text-primary mb-0">{{ product.category?.name }}</p>
                        <v-chip color="error" size="small" variant="flat">
                          -{{ Number(product.discount || 0).toFixed(0) }}%
                        </v-chip>
                      </div>

                      <h3 class="text-subtitle-1 font-weight-medium mb-2 product-name">{{ product.name }}</h3>
                      <p
                        v-if="product.description"
                        class="text-body-2 text-medium-emphasis mb-3 product-desc"
                      >
                        {{ truncate(product.description, 60) }}
                      </p>

                      <div class="d-flex align-center justify-space-between">
                        <div>
                          <span class="text-h6 font-weight-bold text-primary">
                            ${{ parseFloat(product.price || 0).toFixed(2) }}
                          </span>
                          <div class="text-caption text-medium-emphasis" v-if="product.original_price && Number(product.original_price) > 0">
                            <span class="text-decoration-line-through">${{ parseFloat(product.original_price).toFixed(2) }}</span>
                          </div>
                        </div>
                        <v-btn icon size="small" color="primary" variant="tonal" @click.stop="addToCart(product)">
                          <v-icon>mdi-cart-plus</v-icon>
                        </v-btn>
                      </div>
                    </v-card-text>
                  </v-card>
                </v-col>
              </v-row>

              <v-card v-else class="pa-12 text-center mt-3">
                <v-icon size="64" color="grey-lighten-1">mdi-tag-outline</v-icon>
                <h3 class="text-h6 mt-4">No discounted products found</h3>
                <p class="text-body-2 text-medium-emphasis mt-2">Try adjusting search or sort.</p>
              </v-card>
            </v-card>
          </v-col>
        </v-row>
      </v-container>
    </v-main>
  </v-app>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const loading = ref(false)
const products = ref([])

const filters = ref({
  search: '',
})

const sortBy = ref('discount_desc')
const sortOptions = [
  { title: 'Biggest Discount', value: 'discount_desc' },
  { title: 'Price: Low to High', value: 'price_asc' },
  { title: 'Price: High to Low', value: 'price_desc' },
  { title: 'Name: A-Z', value: 'name_asc' },
]

const truncate = (text, length) => {
  if (!text) return ''
  return text.length > length ? text.substring(0, length) + '...' : text
}

const applyFilters = async () => {
  loading.value = true
  try {
    const params = {
      ...(filters.value.search && { search: filters.value.search }),
    }

    // backend currently doesn't provide discounted-only filter.
    // We filter client-side for now.
    const res = await axios.get('/api/products', { params })
    const data = res.data?.data || res.data || []

    let list = data.filter(p => Number(p.discount || 0) > 0)

    if (sortBy.value === 'discount_desc') list.sort((a, b) => (Number(b.discount || 0) - Number(a.discount || 0)))
    if (sortBy.value === 'price_asc') list.sort((a, b) => (a.price || 0) - (b.price || 0))
    if (sortBy.value === 'price_desc') list.sort((a, b) => (b.price || 0) - (a.price || 0))
    if (sortBy.value === 'name_asc') list.sort((a, b) => (a.name || '').localeCompare(b.name || ''))

    products.value = list
  } finally {
    loading.value = false
  }
}

const resetFilters = () => {
  filters.value.search = ''
  sortBy.value = 'discount_desc'
  applyFilters()
}

const addToCart = () => {
  // keep existing cart logic elsewhere (out of scope)
}

onMounted(() => {
  applyFilters()
})
</script>

<style scoped>
.product-card {
  border-radius: 16px !important;
  overflow: hidden;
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

