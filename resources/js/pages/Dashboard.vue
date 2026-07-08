<template>
  <AuthenticatedLayout>
    <Head title="Dashboard" />

    <!-- Welcome Section -->
    <v-row class="mb-4">
      <v-col cols="12">
        <div class="d-flex justify-space-between align-center">
          <div>
            <h1 class="text-h4 font-weight-bold">Dashboard</h1>
            <p class="text-subtitle-1 text-medium-emphasis mt-1">
              Welcome back! Here's what's happening with your store.
            </p>
          </div>
          <v-btn
            color="primary"
            prepend-icon="mdi-refresh"
            @click="refreshData"
            :loading="loading"
          >
            Refresh
          </v-btn>
        </div>
      </v-col>
    </v-row>

    <!-- Stats Cards -->
    <v-row>
      <v-col cols="12" sm="6" lg="4" xl="2">
        <v-card elevation="2" class="stat-card">
          <v-card-text class="d-flex align-center pa-4">
            <div class="stat-icon-wrapper bg-blue-lighten-5">
              <v-icon color="primary" size="28">mdi-shape</v-icon>
            </div>
            <div class="ml-3">
              <p class="text-caption text-medium-emphasis mb-0">Categories</p>
              <h2 class="text-h5 font-weight-bold">{{ stats.totalCategories || 0 }}</h2>
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" sm="6" lg="4" xl="2">
        <v-card elevation="2" class="stat-card">
          <v-card-text class="d-flex align-center pa-4">
            <div class="stat-icon-wrapper bg-green-lighten-5">
              <v-icon color="success" size="28">mdi-tag-multiple</v-icon>
            </div>
            <div class="ml-3">
              <p class="text-caption text-medium-emphasis mb-0">Brands</p>
              <h2 class="text-h5 font-weight-bold">{{ stats.totalBrands || 0 }}</h2>
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" sm="6" lg="4" xl="2">
        <v-card elevation="2" class="stat-card">
          <v-card-text class="d-flex align-center pa-4">
            <div class="stat-icon-wrapper bg-purple-lighten-5">
              <v-icon color="purple" size="28">mdi-package-variant</v-icon>
            </div>
            <div class="ml-3">
              <p class="text-caption text-medium-emphasis mb-0">Products</p>
              <h2 class="text-h5 font-weight-bold">{{ stats.totalProducts || 0 }}</h2>
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" sm="6" lg="4" xl="2">
        <v-card elevation="2" class="stat-card">
          <v-card-text class="d-flex align-center pa-4">
            <div class="stat-icon-wrapper bg-orange-lighten-5">
              <v-icon color="orange" size="28">mdi-file-document-multiple</v-icon>
            </div>
            <div class="ml-3">
              <p class="text-caption text-medium-emphasis mb-0">Contents</p>
              <h2 class="text-h5 font-weight-bold">{{ stats.totalContents || 0 }}</h2>
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" sm="6" lg="4" xl="2">
        <v-card elevation="2" class="stat-card">
          <v-card-text class="d-flex align-center pa-4">
            <div class="stat-icon-wrapper bg-red-lighten-5">
              <v-icon color="error" size="28">mdi-image-multiple</v-icon>
            </div>
            <div class="ml-3">
              <p class="text-caption text-medium-emphasis mb-0">Banners</p>
              <h2 class="text-h5 font-weight-bold">{{ stats.totalBanners || 0 }}</h2>
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" sm="6" lg="4" xl="2">
        <v-card elevation="2" class="stat-card">
          <v-card-text class="d-flex align-center pa-4">
            <div class="stat-icon-wrapper bg-teal-lighten-5">
              <v-icon color="teal" size="28">mdi-account-group</v-icon>
            </div>
            <div class="ml-3">
              <p class="text-caption text-medium-emphasis mb-0">Users</p>
              <h2 class="text-h5 font-weight-bold">{{ stats.totalUsers || 0 }}</h2>
            </div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <!-- Quick Actions -->
    <!-- <v-row class="mt-2 mb-4">
      <v-col cols="12">
        <v-card elevation="2" class="pa-3">
          <div class="d-flex flex-wrap ga-2">
            <v-btn
              color="primary"
              variant="tonal"
              prepend-icon="mdi-plus"
              to="/admin/categories"
            >
              Add Category
            </v-btn>
            <v-btn
              color="success"
              variant="tonal"
              prepend-icon="mdi-plus"
              to="/admin/brands"
            >
              Add Brand
            </v-btn>
            <v-btn
              color="purple"
              variant="tonal"
              prepend-icon="mdi-plus"
              to="/admin/products"
            >
              Add Product
            </v-btn>
            <v-btn
              color="orange"
              variant="tonal"
              prepend-icon="mdi-plus"
              to="/admin/contents"
            >
              Add Content
            </v-btn>
            <v-btn
              color="error"
              variant="tonal"
              prepend-icon="mdi-plus"
              to="/admin/banners"
            >
              Add Banner
            </v-btn>
          </div>
        </v-card>
      </v-col>
    </v-row> -->

    <!-- Charts Row -->
    <v-row>
      <v-col cols="12" lg="6">
        <v-card elevation="2">
          <v-card-title class="d-flex align-center py-4 px-6">
            <v-icon class="mr-2" color="primary">mdi-chart-bar</v-icon>
            Products by Category
          </v-card-title>
          <v-divider />
          <v-card-text class="pa-0">
            <div style="height: 300px" class="pa-4">
              <Bar v-if="chartReady && categoryChartData.labels.length" :data="categoryChartData" :options="chartOptions" />
              <div v-else class="d-flex align-center justify-center fill-height text-medium-emphasis">
                <div class="text-center">
                  <v-icon size="48" color="grey-lighten-1">mdi-chart-bar</v-icon>
                  <p class="mt-2">No category data available</p>
                </div>
              </div>
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" lg="6">
        <v-card elevation="2">
          <v-card-title class="d-flex align-center py-4 px-6">
            <v-icon class="mr-2" color="success">mdi-view-grid</v-icon>
            Overview Stats
          </v-card-title>
          <v-divider />
          <v-card-text>
            <v-list lines="two" class="pa-0">
              <v-list-item>
                <template v-slot:prepend>
                  <v-avatar color="green-lighten-5" size="40">
                    <v-icon color="success">mdi-tag-multiple</v-icon>
                  </v-avatar>
                </template>
                <v-list-item-title>Total Brands</v-list-item-title>
                <v-list-item-subtitle>Available in system</v-list-item-subtitle>
                <template v-slot:append>
                  <span class="text-h6 font-weight-bold">{{ summaryData.totalBrands || 0 }}</span>
                </template>
              </v-list-item>
              <v-divider inset />
              <v-list-item>
                <template v-slot:prepend>
                  <v-avatar color="blue-lighten-5" size="40">
                    <v-icon color="primary">mdi-shape</v-icon>
                  </v-avatar>
                </template>
                <v-list-item-title>Active Categories</v-list-item-title>
                <v-list-item-subtitle>Categories with products</v-list-item-subtitle>
                <template v-slot:append>
                  <span class="text-h6 font-weight-bold">{{ categoryChartData.labels.length }}</span>
                </template>
              </v-list-item>
            </v-list>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <!-- Recent Products Table -->
    <v-row class="mt-4">
      <v-col cols="12">
        <v-card elevation="2">
          <v-card-title class="d-flex align-center justify-space-between py-4 px-6">
            <div class="d-flex align-center">
              <v-icon class="mr-2" color="purple">mdi-package-variant</v-icon>
              Recent Products
            </div>
            <v-btn variant="text" color="primary" to="/admin/products">
              View All
              <v-icon end>mdi-arrow-right</v-icon>
            </v-btn>
          </v-card-title>
          <v-divider />
          
          <v-card-text class="pa-0">
            <v-data-table
              :headers="productHeaders"
              :items="recentProducts"
              :loading="productsLoading"
              class="elevation-0"
              :items-per-page="5"
            >
              <template #item.image="{ item }">
                <v-avatar size="40" rounded="lg" class="my-2">
                  <v-img 
                    v-if="item.productImages && item.productImages.length" 
                    :src="`/product/${item.productImages[0].image}`" 
                    cover
                  />
                  <v-icon v-else>mdi-image</v-icon>
                </v-avatar>
              </template>

              <template #item.name="{ item }">
                <div>
                  <p class="font-weight-medium mb-0">{{ item.name }}</p>
                  <p class="text-caption text-medium-emphasis mb-0">{{ item.slug }}</p>
                </div>
              </template>

              <template #item.category="{ item }">
                <v-chip size="small" color="blue" variant="tonal" v-if="item.category">
                  {{ item.category.name }}
                </v-chip>
                <span v-else class="text-medium-emphasis">-</span>
              </template>

              <template #item.price="{ item }">
                <span class="font-weight-bold">${{ parseFloat(item.price || 0).toFixed(2) }}</span>
              </template>

              <template #item.status="{ item }">
                <v-chip 
                  :color="item.status === 1 || item.status === true || item.status === 'active' ? 'success' : 'grey'" 
                  size="small" 
                  variant="flat"
                >
                  {{ item.status === 1 || item.status === true || item.status === 'active' ? 'Active' : 'Inactive' }}
                </v-chip>
              </template>

              <template #item.created_at="{ item }">
                {{ formatDate(item.created_at) }}
              </template>

              <template #no-data>
                <div class="text-center py-8">
                  <v-icon size="48" color="grey-lighten-1">mdi-package-variant-closed</v-icon>
                  <p class="mt-2 text-medium-emphasis">No products found</p>
                  <v-btn color="primary" class="mt-2" to="/admin/products" variant="tonal">
                    Add Product
                  </v-btn>
                </div>
              </template>
            </v-data-table>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/layout/AuthenticatedLayout.vue'
