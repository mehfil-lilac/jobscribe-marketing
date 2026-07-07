<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-4">
        <router-link to="/franchises" class="w-10 h-10 bg-white border border-slate-200 rounded-full flex items-center justify-center text-slate-500 hover:text-slate-700 hover:bg-slate-50 transition-colors shadow-sm">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </router-link>
        <div>
          <h1 class="text-2xl font-bold text-slate-800 tracking-tight flex items-center gap-3">
            {{ franchise?.name || 'Loading...' }}
            <span v-if="franchise" :class="franchise.is_active ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-rose-100 text-rose-700 border-rose-200'" class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider border">
              {{ franchise.is_active ? 'Active' : 'Inactive' }}
            </span>
          </h1>
          <p class="text-[13px] text-slate-500 mt-0.5" v-if="franchise?.region">Assigned Region: <span class="font-bold text-slate-700">{{ franchise.region.name }}</span></p>
        </div>
      </div>
    </div>

    <div v-if="loading" class="flex justify-center py-12">
      <svg class="animate-spin h-8 w-8 text-[#4F46E5]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
    </div>

    <template v-else-if="franchise">
      <!-- Top Metrics -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-[20px] shadow-sm border border-slate-200 flex flex-col justify-center relative overflow-hidden">
          <div class="absolute right-0 top-0 w-24 h-24 bg-[#4F46E5]/5 rounded-bl-[100px] -mr-4 -mt-4"></div>
          <p class="text-[13px] font-bold text-slate-500 uppercase tracking-wider mb-2">Total Assigned Leads</p>
          <div class="text-4xl font-bold text-slate-800">{{ totalLeads }}</div>
        </div>
        <div class="bg-white p-6 rounded-[20px] shadow-sm border border-slate-200 flex flex-col justify-center relative overflow-hidden">
          <div class="absolute right-0 top-0 w-24 h-24 bg-emerald-500/5 rounded-bl-[100px] -mr-4 -mt-4"></div>
          <p class="text-[13px] font-bold text-slate-500 uppercase tracking-wider mb-2">Total Purchased Leads</p>
          <div class="text-4xl font-bold text-emerald-600">{{ purchasedLeads }}</div>
        </div>
        <div class="bg-white p-6 rounded-[20px] shadow-sm border border-slate-200 flex flex-col justify-center relative overflow-hidden">
          <div class="absolute right-0 top-0 w-24 h-24 bg-amber-500/5 rounded-bl-[100px] -mr-4 -mt-4"></div>
          <p class="text-[13px] font-bold text-slate-500 uppercase tracking-wider mb-2">In Progress Leads</p>
          <div class="text-4xl font-bold text-amber-600">{{ inProgressLeads }}</div>
        </div>
        <div class="bg-white p-6 rounded-[20px] shadow-sm border border-slate-200 flex flex-col justify-center relative overflow-hidden">
          <div class="absolute right-0 top-0 w-24 h-24 bg-rose-500/5 rounded-bl-[100px] -mr-4 -mt-4"></div>
          <p class="text-[13px] font-bold text-slate-500 uppercase tracking-wider mb-2">Lost/Cancelled Leads</p>
          <div class="text-4xl font-bold text-rose-600">{{ lostLeads }}</div>
        </div>
      </div>

      <!-- Assigned Leads List -->
      <div class="bg-white rounded-[20px] shadow-sm border border-slate-200 overflow-hidden mt-8">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
          <h2 class="text-lg font-bold text-slate-800 tracking-tight">Leads Pipeline Overview</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50/50">
                <th class="px-6 py-4">Company Details</th>
                <th class="px-6 py-4">Location & Industry</th>
                <th class="px-6 py-4">Contact</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4 text-right">Date Assigned</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="lead in leads" :key="lead.id" class="hover:bg-slate-50/80 transition-colors">
                <td class="px-6 py-4">
                  <div class="text-[14px] font-bold text-slate-800">{{ lead.company_name }}</div>
                  <div class="text-[12px] text-slate-500">{{ lead.lead_source || 'Unknown Source' }}</div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-[13px] text-slate-800">{{ lead.location || 'N/A' }}</div>
                  <div class="text-[12px] text-slate-500">{{ lead.industry || 'N/A' }}</div>
                  <div v-if="lead.is_out_of_region" class="mt-1">
                    <span class="text-[10px] text-rose-500 bg-rose-50 px-1.5 py-0.5 rounded border border-rose-100">⚠️ Out of Region</span>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-[13px] text-slate-800 font-medium">{{ lead.contact_person_name || 'N/A' }}</div>
                  <div class="text-[12px] text-slate-500">{{ lead.phone || lead.contact_person_phone || 'N/A' }}</div>
                </td>
                <td class="px-6 py-4">
                  <span class="px-2.5 py-1 rounded-[6px] text-[11px] font-bold uppercase tracking-wider border"
                        :class="{
                          'bg-indigo-50 text-indigo-700 border-indigo-200': lead.status === 'New',
                          'bg-emerald-50 text-emerald-700 border-emerald-200': lead.status === 'Purchased',
                          'bg-amber-50 text-amber-700 border-amber-200': ['Contacted', 'Proposal Sent', 'Negotiation'].includes(lead.status),
                          'bg-rose-50 text-rose-700 border-rose-200': lead.status === 'Lost'
                        }">
                    {{ lead.status }}
                  </span>
                </td>
                <td class="px-6 py-4 text-right text-[13px] text-slate-500 font-medium">
                  {{ new Date(lead.created_at).toLocaleDateString() }}
                </td>
              </tr>
              <tr v-if="leads.length === 0">
                <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                  <div class="flex flex-col items-center">
                    <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <p class="text-[15px] font-medium text-slate-700">No leads assigned yet</p>
                    <p class="text-[13px] text-slate-500 mt-1">Assign some leads to this franchise to start tracking performance.</p>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </template>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';

const route = useRoute();
const franchise = ref(null);
const leads = ref([]);
const loading = ref(true);

const totalLeads = computed(() => leads.value.length);
const purchasedLeads = computed(() => leads.value.filter(l => l.status === 'Purchased').length);
const inProgressLeads = computed(() => leads.value.filter(l => ['Contacted', 'Proposal Sent', 'Negotiation'].includes(l.status)).length);
const lostLeads = computed(() => leads.value.filter(l => l.status === 'Lost').length);

const fetchData = async () => {
  try {
    const [franchiseRes, leadsRes] = await Promise.all([
      axios.get(`/api/franchises/${route.params.id}`),
      axios.get(`/api/leads?franchise_id=${route.params.id}`)
    ]);
    
    // For single fetch endpoint, maybe use an existing one or create a quick custom one. 
    // Wait, the API doesn't have a GET /api/franchises/{id} right now that returns single franchise. Let's check.
    // Actually, I can just fetch all franchises and filter.
    const franchisesRes = await axios.get('/api/franchises');
    franchise.value = franchisesRes.data.find(f => f.id == route.params.id);
    
    // The leads API returns paginated data, so we take `data.data`
    leads.value = leadsRes.data.data || [];
  } catch (error) {
    console.error('Error fetching tracking data:', error);
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  fetchData();
});
</script>
