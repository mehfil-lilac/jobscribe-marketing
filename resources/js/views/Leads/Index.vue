<template>
  <div>
    <div class="flex items-end justify-between mb-8">
      <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Lead Management</h1>
        <p class="text-slate-500 mt-1">Manage leads, tracking and follow-ups.</p>
      </div>
      <button @click="openModal()" class="bg-[#4F46E5] hover:bg-[#6366F1] text-white px-5 py-2.5 rounded-[12px] font-medium text-[14px] transition-colors shadow-sm inline-flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        New Lead
      </button>
    </div>

    <!-- Filters & Exports -->
    <div class="flex flex-col md:flex-row items-center justify-between bg-white p-4 rounded-[20px] border border-slate-200 shadow-sm mb-6 gap-4">
      <div class="flex items-center gap-4 w-full md:w-auto">
        <div>
          <select v-model="filters.status" @change="fetchData" class="w-full md:w-auto px-4 py-2 bg-slate-50 border border-slate-200 rounded-[10px] text-[13px] text-slate-700 focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
            <option value="">All Statuses</option>
            <option v-for="status in masterData.lead_statuses" :key="status.id" :value="status.name">{{ status.name }}</option>
          </select>
        </div>
        <div class="flex items-center gap-2">
          <input type="date" v-model="filters.start_date" @change="fetchData" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-[10px] text-[13px] text-slate-700 focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
          <span class="text-slate-400 text-[13px]">to</span>
          <input type="date" v-model="filters.end_date" @change="fetchData" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-[10px] text-[13px] text-slate-700 focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
        </div>
        <button v-if="filters.status || filters.start_date || filters.end_date" @click="clearFilters" class="text-[13px] text-slate-500 hover:text-slate-700 underline">Clear</button>
      </div>
      <div class="flex items-center gap-3 w-full md:w-auto">
        <button @click="exportData('pdf')" class="px-4 py-2 bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-100 rounded-[10px] text-[13px] font-medium transition-colors inline-flex items-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
          Export PDF
        </button>
        <button @click="exportData('excel')" class="px-4 py-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-100 border border-emerald-100 rounded-[10px] text-[13px] font-medium transition-colors inline-flex items-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
          Export Excel
        </button>
      </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-[24px] border border-slate-200 shadow-sm overflow-hidden relative">
      <div class="overflow-x-auto relative">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-slate-100">
              <th class="px-6 py-5 text-[12px] font-bold text-slate-800 uppercase tracking-widest bg-white/50 w-16">#</th>
              <th class="px-6 py-5 text-[12px] font-bold text-slate-800 uppercase tracking-widest bg-white/50">Company / Info</th>
              <th class="px-6 py-5 text-[12px] font-bold text-slate-800 uppercase tracking-widest bg-white/50">Contact Person</th>
              <th class="px-6 py-5 text-[12px] font-bold text-slate-800 uppercase tracking-widest bg-white/50">Details</th>
              <th class="px-6 py-5 text-[12px] font-bold text-slate-800 uppercase tracking-widest bg-white/50">Status</th>
              <th class="px-6 py-5 text-[12px] font-bold text-slate-800 uppercase tracking-widest bg-white/50">Handled By</th>
              <th class="px-6 py-5 text-[12px] font-bold text-slate-800 uppercase tracking-widest bg-white/50 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100/60">
            <tr v-for="(lead, index) in leads" :key="lead.id" class="hover:bg-white/60 transition-colors group">
              <td class="px-6 py-4 text-[13px] font-medium text-slate-400">
                {{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}
              </td>
              <td class="px-6 py-4">
                <div class="font-bold text-slate-900 text-[15px] group-hover:text-[#4F46E5] transition-colors">{{ lead.company_name }}</div>
                <div class="flex items-center gap-2 mt-1.5 flex-wrap">
                  <span v-if="lead.industry" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-600 text-[11px] font-semibold border border-indigo-100">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    {{ lead.industry }}
                  </span>
                  <span v-if="lead.location" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[11px] font-semibold border border-slate-200">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    {{ lead.location }}
                  </span>
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-100 to-fuchsia-100 flex items-center justify-center border border-indigo-200 shrink-0 shadow-sm">
                    <span class="text-[12px] font-bold text-indigo-700">{{ lead.contact_person_name ? lead.contact_person_name.substring(0, 2).toUpperCase() : 'NA' }}</span>
                  </div>
                  <div>
                    <div class="text-[14px] text-slate-800 font-bold">{{ lead.contact_person_name || 'N/A' }}</div>
                    <div class="text-[12px] text-slate-500 font-medium">{{ lead.contact_person_phone || 'N/A' }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 text-[13px] text-slate-600 font-medium">
                <div v-if="lead.phone" class="flex items-center gap-2"><svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg> {{ lead.phone }}</div>
                <div v-if="lead.whatsapp" class="flex items-center gap-2 mt-1"><svg class="w-3.5 h-3.5 text-emerald-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.385 0 0 5.384 0 12.032c0 2.128.552 4.195 1.6 6.014L.207 24l6.108-1.6c1.761.954 3.743 1.464 5.716 1.464 6.645 0 12.031-5.384 12.031-12.032C24.062 5.384 18.676 0 12.031 0zm3.924 17.202c-.173.486-.983.948-1.428 1.036-.445.088-.997.155-2.883-.623-2.274-.937-3.74-3.267-3.856-3.422-.116-.155-.916-1.221-.916-2.33 0-1.109.576-1.655.78-1.874.204-.219.444-.274.593-.274.149 0 .298.005.428.01.144.007.337-.056.527.404.19.46.649 1.583.708 1.7.059.117.1.254.025.404-.075.15-.113.243-.223.364-.11.121-.237.26-.334.364-.108.117-.223.245-.101.455.122.21 .545.902 1.173 1.462.809.721 1.488.944 1.701 1.05.213.106.338.089.464-.055.126-.144.545-.635.69-854.145-.108.318.175.768.497.876.321.108 2.032.955 2.378 1.125.346.17.579.255.663.395.084.14.084.815-.089 1.301z"/></svg> {{ lead.whatsapp }}</div>
                <div v-if="lead.lead_source" class="mt-1 flex items-center gap-2"><svg class="w-3.5 h-3.5 text-fuchsia-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg> {{ lead.lead_source }}</div>
              </td>
              <td class="px-6 py-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[12px] font-bold shadow-sm" :class="{
                  'bg-emerald-100 text-emerald-700': lead.status === 'Purchased' || lead.status === 'Won',
                  'bg-rose-100 text-rose-700': lead.status === 'Rejected' || lead.status === 'Not Interested' || lead.status === 'Lost',
                  'bg-indigo-100 text-indigo-700': !['Purchased', 'Won', 'Rejected', 'Not Interested', 'Lost'].includes(lead.status)
                }">
                  {{ lead.status }}
                </span>
              </td>
              <td class="px-6 py-4">
                <div class="text-[13px] text-slate-700 font-medium flex items-center gap-1.5">
                   <template v-if="lead.franchise">
                     <svg class="w-4 h-4 text-[#4F46E5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                     <div class="flex flex-col">
                       <span class="text-[#4F46E5]">{{ lead.franchise.name }} <span class="text-[10px] text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded ml-1 border border-slate-200">Franchise</span></span>
                       <span v-if="lead.is_out_of_region" class="text-[10px] text-rose-500 bg-rose-50 px-1.5 py-0.5 rounded mt-0.5 inline-block w-max border border-rose-100">⚠️ Out of Region</span>
                     </div>
                   </template>
                   <template v-else-if="lead.added_by">
                     <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                     <span>{{ lead.added_by.name }}</span>
                   </template>
                   <template v-else>
                     <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                     <span class="text-slate-400 italic font-normal">Not Assigned</span>
                   </template>
                </div>
              </td>
              <td class="px-6 py-4 text-right">
                <button @click="openTimelineModal(lead)" class="text-slate-400 hover:text-amber-500 mr-3 transition-colors" title="Activity Timeline">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </button>
                <button @click="openViewModal(lead)" class="text-slate-400 hover:text-emerald-500 mr-3 transition-colors" title="View">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </button>
                <button @click="openModal(lead)" class="text-slate-400 hover:text-[#4F46E5] mr-3 transition-colors" title="Edit">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </button>
                <button v-if="isAdmin" @click="deleteLead(lead.id)" class="text-slate-400 hover:text-rose-500 transition-colors" title="Delete">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
              </td>
            </tr>
            <tr v-if="leads.length === 0">
              <td colspan="7" class="px-6 py-12 text-center text-slate-500 text-[14px]">No leads found matching your criteria.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="pagination.last_page > 1" class="px-6 py-4 border-t border-slate-100/60 bg-white/50 flex items-center justify-between">
        <div class="text-[13px] text-slate-500 font-medium">
          Showing <span class="font-bold text-slate-800">{{ pagination.from }}</span> to <span class="font-bold text-slate-800">{{ pagination.to }}</span> of <span class="font-bold text-slate-800">{{ pagination.total }}</span> entries
        </div>
        <div class="flex gap-2">
          <button 
            @click="fetchData(pagination.current_page - 1)" 
            :disabled="pagination.current_page === 1"
            class="px-3 py-1.5 rounded-[8px] text-[13px] font-bold transition-colors shadow-sm disabled:opacity-50"
            :class="pagination.current_page === 1 ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 hover:text-indigo-600'">
            Prev
          </button>
          
          <button 
            v-for="page in pagination.last_page" 
            :key="page"
            @click="fetchData(page)"
            class="w-8 h-8 rounded-[8px] text-[13px] font-bold transition-all shadow-sm flex items-center justify-center"
            :class="pagination.current_page === page ? 'bg-[#4F46E5] text-white shadow-[#4F46E5]/30' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 hover:text-indigo-600'">
            {{ page }}
          </button>
          
          <button 
            @click="fetchData(pagination.current_page + 1)" 
            :disabled="pagination.current_page === pagination.last_page"
            class="px-3 py-1.5 rounded-[8px] text-[13px] font-bold transition-colors shadow-sm disabled:opacity-50"
            :class="pagination.current_page === pagination.last_page ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 hover:text-indigo-600'">
            Next
          </button>
        </div>
      </div>
    </div>

    <!-- View & Status Management Modal -->
    <div v-if="isViewModalOpen" class="fixed inset-0 z-[60] overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/50 backdrop-blur-sm" @click="closeViewModal"></div>
        <div class="relative inline-block w-full max-w-[1100px] overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-[20px]">
          <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <div>
              <h3 class="text-xl font-bold text-slate-900">{{ activeLead?.company_name }}</h3>
              <p class="text-[13px] text-slate-500 mt-1 flex items-center gap-2">
                <span v-if="activeLead?.industry">{{ activeLead?.industry }}</span>
                <span v-if="activeLead?.industry && activeLead?.location">&bull;</span>
                <span v-if="activeLead?.location">{{ activeLead?.location }}</span>
              </p>
            </div>
            <button @click="closeViewModal" class="text-slate-400 hover:text-slate-600 bg-white border border-slate-200 rounded-full w-8 h-8 flex items-center justify-center">&times;</button>
          </div>
          
          <div class="flex flex-col md:flex-row h-[600px]">
            <!-- Left Side: Lead Details -->
            <div class="w-full md:w-1/2 p-6 border-r border-slate-100 overflow-y-auto">
              <h4 class="text-[14px] font-bold text-slate-900 mb-4 border-b border-slate-100 pb-2">Lead Information</h4>
              
              <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Company Phone</label>
                    <div class="text-[14px] text-slate-800">{{ activeLead?.phone || 'N/A' }}</div>
                  </div>
                  <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">WhatsApp</label>
                    <div class="text-[14px] text-slate-800">{{ activeLead?.whatsapp || 'N/A' }}</div>
                  </div>
                </div>
                
                <div>
                  <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Company Address</label>
                  <div class="text-[14px] text-slate-800">{{ activeLead?.address || 'N/A' }}</div>
                </div>
                
                <div class="pt-4 border-t border-slate-100">
                  <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Contact Person</label>
                  <div class="text-[14px] font-medium text-slate-800">{{ activeLead?.contact_person_name || 'N/A' }}</div>
                  <div class="text-[13px] text-slate-600 mt-0.5">{{ activeLead?.contact_person_phone || 'N/A' }}</div>
                  <div class="text-[13px] text-slate-500 mt-1">{{ activeLead?.contact_person_address }}</div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                  <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Lead Source</label>
                  <div class="text-[14px] text-slate-800">{{ activeLead?.lead_source || 'N/A' }}</div>
                </div>
              </div>
            </div>

            <!-- Right Side: Status Updates & Logs -->
            <div class="w-full md:w-1/2 p-6 bg-slate-50 flex flex-col h-full overflow-hidden">
              <div class="bg-white rounded-[12px] p-4 border border-slate-200 shadow-sm mb-6 shrink-0">
                <h4 class="text-[13px] font-bold text-slate-700 uppercase tracking-wider mb-3">Update Status</h4>
                <div class="space-y-3">
                  <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Status</label>
                    <select v-model="statusForm.status" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[10px] text-[14px] font-medium focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
                      <option v-for="status in masterData.lead_statuses" :key="status.id" :value="status.name">{{ status.name }}</option>
                    </select>
                  </div>
                  <div v-if="isAdmin">
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Assign to Franchise</label>
                    <select v-model="statusForm.franchise_id" @change="statusForm.franchise_id ? statusForm.added_by = null : null" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[10px] text-[14px] font-medium focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
                      <option :value="null">Internal Team (No Franchise)</option>
                      <option v-for="franchise in masterData.franchises" :key="franchise.id" :value="franchise.id">{{ franchise.name }}</option>
                    </select>
                  </div>
                  <div v-if="isAdmin && !statusForm.franchise_id">
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Assign to Executive</label>
                    <select v-model="statusForm.added_by" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[10px] text-[14px] font-medium focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
                      <option :value="null">Unassigned</option>
                      <option v-for="exec in masterData.executives" :key="exec.id" :value="exec.id">{{ exec.name }}</option>
                    </select>
                  </div>
                  <div>
                    <textarea v-model="statusForm.comment" rows="2" placeholder="Add a comment or note about this status update..." class="block w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-[10px] text-[13px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]"></textarea>
                  </div>
                  <button @click="updateLeadStatus" :disabled="loadingStatus" class="w-full px-4 py-2.5 text-[14px] font-medium text-white bg-[#4F46E5] border border-transparent rounded-[10px] hover:bg-[#6366F1] disabled:opacity-70 transition-colors">
                    {{ loadingStatus ? 'Updating...' : 'Update Status' }}
                  </button>
                </div>
              </div>

              <!-- Timeline -->
              <h4 class="text-[13px] font-bold text-slate-400 uppercase tracking-wider mb-3 shrink-0">Activity Timeline</h4>
              <div class="flex-1 overflow-y-auto pr-2">
                <div v-if="activeLead?.status_logs?.length" class="space-y-5">
                  <div v-for="log in activeLead.status_logs" :key="log.id" class="flex gap-4">
                    <div class="w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center shrink-0">
                      <svg class="w-4 h-4 text-[#4F46E5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="bg-white p-3 rounded-[12px] border border-slate-200 flex-1">
                      <div class="text-[13px] text-slate-700">
                        <span class="font-bold text-slate-900">{{ log.changed_by ? log.changed_by.name : 'System' }}</span> changed status from 
                        <span class="font-bold">{{ log.old_status || 'None' }}</span> to <span class="font-bold text-[#4F46E5]">{{ log.new_status }}</span>
                      </div>
                      <div v-if="log.comment" class="text-[13px] text-slate-600 mt-2 bg-slate-50 p-2 rounded-[8px] italic">
                        "{{ log.comment }}"
                      </div>
                      <div class="text-[11px] text-slate-400 mt-2">
                        {{ new Date(log.created_at).toLocaleString() }}
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else class="text-center text-slate-500 text-[14px] py-4 bg-white rounded-[12px] border border-slate-200">No activity logs available.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Timeline Modal -->
    <div v-if="isTimelineModalOpen" class="fixed inset-0 z-[70] overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-md" @click="closeTimelineModal"></div>
        <div class="relative inline-block w-full max-w-[600px] overflow-hidden text-left align-middle transition-all transform bg-[#F8FAFC] shadow-2xl rounded-[24px] border border-white/20">
          <div class="px-8 py-6 border-b border-slate-200/60 bg-white flex justify-between items-center sticky top-0 z-10">
            <div>
              <h3 class="text-xl font-bold text-slate-900 tracking-tight">Activity Timeline</h3>
              <p class="text-[13px] text-slate-500 mt-1">Timeline for <span class="font-bold text-[#4F46E5]">{{ activeLead?.company_name }}</span></p>
            </div>
            <button @click="closeTimelineModal" class="text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full w-10 h-10 flex items-center justify-center transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
          </div>
          
          <div class="p-8 max-h-[70vh] overflow-y-auto">
            <div v-if="activeLead?.status_logs?.length" class="space-y-6">
              <div v-for="log in activeLead.status_logs" :key="log.id" class="flex gap-4">
                <div class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center shrink-0 shadow-sm">
                  <svg class="w-5 h-5 text-[#4F46E5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="bg-white p-4 rounded-[16px] border border-slate-200 flex-1 shadow-sm">
                  <div class="text-[14px] text-slate-700">
                    <span class="font-bold text-slate-900">{{ log.changed_by ? log.changed_by.name : 'System' }}</span> changed status from 
                    <span class="font-bold">{{ log.old_status || 'None' }}</span> to <span class="font-bold text-[#4F46E5]">{{ log.new_status }}</span>
                  </div>
                  <div v-if="log.comment" class="text-[13px] text-slate-600 mt-3 bg-slate-50 p-3 rounded-[12px] italic border border-slate-100">
                    "{{ log.comment }}"
                  </div>
                  <div class="text-[12px] text-slate-400 mt-3 font-medium">
                    {{ new Date(log.created_at).toLocaleString('en-US', { dateStyle: 'medium', timeStyle: 'short' }) }}
                  </div>
                </div>
              </div>
            </div>
            <div v-else class="text-center text-slate-500 text-[15px] py-8 bg-white rounded-[16px] border border-slate-200 shadow-sm">No activity logs available for this lead.</div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Create/Edit Modal -->
    <div v-if="isModalOpen" class="fixed inset-0 z-[70] overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-md" @click="closeModal"></div>
        <div class="relative inline-block w-full max-w-[1000px] overflow-hidden text-left align-middle transition-all transform bg-[#F8FAFC] shadow-2xl rounded-[24px] border border-white/20">
          <div class="px-8 py-6 border-b border-slate-200/60 bg-white flex justify-between items-center sticky top-0 z-10">
            <div>
              <h3 class="text-xl font-bold text-slate-900 tracking-tight">{{ editingLead ? 'Edit Lead Details' : 'Create New Lead' }}</h3>
              <p class="text-[13px] text-slate-500 mt-1">Fill in the information below to {{ editingLead ? 'update this' : 'add a new' }} lead to your pipeline.</p>
            </div>
            <button @click="closeModal" class="text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-full w-10 h-10 flex items-center justify-center transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
          </div>

          <form @submit.prevent="saveLead" class="max-h-[75vh] overflow-y-auto">
            <div class="px-8 py-8 space-y-8">
              
              <!-- Company Info Card -->
              <div class="bg-white rounded-[20px] p-6 border border-slate-200/60 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 left-0 w-1.5 h-full bg-[#4F46E5]"></div>
                <h4 class="text-[14px] font-bold text-slate-800 mb-5 flex items-center gap-2">
                  <svg class="w-4 h-4 text-[#4F46E5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                  Company Overview
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                  <div class="md:col-span-2">
                    <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Company Name <span class="text-rose-500">*</span></label>
                    <input v-model="form.company_name" type="text" required placeholder="e.g. Acme Corporation" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5] transition-all">
                  </div>
                  <div>
                    <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Industry</label>
                    <select v-model="form.industry" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5] transition-all">
                      <option :value="null">Select Industry</option>
                      <option v-for="ind in masterData.industries" :key="ind.id" :value="ind.name">{{ ind.name }}</option>
                    </select>
                  </div>
                  <div class="relative">
                    <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Location</label>
                    <input 
                      :value="form.location" 
                      @input="searchOsm"
                      @focus="showOsmDropdown = true"
                      type="text" 
                      placeholder="Search any location..." 
                      class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5] transition-all"
                    >
                    <div v-if="showOsmDropdown && (isOsmSearching || osmResults.length > 0)" class="absolute z-20 w-full mt-1 bg-white border border-slate-200 rounded-[12px] shadow-lg overflow-hidden">
                      <div v-if="isOsmSearching" class="px-4 py-3 text-[13px] text-slate-500 flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-[#4F46E5]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Searching...
                      </div>
                      <ul v-else class="max-h-60 overflow-y-auto divide-y divide-slate-100">
                        <li 
                          v-for="res in osmResults" 
                          :key="res.place_id"
                          @click="selectOsmLocation(res.display_name)"
                          class="px-4 py-3 text-[13px] text-slate-700 hover:bg-slate-50 cursor-pointer transition-colors"
                        >
                          {{ res.display_name }}
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div v-if="!editingLead" class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                      <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Lead Source</label>
                      <select v-model="form.lead_source" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5] transition-all">
                        <option :value="null">Select Source</option>
                        <option v-for="src in masterData.lead_sources" :key="src.id" :value="src.name">{{ src.name }}</option>
                      </select>
                    </div>
                    <div>
                      <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Initial Status <span class="text-rose-500">*</span></label>
                      <select v-model="form.status" required class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5] transition-all font-medium text-[#4F46E5]">
                        <option v-for="status in masterData.lead_statuses" :key="status.id" :value="status.name">{{ status.name }}</option>
                      </select>
                    </div>
                  </div>
                  <div v-else class="md:col-span-2">
                    <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Lead Source</label>
                    <select v-model="form.lead_source" class="block w-full md:w-1/2 px-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5] transition-all">
                      <option :value="null">Select Source</option>
                      <option v-for="src in masterData.lead_sources" :key="src.id" :value="src.name">{{ src.name }}</option>
                    </select>
                  </div>
                  
                  <div class="md:col-span-2">
                    <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Company Address</label>
                    <textarea v-model="form.address" rows="2" placeholder="Full corporate address..." class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5] transition-all"></textarea>
                  </div>
                </div>
              </div>

              <!-- Contacts Row -->
              <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Communication Channels -->
                <div class="bg-white rounded-[20px] p-6 border border-slate-200/60 shadow-sm relative overflow-hidden">
                  <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-400"></div>
                  <h4 class="text-[14px] font-bold text-slate-800 mb-5 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    Communication
                  </h4>
                  <div class="space-y-4">
                    <div>
                      <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Primary Phone</label>
                      <input v-model="form.phone" type="text" placeholder="+91 98765 43210" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                    <div>
                      <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-[13px] font-semibold text-slate-700">WhatsApp Number</label>
                        <label class="flex items-center gap-2 cursor-pointer bg-slate-100 hover:bg-slate-200 px-2 py-1 rounded-md transition-colors">
                          <input type="checkbox" v-model="sameAsPhone" @change="matchPhone" class="w-3.5 h-3.5 text-emerald-500 rounded border-slate-300 focus:ring-emerald-500">
                          <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wide">Same as Phone</span>
                        </label>
                      </div>
                      <input v-model="form.whatsapp" type="text" placeholder="+91 98765 43210" :disabled="sameAsPhone" :class="sameAsPhone ? 'bg-slate-100 opacity-60' : 'bg-slate-50'" class="block w-full px-4 py-3 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                    <div>
                      <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Website</label>
                      <input v-model="form.website" type="text" placeholder="https://www.example.com" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                  </div>
                </div>

                <!-- Key Contact Person -->
                <div class="bg-white rounded-[20px] p-6 border border-slate-200/60 shadow-sm relative overflow-hidden">
                  <div class="absolute top-0 left-0 w-1.5 h-full bg-fuchsia-400"></div>
                  <h4 class="text-[14px] font-bold text-slate-800 mb-5 flex items-center gap-2">
                    <svg class="w-4 h-4 text-fuchsia-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Key Contact Person
                  </h4>
                  <div class="space-y-4">
                    <div>
                      <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Full Name</label>
                      <input v-model="form.contact_person_name" type="text" placeholder="John Doe" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-fuchsia-500/20 focus:border-fuchsia-500 transition-all">
                    </div>
                    <div>
                      <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Direct Phone</label>
                      <input v-model="form.contact_person_phone" type="text" placeholder="Personal or extension number" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-fuchsia-500/20 focus:border-fuchsia-500 transition-all">
                    </div>
                    <div>
                      <label class="block text-[13px] font-semibold text-slate-700 mb-1.5">Personal Address (Optional)</label>
                      <input v-model="form.contact_person_address" type="text" placeholder="Residential address..." class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:bg-white focus:ring-2 focus:ring-fuchsia-500/20 focus:border-fuchsia-500 transition-all">
                    </div>
                  </div>
                </div>

              </div>
            </div>
            
            <div class="px-8 py-5 bg-white border-t border-slate-200/60 flex justify-end gap-3 sticky bottom-0 z-10">
              <button type="button" @click="closeModal" class="px-6 py-2.5 text-[14px] font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-[12px] transition-colors">Cancel</button>
              <button type="submit" :disabled="loading" class="px-6 py-2.5 text-[14px] font-semibold text-white bg-[#4F46E5] hover:bg-[#4338CA] rounded-[12px] shadow-[0_4px_14px_0_rgb(79,70,229,0.39)] transition-all disabled:opacity-70 disabled:cursor-not-allowed flex items-center gap-2">
                <svg v-if="loading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                {{ loading ? 'Saving...' : 'Save Lead' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted, watch, computed } from 'vue';
