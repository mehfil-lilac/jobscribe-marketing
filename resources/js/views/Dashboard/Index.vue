<template>
  <div class="space-y-8 pb-10">
    <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 bg-gradient-to-r from-[#EEEDFE] to-[#EEEDFE]/50 text-[#4F46E5] text-[11px] font-bold uppercase tracking-widest rounded-full mb-3 border border-[#4F46E5]/10">
          <span class="w-2 h-2 rounded-full bg-[#4F46E5] animate-pulse"></span>
          Live Overview
        </div>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Dashboard Overview</h1>
        <p class="text-slate-500 text-[14px] mt-1 font-medium">Here's what's happening with your leads today.</p>
      </div>
      <div class="hidden sm:flex gap-3">
        <router-link to="/leads" class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 px-5 py-2.5 rounded-[12px] font-medium text-[14px] transition-all shadow-sm inline-flex items-center gap-2">
          View All Leads
        </router-link>
        <button class="bg-gradient-to-r from-[#0F172A] to-[#1E293B] hover:from-[#1E293B] hover:to-[#0F172A] text-white px-5 py-2.5 rounded-[12px] font-medium text-[14px] transition-all shadow-md hover:shadow-lg inline-flex items-center gap-2 border border-slate-800">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
          New Campaign
        </button>
      </div>
    </div>

    <!-- KPI Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <!-- Card 1 -->
      <div class="bg-white rounded-[24px] p-6 border border-slate-200/60 shadow-sm hover:shadow-xl hover:shadow-[#4F46E5]/5 hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
        <div class="absolute right-0 top-0 w-32 h-32 bg-indigo-50/50 rounded-bl-full -mr-16 -mt-16 transition-transform group-hover:scale-110"></div>
        <div class="flex justify-between items-start mb-4 relative">
          <div class="w-12 h-12 bg-indigo-50 rounded-[14px] flex items-center justify-center text-[#4F46E5] group-hover:bg-[#4F46E5] group-hover:text-white transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
          </div>
          <span class="inline-flex items-center gap-1 text-[12px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-100">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
            12.5%
          </span>
        </div>
        <div class="relative">
          <h3 class="text-slate-500 text-[13px] font-bold uppercase tracking-wider mb-1">Total Active Leads</h3>
          <p class="text-3xl font-extrabold text-slate-900 tracking-tight">
            <span v-if="isLoading" class="animate-pulse bg-slate-200 text-transparent rounded">0000</span>
            <span v-else>{{ stats.active_leads }}</span>
          </p>
        </div>
      </div>
      
      <!-- Card 2 -->
      <div class="bg-white rounded-[24px] p-6 border border-slate-200/60 shadow-sm hover:shadow-xl hover:shadow-emerald-500/5 hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
        <div class="absolute right-0 top-0 w-32 h-32 bg-emerald-50/50 rounded-bl-full -mr-16 -mt-16 transition-transform group-hover:scale-110"></div>
        <div class="flex justify-between items-start mb-4 relative">
          <div class="w-12 h-12 bg-emerald-50 rounded-[14px] flex items-center justify-center text-emerald-600 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
          </div>
          <span class="inline-flex items-center gap-1 text-[12px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-100">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
            18.2%
          </span>
        </div>
        <div class="relative">
          <h3 class="text-slate-500 text-[13px] font-bold uppercase tracking-wider mb-1">Won / Purchased</h3>
          <p class="text-3xl font-extrabold text-slate-900 tracking-tight">
            <span v-if="isLoading" class="animate-pulse bg-slate-200 text-transparent rounded">0000</span>
            <span v-else>{{ stats.purchased_leads }}</span>
          </p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="bg-white rounded-[24px] p-6 border border-slate-200/60 shadow-sm hover:shadow-xl hover:shadow-amber-500/5 hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
        <div class="absolute right-0 top-0 w-32 h-32 bg-amber-50/50 rounded-bl-full -mr-16 -mt-16 transition-transform group-hover:scale-110"></div>
        <div class="flex justify-between items-start mb-4 relative">
          <div class="w-12 h-12 bg-amber-50 rounded-[14px] flex items-center justify-center text-amber-600 group-hover:bg-amber-500 group-hover:text-white transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
          </div>
          <span class="inline-flex items-center gap-1 text-[12px] font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full border border-slate-200">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4"></path></svg>
            0.0%
          </span>
        </div>
        <div class="relative">
          <h3 class="text-slate-500 text-[13px] font-bold uppercase tracking-wider mb-1">Total Leads</h3>
          <p class="text-3xl font-extrabold text-slate-900 tracking-tight">
            <span v-if="isLoading" class="animate-pulse bg-slate-200 text-transparent rounded">0000</span>
            <span v-else>{{ stats.total_leads }}</span>
          </p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="bg-white rounded-[24px] p-6 border border-slate-200/60 shadow-sm hover:shadow-xl hover:shadow-rose-500/5 hover:-translate-y-1 transition-all duration-300 relative overflow-hidden group">
        <div class="absolute right-0 top-0 w-32 h-32 bg-rose-50/50 rounded-bl-full -mr-16 -mt-16 transition-transform group-hover:scale-110"></div>
        <div class="flex justify-between items-start mb-4 relative">
          <div class="w-12 h-12 bg-rose-50 rounded-[14px] flex items-center justify-center text-rose-600 group-hover:bg-rose-500 group-hover:text-white transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
          </div>
          <span class="inline-flex items-center gap-1 text-[12px] font-bold text-rose-600 bg-rose-50 px-2.5 py-1 rounded-full border border-rose-100">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
            2.4%
          </span>
        </div>
        <div class="relative">
          <h3 class="text-slate-500 text-[13px] font-bold uppercase tracking-wider mb-1">Rejected / Lost</h3>
          <p class="text-3xl font-extrabold text-slate-900 tracking-tight">
            <span v-if="isLoading" class="animate-pulse bg-slate-200 text-transparent rounded">0000</span>
            <span v-else>{{ stats.rejected_leads }}</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Line Chart -->
      <div class="bg-white rounded-[24px] border border-slate-200/60 shadow-sm p-6 lg:col-span-2 relative overflow-hidden">
        <div class="flex items-center justify-between mb-6">
          <h3 class="text-[16px] font-extrabold text-slate-900 tracking-tight">Lead Generation Trend</h3>
          <span class="text-[12px] font-medium text-slate-500 bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1">Last 14 Days</span>
        </div>
        <div class="h-[300px] w-full" v-if="!isLoading">
          <Line :data="lineChartData" :options="lineChartOptions" />
        </div>
        <div v-else class="h-[300px] flex items-center justify-center bg-slate-50/50 rounded-xl">
          <svg class="animate-spin h-8 w-8 text-indigo-500" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
        </div>
      </div>

      <!-- Doughnut Chart -->
      <div class="bg-white rounded-[24px] border border-slate-200/60 shadow-sm p-6 relative overflow-hidden">
        <h3 class="text-[16px] font-extrabold text-slate-900 tracking-tight mb-6">Pipeline Breakdown</h3>
        <div class="h-[300px] w-full flex items-center justify-center" v-if="!isLoading">
          <Doughnut :data="doughnutChartData" :options="doughnutChartOptions" />
        </div>
        <div v-else class="h-[300px] flex items-center justify-center bg-slate-50/50 rounded-xl">
          <svg class="animate-spin h-8 w-8 text-indigo-500" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
        </div>
      </div>
    </div>

    <!-- Franchise Performance & Recent Leads Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      
      <!-- Franchise Performance -->
      <div v-if="stats.franchise_performance && stats.franchise_performance.length > 0" class="bg-white rounded-[24px] border border-slate-200/60 shadow-sm overflow-hidden flex flex-col">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/30">
          <div class="flex items-center gap-3">
            <h3 class="text-[16px] font-extrabold text-slate-900 tracking-tight">Franchise Performance</h3>
            <span class="px-2 py-0.5 bg-[#4F46E5]/10 text-[#4F46E5] text-[10px] font-bold rounded uppercase tracking-wider border border-[#4F46E5]/20">Admin</span>
          </div>
        </div>
        <div class="flex-1 overflow-y-auto max-h-[400px] p-6 space-y-4">
          <div v-for="franchise in stats.franchise_performance" :key="franchise.id" class="p-4 rounded-[16px] border border-slate-100 bg-slate-50/50 hover:bg-white hover:border-indigo-100 transition-colors group">
            <div class="flex items-center justify-between mb-3">
              <div>
                <h4 class="text-[15px] font-bold text-slate-800">{{ franchise.name }}</h4>
                <p class="text-[12px] text-slate-500 font-medium">{{ franchise.email || 'No email' }}</p>
              </div>
              <router-link :to="`/franchises/${franchise.id}/track`" class="w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-400 group-hover:text-indigo-600 group-hover:border-indigo-200 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
              </router-link>
            </div>
            <div class="grid grid-cols-3 gap-2">
              <div class="bg-white p-2.5 rounded-[10px] border border-slate-100 text-center shadow-sm">
                <div class="text-[18px] font-extrabold text-slate-700">{{ franchise.leads_count }}</div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Total</div>
              </div>
              <div class="bg-white p-2.5 rounded-[10px] border border-slate-100 text-center shadow-sm">
                <div class="text-[18px] font-extrabold text-amber-500">{{ franchise.active_leads_count }}</div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Active</div>
              </div>
              <div class="bg-white p-2.5 rounded-[10px] border border-emerald-100 text-center bg-emerald-50/30 shadow-sm">
                <div class="text-[18px] font-extrabold text-emerald-600">{{ franchise.won_leads_count }}</div>
                <div class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest mt-0.5">Won</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Activity / Data Table -->
      <div class="bg-white rounded-[24px] border border-slate-200/60 shadow-sm overflow-hidden" :class="stats.franchise_performance?.length ? '' : 'lg:col-span-2'">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/30">
          <h3 class="text-[16px] font-extrabold text-slate-900 tracking-tight">Recent Leads</h3>
          <router-link to="/leads" class="text-[13px] font-bold text-[#4F46E5] hover:text-[#3730A3] transition-colors">View All Leads &rarr;</router-link>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr>
                <th class="px-6 py-3.5 text-[11px] font-bold text-slate-400 uppercase tracking-widest bg-white border-b border-slate-100">Client Details</th>
                <th class="px-6 py-3.5 text-[11px] font-bold text-slate-400 uppercase tracking-widest bg-white border-b border-slate-100">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <tr v-if="isLoading">
                <td colspan="2" class="px-6 py-12 text-center">
                  <svg class="animate-spin h-6 w-6 text-[#4F46E5] mx-auto mb-2" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                </td>
              </tr>
              <tr v-else-if="stats.recent_leads.length === 0">
                <td colspan="2" class="px-6 py-12 text-center text-slate-500 text-[14px]">No recent leads found.</td>
              </tr>
              <tr v-else class="hover:bg-slate-50/50 transition-colors group" v-for="lead in stats.recent_leads" :key="lead.id">
                <td class="px-6 py-4">
                  <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-[12px] bg-gradient-to-br from-indigo-50 to-indigo-100/50 flex items-center justify-center text-indigo-700 font-extrabold text-[14px] border border-indigo-100 shadow-sm">
                      {{ lead.company_name ? lead.company_name.substring(0, 2).toUpperCase() : 'NA' }}
                    </div>
                    <div>
                      <div class="font-bold text-slate-900 text-[14px] group-hover:text-indigo-600 transition-colors">{{ lead.company_name }}</div>
                      <div class="text-slate-500 text-[12px] font-medium mt-0.5 flex items-center gap-2">
                        <span>{{ new Date(lead.created_at).toLocaleDateString() }}</span>
                        <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                        <span class="truncate max-w-[150px]">{{ lead.industry || 'Unknown Industry' }}</span>
                      </div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <span class="inline-flex items-center px-2.5 py-1 rounded-[8px] text-[11px] font-bold uppercase tracking-wider shadow-sm border" :class="{
                    'bg-emerald-50 text-emerald-700 border-emerald-200': lead.status === 'Purchased' || lead.status === 'Won',
                    'bg-rose-50 text-rose-700 border-rose-200': lead.status === 'Rejected' || lead.status === 'Not Interested' || lead.status === 'Lost',
                    'bg-indigo-50 text-indigo-700 border-indigo-200': !['Purchased', 'Won', 'Rejected', 'Not Interested', 'Lost'].includes(lead.status)
                  }">
                    {{ lead.status }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

// ChartJS Imports
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  ArcElement,
  Title,
  Tooltip,
  Legend,
  Filler
} from 'chart.js';
import { Line, Doughnut } from 'vue-chartjs';

ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  ArcElement,
  Title,
  Tooltip,
  Legend,
  Filler
);

