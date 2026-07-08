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
          :items="banners"
          :items-length="totalItems"
          :loading="loading"
          :items-per-page="itemsPerPage"
          :page="page"
          class="elevation-0"
          hover
          @update:options="onTableOptionsChange"
        >
          <template v-slot:item.image="{ item }">
            <v-avatar v-if="item.image" size="60" rounded="sm" class="my-1">
              <v-img :src="`/banner/${item.image}`" cover></v-img>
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

          <template v-slot:item.type="{ item }">
            <v-chip :color="item.type == 1 ? 'blue' : 'purple'" size="small" variant="tonal">
              {{ item.type == 1 ? 'Link' : 'Page' }}
            </v-chip>
          </template>

          <template v-slot:item.description="{ item }">
            <span v-if="item.type == 1" class="text-truncate d-inline-block" style="max-width: 200px;">
              {{ item.description }}
            </span>
            <span v-else class="text-truncate d-inline-block" style="max-width: 200px;">
              HTML Content
            </span>
          </template>

          <template v-slot:item.actions="{ item }">
            <!-- <v-btn
              icon size="small" color="info" variant="text" @click="viewBannerDetail(item)"
            >
              <v-icon>mdi-eye</v-icon>
              <v-tooltip activator="parent" location="top">View Details</v-tooltip>
            </v-btn> -->
            <v-btn
              v-if="$page.props.permissions.some(p => p.slug === 'update-banner')"
              icon size="small" color="primary" variant="text" @click="editBanner(item)"
            >
              <v-icon>mdi-pencil</v-icon>
              <v-tooltip activator="parent" location="top">Edit</v-tooltip>
            </v-btn>
            <v-btn
              v-if="$page.props.permissions.some(p => p.slug === 'delete-banner')"
              icon size="small" color="error" variant="text" @click="confirmDelete(item)"
            >
              <v-icon>mdi-delete</v-icon>
              <v-tooltip activator="parent" location="top">Delete</v-tooltip>
            </v-btn>
          </template>

          <template v-slot:item.created_at="{ item }">
            {{ formatDate(item.created_at) }}
          </template>
        </v-data-table-server>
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

            <!-- Image Upload -->
            <div class="image-upload-section">
              <v-file-input
                v-model="form.imageFile"
                label="Banner Image"
                accept="image/*"
                variant="outlined"
                prepend-icon="mdi-camera"
                show-size
                clearable
                :rules="[
                  v => (isEditing || !!v) || 'Image is required',
                  v => !v || v.size < 5120000 || 'Image size should be less than 5MB'
                ]"
                @update:model-value="handleImageChange"
              ></v-file-input>

              <!-- Base64 Preview (new file selected) -->
              <div v-if="imagePreview" class="mb-4 d-flex align-center ga-3">
                <div>
                  <p class="text-subtitle-2 mb-2">Image Preview:</p>
                  <v-img
                    :src="imagePreview"
                    width="200"
                    contain
                    class="border rounded"
                  ></v-img>
                </div>
                <v-btn icon size="small" color="error" variant="text" @click="removeImage">
                  <v-icon>mdi-close</v-icon>
                </v-btn>
              </div>

              <!-- Current image when editing (no new file selected) -->
              <div v-else-if="isEditing && form.image && !form.imageFile" class="mb-4">
                <p class="text-subtitle-2 mb-2">Current Image:</p>
                <v-img
                  :src="`/banner/${form.image}`"
                  width="200"
                  contain
                  class="border rounded"
                ></v-img>
              </div>
            </div>

            <!-- <v-select
              v-model="form.type"
              label="Type"
              :items="[
                { title: 'Link', value: '1' },
                { title: 'Page', value: '2' }
              ]"
              item-title="title"
              item-value="value"
              required
              variant="outlined"
              prepend-inner-icon="mdi-label"
              @update:model-value="handleTypeChange"
            ></v-select> -->

            <!-- Conditional fields based on type -->
            <!-- <template v-if="form.type === '1'">
              <v-text-field
                v-model="form.description"
                label="Link URL"
                placeholder="https://example.com or /internal-page"
                variant="outlined"
                prepend-inner-icon="mdi-link"
                :rules="[v => !!v || 'Link is required for Link type']"
                required
              ></v-text-field>
            </template> -->

            <!-- <template v-else-if="form.type === '2'">
              <div class="mb-4">
                <p class="text-subtitle-2 mb-1 text-medium-emphasis">Page Content</p>
                <div style="position: relative;">
                  <div
                    ref="quillContainer"
                    style="min-height: 200px; border: 1px solid rgba(0,0,0,0.23); border-radius: 4px;"
                  ></div>
                </div>
              </div>
            </template> -->

            <v-text-field
              v-model="form.order"
              label="Order"
              type="number"
              variant="outlined"
              prepend-inner-icon="mdi-sort-numeric"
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
          <v-btn color="primary" variant="elevated" @click="saveBanner" :loading="saving">
            {{ isEditing ? 'Update' : 'Create' }}
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
        <!-- Detail Dialog -->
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
import { ref, watch, nextTick, onMounted, onUnmounted } from 'vue'
import { Head } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/layout/AuthenticatedLayout.vue'
import axios from 'axios'
import Swal from 'sweetalert2'

