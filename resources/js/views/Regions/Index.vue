<template>
  <div>
    <div class="flex items-end justify-between mb-8">
      <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Region Management</h1>
        <p class="text-slate-500 mt-1">Manage geographic regions for marketing territories.</p>
      </div>
      <button @click="openModal()" class="bg-[#4F46E5] hover:bg-[#6366F1] text-white px-5 py-2.5 rounded-[12px] font-medium text-[14px] transition-colors shadow-sm inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        New Region
      </button>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-[20px] border border-slate-200 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50">Region Name</th>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50">Locations Mapped</th>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="region in regions" :key="region.id" class="hover:bg-slate-50/50 transition-colors">
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="h-8 w-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 font-bold text-[12px]">
                    {{ region.name.charAt(0) }}
                  </div>
                  <span class="font-semibold text-slate-900 text-[14px]">{{ region.name }}</span>
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="flex flex-wrap gap-1">
                  <span v-for="loc in region.locations" :key="loc.id" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-700">
                    {{ loc.name }}
                  </span>
                  <span v-if="!region.locations?.length" class="text-slate-400 text-xs italic">No locations</span>
                </div>
              </td>
              <td class="px-6 py-4 text-right">
                <button @click="openModal(region)" class="text-[#4F46E5] hover:text-[#6366F1] font-medium text-[13px] mr-3">Edit</button>
                <button @click="deleteRegion(region.id)" class="text-red-500 hover:text-red-700 font-medium text-[13px]">Delete</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="isModalOpen" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/50 backdrop-blur-sm" @click="closeModal"></div>
        <div class="relative inline-block w-full max-w-4xl overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-[20px]">
          <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="text-lg font-bold text-slate-900">{{ editingRegion ? 'Edit Region' : 'Create Region' }}</h3>
          </div>
          <form @submit.prevent="saveRegion">
            <div class="px-6 py-5 space-y-4 max-h-[70vh] overflow-y-auto">
              <div>
                <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Region Name</label>
                <input v-model="form.name" type="text" required class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
              </div>
              <div class="space-y-4">
                <div>
                  <label class="block text-[14px] font-medium text-slate-700 mb-2 flex items-center justify-between">
                    <span>Draw Region Boundary</span>
                  </label>
                  <div id="region-map" class="h-[500px] w-full border border-slate-200 rounded-[12px] overflow-hidden z-10 relative"></div>
                </div>
                
                <details class="group bg-slate-50 border border-slate-200 rounded-[12px]">
                  <summary class="flex items-center justify-between cursor-pointer px-4 py-3 font-medium text-[14px] text-slate-700">
                    <span>Map Locations (Legacy)</span>
                    <svg class="w-5 h-5 text-slate-500 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                  </summary>
                  <div class="px-4 pb-4">
                    <div class="space-y-2 max-h-48 overflow-y-auto p-3 bg-white border border-slate-200 rounded-[8px]">
                      <label v-for="loc in locations" :key="loc.id" class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" :value="loc.id" v-model="form.location_ids" class="w-4 h-4 text-[#4F46E5] rounded border-slate-300 focus:ring-[#4F46E5]">
                        <span class="text-[14px] text-slate-700">{{ loc.name }}</span>
                      </label>
                    </div>
                  </div>
                </details>
              </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
              <button type="button" @click="closeModal" class="px-4 py-2 text-[14px] font-medium text-slate-700 bg-white border border-slate-300 rounded-[10px] hover:bg-slate-50">Cancel</button>
              <button type="submit" :disabled="loading" class="px-4 py-2 text-[14px] font-medium text-white bg-[#4F46E5] border border-transparent rounded-[10px] hover:bg-[#6366F1] disabled:opacity-70">
                {{ loading ? 'Saving...' : 'Save Region' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue';
import axios from 'axios';
import 'leaflet/dist/leaflet.css';
import '@geoman-io/leaflet-geoman-free/dist/leaflet-geoman.css';
import 'leaflet-geosearch/dist/geosearch.css';
import L from 'leaflet';
import '@geoman-io/leaflet-geoman-free';
import { GeoSearchControl, OpenStreetMapProvider } from 'leaflet-geosearch';

const regions = ref([]);
const locations = ref([]);
const isModalOpen = ref(false);
const editingRegion = ref(null);
const loading = ref(false);

const form = ref({
  name: '',
  location_ids: [],
  coordinates: null
});

let map = null;

const initMap = () => {
  if (map) {
    map.remove();
  }
  map = L.map('region-map').setView([10.8505, 76.2711], 7); // Center on Kerala
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

  const searchControl = new GeoSearchControl({
    provider: new OpenStreetMapProvider(),
    style: 'bar',
    showMarker: false,
    retainZoomLevel: false,
    animateZoom: true,
    autoClose: true,
    searchLabel: 'Enter address or city',
    keepResult: true
  });
  map.addControl(searchControl);

  map.pm.addControls({
    position: 'topleft',
    drawMarker: false,
    drawCircleMarker: false,
    drawPolyline: false,
    drawRectangle: true,
    drawPolygon: true,
    drawCircle: false,
    editMode: true,
    dragMode: true,
    cutPolygon: false,
    removalMode: true,
  });

  if (form.value.coordinates) {
    const layer = L.geoJSON(form.value.coordinates).addTo(map);
    map.fitBounds(layer.getBounds());
  }

  map.on('pm:create', (e) => {
    // Keep only one shape, remove others
    map.eachLayer(layer => {
      if (layer instanceof L.Polygon && layer !== e.layer && !layer._url) {
        map.removeLayer(layer);
      }
    });
    updateCoordinates();
  });
  
  map.on('pm:remove', () => {
    updateCoordinates();
  });
  
  map.on('pm:edit', () => {
      updateCoordinates();
  });
};

const updateCoordinates = () => {
  let layers = [];
  map.eachLayer(layer => {
    if (layer instanceof L.Polygon && !layer._url) { // Ignore tile layers
      layers.push(layer.toGeoJSON());
    }
  });
  form.value.coordinates = layers.length > 0 ? layers[0] : null;
};

const fetchData = async () => {
  const response = await axios.get('/api/regions');
  regions.value = response.data.regions;
  locations.value = response.data.locations;
};

const openModal = (region = null) => {
  editingRegion.value = region;
  if (region) {
    form.value.name = region.name;
    form.value.location_ids = region.locations ? region.locations.map(l => l.id) : [];
    form.value.coordinates = region.coordinates || null;
  } else {
    form.value.name = '';
    form.value.location_ids = [];
    form.value.coordinates = null;
  }
  isModalOpen.value = true;
  nextTick(() => {
    initMap();
  });
};

const closeModal = () => {
  isModalOpen.value = false;
  editingRegion.value = null;
};

const saveRegion = async () => {
  loading.value = true;
  try {
    if (editingRegion.value) {
      await axios.put(`/api/regions/${editingRegion.value.id}`, form.value);
    } else {
      await axios.post('/api/regions', form.value);
    }
    await fetchData();
    closeModal();
  } catch (error) {
    alert(error.response?.data?.message || 'An error occurred');
  } finally {
    loading.value = false;
  }
};

const deleteRegion = async (id) => {
  if (confirm('Are you sure you want to delete this region?')) {
    await axios.delete(`/api/regions/${id}`);
    await fetchData();
  }
};

onMounted(() => {
  fetchData();
});
</script>
