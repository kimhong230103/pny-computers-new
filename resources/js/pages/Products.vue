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
      <v-card-title class="py-3 px-4 d-flex align-center flex-wrap ga-2">
        <v-text-field
          v-model="search"
          prepend-inner-icon="mdi-magnify"
          label="Search products"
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

        <v-spacer></v-spacer>
        <v-chip size="small" color="info" variant="tonal">
          Total: {{ totalItems }}
        </v-chip>
      </v-card-title>

      <v-divider></v-divider>

      <v-card-text class="pa-0">
        <v-data-table-server
          :headers="headers"
          :items="products"
          :items-length="totalItems"
          :loading="loading"
          :items-per-page="itemsPerPage"
          :page="page"
          class="elevation-0"
          hover
          @update:options="onTableOptionsChange"
        >
          <template v-slot:item.image="{ item }">
            <v-avatar v-if="item.image" size="50" class="my-1">
              <v-img :src="`/product/${item.image}`" cover></v-img>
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

          <template v-slot:item.status="{ item }">
            <v-chip :color="item.status ? 'success' : 'error'" size="small">
              {{ item.status ? 'Active' : 'Inactive' }}
            </v-chip>
          </template>

          <template v-slot:item.actions="{ item }">
            <v-btn
              icon size="small" color="info" variant="text" @click="openDetailModal(item)"
            >
              <v-icon>mdi-eye</v-icon>
            </v-btn>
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
        </v-data-table-server>
      </v-card-text>
    </v-card>

    <!-- Create/Edit Dialog -->
    <v-dialog v-model="dialog" max-width="900px" persistent>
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
              :loading="loadingCategories"
            ></v-select>

            <!-- Main Image Upload -->
            <div class="mb-2">
              <v-file-input
                v-model="form.imageFile"
                label="Main Product Image"
                accept="image/*"
                variant="outlined"
                prepend-icon="mdi-camera"
                show-size
                clearable
                :rules="[v => !v || v.size < 5120000 || 'Image size should be less than 5MB']"
                @update:model-value="handleMainImageChange"
              ></v-file-input>

              <div v-if="mainImagePreview" class="mb-3 d-flex align-center ga-3">
                <div>
                  <p class="text-subtitle-2 mb-1">Preview:</p>
                  <v-img :src="mainImagePreview" width="200" contain class="border rounded"></v-img>
                </div>
                <v-btn icon size="small" color="error" variant="text" @click="removeMainImage">
                  <v-icon>mdi-close</v-icon>
                </v-btn>
              </div>

              <div v-else-if="isEditing && form.image && !form.imageFile" class="mb-3">
                <p class="text-subtitle-2 mb-1">Current Image:</p>
                <v-img :src="`/product/${form.image}`" width="200" contain class="border rounded"></v-img>
              </div>
            </div>

            <!-- Extra Images Upload -->
            <!-- <div class="mb-4">
              <v-file-input
                v-model="form.extraImageFiles"
                label="Extra Images (multiple)"
                accept="image/*"
                variant="outlined"
                prepend-icon="mdi-image-multiple"
                show-size
                clearable
                multiple
                :rules="[v => !v || !v.some(f => f.size >= 5120000) || 'Each image must be less than 5MB']"
                @update:model-value="handleExtraImagesChange"
              ></v-file-input>

              <div v-if="extraImagePreviews.length" class="mb-3">
                <p class="text-subtitle-2 mb-2">New Images Preview:</p>
                <div class="d-flex flex-wrap ga-2">
                  <div v-for="(preview, index) in extraImagePreviews" :key="index" class="position-relative">
                    <v-img :src="preview" width="80" height="80" cover class="border rounded"></v-img>
                    <v-btn icon size="x-small" color="error" style="position:absolute;top:-6px;right:-6px" @click="removeExtraPreview(index)">
                      <v-icon size="12">mdi-close</v-icon>
                    </v-btn>
                  </div>
                </div>
              </div>

              <div v-if="isEditing && form.existingImages.length" class="mb-3">
                <p class="text-subtitle-2 mb-2">Existing Extra Images:</p>
                <div class="d-flex flex-wrap ga-2">
                  <div v-for="img in form.existingImages" :key="img.id" class="position-relative">
                    <v-img :src="`/product/${img.image}`" width="80" height="80" cover class="border rounded"></v-img>
                    <v-btn icon size="x-small" color="error" style="position:absolute;top:-6px;right:-6px" @click="deleteExistingImage(img)">
                      <v-icon size="12">mdi-close</v-icon>
                    </v-btn>
                  </div>
                </div>
              </div>
            </div> -->

            <!-- Description - Rich Text Editor -->
            <div class="mb-4">
              <p class="text-subtitle-2 mb-1 text-medium-emphasis">Description</p>
              <div style="position: relative;">
                <div
                  ref="quillContainer"
                  style="min-height: 150px; border: 1px solid rgba(0,0,0,0.23); border-radius: 4px;"
                ></div>
              </div>
            </div>

            <v-row>
              <v-col cols="12" md="4">
                <v-text-field v-model="form.original_price" label="Original Price" type="number" prefix="$" variant="outlined"></v-text-field>
              </v-col>
              <v-col cols="12" md="4">
                <v-text-field v-model="form.price" label="Price" type="number" prefix="$" variant="outlined"></v-text-field>
              </v-col>
              <v-col cols="12" md="4">
                <v-text-field v-model="form.qty" label="Quantity" type="number" variant="outlined"></v-text-field>
              </v-col>
            </v-row>

            <v-row>
              <v-col cols="12" md="4">
                <v-text-field v-model="form.discount" label="Discount (%)" type="number" suffix="%" variant="outlined"></v-text-field>
              </v-col>
              <v-col cols="12" md="4">
                <v-text-field v-model="form.order" label="Order" type="number" variant="outlined"></v-text-field>
              </v-col>
              <v-col cols="12" md="4">
                <v-text-field v-model="form.view" label="Views" type="number" variant="outlined"></v-text-field>
              </v-col>
            </v-row>

            <v-select
              v-model="form.status"
              label="Status"
              :items="[{ title: 'Active', value: true }, { title: 'Inactive', value: false }]"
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

    <!-- Product Detail Dialog -->
    <v-dialog v-model="detailDialog" max-width="900px">
      <v-card v-if="selectedProduct">
        <v-card-title class="text-h5 px-4 pt-4 d-flex align-center">
          <v-icon class="mr-2">mdi-information-outline</v-icon>
          Product Details
        </v-card-title>
        <v-divider></v-divider>
        <v-card-text class="pa-4" v-if="!loadingDetail">
          <v-row>
            <!-- Main Image -->
            <v-col cols="12" md="5">
              <v-img
                :src="selectedProduct.image ? `/product/${selectedProduct.image}` : '/product/placeholder.jpg'"
                width="100%"
                cover
                class="rounded border"
              ></v-img>
              <!-- Extra Images Gallery -->
              <div v-if="selectedProduct.productImages && selectedProduct.productImages.length" class="mt-3">
                <p class="text-subtitle-2 mb-2">Additional Images:</p>
                <div class="d-flex flex-wrap ga-2">
                  <v-img
                    v-for="img in selectedProduct.productImages"
                    :key="img.id"
                    :src="`/product/${img.image}`"
                    width="60"
                    height="60"
                    cover
                    class="rounded border"
                  ></v-img>
                </div>
              </div>
            </v-col>
            <!-- Product Info -->
            <v-col cols="12" md="7">
              <h3 class="text-h5 font-weight-bold mb-2">{{ selectedProduct.name }}</h3>
              <p v-if="selectedProduct.title" class="text-body-1 text-medium-emphasis mb-3">{{ selectedProduct.title }}</p>
              
              <v-chip :color="selectedProduct.status ? 'success' : 'error'" class="mb-3">
                {{ selectedProduct.status ? 'Active' : 'Inactive' }}
              </v-chip>
              
              <v-divider class="mb-3"></v-divider>
              
              <div class="d-flex flex-column ga-2">
                <div class="d-flex align-center">
                  <v-icon size="small" class="mr-2">mdi-folder</v-icon>
                  <span class="text-body-2 text-medium-emphasis" style="min-width: 100px;">Category:</span>
                  <v-chip v-if="selectedProduct.category" color="primary" size="small">
                    {{ selectedProduct.category.name }}
                  </v-chip>
                  <span v-else class="text-medium-emphasis">-</span>
                </div>
                
                <div class="d-flex align-center">
                  <v-icon size="small" class="mr-2">mdi-currency-usd</v-icon>
                  <span class="text-body-2 text-medium-emphasis" style="min-width: 100px;">Price:</span>
                  <span class="text-body-1 font-weight-bold">${{ selectedProduct.price || 0 }}</span>
                </div>
                
                <div class="d-flex align-center">
                  <v-icon size="small" class="mr-2">mdi-tag</v-icon>
                  <span class="text-body-2 text-medium-emphasis" style="min-width: 100px;">Original Price:</span>
                  <span class="text-body-1">${{ selectedProduct.original_price || 0 }}</span>
                </div>
                
                <div class="d-flex align-center">
                  <v-icon size="small" class="mr-2">mdi-percent</v-icon>
                  <span class="text-body-2 text-medium-emphasis" style="min-width: 100px;">Discount:</span>
                  <span class="text-body-1">{{ selectedProduct.discount || 0 }}%</span>
                </div>
                
                <div class="d-flex align-center">
                  <v-icon size="small" class="mr-2">mdi-package-variant</v-icon>
                  <span class="text-body-2 text-medium-emphasis" style="min-width: 100px;">Quantity:</span>
                  <span class="text-body-1">{{ selectedProduct.qty || 0 }}</span>
                </div>
                
                <div class="d-flex align-center">
                  <v-icon size="small" class="mr-2">mdi-eye</v-icon>
                  <span class="text-body-2 text-medium-emphasis" style="min-width: 100px;">Views:</span>
                  <span class="text-body-1">{{ selectedProduct.view || 0 }}</span>
                </div>
                
                <div class="d-flex align-center">
                  <v-icon size="small" class="mr-2">mdi-sort</v-icon>
                  <span class="text-body-2 text-medium-emphasis" style="min-width: 100px;">Order:</span>
                  <span class="text-body-1">{{ selectedProduct.order || 0 }}</span>
                </div>
                
                <div class="d-flex align-center">
                  <v-icon size="small" class="mr-2">mdi-account</v-icon>
                  <span class="text-body-2 text-medium-emphasis" style="min-width: 100px;">Created By:</span>
                  <span class="text-body-1">{{ selectedProduct.creator?.name || '-' }}</span>
                </div>
                
                <div class="d-flex align-center">
                  <v-icon size="small" class="mr-2">mdi-calendar</v-icon>
                  <span class="text-body-2 text-medium-emphasis" style="min-width: 100px;">Created At:</span>
                  <span class="text-body-1">{{ formatDate(selectedProduct.created_at) }}</span>
                </div>
              </div>
            </v-col>
          </v-row>
          
          <!-- Description -->
          <v-row v-if="selectedProduct.description" class="mt-2">
            <v-col cols="12">
              <p class="text-subtitle-2 mb-2">Description:</p>
              <div class="product-description border rounded pa-3" v-html="selectedProduct.description"></div>
            </v-col>
          </v-row>
        </v-card-text>
        <v-card-text v-else class="pa-4 text-center">
          <v-progress-circular indeterminate color="primary"></v-progress-circular>
        </v-card-text>
        <v-card-actions class="pb-4 px-4">
          <v-spacer></v-spacer>
          <v-btn variant="text" @click="detailDialog = false">Close</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, onMounted, watch, nextTick } from 'vue'
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/layout/AuthenticatedLayout.vue'
import axios from 'axios'
import Swal from 'sweetalert2'