import axios from 'axios';

const currentUser = JSON.parse(localStorage.getItem('user') || '{}');
const isAdmin = computed(() => {
  const roles = currentUser?.roles || [];
  return roles.includes('Super Admin') || roles.includes('superadmin');
});

const leads = ref([]);
const masterData = ref({ industries: [], locations: [], lead_sources: [], lead_statuses: [] });
const pagination = ref({
  current_page: 1,
  last_page: 1,
  total: 0,
  per_page: 15,
  from: 0,
  to: 0
});

const isModalOpen = ref(false);
const isViewModalOpen = ref(false);
const editingLead = ref(null);
const activeLead = ref(null);
const isTimelineModalOpen = ref(false);
const loading = ref(false);
const loadingStatus = ref(false);
const sameAsPhone = ref(false);

const filters = ref({
  status: '',
  start_date: '',
  end_date: ''
});

const form = ref({
  company_name: '',
  location: null,
  industry: null,
  lead_source: null,
  phone: '',
  whatsapp: '',
  website: '',
  address: '',
  contact_person_name: '',
  contact_person_phone: '',
  contact_person_address: '',
  status: 'New'
});

const statusForm = ref({
  status: 'New',
  comment: '',
  franchise_id: null,
  added_by: null
});

// OSM Variables
const osmResults = ref([]);
const isOsmSearching = ref(false);
const showOsmDropdown = ref(false);
let osmTimeout = null;

