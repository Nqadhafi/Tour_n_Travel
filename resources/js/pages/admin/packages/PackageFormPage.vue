<template>
  <div class="package-form-page">
    <div class="page-header">
      <div class="header-left">
        <RouterLink to="/admin/packages" class="back-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
          Back to Packages
        </RouterLink>
        <h2>{{ isEdit ? 'Edit Package' : 'Create New Package' }}</h2>
      </div>
      <div class="header-actions">
        <!-- Status Toggle -->
        <button v-if="isEdit" class="status-toggle" :class="{ active: form.is_active }" @click="form.is_active = !form.is_active">
          {{ form.is_active ? 'Status: Active' : 'Status: Draft' }}
        </button>
        <button class="btn-primary" @click="savePackage" :disabled="loading">
          <span v-if="loading" class="spinner"></span>
          <span v-else>{{ isEdit ? 'Save Changes' : 'Create Package' }}</span>
        </button>
      </div>
    </div>

    <div class="form-layout">
      <!-- Sidebar Tabs -->
      <aside class="tabs-sidebar">
        <button class="tab-btn" :class="{ active: currentTab === 'general' }" @click="currentTab = 'general'">
          <span>📋</span> General Info
        </button>
        <button 
          class="tab-btn" 
          :class="{ active: currentTab === 'itinerary' }" 
          @click="currentTab = 'itinerary'"
          :disabled="!isEdit"
          :title="!isEdit ? 'Save package first' : ''"
        >
          <span>🗺️</span> Itinerary
        </button>
        <button 
          class="tab-btn" 
          :class="{ active: currentTab === 'pricing' }" 
          @click="currentTab = 'pricing'"
          :disabled="!isEdit"
        >
          <span>💲</span> Pricing Tiers
        </button>
        <button 
          class="tab-btn" 
          :class="{ active: currentTab === 'inclusions' }" 
          @click="currentTab = 'inclusions'"
          :disabled="!isEdit"
        >
          <span>✨</span> Inclusions
        </button>
        <button 
          class="tab-btn" 
          :class="{ active: currentTab === 'gallery' }" 
          @click="currentTab = 'gallery'"
          :disabled="!isEdit"
        >
          <span>🖼️</span> Gallery
        </button>
      </aside>

      <!-- Main Content -->
      <main class="form-content">
        <!-- Error Alert -->
        <div v-if="errorMsg" class="alert-error">{{ errorMsg }}</div>

        <!-- 1. GENERAL TAB -->
        <div v-show="currentTab === 'general'" class="tab-pane">
          <div class="card">
            <h3>Basic Information</h3>
            
            <div class="form-grid">
              <!-- Name (EN & ID) -->
              <div class="form-group span-2">
                <label>Package Name (English) *</label>
                <input type="text" v-model="form.name.en" placeholder="e.g. Honeymoon 3D2N" class="form-input" />
              </div>
              <div class="form-group span-2">
                <label>Package Name (Indonesian)</label>
                <input type="text" v-model="form.name.id" placeholder="Opsional, misal: Paket Bulan Madu 3H2M" class="form-input" />
              </div>

              <!-- Category & Duration -->
              <div class="form-group">
                <label>Category *</label>
                <select v-model="form.category_id" class="form-input">
                  <option value="" disabled>Select Category</option>
                  <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name.en }}</option>
                </select>
              </div>
              <div class="form-group">
                <label>Duration</label>
                <div class="duration-inputs">
                  <input type="number" v-model="form.duration_days" min="1" class="form-input" placeholder="Days" /> Days
                  <input type="number" v-model="form.duration_nights" min="0" class="form-input" placeholder="Nights" /> Nights
                </div>
              </div>

              <!-- Tagline -->
              <div class="form-group span-2">
                <label>Tagline (English)</label>
                <input type="text" v-model="form.tagline.en" placeholder="Short catchy phrase" class="form-input" />
              </div>

              <!-- Description -->
              <div class="form-group span-2">
                <label>Description (English)</label>
                <textarea v-model="form.description.en" rows="5" class="form-input" placeholder="Detailed description of the package..."></textarea>
              </div>

              <!-- Pax Limits -->
              <div class="form-group">
                <label>Minimum Pax</label>
                <input type="number" v-model="form.min_pax" min="1" class="form-input" />
              </div>
              <div class="form-group">
                <label>Max Pax Per Day (Quota Limit)</label>
                <input type="number" v-model="form.max_pax_per_day" min="1" class="form-input" />
              </div>
            </div>
          </div>
        </div>

        <!-- 2. ITINERARY TAB -->
        <div v-if="isEdit && currentTab === 'itinerary'" class="tab-pane">
          <div class="card">
            <div class="card-header">
              <h3>Daily Itinerary</h3>
              <button class="btn-outline" @click="addDay">
                <span>+</span> Add Day
              </button>
            </div>
            
            <div class="repeater-list">
              <div v-for="(day, index) in days" :key="index" class="repeater-item">
                <div class="repeater-header">
                  <h4>Day {{ index + 1 }}</h4>
                  <button class="btn-icon delete" @click="removeDay(index)" title="Remove Day">✕</button>
                </div>
                <div class="form-group">
                  <label>Title (English)</label>
                  <input type="text" v-model="day.title.en" class="form-input" placeholder="e.g. Arrival & Sunset Dinner" />
                </div>
                <div class="form-group">
                  <label>Description / Activities (English)</label>
                  <textarea v-model="day.description.en" rows="3" class="form-input" placeholder="- Airport pick up..."></textarea>
                </div>
              </div>
              <div v-if="!days.length" class="empty-state">No itinerary days added yet.</div>
            </div>
            <button class="btn-save-sub" @click="saveDays">Save Itinerary</button>
          </div>
        </div>

        <!-- 3. PRICING TIERS TAB -->
        <div v-if="isEdit && currentTab === 'pricing'" class="tab-pane">
          <div class="card">
            <div class="card-header">
              <h3>Pricing Tiers</h3>
              <button class="btn-outline" @click="addTier">
                <span>+</span> Add Tier
              </button>
            </div>
            
            <div class="repeater-list">
              <div v-for="(tier, index) in tiers" :key="index" class="repeater-item">
                <div class="repeater-header">
                  <h4>Tier: {{ tier.name?.en || 'Unnamed' }}</h4>
                  <button class="btn-icon delete" @click="removeTier(index)">✕</button>
                </div>
                <div class="form-grid">
                  <div class="form-group">
                    <label>Tier Name (e.g. 2-3 Pax)</label>
                    <input type="text" v-model="tier.name.en" class="form-input" />
                  </div>
                  <div class="form-group">
                    <label>Price Per Person (IDR)</label>
                    <input type="number" v-model="tier.price_per_pax" class="form-input" />
                  </div>
                  <div class="form-group">
                    <label>Min Pax</label>
                    <input type="number" v-model="tier.min_pax" class="form-input" />
                  </div>
                  <div class="form-group">
                    <label>Max Pax</label>
                    <input type="number" v-model="tier.max_pax" class="form-input" />
                  </div>
                </div>
              </div>
              <div v-if="!tiers.length" class="empty-state">No pricing tiers added yet. Package will show Rp 0.</div>
            </div>
            <button class="btn-save-sub" @click="saveTiers">Save Pricing</button>
          </div>
        </div>

        <!-- 4. INCLUSIONS TAB -->
        <div v-if="isEdit && currentTab === 'inclusions'" class="tab-pane">
          <div class="card">
            <div class="card-header">
              <h3>Inclusions & Exclusions</h3>
              <button class="btn-outline" @click="addInclusion">
                <span>+</span> Add Item
              </button>
            </div>
            
            <div class="repeater-list">
              <div v-for="(inc, index) in inclusions" :key="index" class="repeater-item compact">
                <div class="inc-row">
                  <select v-model="inc.type" class="form-input short">
                    <option value="included">✅ Included</option>
                    <option value="excluded">❌ Excluded</option>
                  </select>
                  <input type="text" v-model="inc.description.en" class="form-input" placeholder="e.g. Private AC Car" />
                  <button class="btn-icon delete" @click="removeInclusion(index)">✕</button>
                </div>
              </div>
              <div v-if="!inclusions.length" class="empty-state">No inclusions added.</div>
            </div>
            <button class="btn-save-sub" @click="saveInclusions">Save Inclusions</button>
          </div>
        </div>

        <!-- 5. GALLERY TAB -->
        <div v-if="isEdit && currentTab === 'gallery'" class="tab-pane">
          <div class="card">
            <h3>Package Gallery</h3>
            
            <div class="upload-zone">
              <input type="file" ref="fileInput" @change="handleFileUpload" accept="image/jpeg,image/png,image/webp" class="file-input" id="gallery-upload" />
              <label for="gallery-upload" class="upload-label">
                <span class="upload-icon">📤</span>
                <span>Click to upload new image (Max 5MB)</span>
                <span v-if="uploading" class="spinner small"></span>
              </label>
            </div>

            <div class="gallery-grid">
              <div v-for="img in galleries" :key="img.id" class="gallery-item" :class="{ 'is-cover': img.is_cover }">
                <img :src="`/storage/${img.image_path}`" alt="Gallery" />
                <div class="gallery-actions">
                  <button v-if="!img.is_cover" class="btn-set-cover" @click="setCover(img.id)">Set Cover</button>
                  <span v-else class="badge-cover">Cover Image</span>
                  <button class="btn-icon delete" @click="deleteImage(img.id)">✕</button>
                </div>
              </div>
            </div>
            <div v-if="!galleries.length" class="empty-state">No images uploaded yet.</div>
          </div>
        </div>

      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'

