<template>
  <div>
    <div class="flex items-end justify-between mb-8">
      <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Roles & Permissions</h1>
        <p class="text-slate-500 mt-1">Manage system roles and access levels.</p>
      </div>
      <button @click="openModal()" class="bg-[#4F46E5] hover:bg-[#6366F1] text-white px-5 py-2.5 rounded-[12px] font-medium text-[14px] transition-colors shadow-sm inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        New Role
      </button>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-[20px] border border-slate-200 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50">Role Name</th>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50">Permissions</th>
              <th class="px-6 py-4 text-[12px] font-semibold text-slate-500 uppercase tracking-wider bg-slate-50/50 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="role in roles" :key="role.id" class="hover:bg-slate-50/50 transition-colors">
              <td class="px-6 py-4 font-semibold text-slate-900 text-[14px]">
                {{ role.name }}
              </td>
              <td class="px-6 py-4">
                <div class="flex flex-wrap gap-1">
                  <span v-for="perm in role.permissions" :key="perm.id" class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-600 capitalize">
                    {{ perm.name.replace('.', ' ') }}
                  </span>
                  <span v-if="!role.permissions.length" class="text-slate-400 text-xs italic">No permissions assigned</span>
                </div>
              </td>
              <td class="px-6 py-4 text-right">
                <button @click="openModal(role)" class="text-[#4F46E5] hover:text-[#6366F1] font-medium text-[13px] mr-3">Edit</button>
                <button @click="deleteRole(role.id)" v-if="role.name !== 'superadmin'" class="text-red-500 hover:text-red-700 font-medium text-[13px]">Delete</button>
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
        <div class="relative inline-block w-full max-w-2xl overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-[20px]">
          <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="text-lg font-bold text-slate-900">{{ editingRole ? 'Edit Role' : 'Create Role' }}</h3>
          </div>
          <form @submit.prevent="saveRole">
            <div class="px-6 py-5 max-h-[65vh] overflow-y-auto">
              <div class="mb-6">
                <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Role Name</label>
                <input v-model="form.name" type="text" required class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]" :disabled="editingRole?.name === 'superadmin'">
              </div>
              <div>
                <label class="block text-[14px] font-medium text-slate-700 mb-3">Module Permissions</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div v-for="(perms, module) in groupedPermissions" :key="module" class="border border-slate-200 rounded-[12px] bg-slate-50 overflow-hidden">
                    <div class="bg-slate-100 px-4 py-2 border-b border-slate-200 flex justify-between items-center">
                      <span class="text-[13px] font-bold text-slate-700 uppercase tracking-wide">{{ module }}</span>
                      <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" @change="toggleModule(module, $event.target.checked)" :checked="isModuleFullySelected(module)" class="w-4 h-4 text-[#4F46E5] rounded border-slate-300 focus:ring-[#4F46E5]">
                        <span class="text-[11px] font-medium text-slate-500">All</span>
                      </label>
                    </div>
                    <div class="p-3 space-y-2">
                      <label v-for="perm in perms" :key="perm.id" class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" :value="perm.name" v-model="form.permissions" class="w-4 h-4 text-[#4F46E5] rounded border-slate-300 focus:ring-[#4F46E5]" :disabled="editingRole?.name === 'superadmin'">
                        <span class="text-[14px] text-slate-700 capitalize">{{ perm.name.includes('.') ? perm.name.split('.')[1] : perm.name }}</span>
                      </label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
              <button type="button" @click="closeModal" class="px-4 py-2 text-[14px] font-medium text-slate-700 bg-white border border-slate-300 rounded-[10px] hover:bg-slate-50">Cancel</button>
              <button type="submit" :disabled="loading || editingRole?.name === 'superadmin'" class="px-4 py-2 text-[14px] font-medium text-white bg-[#4F46E5] border border-transparent rounded-[10px] hover:bg-[#6366F1] disabled:opacity-70">
                {{ loading ? 'Saving...' : 'Save Role' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

const roles = ref([]);
const permissions = ref([]);
const isModalOpen = ref(false);
const editingRole = ref(null);
const loading = ref(false);

const form = ref({
  name: '',
  permissions: []
});

const groupedPermissions = computed(() => {
  const groups = {};
  permissions.value.forEach(perm => {
    let module = 'General';
    if (perm.name.includes('.')) {
      module = perm.name.split('.')[0];
    }
    if (!groups[module]) groups[module] = [];
    groups[module].push(perm);
  });
  return groups;
});

const isModuleFullySelected = (module) => {
  const perms = groupedPermissions.value[module];
  return perms.every(p => form.value.permissions.includes(p.name));
};

const toggleModule = (module, checked) => {
  const perms = groupedPermissions.value[module].map(p => p.name);
  if (checked) {
    perms.forEach(p => {
      if (!form.value.permissions.includes(p)) {
        form.value.permissions.push(p);
      }
    });
  } else {
    form.value.permissions = form.value.permissions.filter(p => !perms.includes(p));
  }
};

const fetchRoles = async () => {
  const { data } = await axios.get('/api/roles');
  roles.value = data.roles;
  permissions.value = data.permissions;
};

const openModal = (role = null) => {
  editingRole.value = role;
  if (role) {
    form.value.name = role.name;
    form.value.permissions = role.permissions.map(p => p.name);
  } else {
    form.value.name = '';
    form.value.permissions = [];
  }
  isModalOpen.value = true;
};

const closeModal = () => {
  isModalOpen.value = false;
  editingRole.value = null;
};

const saveRole = async () => {
  if (editingRole.value?.name === 'superadmin') return;
  
  loading.value = true;
  try {
    if (editingRole.value) {
      await axios.put(`/api/roles/${editingRole.value.id}`, form.value);
    } else {
      await axios.post('/api/roles', form.value);
    }
    await fetchRoles();
    closeModal();
  } catch (error) {
    alert(error.response?.data?.message || 'An error occurred');
  } finally {
    loading.value = false;
  }
};

const deleteRole = async (id) => {
  if (confirm('Are you sure you want to delete this role?')) {
    await axios.delete(`/api/roles/${id}`);
    await fetchRoles();
  }
};

onMounted(() => {
  fetchRoles();
});
</script>
