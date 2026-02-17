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
      <v-card-title class="py-3 px-4 d-flex align-center">
        <v-text-field
          v-model="search"
          prepend-inner-icon="mdi-magnify"
          label="Search relationships"
          single-line
          hide-details
          clearable
          variant="outlined"
          density="compact"
          class="max-width-300"
        ></v-text-field>
        <v-spacer></v-spacer>
        <v-chip size="small" color="info" variant="tonal">
          Total: {{ categoryBrands.length }}
        </v-chip>
      </v-card-title>
      
      <v-divider></v-divider>
      
      <v-card-text class="pa-0">
        <v-data-table
          :headers="headers"
          :items="categoryBrands"
          :search="search"
          :loading="loading"
          class="elevation-0"
          hover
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
        </v-data-table>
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

    <!-- Delete Confirmation Dialog -->
    <v-dialog v-model="deleteDialog" max-width="500px">
      <v-card>
        <v-card-title class="text-h5 px-4 pt-4">Confirm Delete</v-card-title>
        <v-card-text class="pa-4">
          Are you sure you want to delete this relationship? This action cannot be undone.
        </v-card-text>
        <v-card-actions class="pb-4 px-4">
          <v-spacer></v-spacer>
          <v-btn variant="text" @click="deleteDialog = false">Cancel</v-btn>
          <v-btn color="error" variant="elevated" @click="deleteCategoryBrand" :loading="deleting">Delete</v-btn>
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

const categoryBrands = ref([])
const categories = ref([])
const brands = ref([])
const search = ref('')
const dialog = ref(false)
const deleteDialog = ref(false)
const loading = ref(false)
const saving = ref(false)
const deleting = ref(false)
const isEditing = ref(false)
const itemToDelete = ref(null)
const formRef = ref(null)

const form = ref({
  id: null,
  category_id: null,
  brand_id: null
})

const headers = ref([
  { title: 'ID', key: 'id', sortable: true },
  { title: 'Category', key: 'category', sortable: false },
  { title: 'Brand', key: 'brand', sortable: false },
  { title: 'Created At', key: 'created_at', sortable: true },
  { title: 'Actions', key: 'actions', sortable: false, align: 'center' }
])

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric'
  })
}

const fetchCategoryBrands = async () => {
  loading.value = true
  try {
    const response = await axios.get('/api/category-brands')
    categoryBrands.value = response.data?.data || response.data
  } catch (error) {
    console.error('Error fetching category brands:', error)
  } finally {
    loading.value = false
  }
}

const fetchCategories = async () => {
  try {
    const response = await axios.get('/api/categories')
    categories.value = response.data?.data || response.data
  } catch (error) {
    console.error('Error fetching categories:', error)
  }
}

const fetchBrands = async () => {
  try {
    const response = await axios.get('/api/brands')
    brands.value = response.data?.data || response.data
  } catch (error) {
    console.error('Error fetching brands:', error)
  }
}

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
    id: categoryBrand.id, 
    category_id: categoryBrand.category_id,
    brand_id: categoryBrand.brand_id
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
  } catch (error) {
    const message = error.response?.data?.message || 'Failed to save relationship'
    alert(message)
    console.error('Error saving category brand:', error)
  } finally {
    saving.value = false
  }
}

const confirmDelete = (item) => {
  itemToDelete.value = item
  deleteDialog.value = true
}

const deleteCategoryBrand = async () => {
  deleting.value = true
  try {
    await axios.delete(`/api/category-brands/${itemToDelete.value.id}`)
    await fetchCategoryBrands()
    deleteDialog.value = false
  } catch (error) {
    console.error('Error deleting category brand:', error)
  } finally {
    deleting.value = false
  }
}

const closeDialog = () => {
  dialog.value = false
  form.value = { id: null, category_id: null, brand_id: null }
  if (formRef.value) {
    formRef.value.reset()
  }
}

onMounted(() => {
  fetchCategoryBrands()
})
</script>