const route = useRoute()
const router = useRouter()

const isEdit = computed(() => route.params.id !== undefined)
const packageId = ref(route.params.id || null)

const currentTab = ref('general')
const loading = ref(false)
const uploading = ref(false)
const errorMsg = ref('')

const categories = ref([])

// Form Data structures
const form = reactive({
  category_id: '',
  name: { en: '', id: '' },
  tagline: { en: '', id: '' },
  description: { en: '', id: '' },
  duration_days: 1,
  duration_nights: 0,
  min_pax: 1,
  max_pax_per_day: 20,
  is_active: true,
  is_featured: false
})

const days = ref([])
const tiers = ref([])
const inclusions = ref([])
const galleries = ref([])

// Handlers
async function fetchCategories() {
  try {
    const { data } = await axios.get('/admin/categories')
    categories.value = data.data
  } catch (e) {
    console.error(e)
  }
}

async function fetchPackage() {
  if (!isEdit.value) return
  try {
    const { data } = await axios.get(`/admin/packages/${packageId.value}`)
    const p = data.data
    // Map to form
    form.category_id = p.category_id
    form.name = p.name || { en: '' }
    form.tagline = p.tagline || { en: '' }
    form.description = p.description || { en: '' }
    form.duration_days = p.duration_days
    form.duration_nights = p.duration_nights
    form.min_pax = p.min_pax
    form.max_pax_per_day = p.max_pax_per_day
    form.is_active = p.is_active
    form.is_featured = p.is_featured

    // Map relations
    days.value = p.days.map(d => ({ ...d, title: d.title || {en:''}, description: d.description || {en:''} }))
    tiers.value = p.tiers.map(t => ({ ...t, name: t.name || {en:''} }))
    inclusions.value = p.inclusions.map(i => ({ ...i, description: i.description || {en:''} }))
    galleries.value = p.galleries
  } catch (e) {
    errorMsg.value = 'Failed to load package data.'
  }
}

