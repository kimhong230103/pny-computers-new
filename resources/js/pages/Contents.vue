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
      <v-card-title class="py-3 px-4 d-flex align-center flex-wrap ga-2">
        <v-text-field
          v-model="search"
          prepend-inner-icon="mdi-magnify"
          label="Search contents"
          single-line
          hide-details
          clearable
          variant="outlined"
          density="compact"
          style="max-width: 220px"
        ></v-text-field>

        <v-select
          v-model="filterType"
          :items="typeOptions"
          item-title="label"
          item-value="value"
          label="Filter by Type"
          variant="outlined"
          density="compact"
          hide-details
          clearable
          style="max-width: 200px"
        ></v-select>

        <v-spacer></v-spacer>
        <v-chip size="small" color="info" variant="tonal">
          Total: {{ filteredContents.length }}
        </v-chip>
      </v-card-title>

      <v-divider></v-divider>

      <v-card-text class="pa-0">
        <v-data-table
          :headers="headers"
          :items="filteredContents"
          :search="search"
          :loading="loading"
          class="elevation-0"
          hover
        >
          <template v-slot:item.type="{ item }">
            <v-chip :color="typeColor(item.type)" size="small" variant="tonal">
              <v-icon start size="14">{{ typeIcon(item.type) }}</v-icon>
              {{ typeLabel(item.type) }}
            </v-chip>
          </template>

          <template v-slot:item.title="{ item }">
            <span class="font-weight-medium">{{ item.title }}</span>
          </template>

          <template v-slot:item.description="{ item }">
            <span
              class="text-truncate d-inline-block text-medium-emphasis"
              style="max-width: 240px;"
            >{{ stripHtml(item.description) }}</span>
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
              v-if="$page.props.permissions.some(p => p.slug === 'update-content')"
              icon size="small" color="primary" variant="text"
              @click="editContent(item)"
            >
              <v-icon>mdi-pencil</v-icon>
            </v-btn>
            <v-btn
              v-if="$page.props.permissions.some(p => p.slug === 'delete-content')"
              icon size="small" color="error" variant="text"
              @click="confirmDelete(item)"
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

    <!-- ── Create / Edit Dialog ── -->
    <v-dialog v-model="dialog" max-width="700px" persistent>
      <v-card>
        <v-card-title class="text-h5 px-4 pt-4 d-flex align-center ga-2">
          <v-icon :color="form.type ? typeColor(form.type) : 'primary'">
            {{ form.type ? typeIcon(form.type) : 'mdi-file-document' }}
          </v-icon>
          {{ isEditing ? 'Edit Content' : 'Create Content' }}
          <v-chip v-if="form.type" :color="typeColor(form.type)" size="small" variant="tonal" class="ml-2">
            {{ typeLabel(form.type) }}
          </v-chip>
        </v-card-title>

        <v-divider></v-divider>

        <v-card-text class="pt-4">
          <v-form ref="formRef" @submit.prevent="saveContent">

            <!-- Type selector -->
            <v-select
              v-model="form.type"
              :items="typeOptions"
              item-title="label"
              item-value="value"
              label="Content Type"
              :rules="[v => !!v || 'Type is required']"
              required
              variant="outlined"
              prepend-inner-icon="mdi-label"
              :disabled="isEditing"
              :hint="isEditing ? 'Type cannot be changed after creation' : ''"
              persistent-hint
              @update:model-value="onTypeChange"
            >
              <template v-slot:item="{ item, props }">
                <v-list-item v-bind="props">
                  <template v-slot:prepend>
                    <v-icon :color="typeColor(item.value)" size="20">{{ typeIcon(item.value) }}</v-icon>
                  </template>
                  <template v-slot:subtitle>
                    <span class="text-caption text-medium-emphasis">{{ typeHint(item.value) }}</span>
                  </template>
                </v-list-item>
              </template>
            </v-select>

            <v-divider v-if="form.type" class="my-3"></v-divider>

            <!-- ── CONTACT US (type=1) ── -->
            <template v-if="form.type == 1">
              <v-select
                v-model="form.title"
                :items="contactTitleOptions"
                label="Contact Field"
                :rules="[v => !!v || 'Field is required']"
                required
                variant="outlined"
                prepend-inner-icon="mdi-card-account-details"
                hint="Choose the type of contact information"
                persistent-hint
              ></v-select>

              <v-text-field
                v-model="form.description"
                :label="contactValueLabel"
                :rules="[v => !!v || 'Value is required']"
                required
                variant="outlined"
                :prepend-inner-icon="contactValueIcon"
                class="mt-3"
                :placeholder="contactValuePlaceholder"
              ></v-text-field>
            </template>

            <!-- ── ABOUT US (type=2) ── -->
            <template v-else-if="form.type == 2">
              <v-text-field
                v-model="form.title"
                label="Section Title"
                :rules="[v => !!v || 'Title is required']"
                required
                variant="outlined"
                prepend-inner-icon="mdi-format-title"
                placeholder="e.g. About Us, Our Mission, Our Vision"
              ></v-text-field>

              <div class="mb-2">
                <p class="text-subtitle-2 mb-1 text-medium-emphasis">Content / Description</p>
                <div
                  ref="quillContainer"
                  style="min-height: 180px; border: 1px solid rgba(0,0,0,0.23); border-radius: 4px;"
                ></div>
              </div>
            </template>

            <!-- ── FAQ (type=3) ── -->
            <template v-else-if="form.type == 3">
              <v-text-field
                v-model="form.title"
                label="Question"
                :rules="[v => !!v || 'Question is required']"
                required
                variant="outlined"
                prepend-inner-icon="mdi-help-circle"
                placeholder="e.g. What are your opening hours?"
              ></v-text-field>

              <v-textarea
                v-model="form.description"
                label="Answer"
                :rules="[v => !!v || 'Answer is required']"
                required
                variant="outlined"
                prepend-inner-icon="mdi-comment-text"
                rows="5"
                placeholder="Provide a clear and helpful answer..."
                auto-grow
              ></v-textarea>
            </template>

            <!-- ── No type selected ── -->
            <template v-else>
              <v-alert type="info" variant="tonal" class="mb-0">
                Please select a content type above to continue.
              </v-alert>
            </template>

            <!-- Order & Status — shown once type is selected -->
            <template v-if="form.type">
              <v-row class="mt-1">
                <v-col cols="12" sm="6">
                  <v-text-field
                    v-model="form.order"
                    label="Display Order"
                    type="number"
                    variant="outlined"
                    prepend-inner-icon="mdi-sort-numeric-ascending"
                    hint="Lower numbers appear first"
                    persistent-hint
                    :loading="loadingOrder"
                  ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                  <v-select
                    v-model="form.status"
                    :items="statusOptions"
                    item-title="label"
                    item-value="value"
                    label="Status"
                    variant="outlined"
                    prepend-inner-icon="mdi-toggle-switch"
                    :rules="[v => v !== null && v !== undefined || 'Status is required']"
                  ></v-select>
                </v-col>
              </v-row>
            </template>

          </v-form>
        </v-card-text>

        <v-card-actions class="pb-4 px-4">
          <v-spacer></v-spacer>
          <v-btn variant="text" class="bg-black" @click="closeDialog">Cancel</v-btn>
          <v-btn
            color="primary"
            variant="elevated"
            @click="saveContent"
            :loading="saving"
            :disabled="!form.type"
          >
            {{ isEditing ? 'Update' : 'Create' }}
          </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed, watch, nextTick, onMounted } from 'vue'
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
    icon: 'warning', title, text,
    showCancelButton:   true,
    confirmButtonColor: '#d32f2f',
    cancelButtonColor:  '#757575',
    confirmButtonText:  'Yes, Delete',
    cancelButtonText:   'Cancel',
  })