// ── State ─────────────────────────────────────────────────────────────────────
const products         = ref([])
const categories       = ref([])
const filterCategories = ref([])
const totalItems       = ref(0)
const search           = ref('')
const filterCategoryId = ref(null)
const page             = ref(1)
const itemsPerPage     = ref(10)
const sortBy           = ref([])

const dialog                  = ref(false)
const deleteDialog            = ref(false)
const detailDialog            = ref(false)
const loading                 = ref(false)
const loadingCategories       = ref(false)
const loadingFilterCategories = ref(false)
const saving                  = ref(false)
const deleting                = ref(false)
const loadingDetail           = ref(false)
const isEditing               = ref(false)
const itemToDelete            = ref(null)
const selectedProduct         = ref(null)
const formRef                 = ref(null)
const mainImagePreview        = ref(null)
const extraImagePreviews      = ref([])
const quillContainer          = ref(null)
const quillInstance           = ref(null)

// Overlay variables
let _overlay      = null   // DOM div appended to body
let _activeEl     = null   // the IMG or IFRAME currently selected
let _rafId        = null   // requestAnimationFrame id for position tracking
let _isDragging   = false
let _observer     = null   // MutationObserver for detecting element removal

const emptyForm = () => ({
  id:              null,
  name:            '',
  title:           '',
  category_id:     null,
  image:           null,
  imageFile:       null,
  extraImageFiles: [],
  existingImages:  [],
  description:     '',
  original_price:  null,
  price:           null,
  qty:             0,
  discount:        0,
  order:           0,
  view:            0,
  status:          true
})

