<template>
  <AuthenticatedLayout>
    <Head title="Products" />
    <v-row>
      <v-col cols="12" md="8">
        <h1 class="text-h4 font-weight-bold">Products</h1>
        <p class="text-subtitle-1 text-medium-emphasis">Manage products</p>
      </v-col>
      <v-col cols="12" md="4" class="d-flex justify-md-end">
        <v-btn
          v-if="$page.props.permissions.some(p => p.slug === 'create-product')"
          class="bg-primary"
          prepend-icon="mdi-plus"
          @click="openCreateModal"
        >
          Create Product
        </v-btn>
      </v-col>
    </v-row>

    <v-card elevation="2">
      <v-card-title class="py-3 px-4 d-flex align-center">
        <v-text-field
          v-model="search"
          prepend-inner-icon="mdi-magnify"
          label="Search products"
          single-line
          hide-details
          clearable
          variant="outlined"
          density="compact"
          class="max-width-300"
        ></v-text-field>
        <v-spacer></v-spacer>
        <v-chip size="small" color="info" variant="tonal">
          Total: {{ products.length }}
        </v-chip>
      </v-card-title>
      
      <v-divider></v-divider>
      
      <v-card-text class="pa-0">
        <v-data-table
          :headers="headers"
          :items="products"
          :search="search"
          :loading="loading"
          class="elevation-0"
          hover
        >
          <template v-slot:item.image="{ item }">
            <v-avatar v-if="item.image" size="50">
              <v-img :src="`/storage/images/product/${item.image}`" cover></v-img>
            </v-avatar>
            <v-avatar v-else color="grey-lighten-2" size="50">
              <v-icon>mdi-image-off</v-icon>
            </v-avatar>
          </template>
          <template v-slot:item.category="{ item }">
            <v-chip color="primary" size="small" v-if="item.category">
              {{ item.category.name }}
            </v-chip>
            <span v-else class="text-medium-emphasis">-</span>
          </template>
          <template v-slot:item.price="{ item }">
            ${{ item.price || 0 }}
          </template>
          <template v-slot:item.original_price="{ item }">
            ${{ item.original_price || 0 }}
          </template>
          <template v-slot:item.qty="{ item }">
            {{ item.qty || 0 }}
          </template>
          <template v-slot:item.status="{ item }">
            <v-chip :color="item.status ? 'success' : 'error'" size="small">
              {{ item.status ? 'Active' : 'Inactive' }}
            </v-chip>
          </template>
          <template v-slot:item.actions="{ item }">
            <v-btn
              v-if="$page.props.permissions.some(p => p.slug === 'update-product')"
              icon size="small" color="primary" variant="text" @click="editProduct(item)"
            >
              <v-icon>mdi-pencil</v-icon>
            </v-btn>
            <v-btn
              v-if="$page.props.permissions.some(p => p.slug === 'delete-product')"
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
    <v-dialog v-model="dialog" max-width="800px" persistent>
      <v-card>
        <v-card-title class="text-h5 px-4 pt-4">
          {{ isEditing ? 'Edit Product' : 'Create Product' }}
        </v-card-title>
        <v-card-text>
          <v-form ref="formRef" @submit.prevent="saveProduct">
            <v-row>
              <v-col cols="12" md="6">
                <v-text-field
                  v-model="form.name"
                  label="Product Name"
                  :rules="[v => !!v || 'Name is required']"
                  required
                  variant="outlined"
                  prepend-inner-icon="mdi-package"
                ></v-text-field>
              </v-col>
              <v-col cols="12" md="6">
                <v-text-field
                  v-model="form.title"
                  label="Title"
                  variant="outlined"
                  prepend-inner-icon="mdi-format-title"
                ></v-text-field>
              </v-col>
            </v-row>
            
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
            
            <!-- Image Upload -->
            <v-file-input
              v-model="form.imageFile"
              label="Product Image"
              accept="image/*"
              variant="outlined"
              prepend-icon="mdi-camera"
              show-size
              :rules="[v => !v || v.size < 5120000 || 'Image size should be less than 5MB']"
            ></v-file-input>
            
            <!-- Preview current image when editing -->
            <div v-if="isEditing && form.image && !form.imageFile" class="mb-4">
              <p class="text-subtitle-2 mb-2">Current Image:</p>
              <v-img :src="`/storage/images/product/${form.image}`" max-width="200" max-height="150" contain></v-img>
            </div>
            
            <v-textarea
              v-model="form.description"
              label="Description"
              variant="outlined"
              rows="3"
            ></v-textarea>
            
            <v-row>
              <v-col cols="12" md="4">
                <v-text-field
                  v-model="form.original_price"
                  label="Original Price"
                  type="number"
                  prefix="$"
                  variant="outlined"
                ></v-text-field>
              </v-col>
              <v-col cols="12" md="4">
                <v-text-field
                  v-model="form.price"
                  label="Price"
                  type="number"
                  prefix="$"
                  variant="outlined"
                ></v-text-field>
              </v-col>
              <v-col cols="12" md="4">
                <v-text-field
                  v-model="form.qty"
                  label="Quantity"
                  type="number"
                  variant="outlined"
                ></v-text-field>
              </v-col>
            </v-row>
            
            <v-row>
              <v-col cols="12" md="4">
                <v-text-field
                  v-model="form.discount"
                  label="Discount (%)"
                  type="number"
                  suffix="%"
                  variant="outlined"
                ></v-text-field>
              </v-col>
              <v-col cols="12" md="4">
                <v-text-field
                  v-model="form.order"
                  label="Order"
                  type="number"
                  variant="outlined"
                ></v-text-field>
              </v-col>
              <v-col cols="12" md="4">
                <v-text-field
                  v-model="form.view"
                  label="Views"
                  type="number"
                  variant="outlined"
                ></v-text-field>
              </v-col>
            </v-row>
            
            <v-switch
              v-model="form.status"
              label="Active"
              color="primary"
            ></v-switch>
          </v-form>
        </v-card-text>
        <v-card-actions class="pb-4 px-4">
          <v-spacer></v-spacer>
          <v-btn variant="text" class="bg-black" @click="closeDialog">Cancel</v-btn>
          <v-btn color="primary" variant="elevated" @click="saveProduct" :loading="saving">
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
          Are you sure you want to delete this product? This action cannot be undone.
        </v-card-text>
        <v-card-actions class="pb-4 px-4">
          <v-spacer></v-spacer>
          <v-btn variant="text" @click="deleteDialog = false">Cancel</v-btn>
          <v-btn color="error" variant="elevated" @click="deleteProduct" :loading="deleting">Delete</v-btn>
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