// ── State ─────────────────────────────────────────────────────────────────────
const banners      = ref([])
const totalItems   = ref(0)
const search       = ref('')
const page         = ref(1)
const itemsPerPage = ref(10)
const sortBy       = ref([])

const dialog       = ref(false)
const deleteDialog = ref(false)
const loading      = ref(false)
const saving       = ref(false)
const deleting     = ref(false)
const isEditing    = ref(false)
const itemToDelete = ref(null)
const formRef      = ref(null)
const imagePreview = ref(null)
const quillContainer = ref(null)
const quillInstance = ref(null)
const detailDialog = ref(false)
const selectedBanner = ref(null)
// Overlay variables (copied from product module)
let _overlay      = null
let _activeEl     = null
let _rafId        = null
let _isDragging   = false
let _observer     = null

const form = ref({
  id:          null,
  image:       null,
  imageFile:   null,
  type:        '',
  description: '', // Use description for both link and HTML content
  order:       0,
  status:      true
})

const headers = ref([
  { title: 'ID',          key: 'id',          sortable: true  },
  { title: 'Image',       key: 'image',       sortable: false },
  // { title: 'Type',        key: 'type',        sortable: true  },
  // { title: 'Content',     key: 'description', sortable: false }, // Use description
  { title: 'Order',       key: 'order',       sortable: true  },
  { title: 'Status',      key: 'status',      sortable: true  },
  { title: 'Created At',  key: 'created_at',  sortable: true  },
  { title: 'Actions',     key: 'actions',     sortable: false, align: 'center' }
])
const _syncDescription = () => {
  if (!quillInstance.value) return
  const html = quillInstance.value.root.innerHTML
  form.value.description = html === '<p><br></p>' ? '' : html
  console.log('Synced description:', form.value.description)
}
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
const _syncContent = () => {
  if (!quillInstance.value) return
  const html = quillInstance.value.root.innerHTML
  form.value.content = html === '<p><br></p>' ? '' : html
}