const searchOsm = (event) => {
  const query = event.target.value;
  form.value.location = query; // keep updating form
  
  if (query.length < 3) {
    osmResults.value = [];
    showOsmDropdown.value = false;
    return;
  }

  if (osmTimeout) clearTimeout(osmTimeout);
  
  isOsmSearching.value = true;
  showOsmDropdown.value = true;
  
  osmTimeout = setTimeout(async () => {
    try {
      const response = await axios.get('https://nominatim.openstreetmap.org/search', {
        params: {
          format: 'json',
          q: query,
          limit: 5,
          'accept-language': 'en'
        }
      });
      osmResults.value = response.data;
    } catch (error) {
      console.error('OSM search error:', error);
    } finally {
      isOsmSearching.value = false;
    }
  }, 400); // 400ms debounce
};

const selectOsmLocation = (locationName) => {
  form.value.location = locationName;
  showOsmDropdown.value = false;
  osmResults.value = [];
};

// Watch phone changes to sync whatsapp if checkbox is checked
watch(() => form.value.phone, (newVal) => {
  if (sameAsPhone.value) {
    form.value.whatsapp = newVal;
  }
});

const matchPhone = () => {
  if (sameAsPhone.value) {
    form.value.whatsapp = form.value.phone;
  }
};

const clearFilters = () => {
  filters.value = { status: '', start_date: '', end_date: '' };
  fetchData(1);
};