// ── Type config ───────────────────────────────────────────────────────────────
const TYPE_CONTACT = 1
const TYPE_ABOUT   = 2
const TYPE_FAQ     = 3

const typeOptions   = [
  { value: TYPE_CONTACT, label: 'Contact Us' },
  { value: TYPE_ABOUT,   label: 'About Us'   },
  { value: TYPE_FAQ,     label: 'FAQ'        },
]
const statusOptions = [
  { value: true,  label: 'Active'   },
  { value: false, label: 'Inactive' },
]

const typeLabel = (t) => ({ 1: 'Contact Us', 2: 'About Us', 3: 'FAQ' }[t] ?? t)
const typeColor = (t) => ({ 1: 'blue', 2: 'green', 3: 'orange' }[t] ?? 'grey')
const typeIcon  = (t) => ({
  1: 'mdi-phone-in-talk',
  2: 'mdi-information',
  3: 'mdi-frequently-asked-questions',
}[t] ?? 'mdi-file-document')
const typeHint  = (t) => ({
  1: 'Phone, email, address, social links…',
  2: 'About us text, mission, vision…',
  3: 'Question & answer pairs',
}[t] ?? '')

// ── Contact sub-options ───────────────────────────────────────────────────────
const contactTitleOptions = [
  'Phone', 'Email', 'Address', 'Facebook',
  'Instagram', 'Telegram', 'WhatsApp', 'Website', 'Other',
]
const contactValueLabel = computed(() =>
  ({ Phone: 'Phone Number', Email: 'Email Address', Address: 'Address', Website: 'URL' }[form.value.title] ?? 'Value')
)
const contactValueIcon = computed(() => ({
  Phone: 'mdi-phone', Email: 'mdi-email', Address: 'mdi-map-marker',
  Facebook: 'mdi-facebook', Instagram: 'mdi-instagram', Telegram: 'mdi-send',
  WhatsApp: 'mdi-whatsapp', Website: 'mdi-web',
}[form.value.title] ?? 'mdi-text'))
const contactValuePlaceholder = computed(() => ({
  Phone: '+855 12 345 678', Email: 'info@example.com', Address: 'Phnom Penh, Cambodia',
  Facebook: 'https://facebook.com/yourpage', Instagram: 'https://instagram.com/yourhandle',
  Telegram: '@yourusername', WhatsApp: '+855 12 345 678', Website: 'https://example.com',
}[form.value.title] ?? ''))