const router = useRouter();

const stats = ref({
  total_leads: 0,
  purchased_leads: 0,
  active_leads: 0,
  rejected_leads: 0,
  recent_leads: [],
  franchise_performance: [],
  leads_by_status: [],
  leads_by_date: []
});

const isLoading = ref(true);

// Chart Data Computations
const lineChartData = computed(() => {
  const dates = stats.value.leads_by_date.map(item => new Date(item.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }));
  const counts = stats.value.leads_by_date.map(item => item.count);

  return {
    labels: dates.length ? dates : ['No Data'],
    datasets: [
      {
        label: 'Leads Created',
        data: counts.length ? counts : [0],
        borderColor: '#4F46E5',
        backgroundColor: (context) => {
          const ctx = context.chart.ctx;
          const gradient = ctx.createLinearGradient(0, 0, 0, 300);
          gradient.addColorStop(0, 'rgba(79, 70, 229, 0.2)');
          gradient.addColorStop(1, 'rgba(79, 70, 229, 0)');
          return gradient;
        },
        borderWidth: 3,
        pointBackgroundColor: '#ffffff',
        pointBorderColor: '#4F46E5',
        pointBorderWidth: 2,
        pointRadius: 4,
        pointHoverRadius: 6,
        fill: true,
        tension: 0.4
      }
    ]
  };
});

const lineChartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      display: false
    },
    tooltip: {
      backgroundColor: '#1E293B',
      titleFont: { size: 13, family: "'Inter', sans-serif" },
      bodyFont: { size: 13, family: "'Inter', sans-serif" },
      padding: 12,
      cornerRadius: 8,
      displayColors: false,
    }
  },
  scales: {
    y: {
      beginAtZero: true,
      grid: {
        color: '#f1f5f9',
        drawBorder: false,
      },
      ticks: {
        precision: 0,
        font: { family: "'Inter', sans-serif", size: 11 },
        color: '#94a3b8'
      }
    },
    x: {
      grid: {
        display: false,
        drawBorder: false,
      },
      ticks: {
        font: { family: "'Inter', sans-serif", size: 11 },
        color: '#94a3b8',
        maxRotation: 45,
        minRotation: 45
      }
    }
  }
};

const doughnutChartData = computed(() => {
  const labels = stats.value.leads_by_status.map(item => item.status);
  const data = stats.value.leads_by_status.map(item => item.count);
  
  // Custom color palette based on status
  const bgColors = labels.map(status => {
    if (['Won', 'Purchased'].includes(status)) return '#10B981'; // Emerald
    if (['Lost', 'Rejected', 'Not Interested'].includes(status)) return '#F43F5E'; // Rose
    if (status === 'New') return '#6366F1'; // Indigo
    return '#F59E0B'; // Amber
  });

  return {
    labels: labels.length ? labels : ['No Data'],
    datasets: [
      {
        data: data.length ? data : [1],
        backgroundColor: data.length ? bgColors : ['#e2e8f0'],
        borderWidth: 0,
        hoverOffset: 4
      }
    ]
  };
});

const doughnutChartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  cutout: '75%',
  plugins: {
    legend: {
      position: 'right',
      labels: {
        usePointStyle: true,
        padding: 20,
        font: { family: "'Inter', sans-serif", size: 12, weight: '600' },
        color: '#475569'
      }
    },
    tooltip: {
      backgroundColor: '#1E293B',
      titleFont: { size: 13, family: "'Inter', sans-serif" },
      bodyFont: { size: 13, family: "'Inter', sans-serif" },
      padding: 12,
      cornerRadius: 8,
    }
  }
};

const fetchDashboardData = async () => {
  try {
    const response = await axios.get('/api/dashboard');
    stats.value = response.data;
  } catch (error) {
    console.error('Failed to fetch dashboard data:', error);
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  fetchDashboardData();
});
</script>

<style scoped>
/* Minor aesthetic tweaks */
</style>