const getFilterQuery = (page = 1) => {
  const query = new URLSearchParams();
  query.append('page', page);
  if (filters.value.status) query.append('status', filters.value.status);
  if (filters.value.start_date) query.append('start_date', filters.value.start_date);
  if (filters.value.end_date) query.append('end_date', filters.value.end_date);
  return query.toString();
};

const fetchData = async (page = 1) => {
  const queryStr = getFilterQuery(page);
  const [{ data: leadData }, { data: master }] = await Promise.all([
    axios.get(`/api/leads?${queryStr}`),
    axios.get('/api/leads/master')
  ]);
  leads.value = leadData.data; // Paginated data array
  pagination.value = {
    current_page: leadData.current_page,
    last_page: leadData.last_page,
    total: leadData.total,
    per_page: leadData.per_page,
    from: leadData.from || 0,
    to: leadData.to || 0
  };
  masterData.value = master;
};

const exportData = (type) => {
  const queryStr = getFilterQuery(1);
  window.open(`/api/leads/export/${type}?${queryStr}`, '_blank');
};

const openViewModal = async (lead) => {
  const { data } = await axios.get(`/api/leads/${lead.id}`);
  activeLead.value = data.lead;
  statusForm.value.status = data.lead.status;
  statusForm.value.comment = '';
  statusForm.value.franchise_id = data.lead.franchise_id || null;
  statusForm.value.added_by = data.lead.added_by ? (data.lead.added_by.id || data.lead.added_by) : null;
  isViewModalOpen.value = true;
};