// ── State ─────────────────────────────────────────────────────────────────────
const contents       = ref([])
const search         = ref('')
const filterType     = ref(null)
const dialog         = ref(false)
const loading        = ref(false)
const saving         = ref(false)
const deleting       = ref(false)
const loadingOrder   = ref(false)
const isEditing      = ref(false)
const formRef        = ref(null)
const quillContainer = ref(null)
const quillInstance  = ref(null)

const emptyForm = () => ({ id: null, type: null, title: '', description: '', order: 0, status: true })
const form = ref(emptyForm())

const headers = ref([
  { title: 'ID',          key: 'id',          sortable: true  },
  { title: 'Type',        key: 'type',        sortable: true  },
  { title: 'Title',       key: 'title',       sortable: true  },
  { title: 'Description', key: 'description', sortable: false },
  { title: 'Order',       key: 'order',       sortable: true  },
  { title: 'Status',      key: 'status',      sortable: true  },
  { title: 'Created At',  key: 'created_at',  sortable: true  },
  { title: 'Actions',     key: 'actions',     sortable: false, align: 'center' },
])

const filteredContents = computed(() =>
  filterType.value != null
    ? contents.value.filter(c => c.type == filterType.value)
    : contents.value
)

// ── Helpers ───────────────────────────────────────────────────────────────────
const formatDate = (date) =>
  new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
const stripHtml = (html) =>
  html ? html.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim() : '-'

// ── Max order ─────────────────────────────────────────────────────────────────
const fetchNextOrder = async (type) => {
  if (!type) return 0
  loadingOrder.value = true
  try {
    const res = await axios.get('/api/contents/max-order', { params: { type } })
    return res.data?.next_order ?? 0
  } catch {
    const existing = contents.value.filter(c => c.type == type)
    return existing.length ? Math.max(...existing.map(c => c.order ?? 0)) + 1 : 0
  } finally {
    loadingOrder.value = false
  }
}

const onTypeChange = async (type) => {
  if (!isEditing.value && type) {
    form.value.order = await fetchNextOrder(type)
  }
}

// ── Quill loader ──────────────────────────────────────────────────────────────
const loadQuill = () => new Promise((resolve) => {
  if (window.Quill) { resolve(); return }
  const link = document.createElement('link')
  link.rel = 'stylesheet'
  link.href = 'https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.snow.min.css'
  document.head.appendChild(link)
  const script = document.createElement('script')
  script.src = 'https://cdnjs.cloudflare.com/ajax/libs/quill/2.0.2/quill.js'
  script.onload = resolve
  document.head.appendChild(script)
})