// ── Media overlay functions (copied from product module) ──────────────────────
// ── Media overlay functions ──────────────────────────────────────
const _deleteActiveMedia = () => {
  if (!_activeEl || !quillInstance.value) return
  
  const quill = quillInstance.value
  const elementToDelete = _activeEl
  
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
    _syncContent()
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

const _startPositionLoop = () => {
  cancelAnimationFrame(_rafId)
  const loop = () => {
    _positionOverlay()
    _rafId = requestAnimationFrame(loop)
  }
  _rafId = requestAnimationFrame(loop)
}

const _buildOverlay = (el) => {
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
    box-shadow: 0 2px 8px rgba(0,0,0,.4); z-index: 100000;display: none;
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
      _syncContent()
      _syncDescription()
    }
    inp.onkeydown = (e) => { 
      if (e.key === 'Enter') {
        setter(inp.value)
        _syncContent()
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
    _syncContent()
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
        _syncContent()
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

const attachMediaListeners = (quill) => {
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

  quill.root.addEventListener('keydown', (e) => {
    if (e.key === 'Delete' || e.key === 'Backspace') {
      setTimeout(() => {
        if (_activeEl && !document.body.contains(_activeEl)) {
          _removeOverlay()
        }
      }, 0)
    }
  })

  quill.on('selection-change', (range) => {
    if (!range && _overlay) {
      _removeOverlay()
    }
  })

  quill.on('text-change', (delta, oldDelta, source) => {
    if (source === 'user' && _activeEl) {
      setTimeout(() => {
        if (_activeEl && !document.body.contains(_activeEl)) {
          _removeOverlay()
        }
      }, 0)
    }
  })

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

// ── Init Quill editor with resize functionality ───────────────────────────────
// ── Init Quill editor with resize functionality ───────────────────────────────
// ── Init Quill editor with resize functionality ───────────────────────────────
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
    placeholder: 'Enter page content...',
    modules: {
      toolbar: [
        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'color': [] }, { 'background': [] }],
        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
        [{ 'align': [] }],
        ['link', 'image', 'video'],
        ['clean']
      ]
    }
  })

  if (content) {
    quillInstance.value.root.innerHTML = content
  }

  // Simple image handler
  // Simple image handler
const toolbar = quillInstance.value.getModule('toolbar');
toolbar.addHandler('image', () => {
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
        const quill = quillInstance.value
        let range = quill.getSelection()
        
        // If no selection, use the end of the document
        const index = (range && range.index !== undefined && range.index >= 0) 
          ? range.index 
          : quill.getLength()
        
        quill.insertEmbed(index, 'image', ev.target.result)
        
        setTimeout(() => {
          try {
            quill.setSelection(index + 1, 0)
          } catch (e) {
            console.error('Error setting selection:', e)
          }
        }, 10)
        
        setTimeout(() => {
          const img = quill.root.querySelector('img:last-child')
          if (img) _buildOverlay(img)
          _syncDescription() // Sync after image added
        }, 100)
      } catch (error) {
        console.error('Error inserting image:', error)
      }
    }
    reader.readAsDataURL(file)
  }
})

  attachMediaListeners(quillInstance.value)
  setupMutationObserver()

  quillInstance.value.on('text-change', () => { _syncDescription() })
}

// ── Destroy Quill ─────────────────────────────────────────────────────────────
const destroyQuill = () => {
  _removeOverlay()
  if (_observer) {
    _observer.disconnect()
    _observer = null
  }
  if (quillInstance.value) {
    quillInstance.value = null
  }
  if (quillContainer.value) {
    quillContainer.value.innerHTML = ''
  }
}

// ── Handle type change ────────────────────────────────────────────────────────
const handleTypeChange = async () => {
  form.value.content = ''
  
  if (form.value.type === '2') {
    await nextTick()
    await initQuill('')
  } else {
    destroyQuill()
  }
}
// View banner detail
const viewBannerDetail = (banner) => {
  selectedBanner.value = banner
  detailDialog.value = true
}
// ── Helpers ───────────────────────────────────────────────────────────────────
const formatDate = (date) =>
  new Date(date).toLocaleDateString('en-US', {
    year: 'numeric', month: 'short', day: 'numeric'
  })

// ── Fetch (server-side pagination) ────────────────────────────────────────────
const fetchBanners = async () => {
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

    const response = await axios.get('/api/banners', { params })
    const data = response.data

    if (data?.data && typeof data.total !== 'undefined') {
      banners.value    = data.data
      totalItems.value = data.total
    } else {
      banners.value    = data
      totalItems.value = data.length
    }
  } catch (error) {
    console.error('Error fetching banners:', error)
  } finally {
    loading.value = false
  }
}