import axios from 'axios'
import { Bar, Doughnut } from 'vue-chartjs'
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale,
  ArcElement
} from 'chart.js'

ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale, ArcElement)

/* --- STATE --- */
const loading = ref(false)
const productsLoading = ref(false)
const chartReady = ref(false)

const stats = ref({
  totalCategories: 0,
  totalBrands: 0,
  totalProducts: 0,
  totalContents: 0,
  totalBanners: 0,
  totalUsers: 0
})

const recentProducts = ref([])
const productsByCategory = ref([])
const summaryData = ref({
  totalBrands: 0
})

/* --- TABLE CONFIG --- */
const productHeaders = [
  { title: 'Image', key: 'image', sortable: false, width: '80px' },
  { title: 'Product', key: 'name' },
  { title: 'Category', key: 'category' },
  { title: 'Price', key: 'price' },
  { title: 'Status', key: 'status' },
  { title: 'Date', key: 'created_at' }
]

/* --- CHART CONFIG --- */
const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: { 
    legend: { display: false } 
  },
  scales: { 
    y: { 
      beginAtZero: true,
      ticks: { stepSize: 1 }
    } 
  }
}

const doughnutOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: { 
    legend: { 
      position: 'right',
      labels: { boxWidth: 12 }
    } 
  }
}