const form = ref(emptyForm())

const headers = ref([
  { title: 'ID',             key: 'id',             sortable: true  },
  { title: 'Image',          key: 'image',          sortable: false },
  { title: 'Name',           key: 'name',           sortable: true  },
  { title: 'Category',       key: 'category',       sortable: false },
  { title: 'Original Price', key: 'original_price', sortable: true  },
  { title: 'Price',          key: 'price',          sortable: true  },
  { title: 'Qty',            key: 'qty',            sortable: true  },
  { title: 'Status',         key: 'status',         sortable: true  },
  { title: 'Created At',     key: 'created_at',     sortable: true  },
  { title: 'Actions',        key: 'actions',        sortable: false, align: 'center' }
])

// ── Helpers ───────────────────────────────────────────────────────────────────
const formatDate = (date) =>
  new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })

const toBase64 = (file) => new Promise((resolve) => {
  const reader = new FileReader()
  reader.onload = (e) => resolve(e.target.result)
  reader.readAsDataURL(file)
})

// ── Quill loader ──────────────────────────────────────────────────────────────
const loadQuill = () => new Promise((resolve) => {
  if (window.Quill) { resolve(); return }
  const link = document.createElement('link')
  link.rel  = 'stylesheet'
  link.href = 'https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.snow.min.css'
  document.head.appendChild(link)
  const script = document.createElement('script')
  script.src    = 'https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.js'
  script.onload = resolve
  document.head.appendChild(script)
})