// ── Body-mounted media overlay (✕ delete + W/H inputs + resize handles) ──────
let _overlay    = null
let _activeEl   = null
let _isDragging = false

const _syncDescription = () => {
  if (!quillInstance.value) return
  const html = quillInstance.value.root.innerHTML
  form.value.description = html === '<p><br></p>' ? '' : html
}

const _removeOverlay = () => {
  if (_overlay) { _overlay.remove(); _overlay = null }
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

const _buildOverlay = (el) => {
  _removeOverlay()
  _activeEl = el

  const o = document.createElement('div')
  o.id = '__quill_media_overlay'
  o.style.cssText = `
    position:fixed; z-index:99999; box-sizing:border-box;
    border:2px solid #1976d2; pointer-events:none; overflow:visible;
  `

  // ✕ delete button — top-right corner
  const del = document.createElement('button')
  del.innerHTML = '✕'
  del.title = 'Remove'
  del.style.cssText = `
    position:absolute; top:-16px; right:-16px;
    width:32px; height:32px; border-radius:50%;
    background:#e53935; color:#fff; border:3px solid #fff;
    font-size:14px; font-weight:bold; cursor:pointer;
    display:flex; align-items:center; justify-content:center;
    pointer-events:all; line-height:1; padding:0;
    box-shadow:0 3px 10px rgba(0,0,0,0.45); z-index:100001;
  `
  del.addEventListener('mouseover',   () => { del.style.background = '#b71c1c' })
  del.addEventListener('mouseout',    () => { del.style.background = '#e53935' })
  del.addEventListener('mousedown',   (e) => { e.preventDefault(); e.stopPropagation() })
  del.addEventListener('pointerdown', (e) => { e.preventDefault(); e.stopPropagation() })
  del.addEventListener('click', (e) => {
    e.preventDefault(); e.stopPropagation()
    if (!_activeEl || !quillInstance.value) return
    const blot = window.Quill.find(_activeEl)
    if (blot) {
      quillInstance.value.deleteText(quillInstance.value.getIndex(blot), 1)
    } else {
      _activeEl.parentElement?.remove()
    }
    _removeOverlay()
    _syncDescription()
  })
  o.appendChild(del)

  // W / H toolbar — bottom center
  const bar = document.createElement('div')
  bar.style.cssText = `
    position:absolute; bottom:-46px; left:50%; transform:translateX(-50%);
    background:#fff; border:1px solid #ddd; border-radius:6px;
    box-shadow:0 3px 10px rgba(0,0,0,0.15);
    padding:5px 10px; display:flex; align-items:center; gap:6px;
    pointer-events:all; white-space:nowrap; font-family:sans-serif; z-index:100000;
  `
  const mkLabel = (t) => { const s = document.createElement('span'); s.textContent = t; s.style.cssText = 'font-size:11px;color:#555;'; return s }
  const mkInput = (ph, getter, setter) => {
    const inp = document.createElement('input')
    inp.type = 'number'; inp.min = '10'; inp.placeholder = ph; inp.value = getter()
    inp.style.cssText = 'width:58px;border:1px solid #ccc;border-radius:4px;padding:2px 5px;font-size:12px;outline:none;'
    ;['mousedown','pointerdown','click','keydown'].forEach(ev => inp.addEventListener(ev, (e) => e.stopPropagation()))
    const apply = () => { setter(inp.value); _syncDescription(); _positionOverlay() }
    inp.addEventListener('change', apply)
    inp.addEventListener('keydown', (e) => { if (e.key === 'Enter') apply() })
    return inp
  }
  const wInput = mkInput('W px', () => Math.round(_activeEl?.offsetWidth || 0),
    (v) => { if (_activeEl) { _activeEl.style.width = v + 'px'; _activeEl.style.height = 'auto' } })
  const hInput = mkInput('H px', () => Math.round(_activeEl?.offsetHeight || 0),
    (v) => { if (_activeEl) _activeEl.style.height = v + 'px' })
  const autoBtn = document.createElement('button')
  autoBtn.textContent = 'Auto'
  autoBtn.style.cssText = 'border:1px solid #bbb;border-radius:4px;padding:2px 8px;font-size:11px;cursor:pointer;background:#f5f5f5;pointer-events:all;'
  ;['mousedown','pointerdown'].forEach(ev => autoBtn.addEventListener(ev, (e) => e.stopPropagation()))
  autoBtn.addEventListener('click', (e) => {
    e.stopPropagation()
    if (!_activeEl) return
    _activeEl.style.width = ''; _activeEl.style.height = ''
    wInput.value = Math.round(_activeEl.offsetWidth); hInput.value = Math.round(_activeEl.offsetHeight)
    _syncDescription(); _positionOverlay()
  })
  bar.appendChild(mkLabel('W:')); bar.appendChild(wInput)
  bar.appendChild(mkLabel('H:')); bar.appendChild(hInput)
  bar.appendChild(autoBtn)
  o.appendChild(bar)

  // 4 corner resize handles
  ;[
    { corner: 'nw', style: 'top:-6px;left:-6px;cursor:nw-resize'    },
    { corner: 'ne', style: 'top:-6px;right:-6px;cursor:ne-resize'   },
    { corner: 'sw', style: 'bottom:-6px;left:-6px;cursor:sw-resize' },
    { corner: 'se', style: 'bottom:-6px;right:-6px;cursor:se-resize'},
  ].forEach(({ corner, style }) => {
    const h = document.createElement('div')
    h.style.cssText = `position:absolute;width:12px;height:12px;background:#1976d2;border:2px solid #fff;border-radius:2px;pointer-events:all;${style};`
    let startX = 0, startW = 0
    h.addEventListener('mousedown', (e) => {
      e.preventDefault(); e.stopPropagation()
      _isDragging = true; startX = e.clientX; startW = _activeEl.offsetWidth
      const onMove = (e) => {
        const newW = Math.max(50, startW + (e.clientX - startX) * (corner.includes('e') ? 1 : -1))
        _activeEl.style.width  = newW + 'px'
        _activeEl.style.height = _activeEl.tagName === 'IFRAME' ? Math.round(newW * 9 / 16) + 'px' : 'auto'
        wInput.value = Math.round(newW); hInput.value = Math.round(_activeEl.offsetHeight)
        _positionOverlay()
      }
      const onUp = () => {
        _isDragging = false; _syncDescription()
        document.removeEventListener('mousemove', onMove)
        document.removeEventListener('mouseup', onUp)
      }
      document.addEventListener('mousemove', onMove)
      document.addEventListener('mouseup', onUp)
    })
    o.appendChild(h)
  })

  document.body.appendChild(o)
  _overlay = o
  _positionOverlay()
}

const attachResizeListeners = (quill) => {
  quill.root.addEventListener('click', (e) => {
    const t = e.target
    if (t.tagName === 'IMG' || t.tagName === 'IFRAME') _buildOverlay(t)
    else if (!e.target.closest('#__quill_media_overlay')) _removeOverlay()
  })
  document.addEventListener('click', (e) => {
    if (_overlay && !_isDragging &&
        !e.target.closest('#__quill_media_overlay') &&
        !quill.root.contains(e.target)) _removeOverlay()
  })
  document.addEventListener('scroll', _positionOverlay, true)
  window.addEventListener('resize', _positionOverlay)
}

// ── Init / destroy Quill (About Us only) ─────────────────────────────────────
const initQuill = async (content = '') => {
  await loadQuill()
  await nextTick()
  if (!quillContainer.value) return
  _removeOverlay()
  if (quillInstance.value) { quillInstance.value = null; quillContainer.value.innerHTML = '' }
  quillInstance.value = new window.Quill(quillContainer.value, {
    theme: 'snow',
    placeholder: 'Enter content here…',
    modules: {
      toolbar: {
        container: [
          [{ header: [1, 2, 3, false] }],
          [{ font: [] }],
          ['bold', 'italic', 'underline', 'strike'],
          [{ color: [] }, { background: [] }],
          [{ list: 'ordered' }, { list: 'bullet' }],
          [{ indent: '-1' }, { indent: '+1' }],
          [{ align: [] }],
          ['link', 'image', 'video'],
          ['blockquote', 'code-block'],
          ['clean'],
        ],
        handlers: {
          image: () => {
            const input = document.createElement('input')
            input.setAttribute('type', 'file'); input.setAttribute('accept', 'image/*'); input.click()
            input.onchange = () => {
              const file = input.files[0]; if (!file) return
              const reader = new FileReader()
              reader.onload = (ev) => {
                const range = quillInstance.value.getSelection(true)
                quillInstance.value.insertEmbed(range.index, 'image', ev.target.result)
                quillInstance.value.setSelection(range.index + 1)
              }
              reader.readAsDataURL(file)
            }
          },
          video: () => {
            const url = prompt('Enter video URL (YouTube, Vimeo, or direct mp4):')
            if (!url) return
            let embedUrl = url
            const yt    = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\s]+)/)
            if (yt)     embedUrl = `https://www.youtube.com/embed/${yt[1]}`
            const vimeo = url.match(/vimeo\.com\/(\d+)/)
            if (vimeo)  embedUrl = `https://player.vimeo.com/video/${vimeo[1]}`
            const range = quillInstance.value.getSelection(true)
            quillInstance.value.insertEmbed(range.index, 'video', embedUrl)
            quillInstance.value.setSelection(range.index + 1)
          },
        },
      },
    },
  })
  if (content) quillInstance.value.root.innerHTML = content
  attachResizeListeners(quillInstance.value)
  quillInstance.value.on('text-change', _syncDescription)
}

