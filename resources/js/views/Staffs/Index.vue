<template>
  <div>
    <div class="flex items-end justify-between mb-8">
      <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Staff Management</h1>
        <p class="text-slate-500 mt-1">Manage team members, designations and their roles.</p>
      </div>
      <button @click="openModal()" class="bg-[#4F46E5] hover:bg-[#6366F1] text-white px-5 py-2.5 rounded-[12px] font-medium text-[14px] transition-colors shadow-sm inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        New Staff
      </button>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-[20px] border border-slate-200 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50">Staff Name</th>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50">Contact Info</th>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50">Designation</th>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50">Region</th>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50">Roles</th>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="staff in staffs" :key="staff.id" class="hover:bg-slate-50/50 transition-colors">
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="h-8 w-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-600 font-bold text-[12px]">
                    {{ staff.name.charAt(0) }}
                  </div>
                  <span class="font-semibold text-slate-900 text-[14px]">{{ staff.name }}</span>
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="text-[14px] text-slate-600">{{ staff.email }}</div>
                <div class="text-[13px] text-slate-400 mt-0.5">{{ staff.phone || 'No phone' }}</div>
              </td>
              <td class="px-6 py-4">
                <div class="text-[13px] text-slate-600 font-medium">{{ staff.designation ? staff.designation.name : 'N/A' }}</div>
              </td>
              <td class="px-6 py-4">
                <div class="text-[13px] text-slate-600">{{ staff.region ? staff.region.name : 'N/A' }}</div>
                <div class="text-[11px] text-slate-400 mt-0.5" v-if="staff.franchise">{{ staff.franchise.name }}</div>
              </td>
              <td class="px-6 py-4">
                <div class="flex flex-wrap gap-1">
                  <span v-for="role in staff.roles" :key="role.id" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium" :class="role.name === 'superadmin' ? 'bg-[#EEEDFE] text-[#4F46E5]' : 'bg-slate-100 text-slate-700'">
                    {{ role.name }}
                  </span>
                  <span v-if="!staff.roles.length" class="text-slate-400 text-xs italic">No roles</span>
                </div>
              </td>
              <td class="px-6 py-4 text-right">
                <button @click="openModal(staff)" class="text-[#4F46E5] hover:text-[#6366F1] font-medium text-[13px] mr-3">Edit</button>
                <button @click="deleteStaff(staff.id)" v-if="staff.email !== 'admin@jobscribe.com'" class="text-red-500 hover:text-red-700 font-medium text-[13px]">Delete</button>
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
        <div class="relative inline-block w-full max-w-lg overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-[20px]">
          <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="text-lg font-bold text-slate-900">{{ editingStaff ? 'Edit Staff' : 'Create Staff' }}</h3>
          </div>
          <form @submit.prevent="saveStaff">
            <div class="px-6 py-5 space-y-4 max-h-[70vh] overflow-y-auto">
              <div>
                <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Full Name</label>
                <input v-model="form.name" type="text" required class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
              </div>
              
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Email Address</label>
                  <input v-model="form.email" type="email" required class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
                </div>
                <div>
                  <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Phone Number</label>
                  <input v-model="form.phone" type="text" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Designation</label>
                  <select v-model="form.designation_id" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
                    <option :value="null">Select a designation</option>
                    <option v-for="desig in designations" :key="desig.id" :value="desig.id">
                      {{ desig.name }}
                    </option>
                  </select>
                </div>
                <div>
                  <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Region</label>
                  <select v-model="form.region_id" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
                    <option :value="null">Select a region</option>
                    <option v-for="region in regions" :key="region.id" :value="region.id">
                      {{ region.name }}
                    </option>
                  </select>
                </div>
              </div>

              <div>
                <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Assign to Franchise</label>
                <select v-model="form.franchise_id" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
                  <option :value="null">Internal Staff (No Franchise)</option>
                  <option v-for="franchise in franchises" :key="franchise.id" :value="franchise.id">
                    {{ franchise.name }}
                  </option>
                </select>
              </div>

              <div>
                <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Password <span class="text-xs text-slate-400 font-normal" v-if="editingStaff">(Leave blank to keep current)</span></label>
                <input v-model="form.password" type="password" :required="!editingStaff" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
              </div>
              <div>
                <label class="block text-[14px] font-medium text-slate-700 mb-2">Assign Roles</label>
                <div class="space-y-2 max-h-48 overflow-y-auto p-3 border border-slate-200 rounded-[12px] bg-slate-50">
                  <label v-for="role in roles" :key="role.id" class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" :value="role.name" v-model="form.roles" class="w-4 h-4 text-[#4F46E5] rounded border-slate-300 focus:ring-[#4F46E5]">
                    <span class="text-[14px] text-slate-700">{{ role.name }}</span>
                  </label>
                </div>
              </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
              <button type="button" @click="closeModal" class="px-4 py-2 text-[14px] font-medium text-slate-700 bg-white border border-slate-300 rounded-[10px] hover:bg-slate-50">Cancel</button>
              <button type="submit" :disabled="loading" class="px-4 py-2 text-[14px] font-medium text-white bg-[#4F46E5] border border-transparent rounded-[10px] hover:bg-[#6366F1] disabled:opacity-70">
                {{ loading ? 'Saving...' : 'Save Staff' }}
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

const staffs = ref([]);
const roles = ref([]);
const designations = ref([]);
const regions = ref([]);
const franchises = ref([]);
const isModalOpen = ref(false);
const editingStaff = ref(null);
const loading = ref(false);

const form = ref({
  name: '',
  email: '',
  phone: '',
  designation_id: null,
  region_id: null,
  password: '',
  roles: []
});

const fetchData = async () => {
  const [{ data: staffData }, { data: roleData }, { data: desigData }, { data: regionData }, { data: franchiseData }] = await Promise.all([
    axios.get('/api/staffs'),
    axios.get('/api/roles'),
    axios.get('/api/designations'),
    axios.get('/api/regions'),
    axios.get('/api/franchises')
  ]);
  staffs.value = staffData.staffs;
  roles.value = roleData.roles;
  designations.value = desigData.designations;
  regions.value = regionData.regions;
  franchises.value = franchiseData;
};

const openModal = (staff = null) => {
  editingStaff.value = staff;
  if (staff) {
    form.value.name = staff.name;
    form.value.email = staff.email;
    form.value.phone = staff.phone || '';
    form.value.designation_id = staff.designation_id || null;
    form.value.region_id = staff.region_id || null;
    form.value.franchise_id = staff.franchise_id || null;
    form.value.password = '';
    form.value.roles = staff.roles.map(r => r.name);
  } else {
    form.value.name = '';
    form.value.email = '';
    form.value.phone = '';
    form.value.designation_id = null;
    form.value.region_id = null;
    form.value.franchise_id = null;
    form.value.password = '';
    form.value.roles = [];
  }
  isModalOpen.value = true;
};

const closeModal = () => {
  isModalOpen.value = false;
  editingStaff.value = null;
};

const saveStaff = async () => {
  loading.value = true;
  try {
    if (editingStaff.value) {
      await axios.put(`/api/staffs/${editingStaff.value.id}`, form.value);
    } else {
      await axios.post('/api/staffs', form.value);
    }
    await fetchData();
    closeModal();
  } catch (error) {
    alert(error.response?.data?.message || 'An error occurred');
  } finally {
    loading.value = false;
  }
};

const deleteStaff = async (id) => {
  if (confirm('Are you sure you want to delete this staff member?')) {
    await axios.delete(`/api/staffs/${id}`);
    await fetchData();
  }
};

onMounted(() => {
  fetchData();
});
</script>
