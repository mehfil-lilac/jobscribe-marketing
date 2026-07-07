<template>
  <div class="min-h-screen bg-[#F8FAFC] flex font-sans text-slate-900">
    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-slate-200 hidden md:flex flex-col">
      <div class="h-16 flex items-center px-6 border-b border-slate-100">
        <div class="flex items-center gap-3">
          <img src="/logo.svg" alt="JobScribe Logo" class="h-8">
          <span class="font-bold text-[16px] text-slate-800 tracking-tight leading-tight">Jobscribe<br><span class="text-[#4F46E5] text-[13px]">Marketing</span></span>
        </div>
      </div>
      
      <div class="p-4 flex-1 overflow-y-auto">
        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-4 px-3">Main Menu</div>
        <nav class="space-y-1">
          <router-link to="/dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] font-medium text-[14px] transition-colors text-slate-500 hover:text-slate-900 hover:bg-slate-50" exact-active-class="bg-[#4F46E5]/10 text-[#4F46E5]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
            Dashboard
          </router-link>
          <router-link to="/leads" class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] font-medium text-[14px] transition-colors text-slate-500 hover:text-slate-900 hover:bg-slate-50" active-class="bg-[#4F46E5]/10 text-[#4F46E5]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            Manage Leads
          </router-link>
        </nav>
        <div v-if="isAdmin" @click="isUserMenuOpen = !isUserMenuOpen" class="flex items-center justify-between px-3 py-2.5 rounded-[10px] font-medium text-[14px] transition-colors cursor-pointer text-slate-500 hover:text-slate-900 hover:bg-slate-50 group select-none mt-1" :class="isUserMenuOpen ? 'text-slate-900 bg-slate-50' : ''">
          <div class="flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            User Management
          </div>
          <svg class="w-4 h-4 text-slate-400 group-hover:text-slate-600 transition-transform duration-200" :class="isUserMenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </div>
        <div v-show="isUserMenuOpen" class="space-y-1 overflow-hidden transition-all duration-300 mt-1">
          <router-link to="/designations" class="flex items-center gap-3 pl-11 pr-3 py-2 rounded-[10px] font-medium text-[13px] transition-colors text-slate-500 hover:text-slate-900 hover:bg-slate-50" active-class="bg-[#4F46E5]/10 text-[#4F46E5]">
            Designation Master
          </router-link>
          <router-link to="/roles" class="flex items-center gap-3 pl-11 pr-3 py-2 rounded-[10px] font-medium text-[13px] transition-colors text-slate-500 hover:text-slate-900 hover:bg-slate-50" active-class="bg-[#4F46E5]/10 text-[#4F46E5]">
            Roles & Permissions
          </router-link>
          <router-link to="/staffs" class="flex items-center gap-3 pl-11 pr-3 py-2 rounded-[10px] font-medium text-[13px] transition-colors text-slate-500 hover:text-slate-900 hover:bg-slate-50" active-class="bg-[#4F46E5]/10 text-[#4F46E5]">
            Staff Management
          </router-link>
        </div>

        <div v-if="isAdmin" @click="isNetworkMenuOpen = !isNetworkMenuOpen" class="flex items-center justify-between px-3 py-2.5 rounded-[10px] font-medium text-[14px] transition-colors cursor-pointer text-slate-500 hover:text-slate-900 hover:bg-slate-50 group select-none mt-1" :class="isNetworkMenuOpen ? 'text-slate-900 bg-slate-50' : ''">
          <div class="flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Franchise Network
          </div>
          <svg class="w-4 h-4 text-slate-400 group-hover:text-slate-600 transition-transform duration-200" :class="isNetworkMenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </div>
        <div v-show="isNetworkMenuOpen" class="space-y-1 overflow-hidden transition-all duration-300 mt-1">
          <router-link to="/regions" class="flex items-center gap-3 pl-11 pr-3 py-2 rounded-[10px] font-medium text-[13px] transition-colors text-slate-500 hover:text-slate-900 hover:bg-slate-50" active-class="bg-[#4F46E5]/10 text-[#4F46E5]">
            Region Management
          </router-link>
          <router-link to="/franchises/list" class="flex items-center gap-3 pl-11 pr-3 py-2 rounded-[10px] font-medium text-[13px] transition-colors text-slate-500 hover:text-slate-900 hover:bg-slate-50" active-class="bg-[#4F46E5]/10 text-[#4F46E5]">
            Franchises List
          </router-link>
          <router-link to="/franchises/kanban" class="flex items-center gap-3 pl-11 pr-3 py-2 rounded-[10px] font-medium text-[13px] transition-colors text-slate-500 hover:text-slate-900 hover:bg-slate-50" active-class="bg-[#4F46E5]/10 text-[#4F46E5]">
            Franchises Kanban
          </router-link>
        </div>

        <router-link v-if="isAdmin" to="/settings" class="flex items-center gap-3 px-3 py-2.5 rounded-[10px] font-medium text-[14px] transition-colors text-slate-500 hover:text-slate-900 hover:bg-slate-50 mt-1" active-class="bg-[#4F46E5]/10 text-[#4F46E5]">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
          System Settings
        </router-link>
      </div>

    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col min-h-0 overflow-hidden">
      <!-- Header -->
      <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 shrink-0">
        <div class="flex items-center">
          <button class="md:hidden text-slate-500 mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
          </button>
          <div class="relative hidden sm:block">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
              <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input type="text" class="block w-64 pl-10 pr-3 py-2 border border-slate-200 rounded-[10px] leading-5 bg-slate-50 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-1 focus:ring-[#4F46E5] focus:border-[#4F46E5] sm:text-[14px] transition-colors" placeholder="Search...">
          </div>
        </div>
        <div class="flex items-center gap-4">
          <div class="relative">
            <button @click="isProfileMenuOpen = !isProfileMenuOpen" class="flex items-center gap-3 border-l border-slate-200 pl-4 focus:outline-none hover:bg-slate-50 px-2 py-1 rounded-md transition-colors">
              <img class="h-8 w-8 rounded-full border border-slate-200" :src="'https://ui-avatars.com/api/?name=' + encodeURIComponent(currentUser?.name || 'User') + '&background=4F46E5&color=fff'" alt="">
              <div class="hidden md:block text-sm text-left">
                <p class="font-semibold text-slate-700 leading-tight">{{ currentUser?.name || 'Loading...' }}</p>
                <p class="text-[11px] text-slate-500">{{ currentUser?.roles?.[0] || 'User' }}</p>
              </div>
              <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            
            <div v-if="isProfileMenuOpen" class="absolute right-0 mt-2 w-48 bg-white rounded-[12px] shadow-lg border border-slate-100 overflow-hidden z-50">
              <div class="py-1">
                <button @click="openProfileModal" class="w-full text-left px-4 py-2.5 text-[13px] font-medium text-slate-600 hover:text-[#4F46E5] hover:bg-slate-50 flex items-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                  Profile Settings
                </button>
                <button @click="logout" class="w-full text-left px-4 py-2.5 text-[13px] font-medium text-rose-500 hover:bg-rose-50 flex items-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                  Sign Out
                </button>
              </div>
            </div>
          </div>
        </div>
      </header>

      <!-- Dynamic Page Content -->
      <div class="flex-1 overflow-auto p-6 md:p-8">
        <OnboardingPortal v-if="requiresOnboarding" :user="currentUser" @userUpdated="fetchUser" />
        <router-view v-else></router-view>
      </div>
    </main>

    <!-- Profile Settings Modal -->
    <div v-if="isProfileModalOpen" class="fixed inset-0 z-[100] overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-md" @click="closeProfileModal"></div>
        <div class="relative inline-block w-full max-w-[500px] overflow-hidden text-left align-middle transition-all transform bg-white shadow-2xl rounded-[24px] border border-white/20">
          <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <h3 class="text-[16px] font-bold text-slate-900 tracking-tight">Profile Settings</h3>
            <button @click="closeProfileModal" class="text-slate-400 hover:text-slate-600 hover:bg-slate-200 rounded-full w-8 h-8 flex items-center justify-center transition-colors">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
          </div>
          
          <form @submit.prevent="saveProfile" class="p-6 space-y-5">
            <div>
              <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Full Name</label>
              <input v-model="profileForm.name" type="text" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[10px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5]">
            </div>
            <div>
              <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Email Address</label>
              <input v-model="profileForm.email" type="email" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[10px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5]">
            </div>
            <div class="border-t border-slate-100 pt-5">
              <h4 class="text-[13px] font-bold text-slate-900 mb-4">Change Password</h4>
              <div class="space-y-4">
                <div>
                  <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">New Password</label>
                  <input v-model="profileForm.password" type="password" placeholder="Leave blank to keep current" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[10px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5]">
                </div>
                <div>
                  <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Confirm Password</label>
                  <input v-model="profileForm.password_confirmation" type="password" placeholder="Confirm new password" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[10px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5]">
                </div>
              </div>
            </div>
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
              <button type="button" @click="closeProfileModal" class="px-5 py-2.5 text-[14px] font-medium text-slate-600 bg-white border border-slate-200 rounded-[12px] hover:bg-slate-50 hover:text-slate-900 transition-colors">Cancel</button>
              <button type="submit" class="px-5 py-2.5 text-[14px] font-medium text-white bg-[#4F46E5] rounded-[12px] hover:bg-[#4338CA] transition-colors shadow-sm">Save Changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import OnboardingPortal from '../views/Franchises/OnboardingPortal.vue';

const router = useRouter();
const isUserMenuOpen = ref(false);
const isNetworkMenuOpen = ref(false);
const isProfileMenuOpen = ref(false);
const isProfileModalOpen = ref(false);

const currentUser = ref(null);

const isAdmin = computed(() => {
  const roles = currentUser.value?.roles || [];
  return roles.includes('Super Admin') || roles.includes('superadmin');
});

const requiresOnboarding = computed(() => {
  if (!currentUser.value?.franchise) return false;
  return currentUser.value.franchise.onboarding_status !== 'Active';
});

const profileForm = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
});

const fetchUser = async () => {
  try {
    const response = await axios.get('/api/user');
    currentUser.value = response.data;
    localStorage.setItem('user', JSON.stringify(response.data));
    profileForm.value.name = response.data.name;
    profileForm.value.email = response.data.email;
  } catch (error) {
    if (error.response && error.response.status === 401) {
      localStorage.removeItem('user');
      router.push('/');
    }
  }
};

onMounted(() => {
  fetchUser();
});

const openProfileModal = () => {
  isProfileMenuOpen.value = false;
  isProfileModalOpen.value = true;
};

const closeProfileModal = () => {
  isProfileModalOpen.value = false;
  profileForm.value.password = '';
  profileForm.value.password_confirmation = '';
};

const saveProfile = () => {
  // Add API call here to save profile settings
  closeProfileModal();
};

const logout = async () => {
  try {
    await axios.post('/api/logout');
  } catch (e) {
    console.error('Logout failed on backend');
  }
  localStorage.removeItem('user');
  router.push('/');
};
</script>

<style>
.router-link-active, .router-link-exact-active {
  background-color: rgba(79, 70, 229, 0.1) !important;
  color: #4F46E5 !important;
}
</style>