/* --- COMPUTED --- */
const categoryChartData = computed(() => ({
  labels: productsByCategory.value.map(c => c.name),
  datasets: [{
    label: 'Products',
    backgroundColor: [
      '#1976D2', '#388E3C', '#7B1FA2', '#F57C00', '#D32F2F',
      '#0097A7', '#5D4037', '#455A64', '#C2185B', '#512DA8'
    ],
    data: productsByCategory.value.map(c => c.products_count)
  }]
}))

/* --- METHODS --- */
const formatDate = (date) => {
  if (!date) return '-'
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}

const fetchStats = async () => {
  try {
    const { data } = await axios.get('/api/dashboard/stats')
    stats.value = data
  } catch (e) {
    console.error('Failed to fetch stats:', e)
  }
}

const fetchRecentProducts = async () => {
  productsLoading.value = true
  try {
    const { data } = await axios.get('/api/dashboard/recent-products', {
      params: { per_page: 5 }
    })
    recentProducts.value = data.data
  } catch (e) {
    console.error('Failed to fetch recent products:', e)
  } finally {
    productsLoading.value = false
  }
}

const fetchSummary = async () => {
  try {
    const { data } = await axios.get('/api/dashboard/summary')
    productsByCategory.value = data.productsByCategory || []
    summaryData.value = {
      totalBrands: data.totalBrands || 0
    }
    chartReady.value = true
  } catch (e) {
    console.error('Failed to fetch summary:', e)
  }
}

const refreshData = async () => {
  loading.value = true
  await Promise.all([
    fetchStats(),
    fetchRecentProducts(),
    fetchSummary()
  ])
  loading.value = false
}

onMounted(() => {
  refreshData()
})
</script>

<style scoped>
.stat-card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  border-radius: 12px;
}

.stat-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
}

.stat-icon-wrapper {
  width: 56px;
  height: 56px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.bg-blue-lighten-5 { background-color: #E3F2FD; }
.bg-green-lighten-5 { background-color: #E8F5E9; }
.bg-purple-lighten-5 { background-color: #F3E5F5; }
.bg-orange-lighten-5 { background-color: #FFF3E0; }
.bg-red-lighten-5 { background-color: #FFEBEE; }
.bg-teal-lighten-5 { background-color: #E0F2F1; }
</style>