// ── Sync editor HTML → form ───────────────────────────────────────────────────
const _syncDescription = () => {
  if (!quillInstance.value) return
  const html = quillInstance.value.root.innerHTML
  form.value.description = html === '<p><br></p>' ? '' : html
}

/**
 * Core delete: find the Quill blot that owns `el` and remove it.
 * Works for both <img> blots and <iframe> video blots in Quill 2.x.
 */
/**
 * Core delete: find the Quill blot that owns `el` and remove it.
 * Works for both <img> blots and <iframe> video blots in Quill 2.x.
 */
/**
 * Core delete: find and remove the selected media element
 */
/**
 * Core delete: find and remove the selected media element
 */
/**
 * Core delete: find and remove the selected media element
 */
/**
 * Core delete: find and remove the selected media element
 */
const _deleteActiveMedia = () => {
  if (!_activeEl || !quillInstance.value) return
  
  const quill = quillInstance.value
  const elementToDelete = _activeEl
  
  console.log('Deleting media:', elementToDelete)
  
  // Remove overlay first
  _removeOverlay()

  try {
    // Try to find by traversing the DOM first (most reliable)
    const images = quill.root.querySelectorAll('img')
    const iframes = quill.root.querySelectorAll('iframe')
    const allMedia = [...images, ...iframes]
    
    let foundIndex = -1
    for (let i = 0; i < allMedia.length; i++) {
      if (allMedia[i] === elementToDelete) {
        foundIndex = i
        break
      }
    }
    
    if (foundIndex !== -1) {
      // Found by position, delete at that index
      console.log('Deleting at index:', foundIndex)
      quill.deleteText(foundIndex, 1)
    } else {
      // Try Quill.find as fallback
      const blot = window.Quill.find(elementToDelete)
      if (blot) {
        const index = quill.getIndex(blot)
        console.log('Found blot at index:', index)
        quill.deleteText(index, 1)
      } else {
        // Last resort: direct DOM removal
        console.log('Using direct DOM removal')
        elementToDelete.remove()
        quill.update()
      }
    }
    
    // Force Quill to update
    quill.update()
    _syncDescription()
    
    // Reset selection to end
    setTimeout(() => {
      try {
        quill.setSelection(quill.getLength(), 0)
      } catch (e) {
        console.error('Error resetting selection:', e)
      }
    }, 10)
    
  } catch (error) {
    console.error('Error deleting media:', error)
  }
}

const _removeOverlay = () => {
  cancelAnimationFrame(_rafId)
  _rafId = null
  if (_overlay) { 
    _overlay.remove(); 
    _overlay = null 
  }
  _activeEl = null
}

const _positionOverlay = () => {
  if (!_overlay || !_activeEl) return
  const r = _activeEl.getBoundingClientRect()
  _overlay.style.left   = r.left   + 'px'
  _overlay.style.top    = r.top    + 'px'
  _overlay.style.width  = r.width  + 'px'
  _overlay.style.height = r.height + 'px'
}

// Continuously reposition while overlay is open
const _startPositionLoop = () => {
  cancelAnimationFrame(_rafId)
  const loop = () => {
    _positionOverlay()
    _rafId = requestAnimationFrame(loop)
  }
  _rafId = requestAnimationFrame(loop)
}