async function savePackage() {
  loading.value = true
  errorMsg.value = ''
  try {
    if (isEdit.value) {
      await axios.put(`/admin/packages/${packageId.value}`, form)
      alert('Package updated successfully!')
    } else {
      const { data } = await axios.post('/admin/packages', form)
      packageId.value = data.data.id
      alert('Package created! You can now add itinerary, pricing, and photos.')
      router.replace(`/admin/packages/${packageId.value}/edit`)
    }
  } catch (e) {
    errorMsg.value = e.response?.data?.message || 'Error saving package.'
  } finally {
    loading.value = false
  }
}

// Sub-savers
async function saveDays() {
  try {
    await axios.post(`/admin/packages/${packageId.value}/days`, { days: days.value })
    alert('Itinerary saved!')
  } catch (e) {
    alert('Error saving itinerary')
  }
}

async function saveTiers() {
  try {
    await axios.post(`/admin/packages/${packageId.value}/tiers`, { tiers: tiers.value })
    alert('Pricing tiers saved!')
  } catch (e) {
    alert('Error saving pricing')
  }
}

async function saveInclusions() {
  try {
    await axios.post(`/admin/packages/${packageId.value}/inclusions`, { inclusions: inclusions.value })
    alert('Inclusions saved!')
  } catch (e) {
    alert('Error saving inclusions')
  }
}

// Add/Remove Methods
function addDay() { days.value.push({ title: {en:''}, description: {en:''} }) }
function removeDay(index) { days.value.splice(index, 1) }