const closeViewModal = () => {
  isViewModalOpen.value = false;
  activeLead.value = null;
};

const openSlideover = async (lead) => {
  activeLead.value = lead;
  statusForm.value = {
    status: lead.status,
    comment: '',
    franchise_id: lead.franchise_id || null,
    added_by: lead.added_by || null
  };
  isSlideoverOpen.value = true;
  document.body.style.overflow = 'hidden';
  
  // Fetch detailed lead data
  try {
    const { data } = await axios.get(`/api/leads/${lead.id}`);
    activeLead.value = data.lead;
    statusForm.value.franchise_id = data.lead.franchise_id || null;
    statusForm.value.added_by = data.lead.added_by ? data.lead.added_by.id : null;
  } catch (error) {
    console.error('Error fetching lead details:', error);
  }
};

const openTimelineModal = async (lead) => {
  try {
    const response = await axios.get(`/api/leads/${lead.id}`);
    activeLead.value = response.data.lead;
    isTimelineModalOpen.value = true;
  } catch (error) {
    console.error('Failed to fetch lead details:', error);
  }
};

const closeTimelineModal = () => {
  isTimelineModalOpen.value = false;
  activeLead.value = null;
};

const updateLeadStatus = async () => {
  loadingStatus.value = true;
  try {
    const response = await axios.put(`/api/leads/${activeLead.value.id}`, {
      status: statusForm.value.status,
      comment: statusForm.value.comment,
      franchise_id: statusForm.value.franchise_id,
      added_by: statusForm.value.added_by,
      company_name: activeLead.value.company_name, // Include required fields
    });
    
    // Refresh detailed view
    const { data } = await axios.get(`/api/leads/${activeLead.value.id}`);
    activeLead.value = data.lead;
    statusForm.value.comment = ''; // clear comment
    
    // Update in list
    const index = leads.value.findIndex(l => l.id === activeLead.value.id);
    if (index !== -1) {
      leads.value[index] = response.data.lead;
    }
  } catch (error) {
    console.error('Error updating status:', error);
  } finally {
    loadingStatus.value = false;
  }
};

