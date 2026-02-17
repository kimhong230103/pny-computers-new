<template>
  <AuthenticatedLayout>
    <Head title="Brands" />
    <v-row>
      <v-col cols="12" md="8">
        <h1 class="text-h4 font-weight-bold">Brands</h1>
        <p class="text-subtitle-1 text-medium-emphasis">Manage product brands</p>
      </v-col>
      <v-col cols="12" md="4" class="d-flex justify-md-end">
        <v-btn
          v-if="$page.props.permissions.some(p => p.slug === 'create-brand')"
          class="bg-primary"
          prepend-icon="mdi-plus"
          @click="openCreateModal"
        >
          Create Brand
        </v-btn>
      </v-col>
    </v-row>

    <v-card elevation="2">
      <v-card-title class="py-3 px-4 d-flex align-center">
        <v-text-field
          v-model="search"
          prepend-inner-icon="mdi-magnify"
          label="Search brands"
          single-line
          hide-details
          clearable
          variant="outlined"
          density="compact"
          class="max-width-300"
        ></v-text-field>
        <v-spacer></v-spacer>
        <v-chip size="small" color="info" variant="tonal">
          Total: {{ brands.length }}
        </v-chip>
      </v-card-title>
      
      <v-divider></v-divider>
      
      <v-card-text class="pa-0">
        <v-data-table
          :headers="headers"
          :items="brands"
          :search="search"
          :loading="loading"
          class="elevation-0"
          hover
        >
          <template v-slot:item.logo="{ item }">
            <v-avatar v-if="item.logo" size="40">
              <v-img :src="`/storage/images/brand/${item.logo}`" cover></v-img>
            </v-avatar>
            <v-avatar v-else color="grey-lighten-2" size="40">
              <v-icon>mdi-image-off</v-icon>
            </v-avatar>
          </template>
          <template v-slot:item.status="{ item }">
            <v-chip :color="item.status ? 'success' : 'error'" size="small">
              {{ item.status ? 'Active' : 'Inactive' }}
            </v-chip>
          </template>
          <template v-slot:item.order="{ item }">
            {{ item.order || 0 }}
          </template>
          <template v-slot:item.actions="{ item }">
            <v-btn
              v-if="$page.props.permissions.some(p => p.slug === 'update-brand')"
              icon size="small" color="primary" variant="text" @click="editBrand(item)"
            >
              <v-icon>mdi-pencil</v-icon>
            </v-btn>
            <v-btn
              v-if="$page.props.permissions.some(p => p.slug === 'delete-brand')"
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
          {{ isEditing ? 'Edit Brand' : 'Create Brand' }}
        </v-card-title>
        <v-card-text>
          <v-form ref="formRef" @submit.prevent="saveBrand">
            <v-text-field
              v-model="form.name"
              label="Brand Name"
              :rules="[v => !!v || 'Name is required']"
              required
              variant="outlined"
              prepend-inner-icon="mdi-tag"
            ></v-text-field>
            
            <!-- Logo Upload -->
            <div class="logo-upload-section">
              <v-file-input
                v-model="form.logoFile"
                label="Brand Logo"
                accept="image/*"
                variant="outlined"
                prepend-icon="mdi-camera"
                show-size
                clearable
                :rules="[v => !v || v.size < 5120000 || 'Logo size should be less than 5MB']"
                @update:model-value="handleLogoChange"
              ></v-file-input>
              
              <!-- Base64 Preview -->
              <div v-if="logoPreview" class="logo-preview-container mb-4">
                <p class="text-subtitle-2 mb-2">Logo Preview:</p>
                <v-img :src="logoPreview" max-width="200" max-height="100" contain class="preview-image"></v-img>
                <v-btn 
                  icon 
                  size="small" 
                  color="error" 
                  variant="text" 
                  class="remove-preview-btn"
                  @click="removeLogo"
                >
                  <v-icon>mdi-close</v-icon>
                </v-btn>
              </div>
              
              <!-- Current logo when editing (no new file selected) -->
              <div v-else-if="isEditing && form.logo && !form.logoFile" class="mb-4">
                <p class="text-subtitle-2 mb-2">Current Logo:</p>
                <v-img :src="`/logo/${form.logo}`" max-width="200" max-height="100" contain></v-img>
              </div>
            </div>
            
            <v-text-field
              v-model="form.order"
              label="Order"
              type="number"
              variant="outlined"
              prepend-inner-icon="mdi-sort-numeric"
            ></v-text-field>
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
          <v-btn color="primary" variant="elevated" @click="saveBrand" :loading="saving">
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
          Are you sure you want to delete this brand? This action cannot be undone.
        </v-card-text>
        <v-card-actions class="pb-4 px-4">
          <v-spacer></v-spacer>
          <v-btn variant="text" @click="deleteDialog = false">Cancel</v-btn>
          <v-btn color="error" variant="elevated" @click="deleteBrand" :loading="deleting">Delete</v-btn>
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
  name: '',
  logo: null,
  logoFile: null,
  order: 0,
  status: true
})

const headers = ref([
  { title: 'ID', key: 'id', sortable: true },
  { title: 'Logo', key: 'logo', sortable: false },
  { title: 'Name', key: 'name', sortable: true },
  { title: 'Slug', key: 'slug', sortable: true },
  { title: 'Order', key: 'order', sortable: true },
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

const fetchBrands = async () => {
  loading.value = true
  try {
    const response = await axios.get('/api/brands')
    brands.value = response.data?.data || response.data
  } catch (error) {
    console.error('Error fetching brands:', error)
  } finally {
    loading.value = false
  }
}

const openCreateModal = () => {
  isEditing.value = false
  form.value = { id: null, name: '', logo: null, logoFile: null, order: 0, status: true }
  dialog.value = true
}

const editBrand = (brand) => {
  isEditing.value = true
  form.value = { 
    id: brand.id, 
    name: brand.name, 
    logo: brand.logo,
    logoFile: null,
    order: brand.order || 0,
    status: brand.status
  }
  dialog.value = true
}

const saveBrand = async () => {
  const { valid } = await formRef.value.validate()
  if (!valid) return

  saving.value = true
  try {
    const formData = new FormData()
    formData.append('name', form.value.name)
    formData.append('order', form.value.order)
    formData.append('status', form.value.status ? 1 : 0)
    
    if (form.value.logoFile) {
      formData.append('logo', form.value.logoFile)
    }

    if (isEditing.value) {
      formData.append('_method', 'PUT')
      await axios.post(`/api/brands/${form.value.id}`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      })
    } else {
      await axios.post('/api/brands', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      })
    }
    await fetchBrands()
    closeDialog()
  } catch (error) {
    const message = error.response?.data?.message || 'Failed to save brand'
    alert(message)
    console.error('Error saving brand:', error)
  } finally {
    saving.value = false
  }
}

const confirmDelete = (item) => {
  itemToDelete.value = item
  deleteDialog.value = true
}

const deleteBrand = async () => {
  deleting.value = true
  try {
    await axios.delete(`/api/brands/${itemToDelete.value.id}`)
    await fetchBrands()
    deleteDialog.value = false
  } catch (error) {
    console.error('Error deleting brand:', error)
  } finally {
    deleting.value = false
  }
}

const closeDialog = () => {
  dialog.value = false
  form.value = { id: null, name: '', logo: null, logoFile: null, order: 0, status: true }
  if (formRef.value) {
    formRef.value.reset()
  }
}

onMounted(() => {
  fetchBrands()
})
</script>
