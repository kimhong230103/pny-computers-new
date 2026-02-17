<template>
  <AuthenticatedLayout>
    <Head title="Contents" />
    <v-row>
      <v-col cols="12" md="8">
        <h1 class="text-h4 font-weight-bold">Contents</h1>
        <p class="text-subtitle-1 text-medium-emphasis">Manage website contents</p>
      </v-col>
      <v-col cols="12" md="4" class="d-flex justify-md-end">
        <v-btn
          v-if="$page.props.permissions.some(p => p.slug === 'create-content')"
          class="bg-primary"
          prepend-icon="mdi-plus"
          @click="openCreateModal"
        >
          Create Content
        </v-btn>
      </v-col>
    </v-row>

    <v-card elevation="2">
      <v-card-title class="py-3 px-4 d-flex align-center">
        <v-text-field
          v-model="search"
          prepend-inner-icon="mdi-magnify"
          label="Search contents"
          single-line
          hide-details
          clearable
          variant="outlined"
          density="compact"
          class="max-width-300"
        ></v-text-field>
        <v-spacer></v-spacer>
        <v-chip size="small" color="info" variant="tonal">
          Total: {{ contents.length }}
        </v-chip>
      </v-card-title>
      
      <v-divider></v-divider>
      
      <v-card-text class="pa-0">
        <v-data-table
          :headers="headers"
          :items="contents"
          :search="search"
          :loading="loading"
          class="elevation-0"
          hover
        >
          <template v-slot:item.type="{ item }">
            <v-chip color="primary" size="small">
              {{ item.type }}
            </v-chip>
          </template>
          <template v-slot:item.status="{ item }">
            <v-chip :color="item.status ? 'success' : 'error'" size="small">
              {{ item.status ? 'Active' : 'Inactive' }}
            </v-chip>
          </template>
          <template v-slot:item.order="{ item }">
            {{ item.order || 0 }}
          </template>
          <template v-slot:item.description="{ item }">
            <span class="text-truncate d-inline-block" style="max-width: 200px;">
              {{ item.description || '-' }}
            </span>
          </template>
          <template v-slot:item.actions="{ item }">
            <v-btn
              v-if="$page.props.permissions.some(p => p.slug === 'update-content')"
              icon size="small" color="primary" variant="text" @click="editContent(item)"
            >
              <v-icon>mdi-pencil</v-icon>
            </v-btn>
            <v-btn
              v-if="$page.props.permissions.some(p => p.slug === 'delete-content')"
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
          {{ isEditing ? 'Edit Content' : 'Create Content' }}
        </v-card-title>
        <v-card-text>
          <v-form ref="formRef" @submit.prevent="saveContent">
            <v-text-field
              v-model="form.type"
              label="Content Type"
              :rules="[v => !!v || 'Type is required']"
              required
              variant="outlined"
              prepend-inner-icon="mdi-label"
            ></v-text-field>
            
            <v-text-field
              v-model="form.title"
              label="Title"
              :rules="[v => !!v || 'Title is required']"
              required
              variant="outlined"
              prepend-inner-icon="mdi-format-title"
            ></v-text-field>
            
            <v-textarea
              v-model="form.description"
              label="Description"
              variant="outlined"
              rows="4"
            ></v-textarea>
            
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
          <v-btn color="primary" variant="elevated" @click="saveContent" :loading="saving">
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
          Are you sure you want to delete this content? This action cannot be undone.
        </v-card-text>
        <v-card-actions class="pb-4 px-4">
          <v-spacer></v-spacer>
          <v-btn variant="text" @click="deleteDialog = false">Cancel</v-btn>
          <v-btn color="error" variant="elevated" @click="deleteContent" :loading="deleting">Delete</v-btn>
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

const contents = ref([])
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
  type: '',
  title: '',
  description: '',
  order: 0,
  status: true
})

const headers = ref([
  { title: 'ID', key: 'id', sortable: true },
  { title: 'Type', key: 'type', sortable: true },
  { title: 'Title', key: 'title', sortable: true },
  { title: 'Description', key: 'description', sortable: false },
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

const fetchContents = async () => {
  loading.value = true
  try {
    const response = await axios.get('/api/contents')
    contents.value = response.data?.data || response.data
  } catch (error) {
    console.error('Error fetching contents:', error)
  } finally {
    loading.value = false
  }
}

const openCreateModal = () => {
  isEditing.value = false
  form.value = { id: null, type: '', title: '', description: '', order: 0, status: true }
  dialog.value = true
}

const editContent = (content) => {
  isEditing.value = true
  form.value = { 
    id: content.id, 
    type: content.type,
    title: content.title,
    description: content.description || '',
    order: content.order || 0,
    status: content.status
  }
  dialog.value = true
}

const saveContent = async () => {
  const { valid } = await formRef.value.validate()
  if (!valid) return

  saving.value = true
  try {
    if (isEditing.value) {
      await axios.put(`/api/contents/${form.value.id}`, form.value)
    } else {
      await axios.post('/api/contents', form.value)
    }
    await fetchContents()
    closeDialog()
  } catch (error) {
    const message = error.response?.data?.message || 'Failed to save content'
    alert(message)
    console.error('Error saving content:', error)
  } finally {
    saving.value = false
  }
}

const confirmDelete = (item) => {
  itemToDelete.value = item
  deleteDialog.value = true
}

const deleteContent = async () => {
  deleting.value = true
  try {
    await axios.delete(`/api/contents/${itemToDelete.value.id}`)
    await fetchContents()
    deleteDialog.value = false
  } catch (error) {
    console.error('Error deleting content:', error)
  } finally {
    deleting.value = false
  }
}

const closeDialog = () => {
  dialog.value = false
  form.value = { id: null, type: '', title: '', description: '', order: 0, status: true }
  if (formRef.value) {
    formRef.value.reset()
  }
}

onMounted(() => {
  fetchContents()
})
</script>