const openModal = (lead = null) => {
  editingLead.value = lead;
  sameAsPhone.value = false;
  if (lead) {
    form.value.company_name = lead.company_name;
    form.value.location = lead.location;
    form.value.industry = lead.industry;
    form.value.lead_source = lead.lead_source;
    form.value.phone = lead.phone || '';
    form.value.whatsapp = lead.whatsapp || '';
    form.value.address = lead.address || '';
    form.value.contact_person_name = lead.contact_person_name || '';
    form.value.contact_person_phone = lead.contact_person_phone || '';
    form.value.contact_person_address = lead.contact_person_address || '';
    form.value.status = lead.status;
  } else {
    form.value.company_name = '';
    form.value.location = null;
    form.value.industry = null;
    form.value.lead_source = null;
    form.value.phone = '';
    form.value.whatsapp = '';
    form.value.address = '';
    form.value.contact_person_name = '';
    form.value.contact_person_phone = '';
    form.value.contact_person_address = '';
    form.value.status = 'New';
  }
  isModalOpen.value = true;
};

const closeModal = () => {
  isModalOpen.value = false;
  editingLead.value = null;
};

const saveLead = async () => {
  loading.value = true;
  const payload = { ...form.value, added_by: 1, changed_by: 1 };
  
  try {
    if (editingLead.value) {
      await axios.put(`/api/leads/${editingLead.value.id}`, payload);
    } else {
      await axios.post('/api/leads', payload);
    }
    await fetchData();
    closeModal();
  } catch (error) {
    alert(error.response?.data?.message || 'An error occurred');
  } finally {
    loading.value = false;
  }
};

const deleteLead = async (id) => {
  if (confirm('Are you sure you want to delete this lead?')) {
    await axios.delete(`/api/leads/${id}`);
    await fetchData();
  }
};

onMounted(() => {
  fetchData();
});
</script>
