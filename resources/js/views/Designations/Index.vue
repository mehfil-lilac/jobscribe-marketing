<template>
  <div>
    <div class="flex items-end justify-between mb-8">
      <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Designation Master</h1>
        <p class="text-slate-500 mt-1">Manage staff designations and titles.</p>
      </div>
      <button @click="openModal()" class="bg-[#4F46E5] hover:bg-[#6366F1] text-white px-5 py-2.5 rounded-[12px] font-medium text-[14px] transition-colors shadow-sm inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        New Designation
      </button>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-[20px] border border-slate-200 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50">ID</th>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50">Designation Name</th>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="designation in designations" :key="designation.id" class="hover:bg-slate-50/50 transition-colors">
              <td class="px-6 py-4 text-slate-500 text-[14px]">{{ designation.id }}</td>
              <td class="px-6 py-4 font-semibold text-slate-900 text-[14px]">
                {{ designation.name }}
              </td>
              <td class="px-6 py-4 text-right">
                <button @click="openModal(designation)" class="text-[#4F46E5] hover:text-[#6366F1] font-medium text-[13px] mr-3">Edit</button>
                <button @click="deleteDesignation(designation.id)" class="text-red-500 hover:text-red-700 font-medium text-[13px]">Delete</button>
              </td>
            </tr>
            <tr v-if="designations.length === 0">
              <td colspan="3" class="px-6 py-8 text-center text-slate-500 text-[14px]">No designations found.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="isModalOpen" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/50 backdrop-blur-sm" @click="closeModal"></div>
        <div class="relative inline-block w-full max-w-lg overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-[20px]">
          <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="text-lg font-bold text-slate-900">{{ editingDesignation ? 'Edit Designation' : 'Create Designation' }}</h3>
          </div>
          <form @submit.prevent="saveDesignation">
            <div class="px-6 py-5">
              <div>
                <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Designation Name</label>
                <input v-model="form.name" type="text" required class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]" placeholder="e.g. Senior Developer">
              </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
              <button type="button" @click="closeModal" class="px-4 py-2 text-[14px] font-medium text-slate-700 bg-white border border-slate-300 rounded-[10px] hover:bg-slate-50">Cancel</button>
              <button type="submit" :disabled="loading" class="px-4 py-2 text-[14px] font-medium text-white bg-[#4F46E5] border border-transparent rounded-[10px] hover:bg-[#6366F1] disabled:opacity-70">
                {{ loading ? 'Saving...' : 'Save Designation' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const designations = ref([]);
const isModalOpen = ref(false);
const editingDesignation = ref(null);
const loading = ref(false);

const form = ref({
  name: ''
});

const fetchDesignations = async () => {
  const { data } = await axios.get('/api/designations');
  designations.value = data.designations;
};

const openModal = (designation = null) => {
  editingDesignation.value = designation;
  if (designation) {
    form.value.name = designation.name;
  } else {
    form.value.name = '';
  }
  isModalOpen.value = true;
};

const closeModal = () => {
  isModalOpen.value = false;
  editingDesignation.value = null;
};

const saveDesignation = async () => {
  loading.value = true;
  try {
    if (editingDesignation.value) {
      await axios.put(`/api/designations/${editingDesignation.value.id}`, form.value);
    } else {
      await axios.post('/api/designations', form.value);
    }
    await fetchDesignations();
    closeModal();
  } catch (error) {
    alert(error.response?.data?.message || 'An error occurred');
  } finally {
    loading.value = false;
  }
};

const deleteDesignation = async (id) => {
  if (confirm('Are you sure you want to delete this designation?')) {
    await axios.delete(`/api/designations/${id}`);
    await fetchDesignations();
  }
};

onMounted(() => {
  fetchDesignations();
});
</script>