const destroyQuill = () => { _removeOverlay(); quillInstance.value = null }

// Quill only active for About Us (type=2)
watch(
  [dialog, () => form.value.type],
  async ([isOpen, type]) => {
    if (isOpen && type == TYPE_ABOUT) {
      await nextTick()
      await initQuill(form.value.description || '')
    } else {
      destroyQuill()
    }
  }
)

// ── Fetch ─────────────────────────────────────────────────────────────────────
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

// ── CRUD ──────────────────────────────────────────────────────────────────────
const openCreateModal = () => {
  isEditing.value = false
  form.value = emptyForm()
  dialog.value = true
}

const editContent = (content) => {
  isEditing.value = true
  form.value = {
    id:          content.id,
    type:        content.type,
    title:       content.title,
    description: content.description || '',
    order:       content.order || 0,
    status:      content.status,
  }
  dialog.value = true
}

const saveContent = async () => {
  if (form.value.type == TYPE_ABOUT) _syncDescription()
  const { valid } = await formRef.value.validate()
  if (!valid) return
  if (form.value.type == TYPE_ABOUT && !form.value.description?.trim()) {
    await swalError('Missing Content', 'Please enter the content description.')
    return
  }
  saving.value = true
  try {
    const payload = {
      type:        form.value.type,
      title:       form.value.title,
      description: form.value.description,
      order:       form.value.order || 0,
      status:      form.value.status,
    }
    if (isEditing.value) {
      await axios.put(`/api/contents/${form.value.id}`, payload)
    } else {
      await axios.post('/api/contents', payload)
    }
    await fetchContents()
    closeDialog()
    await swalSuccess(
      isEditing.value ? 'Updated!' : 'Created!',
      `Content has been ${isEditing.value ? 'updated' : 'created'} successfully.`
    )
  } catch (error) {
    const message = error.response?.data?.message || 'Failed to save content'
    await swalError('Error', message)
    console.error('Error saving content:', error)
  } finally {
    saving.value = false
  }
}

const confirmDelete = async (item) => {
  const result = await swalConfirm('Delete Content?', `Are you sure you want to delete "${item.title}"? This action cannot be undone.`)
  if (!result.isConfirmed) return
  deleting.value = true
  try {
    await axios.delete(`/api/contents/${item.id}`)
    await fetchContents()
    await swalSuccess('Deleted!', 'Content has been deleted successfully.')
  } catch (error) {
    await swalError('Error', 'Failed to delete content.')
    console.error('Error deleting content:', error)
  } finally {
    deleting.value = false
  }
}

const closeDialog = () => {
  dialog.value = false
  destroyQuill()
  form.value = emptyForm()
  if (formRef.value) formRef.value.reset()
}

onMounted(fetchContents)
</script>