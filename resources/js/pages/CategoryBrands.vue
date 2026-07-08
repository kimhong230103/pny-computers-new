<template>
  <AuthenticatedLayout>
    <Head title="Category Brands" />
    <v-row>
      <v-col cols="12" md="8">
        <h1 class="text-h4 font-weight-bold">Category Brands</h1>
        <p class="text-subtitle-1 text-medium-emphasis">Manage category-brand relationships</p>
      </v-col>
      <v-col cols="12" md="4" class="d-flex justify-md-end">
        <v-btn
          v-if="$page.props.permissions.some(p => p.slug === 'create-category-brand')"
          class="bg-primary"
          prepend-icon="mdi-plus"
          @click="openCreateModal"
        >
          Create Relationship
        </v-btn>
      </v-col>
    </v-row>

    <v-card elevation="2">
      <v-card-title class="py-3 px-4 d-flex align-center flex-wrap ga-2">
        <v-text-field
          v-model="search"
          prepend-inner-icon="mdi-magnify"
          label="Search relationships"
          single-line
          hide-details
          clearable
          variant="outlined"
          density="compact"
          style="max-width: 220px"
          @update:model-value="onSearchChange"
        ></v-text-field>

        <v-select
          v-model="filterCategoryId"
          :items="filterCategories"
          item-title="name"
          item-value="id"
          label="Filter by Category"
          variant="outlined"
          density="compact"
          hide-details
          clearable
          style="max-width: 200px"
          :loading="loadingFilterCategories"
          @update:model-value="onFilterChange"
        ></v-select>

        <v-select
          v-model="filterBrandId"
          :items="filterBrands"
          item-title="name"
          item-value="id"
          label="Filter by Brand"
          variant="outlined"
          density="compact"
          hide-details
          clearable
          style="max-width: 200px"
          :loading="loadingFilterBrands"
          @update:model-value="onFilterChange"
        ></v-select>

        <v-spacer></v-spacer>
        <v-chip size="small" color="info" variant="tonal">
          Total: {{ totalItems }}
        </v-chip>
      </v-card-title>

      <v-divider></v-divider>

      <v-card-text class="pa-0">
        <v-data-table-server
          :headers="headers"
          :items="categoryBrands"
          :items-length="totalItems"
          :loading="loading"
          :items-per-page="itemsPerPage"
          :page="page"
          class="elevation-0"
          hover
          @update:options="onTableOptionsChange"
        >
          <template v-slot:item.category="{ item }">
            <v-chip color="primary" size="small" v-if="item.category">
              {{ item.category.name }}
            </v-chip>
            <span v-else class="text-medium-emphasis">-</span>
          </template>

          <template v-slot:item.brand="{ item }">
            <v-chip color="secondary" size="small" v-if="item.brand">
              {{ item.brand.name }}
            </v-chip>
            <span v-else class="text-medium-emphasis">-</span>
          </template>

          <template v-slot:item.actions="{ item }">
            <v-btn
              v-if="$page.props.permissions.some(p => p.slug === 'update-category-brand')"
              icon size="small" color="primary" variant="text" @click="editCategoryBrand(item)"
            >
              <v-icon>mdi-pencil</v-icon>
            </v-btn>
            <v-btn
              v-if="$page.props.permissions.some(p => p.slug === 'delete-category-brand')"
              icon size="small" color="error" variant="text" @click="confirmDelete(item)"
            >
              <v-icon>mdi-delete</v-icon>
            </v-btn>
          </template>

          <template v-slot:item.created_at="{ item }">
            {{ formatDate(item.created_at) }}
          </template>
        </v-data-table-server>
      </v-card-text>
    </v-card>

    <!-- Create/Edit Dialog -->
    <v-dialog v-model="dialog" max-width="600px" persistent>
      <v-card>
        <v-card-title class="text-h5 px-4 pt-4">
          {{ isEditing ? 'Edit Relationship' : 'Create Relationship' }}
        </v-card-title>
        <v-card-text>
          <v-form ref="formRef" @submit.prevent="saveCategoryBrand">
            <v-select
              v-model="form.category_id"
              :items="categories"
              item-title="name"
              item-value="id"
              label="Category"
              :rules="[v => !!v || 'Category is required']"
              required
              variant="outlined"
              prepend-inner-icon="mdi-folder"
              :loading="loadingCategories"
            ></v-select>
            <v-select
              v-model="form.brand_id"
              :items="brands"
              item-title="name"
              item-value="id"
              label="Brand"
              :rules="[v => !!v || 'Brand is required']"
              required
              variant="outlined"
              prepend-inner-icon="mdi-tag"
              :loading="loadingBrands"
            ></v-select>
          </v-form>
        </v-card-text>
        <v-card-actions class="pb-4 px-4">
          <v-spacer></v-spacer>
          <v-btn variant="text" class="bg-black" @click="closeDialog">Cancel</v-btn>
          <v-btn color="primary" variant="elevated" @click="saveCategoryBrand" :loading="saving">
            {{ isEditing ? 'Update' : 'Create' }}
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/layout/AuthenticatedLayout.vue'
import axios from 'axios'
import Swal from 'sweetalert2'

