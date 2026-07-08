<template>
  <AuthenticatedLayout>
    <Head title="Categories" />
    <v-row>
      <v-col cols="12" md="8">
        <h1 class="text-h4 font-weight-bold">Categories</h1>
        <p class="text-subtitle-1 text-medium-emphasis">Manage product categories</p>
      </v-col>
      <v-col cols="12" md="4" class="d-flex justify-md-end">
        <v-btn
          v-if="$page.props.permissions.some(p => p.slug === 'create-category')"
          class="bg-primary"
          prepend-icon="mdi-plus"
          @click="openCreateModal"
        >
          Create Category
        </v-btn>
      </v-col>
    </v-row>

    <v-card elevation="2">
      <v-card-title class="py-3 px-4 d-flex align-center">
        <v-text-field
          v-model="search"
          prepend-inner-icon="mdi-magnify"
          label="Search categories"
          single-line
          hide-details
          clearable
          variant="outlined"
          density="compact"
          class="max-width-300"
          @update:model-value="onSearchChange"
        ></v-text-field>
        <v-spacer></v-spacer>
        <v-chip size="small" color="info" variant="tonal">
          Total: {{ totalItems }}
        </v-chip>
      </v-card-title>

      <v-divider></v-divider>

      <v-card-text class="pa-0">
        <v-data-table-server
          :headers="headers"
          :items="categories"
          :items-length="totalItems"
          :loading="loading"
          :items-per-page="itemsPerPage"
          :page="page"
          class="elevation-0"
          hover
          @update:options="onTableOptionsChange"
        >
          <template v-slot:item.status="{ item }">
            <v-chip :color="item.status ? 'success' : 'error'" size="small">
              {{ item.status ? 'Active' : 'Inactive' }}
            </v-chip>
          </template>

          <template v-slot:item.brands="{ item }">
            <div class="d-flex flex-wrap ga-1 py-1">
              <template v-if="item.brands && item.brands.length">
                <v-chip
                  v-for="brand in item.brands"
                  :key="brand.id"
                  size="x-small"
                  color="secondary"
                  variant="tonal"
                >
                  {{ brand.name }}
                </v-chip>
              </template>
              <span v-else class="text-medium-emphasis text-caption">—</span>
            </div>
          </template>

          <template v-slot:item.creator="{ item }">
            {{ item.creator?.name || '—' }}
          </template>

          <template v-slot:item.created_at="{ item }">
            {{ formatDate(item.created_at) }}
          </template>

          <template v-slot:item.actions="{ item }">
            <v-btn
              v-if="$page.props.permissions.some(p => p.slug === 'update-category')"
              icon size="small" color="primary" variant="text" @click="editCategory(item)"
            >
              <v-icon>mdi-pencil</v-icon>
            </v-btn>
            <v-btn
              v-if="$page.props.permissions.some(p => p.slug === 'delete-category')"
              icon size="small" color="error" variant="text" @click="confirmDelete(item)"
            >
              <v-icon>mdi-delete</v-icon>
            </v-btn>
          </template>
        </v-data-table-server>
      </v-card-text>
    </v-card>

    <!-- Create/Edit Dialog -->
    <v-dialog v-model="dialog" max-width="600px" persistent>
      <v-card>
        <v-card-title class="text-h5 px-4 pt-4">
          {{ isEditing ? 'Edit Category' : 'Create Category' }}
        </v-card-title>
        <v-card-text>
          <v-form ref="formRef" @submit.prevent="saveCategory">
            <v-text-field
              v-model="form.name"
              label="Category Name"
              :rules="[v => !!v || 'Name is required']"
              required
              variant="outlined"
              prepend-inner-icon="mdi-folder"
            ></v-text-field>

            <!-- Multi-select Brands -->
            <v-select
              v-model="form.brand_ids"
              :items="brands"
              item-title="name"
              item-value="id"
              label="Brands"
              variant="outlined"
              prepend-inner-icon="mdi-tag-multiple"
              multiple
              chips
              closable-chips
              clearable
              :loading="loadingBrands"
              hint="Select one or more brands for this category"
              persistent-hint
            ></v-select>

            <v-text-field
              v-model="form.order"
              label="Order"
              type="number"
              variant="outlined"
              prepend-inner-icon="mdi-sort-numeric"
              class="mt-3"
            ></v-text-field>

            <v-select
              v-model="form.status"
              label="Status"
              :items="[
                { title: 'Active', value: true },
                { title: 'Inactive', value: false }
              ]"
              item-title="title"
              item-value="value"
              variant="outlined"
              prepend-inner-icon="mdi-toggle-switch"
            ></v-select>
          </v-form>
        </v-card-text>
        <v-card-actions class="pb-4 px-4">
          <v-spacer></v-spacer>
          <v-btn variant="text" class="bg-black" @click="closeDialog">Cancel</v-btn>
          <v-btn color="primary" variant="elevated" @click="saveCategory" :loading="saving">
            {{ isEditing ? 'Update' : 'Create' }}
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <!-- Delete Confirmation Dialog -->
    <v-dialog v-model="deleteDialog" max-width="500px">
      <v-card>
        <v-card-title class="text-h5 px-4 pt-4">Confirm Delete</v-card-title>
        <v-card-text class="pa-4">
          Are you sure you want to delete this category? This action cannot be undone.
        </v-card-text>
        <v-card-actions class="pb-4 px-4">
          <v-spacer></v-spacer>
          <v-btn variant="text" @click="deleteDialog = false">Cancel</v-btn>
          <v-btn color="error" variant="elevated" @click="deleteCategory" :loading="deleting">Delete</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue'
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/layout/AuthenticatedLayout.vue'
import axios from 'axios'
import Swal from 'sweetalert2'

