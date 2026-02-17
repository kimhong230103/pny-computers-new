<template>
  <AuthenticatedLayout>
    <Head title="Banners" />
    <v-row>
      <v-col cols="12" md="8">
        <h1 class="text-h4 font-weight-bold">Banners</h1>
        <p class="text-subtitle-1 text-medium-emphasis">Manage website banners</p>
      </v-col>
      <v-col cols="12" md="4" class="d-flex justify-md-end">
        <v-btn
          v-if="$page.props.permissions.some(p => p.slug === 'create-banner')"
          class="bg-primary"
          prepend-icon="mdi-plus"
          @click="openCreateModal"
        >
          Create Banner
        </v-btn>
      </v-col>
    </v-row>

    <v-card elevation="2">
      <v-card-title class="py-3 px-4 d-flex align-center">
        <v-text-field
          v-model="search"
          prepend-inner-icon="mdi-magnify"
          label="Search banners"
          single-line
          hide-details
          clearable
          variant="outlined"
          density="compact"
          class="max-width-300"
        ></v-text-field>
        <v-spacer></v-spacer>
        <v-chip size="small" color="info" variant="tonal">
          Total: {{ banners.length }}
        </v-chip>
      </v-card-title>
      
      <v-divider></v-divider>
      
      <v-card-text class="pa-0">
        <v-data-table
          :headers="headers"
          :items="banners"
          :search="search"
          :loading="loading"
          class="elevation-0"
          hover
        >
          <template v-slot:item.image="{ item }">
            <v-avatar v-if="item.image" size="60" rounded="lg">
              <v-img :src="`/storage/images/banner/${item.image}`" cover></v-img>
            </v-avatar>
            <v-avatar v-else color="grey-lighten-2" size="60" rounded="lg">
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
              v-if="$page.props.permissions.some(p => p.slug === 'update-banner')"
              icon size="small" color="primary" variant="text" @click="editBanner(item)"
            >
              <v-icon>mdi-pencil</v-icon>
            </v-btn>
            <v-btn
              v-if="$page.props.permissions.some(p => p.slug === 'delete-banner')"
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
    <v-dialog v-model="dialog" max-width="700px" persistent>
      <v-card>
        <v-card-title class="text-h5 px-4 pt-4">
          {{ isEditing ? 'Edit Banner' : 'Create Banner' }}
        </v-card-title>
        <v-card-text>
          <v-form ref="formRef" @submit.prevent="saveBanner">
            <v-text-field
              v-model="form.title"
              label="Title"
              :rules="[v => !!v || 'Title is required']"
              required
              variant="outlined"
              prepend-inner-icon="mdi-format-title"
            ></v-text-field>
            
            <v-text-field
              v-model="form.subtitle"
              label="Subtitle"
              variant="outlined"
              prepend-inner-icon="mdi-subtitles"
            ></v-text-field>
            
            <!-- Image Upload -->
            <v-file-input
              v-model="form.imageFile"
              label="Banner Image"
              accept="image/*"
              variant="outlined"
              prepend-icon="mdi-camera"
              show-size
              :rules="[v => !v || v.size < 5120000 || 'Image size should be less than 5MB']"
            ></v-file-input>
            
            <!-- Preview current image when editing -->
            <div v-if="isEditing && form.image && !form.imageFile" class="mb-4">
              <p class="text-subtitle-2 mb-2">Current Image:</p>
              <v-img :src="`/storage/images/banner/${form.image}`" max-width="300" max-height="150" contain></v-img>
            </div>
            
            <v-text-field
              v-model="form.link"
              label="Link URL"
              variant="outlined"
              prepend-inner-icon="mdi-link"
            ></v-text-field>
            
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
          <v-btn color="primary" variant="elevated" @click="saveBanner" :loading="saving">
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
          Are you sure you want to delete this banner? This action cannot be undone.
        </v-card-text>
        <v-card-actions class="pb-4 px-4">
          <v-spacer></v-spacer>
          <v-btn variant="text" @click="deleteDialog = false">Cancel</v-btn>
          <v-btn color="error" variant="elevated" @click="deleteBanner" :loading="deleting">Delete</v-btn>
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

const banners = ref([])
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
  title: '',
  subtitle: '',
  image: null,
  imageFile: null,
  link: '',
  order: 0,
  status: true
})

const headers = ref([
  { title: 'ID', key: 'id', sortable: true },
  { title: 'Image', key: 'image', sortable: false },
  { title: 'Title', key: 'title', sortable: true },
  { title: 'Subtitle', key: 'subtitle', sortable: true },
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

const fetchBanners = async () => {
  loading.value = true
  try {
    const response = await axios.get('/api/banners')
    banners.value = response.data?.data || response.data
  } catch (error) {
    console.error('Error fetching banners:', error)
  } finally {
    loading.value = false
  }
}

const openCreateModal = () => {
  isEditing.value = false
  form.value = { 
    id: null, 
    title: '', 
    subtitle: '',
    image: null,
    imageFile: null,
    link: '',
    order: 0,
    status: true
  }
  dialog.value = true
}

const editBanner = (banner) => {
  isEditing.value = true
  form.value = { 
    id: banner.id, 
    title: banner.title, 
    subtitle: banner.subtitle || '',
    image: banner.image,
    imageFile: null,
    link: banner.link || '',
    order: banner.order || 0,
    status: banner.status
  }
  dialog.value = true
}

const saveBanner = async () => {
  const { valid } = await formRef.value.validate()
  if (!valid) return

  saving.value = true
  try {
    const formData = new FormData()
    formData.append('title', form.value.title)
    formData.append('subtitle', form.value.subtitle || '')
    formData.append('link', form.value.link || '')
    formData.append('order', form.value.order || 0)
    formData.append('status', form.value.status ? 1 : 0)
    
    if (form.value.imageFile) {
      formData.append('image', form.value.imageFile)
    }

    if (isEditing.value) {
      formData.append('_method', 'PUT')
      await axios.post(`/api/banners/${form.value.id}`, formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      })
    } else {
      await axios.post('/api/banners', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
      })
    }
    await fetchBanners()
    closeDialog()
  } catch (error) {
    const message = error.response?.data?.message || 'Failed to save banner'
    alert(message)
    console.error('Error saving banner:', error)
  } finally {
    saving.value = false
  }
}

const confirmDelete = (item) => {
  itemToDelete.value = item
  deleteDialog.value = true
}

const deleteBanner = async () => {
  deleting.value = true
  try {
    await axios.delete(`/api/banners/${itemToDelete.value.id}`)
    await fetchBanners()
    deleteDialog.value = false
  } catch (error) {
    console.error('Error deleting banner:', error)
  } finally {
    deleting.value = false
  }
}

const closeDialog = () => {
  dialog.value = false
  form.value = { 
    id: null, 
    title: '', 
    subtitle: '',
    image: null,
    imageFile: null,
    link: '',
    order: 0,
    status: true
  }
  if (formRef.value) {
    formRef.value.reset()
  }
}

onMounted(() => {
  fetchBanners()
})
</script>