// ── SweetAlert2 helpers ───────────────────────────────────────────────────────
const swalSuccess = (title, text = '') =>
  Swal.fire({ icon: 'success', title, text, timer: 2000, showConfirmButton: false, timerProgressBar: true })

const swalError = (title, text = '') =>
  Swal.fire({ icon: 'error', title, text, confirmButtonColor: '#1976d2' })

const swalConfirm = (title, text) =>
  Swal.fire({
    icon:               'warning',
    title,
    text,
    showCancelButton:   true,
    confirmButtonColor: '#d32f2f',
    cancelButtonColor:  '#757575',
    confirmButtonText:  'Yes, Delete',
    cancelButtonText:   'Cancel',
  })

// ── State ─────────────────────────────────────────────────────────────────────
const categoryBrands   = ref([])
const categories       = ref([])
const brands           = ref([])
const filterCategories = ref([])
const filterBrands     = ref([])

const totalItems       = ref(0)
const search           = ref('')
const filterCategoryId = ref(null)
const filterBrandId    = ref(null)
const page             = ref(1)
const itemsPerPage     = ref(10)
const sortBy           = ref([])

const dialog                  = ref(false)
const loading                 = ref(false)
const loadingCategories       = ref(false)
const loadingBrands           = ref(false)
const loadingFilterCategories = ref(false)
const loadingFilterBrands     = ref(false)
const saving                  = ref(false)
const deleting                = ref(false)
const isEditing               = ref(false)
const formRef                 = ref(null)

const form = ref({ id: null, category_id: null, brand_id: null })

const headers = ref([
  { title: 'ID',         key: 'id',         sortable: true  },
  { title: 'Category',   key: 'category',   sortable: false },
  { title: 'Brand',      key: 'brand',      sortable: false },
  { title: 'Created At', key: 'created_at', sortable: true  },
  { title: 'Actions',    key: 'actions',    sortable: false, align: 'center' },
])

// ── Helpers ───────────────────────────────────────────────────────────────────
const formatDate = (date) =>
  new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })

// ── Fetch table data ──────────────────────────────────────────────────────────
const fetchCategoryBrands = async () => {
  loading.value = true
  try {
    const params = {
      page:        page.value,
      per_page:    itemsPerPage.value,
      search:      search.value || undefined,
      category_id: filterCategoryId.value || undefined,
      brand_id:    filterBrandId.value    || undefined,
    }
    if (sortBy.value.length) {
      params.sort_by  = sortBy.value[0].key
      params.sort_dir = sortBy.value[0].order
    }
    const response = await axios.get('/api/category-brands', { params })
    const data = response.data
    if (data?.data && typeof data.total !== 'undefined') {
      categoryBrands.value = data.data
      totalItems.value     = data.total
    } else {
      categoryBrands.value = data
      totalItems.value     = data.length
    }
  } catch (error) {
    console.error('Error fetching category brands:', error)
  } finally {
    loading.value = false
  }
}