// ── State ─────────────────────────────────────────────────────────────────────
const categories   = ref([])
const brands       = ref([])
const totalItems   = ref(0)
const search       = ref('')
const page         = ref(1)
const itemsPerPage = ref(10)
const sortBy       = ref([])

const dialog        = ref(false)
const deleteDialog  = ref(false)
const loading       = ref(false)
const loadingBrands = ref(false)
const saving        = ref(false)
const deleting      = ref(false)
const isEditing     = ref(false)
const itemToDelete  = ref(null)
const formRef       = ref(null)

const form = ref({
  id:        null,
  name:      '',
  brand_ids: [],
  order:     0,
  status:    true
})

const headers = ref([
  { title: 'ID',         key: 'id',         sortable: true  },
  { title: 'Name',       key: 'name',       sortable: true  },
  { title: 'Slug',       key: 'slug',       sortable: true  },
  { title: 'Brands',     key: 'brands',     sortable: false },
  { title: 'Order',      key: 'order',      sortable: true  },
  { title: 'Status',     key: 'status',     sortable: true  },
  { title: 'Created At', key: 'created_at', sortable: true  },
  { title: 'Creator',    key: 'creator',    sortable: false },
  { title: 'Actions',    key: 'actions',    sortable: false, align: 'center' }
])

// ── Helpers ───────────────────────────────────────────────────────────────────
const formatDate = (date) =>
  new Date(date).toLocaleDateString('en-US', {
    year: 'numeric', month: 'short', day: 'numeric'
  })

// ── Fetch categories (server-side pagination) ─────────────────────────────────
const fetchCategories = async () => {
  loading.value = true
  try {
    const params = {
      page:     page.value,
      per_page: itemsPerPage.value,
      search:   search.value || undefined,
    }

    if (sortBy.value.length) {
      params.sort_by  = sortBy.value[0].key
      params.sort_dir = sortBy.value[0].order
    }

    const response = await axios.get('/api/categories', { params })
    const data = response.data

    if (data?.data && typeof data.total !== 'undefined') {
      categories.value = data.data
      totalItems.value = data.total
    } else {
      categories.value = data
      totalItems.value = data.length
    }
  } catch (error) {
    console.error('Error fetching categories:', error)
  } finally {
    loading.value = false
  }
}

const onTableOptionsChange = ({ page: p, itemsPerPage: ipp, sortBy: sb }) => {
  page.value         = p
  itemsPerPage.value = ipp
  sortBy.value       = sb
  fetchCategories()
}

let searchTimer = null
const onSearchChange = () => {
  clearTimeout(searchTimer)
  searchTimer = setTimeout(() => {
    page.value = 1
    fetchCategories()
  }, 400)
}

// ── Next order helper ─────────────────────────────────────────────────────────
const fetchNextOrder = async (url) => {
  try {
    const res = await axios.get(url)
    return res.data?.next_order ?? 0
  } catch {
    return 0
  }
}

// ── Fetch all brands for multiselect ─────────────────────────────────────────
const fetchBrands = async () => {
  loadingBrands.value = true
  try {
    const response = await axios.get('/api/brands', { params: { per_page: 1000 } })
    brands.value = response.data?.data || response.data
  } catch (error) {
    console.error('Error fetching brands:', error)
  } finally {
    loadingBrands.value = false
  }
}

// ── CRUD ──────────────────────────────────────────────────────────────────────
const openCreateModal = async () => {
  isEditing.value = false
  const next = await fetchNextOrder('/api/categories/max-order')
  form.value = { id: null, name: '', brand_ids: [], order: next, status: true }
  fetchBrands()
  dialog.value = true
}

const editCategory = (category) => {
  isEditing.value = true
  form.value = {
    id:        category.id,
    name:      category.name,
    brand_ids: category.brands?.map(b => b.id) || [],
    order:     category.order || 0,
    status:    category.status
  }
  fetchBrands()
  dialog.value = true
}

const saveCategory = async () => {
  const { valid } = await formRef.value.validate()
  if (!valid) return

  saving.value = true
  try {
    const payload = {
      name:      form.value.name,
      brand_ids: form.value.brand_ids,
      order:     form.value.order,
      status:    form.value.status,
    }

    if (isEditing.value) {
      await axios.put(`/api/categories/${form.value.id}`, payload)
    } else {
      await axios.post('/api/categories', payload)
    }

    await fetchCategories()
    closeDialog()
    Swal.fire({ icon: 'success', title: 'Success', text: `Category ${isEditing.value ? 'updated' : 'created'} successfully`, timer: 2000, showConfirmButton: false })
  } catch (error) {
    const message = error.response?.data?.message || 'Failed to save category'
    Swal.fire({ icon: 'error', title: 'Error', text: message })
    console.error('Error saving category:', error)
  } finally {
    saving.value = false
  }
}

const confirmDelete = (item) => {
  Swal.fire({
    title: 'Are you sure?',
    text: `You are about to delete ${item.name}`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Yes, delete it!'
  }).then(async (result) => {
    if (result.isConfirmed) {
      deleting.value = true
      try {
        await axios.delete(`/api/categories/${item.id}`)
        Swal.fire('Deleted!', 'Category has been deleted.', 'success')
        await fetchCategories()
      } catch (error) {
        console.error('Error deleting category:', error)
        Swal.fire('Error', 'Failed to delete category', 'error')
      } finally {
        deleting.value = false
      }
    }
  })
}

const closeDialog = () => {
  dialog.value = false
  form.value   = { id: null, name: '', brand_ids: [], order: 0, status: true }
  if (formRef.value) formRef.value.reset()
}
</script>