function addTier() { tiers.value.push({ name: {en:''}, min_pax: 2, max_pax: 4, price_per_pax: 0 }) }
function removeTier(index) { tiers.value.splice(index, 1) }

function addInclusion() { inclusions.value.push({ type: 'included', description: {en:''} }) }
function removeInclusion(index) { inclusions.value.splice(index, 1) }

// Gallery Methods
const fileInput = ref(null)

async function handleFileUpload(e) {
  const file = e.target.files[0]
  if (!file) return
  
  const fd = new FormData()
  fd.append('file', file)
  
  uploading.value = true
  try {
    const { data } = await axios.post(`/admin/packages/${packageId.value}/gallery`, fd, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })
    galleries.value.push(data.data)
    // reset input
    e.target.value = ''
  } catch (err) {
    alert(err.response?.data?.message || 'Failed to upload image')
  } finally {
    uploading.value = false
  }
}

async function setCover(gid) {
  try {
    await axios.patch(`/admin/packages/${packageId.value}/gallery/${gid}/cover`)
    galleries.value.forEach(g => g.is_cover = (g.id === gid))
  } catch (e) {
    alert('Failed to set cover')
  }
}

async function deleteImage(gid) {
  if (!confirm('Delete this image?')) return
  try {
    await axios.delete(`/admin/packages/${packageId.value}/gallery/${gid}`)
    galleries.value = galleries.value.filter(g => g.id !== gid)
  } catch (e) {
    alert('Failed to delete image')
  }
}

onMounted(() => {
  fetchCategories()
  if (isEdit.value) fetchPackage()
})
</script>

<style scoped>
.package-form-page { display: flex; flex-direction: column; min-height: 100%; }

.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
.back-link { display: inline-flex; align-items: center; gap: 0.5rem; color: var(--theme-text-muted); text-decoration: none; font-size: 0.85rem; margin-bottom: 0.5rem; }
.back-link:hover { color: var(--color-gold); }
.page-header h2 { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: var(--theme-text); }

.header-actions { display: flex; align-items: center; gap: 1rem; }
.status-toggle {
  padding: 0.5rem 1rem; border-radius: 10px; border: 1px solid var(--theme-border);
  background: var(--theme-surface); color: var(--theme-text-muted); font-weight: 600; cursor: pointer;
}
.status-toggle.active { background: rgba(52,211,153,0.15); color: var(--color-success); border-color: transparent; }

.btn-primary { background: linear-gradient(135deg, var(--color-gold), var(--color-gold-dark)); color: var(--color-navy-dark); padding: 0.75rem 1.5rem; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; transition: transform 0.2s; }
.btn-primary:hover:not(:disabled) { transform: translateY(-2px); }
.btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }

/* Layout */
.form-layout { display: flex; gap: 2rem; align-items: flex-start; }
.tabs-sidebar {
  width: 240px; display: flex; flex-direction: column; gap: 0.5rem;
  background: var(--theme-surface); padding: 1rem; border-radius: 16px; border: 1px solid var(--theme-border);
  position: sticky; top: 90px;
}
.tab-btn {
  display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem;
  background: none; border: none; color: var(--theme-text-secondary); text-align: left;
  border-radius: 10px; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: all 0.2s;
}
.tab-btn:hover:not(:disabled) { background: var(--theme-surface-active); color: var(--theme-text); }
.tab-btn.active { background: var(--theme-surface-active); color: var(--color-gold); }
.tab-btn:disabled { opacity: 0.4; cursor: not-allowed; }

.form-content { flex: 1; min-width: 0; }

.card { background: var(--theme-card-bg); border: 1px solid var(--theme-border); border-radius: 16px; padding: 2rem; }
.card h3 { font-family: 'Playfair Display', serif; font-size: 1.25rem; color: var(--theme-text); margin-bottom: 1.5rem; border-bottom: 1px solid var(--theme-border); padding-bottom: 0.75rem; }
.card-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--theme-border); padding-bottom: 0.75rem; margin-bottom: 1.5rem; }
.card-header h3 { border: none; margin: 0; padding: 0; }

.btn-outline { background: transparent; border: 1px solid var(--color-gold); color: var(--color-gold); padding: 0.4rem 0.8rem; border-radius: 8px; cursor: pointer; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center; gap: 0.3rem; }
.btn-outline:hover { background: rgba(201,168,76,0.1); }