const onTableOptionsChange = ({ page: p, itemsPerPage: ipp, sortBy: sb }) => {
  page.value = p; itemsPerPage.value = ipp; sortBy.value = sb
  fetchCategoryBrands()
}

let searchTimer = null
const onSearchChange = () => {
  clearTimeout(searchTimer)
  searchTimer = setTimeout(() => { page.value = 1; fetchCategoryBrands() }, 400)
}

const onFilterChange = () => { page.value = 1; fetchCategoryBrands() }

// ── Filter dropdowns ──────────────────────────────────────────────────────────
const fetchFilterCategories = async () => {
  loadingFilterCategories.value = true
  try {
    const res = await axios.get('/api/categories')
    filterCategories.value = res.data?.data || res.data
  } catch (e) { console.error(e) } finally { loadingFilterCategories.value = false }
}

const fetchFilterBrands = async () => {
  loadingFilterBrands.value = true
  try {
    const res = await axios.get('/api/brands')
    filterBrands.value = res.data?.data || res.data
  } catch (e) { console.error(e) } finally { loadingFilterBrands.value = false }
}

// ── Modal dropdowns ───────────────────────────────────────────────────────────
const fetchCategories = async () => {
  loadingCategories.value = true
  try {
    const res = await axios.get('/api/categories')
    categories.value = res.data?.data || res.data
  } catch (e) { console.error(e) } finally { loadingCategories.value = false }
}

const fetchBrands = async () => {
  loadingBrands.value = true
  try {
    const res = await axios.get('/api/brands')
    brands.value = res.data?.data || res.data
  } catch (e) { console.error(e) } finally { loadingBrands.value = false }
}

// ── CRUD ──────────────────────────────────────────────────────────────────────
const openCreateModal = () => {
  isEditing.value = false
  form.value = { id: null, category_id: null, brand_id: null }
  fetchCategories()
  fetchBrands()
  dialog.value = true
}

const editCategoryBrand = (categoryBrand) => {
  isEditing.value = true
  form.value = {
    id:          categoryBrand.id,
    category_id: categoryBrand.category_id,
    brand_id:    categoryBrand.brand_id,
  }
  fetchCategories()
  fetchBrands()
  dialog.value = true
}

const saveCategoryBrand = async () => {
  const { valid } = await formRef.value.validate()
  if (!valid) return

  saving.value = true
  try {
    if (isEditing.value) {
      await axios.put(`/api/category-brands/${form.value.id}`, form.value)
    } else {
      await axios.post('/api/category-brands', form.value)
    }
    await fetchCategoryBrands()
    closeDialog()
    await swalSuccess(
      isEditing.value ? 'Updated!' : 'Created!',
      `Relationship has been ${isEditing.value ? 'updated' : 'created'} successfully.`
    )
  } catch (error) {
    const message = error.response?.data?.message || 'Failed to save relationship'
    await swalError('Error', message)
    console.error('Error saving category brand:', error)
  } finally {
    saving.value = false
  }
}

const confirmDelete = async (item) => {
  const label = item.category?.name && item.brand?.name
    ? `"${item.category.name} — ${item.brand.name}"`
    : 'this relationship'

  const result = await swalConfirm(
    'Delete Relationship?',
    `Are you sure you want to delete ${label}? This action cannot be undone.`
  )
  if (!result.isConfirmed) return

  deleting.value = true
  try {
    await axios.delete(`/api/category-brands/${item.id}`)
    await fetchCategoryBrands()
    await swalSuccess('Deleted!', 'Relationship has been deleted successfully.')
  } catch (error) {
    await swalError('Error', 'Failed to delete relationship.')
    console.error('Error deleting category brand:', error)
  } finally {
    deleting.value = false
  }
}

const closeDialog = () => {
  dialog.value = false
  form.value   = { id: null, category_id: null, brand_id: null }
  if (formRef.value) formRef.value.reset()
}

onMounted(() => {
  fetchCategoryBrands()
  fetchFilterCategories()
  fetchFilterBrands()
})
</script>