const _buildOverlay = (el) => {
  // Don't build overlay if element is being removed or doesn't exist
  if (!el || !document.body.contains(el)) return
  
  _removeOverlay()
  _activeEl = el
  console.log('Building overlay for:', el)

  const o = document.createElement('div')
  o.id = '__quill_media_overlay'
  o.style.cssText = `
    position: fixed; z-index: 99999; box-sizing: border-box;
    border: 2px solid #1976d2; pointer-events: none; overflow: visible;
  `

  // Top-right delete button
  const del = document.createElement('button')
  del.innerHTML = '✕'
  del.title = 'Remove media'
  del.style.cssText = `
    position: absolute; top: -14px; right: -14px;
    width: 28px; height: 28px; border-radius: 50%;
    background: #e53935; color: #fff; border: 2px solid #fff;
    font-size: 16px; font-weight: bold; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    pointer-events: all; line-height: 1; padding: 0;
    box-shadow: 0 2px 8px rgba(0,0,0,.4); z-index: 100000;
    display: none;
  `
  
  del.onclick = (e) => {
    e.preventDefault()
    e.stopPropagation()
    console.log('Delete button clicked')
    _deleteActiveMedia()
  }
  
  del.onmousedown = (e) => {
    e.preventDefault()
    e.stopPropagation()
  }
  
  o.appendChild(del)

  // Bottom toolbar
  const bar = document.createElement('div')
  bar.style.cssText = `
    position: absolute; bottom: -50px; left: 50%; transform: translateX(-50%);
    background: #fff; border: 1px solid #ddd; border-radius: 6px;
    box-shadow: 0 3px 10px rgba(0,0,0,.15);
    padding: 5px 10px; display: flex; align-items: center; gap: 6px;
    pointer-events: all; white-space: nowrap; font-family: sans-serif; z-index: 100000;
  `

  const mkLabel = (txt) => {
    const s = document.createElement('span')
    s.textContent = txt
    s.style.cssText = 'font-size:11px;color:#555;'
    return s
  }

  const mkInput = (placeholder, getter, setter) => {
    const inp = document.createElement('input')
    inp.type = 'number'
    inp.min = '10'
    inp.placeholder = placeholder
    inp.value = getter()
    inp.style.cssText = `
      width:58px; border:1px solid #ccc; border-radius:4px;
      padding:2px 5px; font-size:12px; outline:none;
    `
    inp.onmousedown = (e) => e.stopPropagation()
    inp.onclick = (e) => e.stopPropagation()
    inp.onkeydown = (e) => e.stopPropagation()
    inp.onkeyup = (e) => e.stopPropagation()
    
    inp.onchange = () => { 
      setter(inp.value)
      _syncDescription()
    }
    inp.onkeydown = (e) => { 
      if (e.key === 'Enter') {
        setter(inp.value)
        _syncDescription()
      }
      e.stopPropagation()
    }
    return inp
  }

  const wInput = mkInput('W px',
    () => Math.round(_activeEl?.offsetWidth || 0),
    (v) => { if (_activeEl) { _activeEl.style.width = v + 'px'; _activeEl.style.height = 'auto' } }
  )
  const hInput = mkInput('H px',
    () => Math.round(_activeEl?.offsetHeight || 0),
    (v) => { if (_activeEl) _activeEl.style.height = v + 'px' }
  )

  const autoBtn = document.createElement('button')
  autoBtn.textContent = 'Auto'
  autoBtn.style.cssText = `
    border:1px solid #bbb; border-radius:4px; padding:2px 8px;
    font-size:11px; cursor:pointer; background:#f5f5f5; pointer-events:all;
  `
  autoBtn.onmousedown = (e) => e.stopPropagation()
  autoBtn.onclick = (e) => {
    e.stopPropagation()
    if (!_activeEl) return
    _activeEl.style.width = ''
    _activeEl.style.height = ''
    wInput.value = Math.round(_activeEl.offsetWidth)
    hInput.value = Math.round(_activeEl.offsetHeight)
    _syncDescription()
  }

  const delBar = document.createElement('button')
  delBar.innerHTML = '🗑 Delete'
  delBar.style.cssText = `
    border:none; border-radius:4px; padding:3px 9px;
    font-size:11px; cursor:pointer; background:#e53935;
    color:#fff; pointer-events:all; margin-left:4px;display:none;
  `
  delBar.onmousedown = (e) => { e.preventDefault(); e.stopPropagation() }
  delBar.onclick = (e) => { 
    e.preventDefault()
    e.stopPropagation()
    console.log('Delete bar button clicked')
    _deleteActiveMedia()
  }

  bar.appendChild(mkLabel('W:')); bar.appendChild(wInput)
  bar.appendChild(mkLabel('H:')); bar.appendChild(hInput)
  bar.appendChild(autoBtn)
  bar.appendChild(delBar)
  o.appendChild(bar)

  // 4 corner resize handles
  ;[
    { corner: 'nw', style: 'top:-6px;left:-6px;cursor:nw-resize' },
    { corner: 'ne', style: 'top:-6px;right:-6px;cursor:ne-resize' },
    { corner: 'sw', style: 'bottom:-6px;left:-6px;cursor:sw-resize' },
    { corner: 'se', style: 'bottom:-6px;right:-6px;cursor:se-resize' },
  ].forEach(({ corner, style }) => {
    const h = document.createElement('div')
    h.style.cssText = `
      position:absolute; width:12px; height:12px;
      background:#1976d2; border:2px solid #fff; border-radius:2px;
      pointer-events:all; ${style};
    `
    let startX = 0, startW = 0
    h.onmousedown = (e) => {
      e.preventDefault()
      e.stopPropagation()
      _isDragging = true
      startX = e.clientX
      startW = _activeEl.offsetWidth

      const onMove = (e) => {
        const dir = corner.includes('e') ? 1 : -1
        const newW = Math.max(50, startW + (e.clientX - startX) * dir)
        _activeEl.style.width = newW + 'px'
        _activeEl.style.height = _activeEl.tagName === 'IFRAME'
          ? Math.round(newW * 9 / 16) + 'px'
          : 'auto'
        wInput.value = Math.round(newW)
        hInput.value = Math.round(_activeEl.offsetHeight)
      }
      
      const onUp = () => {
        _isDragging = false
        _syncDescription()
        document.removeEventListener('mousemove', onMove)
        document.removeEventListener('mouseup', onUp)
      }
      
      document.addEventListener('mousemove', onMove)
      document.addEventListener('mouseup', onUp)
    }
    o.appendChild(h)
  })

  document.body.appendChild(o)
  _overlay = o
  _startPositionLoop()
}