const onTableOptionsChange = ({ page: p, itemsPerPage: ipp, sortBy: sb }) => {
  page.value         = p
  itemsPerPage.value = ipp
  sortBy.value       = sb
  fetchBanners()
}

let searchTimer = null
const onSearchChange = () => {
  clearTimeout(searchTimer)
  searchTimer = setTimeout(() => {
    page.value = 1
    fetchBanners()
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

// ── Image handling (base64 preview) ──────────────────────────────────────────
const handleImageChange = (file) => {
  if (!file) { imagePreview.value = null; return }
  const reader = new FileReader()
  reader.onload = (e) => { imagePreview.value = e.target.result }
  reader.readAsDataURL(file)
}

const removeImage = () => {
  form.value.imageFile = null
  imagePreview.value   = null
}

// ── CRUD ──────────────────────────────────────────────────────────────────────
const openCreateModal = async () => {
  isEditing.value    = false
  imagePreview.value = null
  const next = await fetchNextOrder('/api/banners/max-order')
  form.value = { 
    id: null, 
    image: null, 
    imageFile: null, 
    type: '', 
    description: '', // Use description
    order: next, 
    status: true 
  }
  dialog.value = true
}

const editBanner = (banner) => {
  isEditing.value    = true
  imagePreview.value = null
  form.value = {
    id:          banner.id,
    image:       banner.image,
    imageFile:   null,
    type:        banner.type?.toString() || '',
    description: banner.description || '', // Use description
    order:       banner.order || 0,
    status:      banner.status
  }
  dialog.value = true
}

const closeDialog = () => {
  dialog.value       = false
  imagePreview.value = null
  destroyQuill()
  form.value = { 
    id: null, 
    image: null, 
    imageFile: null, 
    type: '', 
    description: '', // Use description
    order: 0, 
    status: true 
  }
  if (formRef.value) formRef.value.reset()
}

const saveBanner = async () => {
  const { valid } = await formRef.value.validate()
  if (!valid) return

  saving.value = true
  try {
    const formData = new FormData()
    formData.append('type',        1)
    
    // For type 1, description is the link; for type 2, description is the HTML from Quill
    formData.append('description', form.value.description || '')
    formData.append('order',       form.value.order || 0)
    formData.append('status',      form.value.status ? 1 : 0)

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

// const closeDialog = () => {
//   dialog.value       = false
//   imagePreview.value = null
//   destroyQuill()
//   form.value = { 
//     id: null, 
//     image: null, 
//     imageFile: null, 
//     type: '', 
//     content: '',
//     order: 0, 
//     status: true 
//   }
//   if (formRef.value) formRef.value.reset()
// }

// Watch dialog to initialize/destroy Quill when type is 2
watch(dialog, async (val) => {
  if (!val) {
    destroyQuill()
  } else if (val && form.value.type === '2') {
    await nextTick()
    await initQuill(form.value.description || '') // Use description
  }
})

// Watch type changes to initialize/destroy Quill
watch(() => form.value.type, async (newType) => {
  if (dialog.value) {
    if (newType === '2') {
      await nextTick()
      await initQuill(form.value.description || '') // Use description
    } else {
      destroyQuill()
    }
  }
})

onMounted(() => {
  fetchBanners()
})

onUnmounted(() => {
  destroyQuill()
})
</script>

<style scoped>
.max-width-300 {
  max-width: 300px;
}

:deep(.ql-toolbar) {
  display: flex;
  flex-wrap: wrap;
  gap: 4px;
  padding: 8px !important;
}

:deep(.ql-toolbar .ql-formats) {
  margin-right: 8px !important;
  display: flex !important;
  flex-wrap: nowrap !important;
}
:deep().ql-toolbar:nth-child(2){
  display: none !important;
}
</style>