const products = ref([])
const categories = ref([])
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
  name: '',
  title: '',
  category_id: null,
  image: null,
  imageFile: null,
  description: '',
  original_price: null,
  price: null,
  qty: 0,
  discount: 0,
  order: 0,
  view: 0,
  status: true
})

const headers = ref([
  { title: 'ID', key: 'id', sortable: true },
  { title: 'Image', key: 'image', sortable: false },
  { title: 'Name', key: 'name', sortable: true },
  { title: 'Category', key: 'category', sortable: false },
  { title: 'Original Price', key: 'original_price', sortable: true },
  { title: 'Price', key: 'price', sortable: true },
  { title: 'Qty', key: 'qty', sortable: true },
  { title: 'Status', key: 'status', sortable: true },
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

const fetchProducts = async () => {
  loading.value = true
  try {
    const response = await axios.get('/api/products')
    products.value = response.data?.data || response.data
  } catch (error) {
    console.error('Error fetching products:', error)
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

const openCreateModal = () => {
  isEditing.value = false
  form.value = { 
    id: null, 
    name: '', 
    title: '',
    category_id: null,
    image: null,
    imageFile: null,
    description: '',
    original_price: null,
    price: null,
    qty: 0,
    discount: 0,
    order: 0,
    view: 0,
    status: true
  }
  fetchCategories()
  dialog.value = true
}

const editProduct = (product) => {
  isEditing.value = true
  form.value = { 
    id: product.id, 
    name: product.name, 
    title: product.title || '',
    category_id: product.category_id,
    image: product.image,
    imageFile: null,
    description: product.description || '',
    original_price: product.original_price,
    price: product.price,
    qty: product.qty || 0,
    discount: product.discount || 0,
    order: product.order || 0,
    view: product.view || 0,
    status: product.status
  }
  fetchCategories()
  dialog.value = true
}

const saveProduct = async () => {
  const { valid } = await formRef.value.validate()
  if (!valid) return

  saving.value = true
  try {
    const formData = new FormData()
    formData.append('name', form.value.name)
    formData.append('title', form.value.title || '')
    formData.append('category_id', form.value.category_id)
    formData.append('description', form.value.description || '')
    formData.append('original_price', form.value.original_price || 0)
    formData.append('price', form.value.price || 0)
    formData.append('qty', form.value.qty || 0)
    formData.append('discount', form.value.discount || 0)
    formData.append('order', form.value.order || 0)
    formData.append('view', form.value.view || 0)
    formData.append('status', form.value.status ? 1 : 0)
    
    if (form.value.imageFile) {
      formData.append('image', form.value.imageFile)
    }

    if (isEditing.value) {
      formData.append('_method', 'PUT')
      await axios.post(`/api/products/${form.value.id}`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      })
    } else {
      await axios.post('/api/products', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      })
    }
    await fetchProducts()
    closeDialog()
  } catch (error) {
    const message = error.response?.data?.message || 'Failed to save product'
    alert(message)
    console.error('Error saving product:', error)
  } finally {
    saving.value = false
  }
}

const confirmDelete = (item) => {
  itemToDelete.value = item
  deleteDialog.value = true
}

const deleteProduct = async () => {
  deleting.value = true
  try {
    await axios.delete(`/api/products/${itemToDelete.value.id}`)
    await fetchProducts()
    deleteDialog.value = false
  } catch (error) {
    console.error('Error deleting product:', error)
  } finally {
    deleting.value = false
  }
}

const closeDialog = () => {
  dialog.value = false
  form.value = { 
    id: null, 
    name: '', 
    title: '',
    category_id: null,
    image: null,
    imageFile: null,
    description: '',
    original_price: null,
    price: null,
    qty: 0,
    discount: 0,
    order: 0,
    view: 0,
    status: true
  }
  if (formRef.value) {
    formRef.value.reset()
  }
}

onMounted(() => {
  fetchProducts()
})
</script>