// Setup MutationObserver to detect when active element is removed
const setupMutationObserver = () => {
  if (_observer) _observer.disconnect()
  
  _observer = new MutationObserver((mutations) => {
    if (_activeEl && !document.body.contains(_activeEl)) {
      _removeOverlay()
    }
  })
  
  _observer.observe(document.body, {
    childList: true,
    subtree: true
  })
}

// Quill click listener — attach to editor root
const attachMediaListeners = (quill) => {
  // Click handler for selecting media
  quill.root.addEventListener('click', (e) => {
    const t = e.target
    if (t.tagName === 'IMG' || t.tagName === 'IFRAME') {
      e.preventDefault()
      e.stopPropagation()
      _buildOverlay(t)
    } else if (!e.target.closest('#__quill_media_overlay')) {
      _removeOverlay()
    }
  })

  // Keyboard handler for delete/backspace
  quill.root.addEventListener('keydown', (e) => {
    if (e.key === 'Delete' || e.key === 'Backspace') {
      setTimeout(() => {
        if (_activeEl && !document.body.contains(_activeEl)) {
          _removeOverlay()
        }
      }, 0)
    }
  })

  // Handle selection change
  quill.on('selection-change', (range) => {
    if (!range && _overlay) {
      _removeOverlay()
    }
  })

  // Handle text change
  // Handle text change with recovery
quill.on('text-change', (delta, oldDelta, source) => {
  if (source === 'user' && _activeEl) {
    setTimeout(() => {
      if (_activeEl && !document.body.contains(_activeEl)) {
        _removeOverlay()
      }
    }, 0)
  }
  
  // Check for invalid selection after any change
  setTimeout(() => {
    try {
      const selection = quill.getSelection()
      if (selection && selection.index > quill.getLength()) {
        // Invalid selection, reset to end
        quill.setSelection(quill.getLength(), 0)
      }
    } catch (e) {
      // Selection error, reset to end
      try {
        quill.setSelection(quill.getLength(), 0)
      } catch (err) {
        console.error('Could not reset selection:', err)
      }
    }
  }, 0)
})

  // Close overlay on outside click
  document.addEventListener('click', (e) => {
    if (
      _overlay &&
      !_isDragging &&
      !e.target.closest('#__quill_media_overlay') &&
      !quill.root.contains(e.target)
    ) {
      _removeOverlay()
    }
  })
}