/* Forms */
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
.form-group { display: flex; flex-direction: column; gap: 0.5rem; }
.form-group.span-2 { grid-column: span 2; }
.form-group label { font-size: 0.85rem; font-weight: 600; color: var(--theme-text-secondary); }
.form-input { padding: 0.75rem 1rem; background: var(--theme-input-bg); border: 1px solid var(--theme-input-border); color: var(--theme-input-text); border-radius: 10px; font-size: 0.95rem; font-family: inherit; }
.form-input:focus { outline: none; border-color: var(--color-gold); }
.duration-inputs { display: flex; align-items: center; gap: 0.5rem; color: var(--theme-text-muted); font-size: 0.85rem; }
.duration-inputs .form-input { width: 80px; }

/* Repeater */
.repeater-list { display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1.5rem; }
.repeater-item { background: var(--theme-surface-2); border: 1px solid var(--theme-border); border-radius: 12px; padding: 1.25rem; }
.repeater-item.compact { padding: 0.75rem 1rem; }
.repeater-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
.repeater-header h4 { font-size: 0.95rem; color: var(--theme-text); }
.btn-icon.delete { background: rgba(248,113,113,0.15); border: none; color: var(--color-error); width: 28px; height: 28px; border-radius: 6px; cursor: pointer; }
.btn-icon.delete:hover { background: var(--color-error); color: white; }
.inc-row { display: flex; gap: 1rem; align-items: center; }
.inc-row .short { width: 150px; }
.inc-row .form-input { flex: 1; }

.btn-save-sub { background: var(--theme-surface-active); border: 1px solid var(--color-gold); color: var(--color-gold); padding: 0.75rem 1.5rem; border-radius: 10px; font-weight: 700; cursor: pointer; width: 100%; transition: all 0.2s; }
.btn-save-sub:hover { background: var(--color-gold); color: var(--color-navy-dark); }

/* Gallery */
.upload-zone { margin-bottom: 1.5rem; }
.file-input { display: none; }
.upload-label { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.5rem; padding: 2rem; border: 2px dashed var(--theme-border-strong); border-radius: 12px; cursor: pointer; color: var(--theme-text-muted); background: var(--theme-surface-2); transition: border 0.2s; }
.upload-label:hover { border-color: var(--color-gold); color: var(--theme-text); }
.upload-icon { font-size: 2rem; }

.gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 1rem; }
.gallery-item { position: relative; border-radius: 10px; overflow: hidden; aspect-ratio: 1; border: 2px solid transparent; }
.gallery-item.is-cover { border-color: var(--color-gold); }
.gallery-item img { width: 100%; height: 100%; object-fit: cover; }
.gallery-actions { position: absolute; inset: 0; background: rgba(0,0,0,0.6); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.5rem; opacity: 0; transition: opacity 0.2s; }
.gallery-item:hover .gallery-actions { opacity: 1; }
.btn-set-cover { background: var(--theme-surface-active); border: 1px solid var(--color-gold); color: var(--color-gold); padding: 0.4rem 0.8rem; border-radius: 6px; font-size: 0.75rem; font-weight: 700; cursor: pointer; }
.badge-cover { background: var(--color-gold); color: var(--color-navy-dark); padding: 0.3rem 0.6rem; border-radius: 6px; font-size: 0.75rem; font-weight: 700; }
.gallery-actions .delete { position: absolute; top: 0.5rem; right: 0.5rem; }

.alert-error { background: rgba(248,113,113,0.15); border: 1px solid var(--color-error); color: var(--color-error); padding: 1rem; border-radius: 10px; margin-bottom: 1rem; }
.empty-state { color: var(--theme-text-muted); text-align: center; padding: 2rem; background: var(--theme-surface-2); border-radius: 12px; font-size: 0.9rem; }
.spinner { display: inline-block; width: 16px; height: 16px; border: 2px solid rgba(255,255,255,0.3); border-top-color: currentColor; border-radius: 50%; animation: spin 0.7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }

@media (max-width: 768px) {
  .form-layout { flex-direction: column; }
  .tabs-sidebar { width: 100%; flex-direction: row; overflow-x: auto; position: static; }
  .tab-btn { white-space: nowrap; }
  .form-grid { grid-template-columns: 1fr; }
  .form-group.span-2 { grid-column: span 1; }
}
</style>