// Init Quill editor
const initQuill = async (content = '') => {
  await loadQuill()
  await nextTick()
  if (!quillContainer.value) return

  _removeOverlay()
  if (quillInstance.value) {
    quillInstance.value = null
    quillContainer.value.innerHTML = ''
  }

  quillInstance.value = new window.Quill(quillContainer.value, {
    theme: 'snow',
    placeholder: 'Enter product description...',
    modules: {
      toolbar: {
        container: [
          [{ header: [1, 2, 3, 4, false] }],
          [{ font: [] }],
          ['bold', 'italic', 'underline', 'strike'],
          [{ color: [] }, { background: [] }],
          [{ list: 'ordered' }, { list: 'bullet' }],
          [{ indent: '-1' }, { indent: '+1' }],
          [{ align: [] }],
          ['link', 'image', 'video'],
          ['blockquote', 'code-block'],
          ['clean']
        ],
handlers: {
  image: function() {
    const input = document.createElement('input')
    input.setAttribute('type', 'file')
    input.setAttribute('accept', 'image/*')
    input.click()
    
    input.onchange = () => {
      const file = input.files[0]
      if (!file) return
      
      const reader = new FileReader()
      reader.onload = (ev) => {
        try {
          const quill = this.quill
          
          // Ensure we have a valid selection
          let range
          try {
            range = quill.getSelection()
          } catch (e) {
            range = null
          }
          
          // If no valid selection, use the end of the document
          const index = (range && range.index !== undefined && range.index >= 0) 
            ? range.index 
            : quill.getLength()
          
          // Insert the image
          quill.insertEmbed(index, 'image', ev.target.result)
          
          // Move cursor after the image
          setTimeout(() => {
            try {
              quill.setSelection(index + 1, 0)
            } catch (e) {
              console.error('Error setting selection:', e)
            }
          }, 10)
          
          // Show overlay on the new image
          setTimeout(() => {
            const img = quill.root.querySelector('img:last-child')
            if (img) _buildOverlay(img)
          }, 100)
        } catch (error) {
          console.error('Error inserting image:', error)
        }
      }
      reader.readAsDataURL(file)
    }
  }
}
      }
    }
  })

  if (content) quillInstance.value.root.innerHTML = content

  attachMediaListeners(quillInstance.value)
  setupMutationObserver()

  quillInstance.value.on('text-change', () => { _syncDescription() })
}

// Watch dialog open/close
watch(dialog, async (val) => {
  if (val) {
    await nextTick()
    await initQuill(form.value.description || '')
  } else {
    _removeOverlay()
    quillInstance.value = null
    if (_observer) {
      _observer.disconnect()
      _observer = null
    }
  }
})

// ── Next order helper ─────────────────────────────────────────────────────────
const fetchNextOrder = async () => {
  try {
    const res = await axios.get('/api/products/max-order')
    return res.data?.next_order ?? 0
  } catch { return 0 }
}

// ── Fetch products ────────────────────────────────────────────────────────────
const fetchProducts = async () => {
  loading.value = true
  try {
    const params = {
      page:        page.value,
      per_page:    itemsPerPage.value,
      search:      search.value || undefined,
      category_id: filterCategoryId.value || undefined,
    }
    if (sortBy.value.length) {
      params.sort_by  = sortBy.value[0].key
      params.sort_dir = sortBy.value[0].order
    }
    const response = await axios.get('/api/products', { params })
    const data = response.data
    if (data?.data && typeof data.total !== 'undefined') {
      products.value   = data.data
      totalItems.value = data.total
    } else {
      products.value   = data
      totalItems.value = data.length
    }
  } catch (error) {
    console.error('Error fetching products:', error)
  } finally {
    loading.value = false
  }
}

const onTableOptionsChange = ({ page: p, itemsPerPage: ipp, sortBy: sb }) => {
  page.value         = p
  itemsPerPage.value = ipp
  sortBy.value       = sb
  fetchProducts()
}

let searchTimer = null
const onSearchChange = () => {
  clearTimeout(searchTimer)
  searchTimer = setTimeout(() => { page.value = 1; fetchProducts() }, 400)
}
const onFilterChange = () => { page.value = 1; fetchProducts() }

// ── Dropdown data ─────────────────────────────────────────────────────────────
const fetchCategories = async () => {
  loadingCategories.value = true
  try {
    const response = await axios.get('/api/categories')
    categories.value = response.data?.data || response.data
  } catch (error) {
    console.error('Error fetching categories:', error)
  } finally {
    loadingCategories.value = false
  }
}

const fetchFilterCategories = async () => {
  loadingFilterCategories.value = true
  try {
    const response = await axios.get('/api/categories')
    filterCategories.value = response.data?.data || response.data
  } catch (error) {
    console.error('Error fetching filter categories:', error)
  } finally {
    loadingFilterCategories.value = false
  }
}

// ── Image handling ────────────────────────────────────────────────────────────
const handleMainImageChange = async (file) => {
  mainImagePreview.value = file ? await toBase64(file) : null
}
const removeMainImage = () => {
  form.value.imageFile   = null
  mainImagePreview.value = null
}
const handleExtraImagesChange = async (files) => {
  if (!files || !files.length) { extraImagePreviews.value = []; return }
  extraImagePreviews.value = await Promise.all(files.map(toBase64))
}
const removeExtraPreview = (index) => {
  const newFiles    = [...(form.value.extraImageFiles || [])]
  const newPreviews = [...extraImagePreviews.value]
  newFiles.splice(index, 1)
  newPreviews.splice(index, 1)
  form.value.extraImageFiles = newFiles
  extraImagePreviews.value   = newPreviews
}
const deleteExistingImage = async (img) => {
  try {
    await axios.delete(`/api/product-images/${img.id}`)
    form.value.existingImages = form.value.existingImages.filter(i => i.id !== img.id)
  } catch (error) {
    console.error('Error deleting image:', error)
  }
}

// ── CRUD ──────────────────────────────────────────────────────────────────────
const openCreateModal = async () => {
  isEditing.value          = false
  mainImagePreview.value   = null
  extraImagePreviews.value = []
  const next = await fetchNextOrder()
  form.value = { ...emptyForm(), order: next }
  fetchCategories()
  dialog.value = true
}

const editProduct = (product) => {
  isEditing.value          = true
  mainImagePreview.value   = null
  extraImagePreviews.value = []
  form.value = {
    id:              product.id,
    name:            product.name,
    title:           product.title || '',
    category_id:     product.category_id,
    image:           product.image,
    imageFile:       null,
    extraImageFiles: [],
    existingImages:  product.productImages || [],
    description:     product.description || '',
    original_price:  product.original_price,
    price:           product.price,
    qty:             product.qty || 0,
    discount:        product.discount || 0,
    order:           product.order || 0,
    view:            product.view || 0,
    status:          product.status
  }
  fetchCategories()
  dialog.value = true
}

// Open Detail Modal - Fetch product details from API
const openDetailModal = async (product) => {
  loadingDetail.value = true
  detailDialog.value = true
  selectedProduct.value = null
  
  try {
    const response = await axios.get(`/api/products/${product.id}`)
    selectedProduct.value = response.data
  } catch (error) {
    console.error('Error fetching product details:', error)
    Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load product details' })
    detailDialog.value = false
  } finally {
    loadingDetail.value = false
  }
}

const saveProduct = async () => {
  const { valid } = await formRef.value.validate()
  if (!valid) return

  saving.value = true
  try {
    const formData = new FormData()
    formData.append('name',           form.value.name)
    formData.append('title',          form.value.title || '')
    formData.append('category_id',    form.value.category_id)
    formData.append('description',    form.value.description || '')
    formData.append('original_price', form.value.original_price || 0)
    formData.append('price',          form.value.price || 0)
    formData.append('qty',            form.value.qty || 0)
    formData.append('discount',       form.value.discount || 0)
    formData.append('order',          form.value.order || 0)
    formData.append('view',           form.value.view || 0)
    formData.append('status',         form.value.status ? 1 : 0)

    if (form.value.imageFile) formData.append('image', form.value.imageFile)
    if (form.value.extraImageFiles?.length) {
      form.value.extraImageFiles.forEach(f => formData.append('extra_images[]', f))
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
    Swal.fire({ icon: 'success', title: 'Success', text: `Product ${isEditing.value ? 'updated' : 'created'} successfully`, timer: 2000, showConfirmButton: false })
  } catch (error) {
    const message = error.response?.data?.message || 'Failed to save product'
    Swal.fire({ icon: 'error', title: 'Error', text: message })
    console.error('Error saving product:', error)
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
        await axios.delete(`/api/products/${item.id}`)
        Swal.fire('Deleted!', 'Product has been deleted.', 'success')
        await fetchProducts()
      } catch (error) {
        console.error('Error deleting product:', error)
        Swal.fire('Error', 'Failed to delete product', 'error')
      } finally {
        deleting.value = false
      }
    }
  })
}

const closeDialog = () => {
  dialog.value             = false
  mainImagePreview.value   = null
  extraImagePreviews.value = []
  form.value               = emptyForm()
  if (formRef.value) formRef.value.reset()
}

onMounted(() => {
  fetchProducts()
  fetchFilterCategories()
})
</script>

<style scoped>
.position-relative {
  position: relative;
}
</style>