<template>
  <div class="space-y-6 relative h-full">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Franchise Network {{ viewMode === 'list' ? 'Overview' : 'Kanban' }}</h1>
      <div class="flex items-center gap-3">
        <button @click="openModal()" class="px-4 py-2 bg-[#4F46E5] text-white rounded-[10px] text-[14px] font-medium hover:bg-[#4338ca] transition-colors flex items-center gap-2 shadow-sm">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
          Add Franchise
        </button>
      </div>
    </div>

    <!-- Summary Cards for List View -->
    <div v-if="viewMode === 'list'" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-2">
      <div class="bg-white p-5 rounded-[16px] shadow-sm border border-slate-200/60">
        <p class="text-[12px] font-bold text-slate-500 uppercase tracking-wider mb-1">Total Active</p>
        <div class="text-3xl font-extrabold text-slate-800">{{ stats.active }}</div>
      </div>
      <div class="bg-white p-5 rounded-[16px] shadow-sm border border-slate-200/60">
        <p class="text-[12px] font-bold text-slate-500 uppercase tracking-wider mb-1">Approval Pending</p>
        <div class="text-3xl font-extrabold text-amber-600">{{ stats.approval_pending }}</div>
      </div>
      <div class="bg-white p-5 rounded-[16px] shadow-sm border border-slate-200/60">
        <p class="text-[12px] font-bold text-slate-500 uppercase tracking-wider mb-1">Agreement Stage</p>
        <div class="text-3xl font-extrabold text-indigo-600">{{ stats.agreement }}</div>
      </div>
      <div class="bg-white p-5 rounded-[16px] shadow-sm border border-slate-200/60">
        <p class="text-[12px] font-bold text-slate-500 uppercase tracking-wider mb-1">In Training</p>
        <div class="text-3xl font-extrabold text-blue-600">{{ stats.training }}</div>
      </div>
    </div>

    <!-- List View -->
    <div v-if="viewMode === 'list'" class="bg-white rounded-[16px] shadow-sm border border-slate-200 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400 bg-slate-50/50">
              <th class="px-6 py-4">Franchise Partner</th>
              <th class="px-6 py-4">Contact Info</th>
              <th class="px-6 py-4">Region Assigned</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="franchise in franchises" :key="franchise.id" class="hover:bg-slate-50/80 transition-colors group">
              <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                  <img :src="franchise.photo || `https://ui-avatars.com/api/?name=${encodeURIComponent(franchise.name)}&background=4F46E5&color=fff`" class="w-10 h-10 rounded-[10px] object-cover border border-slate-200" />
                  <div>
                    <div class="text-[14px] font-bold text-slate-800">{{ franchise.name }}</div>
                    <div class="text-[12px] font-medium text-slate-500">{{ franchise.onboarding_status }}</div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4">
                <div class="flex items-center gap-2 text-[13px] text-slate-600 mb-1">
                  <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                  {{ franchise.email || 'N/A' }}
                </div>
                <div class="flex items-center gap-2 text-[13px] text-slate-600">
                  <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                  {{ franchise.phone || 'N/A' }}
                </div>
              </td>
              <td class="px-6 py-4">
                <span v-if="franchise.region" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-700 text-[12px] font-medium border border-indigo-100">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                  {{ franchise.region.name }}
                </span>
                <span v-else class="text-[12px] text-slate-400 font-medium">Unassigned</span>
              </td>
              <td class="px-6 py-4">
                <span :class="franchise.is_active ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-rose-100 text-rose-700 border-rose-200'" class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider border">
                  {{ franchise.is_active ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td class="px-6 py-4 text-right">
                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                  <button @click="openViewPanel(franchise)" class="p-1.5 text-slate-400 hover:text-[#4F46E5] hover:bg-indigo-50 rounded-md transition-colors" title="View Details">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                  </button>
                  <router-link :to="`/franchises/${franchise.id}/track`" class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-md transition-colors" title="Track Progress">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                  </router-link>
                  <button @click="openModal(franchise)" class="p-1.5 text-slate-400 hover:text-[#4F46E5] hover:bg-indigo-50 rounded-md transition-colors" title="Edit">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                  </button>
                  <button @click="deleteFranchise(franchise.id)" class="p-1.5 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-md transition-colors" title="Delete">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="!franchises.length">
              <td colspan="5" class="px-6 py-12 text-center text-slate-500 text-[14px]">No franchises found. Add one to get started.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Kanban View -->
    <div v-if="viewMode === 'kanban'" class="flex gap-6 overflow-x-auto pb-4 h-[calc(100vh-160px)]">
      <div v-for="column in kanbanColumns" :key="column" class="flex-none w-[320px] flex flex-col h-full">
        <div class="bg-slate-100/50 rounded-[16px] p-4 border border-slate-200/60 flex-1 overflow-y-auto">
          <div class="flex items-center justify-between mb-4 sticky top-0 bg-slate-100/90 backdrop-blur pb-2 z-10">
            <h3 class="font-bold text-[14px] text-slate-700 tracking-tight">{{ column }}</h3>
            <span class="bg-white text-slate-600 font-bold text-[11px] px-2 py-0.5 rounded-full border border-slate-200 shadow-sm">
              {{ franchisesByStatus(column).length }}
            </span>
          </div>
          <div class="space-y-3">
            <div v-for="franchise in franchisesByStatus(column)" :key="franchise.id" class="bg-white p-4 rounded-[14px] shadow-sm border border-slate-200 group hover:border-[#4F46E5]/40 hover:shadow-md transition-all cursor-pointer relative" @click="openViewPanel(franchise)">
              
              <div class="absolute top-3 right-3 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity bg-white/90 backdrop-blur rounded-md p-1 shadow-sm border border-slate-100">
                <button @click.stop="openModal(franchise)" class="p-1 text-slate-400 hover:text-[#4F46E5] rounded-md"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg></button>
              </div>

              <div class="flex items-center gap-3 mb-3 pr-8">
                <img :src="franchise.photo || `https://ui-avatars.com/api/?name=${encodeURIComponent(franchise.name)}&background=4F46E5&color=fff`" class="w-10 h-10 rounded-[10px] object-cover border border-slate-100" />
                <div>
                  <h4 class="font-bold text-slate-800 text-[14px] leading-tight">{{ franchise.name }}</h4>
                  <p class="text-[11px] font-medium text-slate-500 mt-0.5" v-if="franchise.region">{{ franchise.region.name }}</p>
                  <p class="text-[11px] font-medium text-amber-600 mt-0.5" v-else-if="franchise.desired_region">Desired: {{ franchise.desired_region }}</p>
                </div>
              </div>
              
              <div class="space-y-1.5 mb-4">
                <div class="flex items-center gap-2 text-[12px] text-slate-500">
                  <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                  <span class="truncate">{{ franchise.email || 'No email' }}</span>
                </div>
                <div class="flex items-center gap-2 text-[12px] text-slate-500">
                  <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                  <span>{{ franchise.phone || 'No phone' }}</span>
                </div>
              </div>

              <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ new Date(franchise.created_at).toLocaleDateString() }}</span>
                <span :class="franchise.is_active ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-rose-100 text-rose-700 border-rose-200'" class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border">
                  {{ franchise.is_active ? 'Active' : 'Inactive' }}
                </span>
              </div>
            </div>
            
            <div v-if="franchisesByStatus(column).length === 0" class="text-center py-8 border-2 border-dashed border-slate-300 rounded-[14px] text-slate-400 text-[13px] font-medium bg-slate-50/50">
              No franchises
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- View Modal -->
    <div v-if="isViewPanelOpen" class="fixed inset-0 z-[60] overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/40 backdrop-blur-sm" @click="closeViewPanel"></div>
        <div class="relative inline-block w-full max-w-2xl text-left align-middle transition-all transform bg-white shadow-2xl rounded-[20px] overflow-hidden">
          
          <!-- Header -->
          <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h2 class="text-lg font-bold text-slate-800">Franchise Details</h2>
            <button type="button" @click="closeViewPanel" class="rounded-full text-slate-400 hover:text-slate-500 hover:bg-slate-100 p-1.5 transition-colors">
              <span class="sr-only">Close panel</span>
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
          </div>

          <!-- Content -->
          <div class="p-6 relative">
            <div v-if="viewingFranchise">
              <!-- Profile Block -->
              <div class="flex items-center gap-4 mb-8">
                <img :src="viewingFranchise.photo || `https://ui-avatars.com/api/?name=${encodeURIComponent(viewingFranchise.name)}&background=4F46E5&color=fff`" class="w-16 h-16 rounded-[14px] object-cover border-2 border-white shadow-sm" />
                <div>
                  <h3 class="text-xl font-bold text-slate-900">{{ viewingFranchise.name }}</h3>
                  <div class="flex items-center gap-2 mt-1">
                    <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 text-[11px] font-bold uppercase tracking-wider rounded-md border border-indigo-100">
                      {{ viewingFranchise.onboarding_status }}
                    </span>
                    <span :class="viewingFranchise.is_active ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-rose-100 text-rose-700 border-rose-200'" class="px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded-md border">
                      {{ viewingFranchise.is_active ? 'Active' : 'Inactive' }}
                    </span>
                  </div>
                </div>
              </div>

              <!-- Details Grid -->
              <div class="grid grid-cols-2 gap-6">
                <!-- Col 1 -->
                <div class="space-y-6">
                  <div>
                    <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-3">Contact Information</h4>
                    <div class="bg-slate-50 rounded-[14px] p-4 border border-slate-100 space-y-3">
                      <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-slate-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <div>
                          <p class="text-[11px] font-medium text-slate-500">Email Address</p>
                          <p class="text-[14px] font-medium text-slate-900">{{ viewingFranchise.email || 'Not provided' }}</p>
                        </div>
                      </div>
                      <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-slate-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <div>
                          <p class="text-[11px] font-medium text-slate-500">Phone Number</p>
                          <p class="text-[14px] font-medium text-slate-900">{{ viewingFranchise.phone || 'Not provided' }}</p>
                        </div>
                      </div>
                      <div v-if="viewingFranchise.whatsapp" class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-emerald-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        <div>
                          <p class="text-[11px] font-medium text-slate-500">WhatsApp</p>
                          <p class="text-[14px] font-medium text-slate-900">{{ viewingFranchise.whatsapp }}</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Col 2 -->
                <div class="space-y-6">
                  <div>
                    <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-3">Location & Network</h4>
                    <div class="bg-slate-50 rounded-[14px] p-4 border border-slate-100 space-y-3">
                      <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-slate-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <div>
                          <p class="text-[11px] font-medium text-slate-500">Assigned Region</p>
                          <p class="text-[14px] font-bold text-indigo-700" v-if="viewingFranchise.region">{{ viewingFranchise.region.name }}</p>
                          <p class="text-[14px] font-medium text-slate-500" v-else>No Region Assigned</p>
                        </div>
                      </div>
                      <div v-if="viewingFranchise.desired_region" class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-amber-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <div>
                          <p class="text-[11px] font-medium text-slate-500">Requested Desired Region</p>
                          <p class="text-[14px] font-medium text-slate-900">{{ viewingFranchise.desired_region }}</p>
                        </div>
                      </div>
                      <div class="flex items-start gap-3">
                        <svg class="w-4 h-4 text-slate-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        <div>
                          <p class="text-[11px] font-medium text-slate-500">Physical Address</p>
                          <p class="text-[14px] font-medium text-slate-900">{{ viewingFranchise.address || 'Not provided' }}</p>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div v-if="viewingFranchise.agreement_document">
                    <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-3">Documents</h4>
                    <div class="bg-slate-50 rounded-[14px] p-4 border border-slate-100 flex items-center justify-between">
                      <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="text-[14px] font-medium text-slate-800">Franchise Agreement</span>
                      </div>
                      <a :href="viewingFranchise.agreement_document" target="_blank" class="px-3 py-1.5 bg-white border border-slate-200 rounded-md text-[12px] font-medium text-[#4F46E5] hover:bg-slate-50 transition-colors shadow-sm">View File</a>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Quick Approve Block -->
              <div v-if="viewingFranchise.onboarding_status === 'Approval Pending'" class="mt-8 p-5 bg-green-50 border border-green-200 rounded-[14px]">
                <h4 class="text-[14px] font-bold text-green-800 mb-3">Ready to Approve?</h4>
                <div class="flex items-end gap-3">
                  <div class="flex-1">
                    <label class="block text-[12px] font-medium text-green-700 mb-1.5">Assign Region</label>
                    <select v-model="quickApproveRegionId" class="block w-full px-4 py-2 bg-white border border-green-300 rounded-[10px] text-[14px] focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                      <option :value="null">Select Region...</option>
                      <option v-for="region in regions" :key="region.id" :value="region.id">{{ region.name }}</option>
                    </select>
                  </div>
                  <button @click="quickApproveFranchise" :disabled="loading || !quickApproveRegionId" class="px-5 py-2 text-[14px] font-medium text-white bg-green-600 rounded-[10px] hover:bg-green-700 transition-colors disabled:opacity-50">
                    {{ loading ? 'Approving...' : 'Approve & Send Credentials' }}
                  </button>
                </div>
              </div>

              <!-- Next Step Block -->
              <div v-else-if="viewingFranchise.onboarding_status !== 'Active'" class="mt-8 p-5 bg-indigo-50 border border-indigo-200 rounded-[14px] flex items-center justify-between">
                <div>
                  <h4 class="text-[14px] font-bold text-indigo-900 mb-1">Advance Pipeline</h4>
                  <p class="text-[12px] text-indigo-700">Manually push this franchise to the next onboarding stage.</p>
                </div>
                <button @click="moveToNextStage" :disabled="loading" class="px-5 py-2.5 text-[14px] font-medium text-white bg-indigo-600 rounded-[10px] hover:bg-indigo-700 transition-colors disabled:opacity-50 flex items-center gap-2">
                  <span>Move to {{ getNextStageName(viewingFranchise.onboarding_status) }}</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                </button>
              </div>

            </div>
          </div>
          
          <!-- Footer actions -->
          <div class="px-6 py-5 border-t border-slate-100 bg-slate-50/50 flex gap-3 justify-end items-center">
            <div class="flex-1">
              <router-link :to="`/franchises/${viewingFranchise.id}/track`" class="px-4 py-2.5 text-[14px] font-medium text-indigo-700 bg-indigo-50 border border-indigo-200 rounded-[10px] hover:bg-indigo-100 transition-colors inline-flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                Track Progress
              </router-link>
            </div>
            <button type="button" @click="closeViewPanel" class="px-4 py-2 text-[14px] font-medium text-slate-700 bg-white border border-slate-300 rounded-[10px] hover:bg-slate-50 transition-colors">Close</button>
            <button type="button" @click="() => { closeViewPanel(); openModal(viewingFranchise); }" class="px-4 py-2 text-[14px] font-medium text-white bg-[#4F46E5] rounded-[10px] hover:bg-[#4338ca] transition-colors">Edit Franchise</button>
          </div>

        </div>
      </div>
    </div>

    <!-- Edit/Add Modal -->
    <div v-if="isModalOpen" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-slate-900/40 backdrop-blur-sm" @click="closeModal"></div>
        <div class="relative inline-block w-full max-w-3xl text-left align-middle transition-all transform bg-white shadow-2xl rounded-[20px] overflow-hidden">
          <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h3 class="text-lg font-bold text-slate-800">{{ editingFranchise ? 'Edit Franchise' : 'Add New Franchise' }}</h3>
            <button @click="closeModal" class="text-slate-400 hover:text-slate-600 transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
          </div>
          <form @submit.prevent="saveFranchise">
            <div class="px-6 py-5 space-y-4">
              <div>
                <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Franchise Name</label>
                <input v-model="form.name" type="text" required class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
              </div>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Email</label>
                  <input v-model="form.email" type="email" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
                </div>
                <div>
                  <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Phone</label>
                  <input v-model="form.phone" type="text" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
                </div>
              </div>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-[14px] font-medium text-slate-700 mb-1.5">WhatsApp No</label>
                  <input v-model="form.whatsapp" type="text" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
                </div>
                <div>
                  <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Photo URL / Path</label>
                  <input v-model="form.photo" type="text" placeholder="https://..." class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
                </div>
              </div>
              <div>
                <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Address</label>
                <textarea v-model="form.address" rows="3" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]"></textarea>
              </div>
              <div>
                <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Onboarding Status</label>
                <select v-model="form.onboarding_status" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
                  <option v-for="col in kanbanColumns" :key="col" :value="col">{{ col }}</option>
                </select>
              </div>
              <div v-if="form.desired_region" class="p-4 bg-indigo-50 border border-indigo-100 rounded-[12px]">
                <p class="text-[13px] font-medium text-indigo-800"><span class="font-bold">Desired Region Requested:</span> {{ form.desired_region }}</p>
              </div>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Assign Region</label>
                  <select v-model="form.region_id" class="block w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5]">
                    <option :value="null">No Region assigned</option>
                    <option v-for="region in regions" :key="region.id" :value="region.id">{{ region.name }}</option>
                  </select>
                </div>
                <div class="flex items-center mt-7">
                  <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" v-model="form.is_active" class="w-4 h-4 text-[#4F46E5] rounded border-slate-300 focus:ring-[#4F46E5]">
                    <span class="text-[14px] font-medium text-slate-700">Active Franchise</span>
                  </label>
                </div>
              </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 flex justify-between items-center border-t border-slate-100">
              <div v-if="editingFranchise && form.onboarding_status === 'Approval Pending'">
                <button type="button" @click="approveFranchise" :disabled="loading" class="px-4 py-2 text-[14px] font-medium text-white bg-green-600 rounded-[10px] hover:bg-green-700 transition-colors disabled:opacity-70">
                  {{ loading ? 'Approving...' : 'Approve & Send Credentials' }}
                </button>
              </div>
              <div v-else></div>
              <div class="flex gap-3">
                <button type="button" @click="closeModal" class="px-4 py-2 text-[14px] font-medium text-slate-700 bg-white border border-slate-300 rounded-[10px] hover:bg-slate-50 transition-colors">Cancel</button>
                <button type="submit" :disabled="loading" class="px-4 py-2 text-[14px] font-medium text-white bg-[#4F46E5] rounded-[10px] hover:bg-[#4338ca] transition-colors disabled:opacity-70">
                  {{ loading ? 'Saving...' : 'Save Franchise' }}
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';
import Swal from 'sweetalert2';

const route = useRoute();
const viewMode = computed(() => route.path.includes('kanban') ? 'kanban' : 'list');

const franchises = ref([]);
const regions = ref([]);
const isModalOpen = ref(false);
const editingFranchise = ref(null);
const loading = ref(false);

const stats = computed(() => {
  return {
    active: franchises.value.filter(f => f.is_active && f.onboarding_status === 'Active').length,
    approval_pending: franchises.value.filter(f => f.onboarding_status === 'Approval Pending').length,
    agreement: franchises.value.filter(f => ['Agreement Pending', 'Agreement Signed'].includes(f.onboarding_status)).length,
    training: franchises.value.filter(f => f.onboarding_status === 'Training').length
  };
});

const isViewPanelOpen = ref(false);
const viewingFranchise = ref(null);
const quickApproveRegionId = ref(null);

const form = ref({
  name: '',
  email: '',
  phone: '',
  whatsapp: '',
  photo: '',
  address: '',
  desired_region: '',
  region_id: null,
  is_active: true,
  onboarding_status: 'Approval Pending'
});

const kanbanColumns = ['Approval Pending', 'Agreement Pending', 'Agreement Signed', 'Training', 'Active'];

const franchisesByStatus = (status) => {
  return franchises.value.filter(f => (f.onboarding_status || 'Approval Pending') === status);
};

const fetchData = async () => {
  const [{ data: franchiseData }, { data: regionData }] = await Promise.all([
    axios.get('/api/franchises'),
    axios.get('/api/regions')
  ]);
  franchises.value = franchiseData;
  regions.value = regionData.regions || regionData;
};

const openViewPanel = (franchise) => {
  viewingFranchise.value = franchise;
  isViewPanelOpen.value = true;
};

const closeViewPanel = () => {
  isViewPanelOpen.value = false;
  viewingFranchise.value = null;
};

const openModal = (franchise = null) => {
  editingFranchise.value = franchise;
  if (franchise) {
    form.value = {
      name: franchise.name,
      email: franchise.email,
      phone: franchise.phone,
      whatsapp: franchise.whatsapp || '',
      photo: franchise.photo || '',
      address: franchise.address,
      desired_region: franchise.desired_region || '',
      region_id: franchise.region_id,
      is_active: franchise.is_active,
      onboarding_status: franchise.onboarding_status || 'Approval Pending'
    };
  } else {
    form.value = { name: '', email: '', phone: '', whatsapp: '', photo: '', address: '', desired_region: '', region_id: null, is_active: true, onboarding_status: 'Approval Pending' };
  }
  isModalOpen.value = true;
};

const closeModal = () => {
  isModalOpen.value = false;
  editingFranchise.value = null;
};

const saveFranchise = async () => {
  loading.value = true;
  try {
    if (editingFranchise.value) {
      await axios.put(`/api/franchises/${editingFranchise.value.id}`, form.value);
    } else {
      await axios.post('/api/franchises', form.value);
    }
    await fetchData();
    closeModal();
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: 'success',
      title: 'Franchise saved successfully',
      showConfirmButton: false,
      timer: 3000
    });
  } catch (error) {
    console.error('Error saving franchise:', error);
    Swal.fire({
      title: 'Error!',
      text: 'Failed to save franchise',
      icon: 'error',
      confirmButtonColor: '#4F46E5'
    });
  } finally {
    loading.value = false;
  }
};

const approveFranchise = async () => {
  if (!form.value.region_id) {
    Swal.fire({
      title: 'Region Required',
      text: 'Please assign a region before approving.',
      icon: 'warning',
      confirmButtonColor: '#4F46E5'
    });
    return;
  }
  loading.value = true;
  try {
    await axios.post(`/api/franchises/${editingFranchise.value.id}/approve`, {
      region_id: form.value.region_id
    });
    Swal.fire({
      title: 'Approved!',
      text: 'Franchise approved! Login credentials have been sent.',
      icon: 'success',
      confirmButtonColor: '#4F46E5'
    });
    await fetchData();
    closeModal();
  } catch (error) {
    console.error('Error approving franchise:', error);
    Swal.fire({
      title: 'Error!',
      text: error.response?.data?.message || 'Failed to approve franchise',
      icon: 'error',
      confirmButtonColor: '#4F46E5'
    });
  } finally {
    loading.value = false;
  }
};

const quickApproveFranchise = async () => {
  if (!quickApproveRegionId.value) {
    Swal.fire({
      title: 'Region Required',
      text: 'Please assign a region before approving.',
      icon: 'warning',
      confirmButtonColor: '#4F46E5'
    });
    return;
  }
  loading.value = true;
  try {
    await axios.post(`/api/franchises/${viewingFranchise.value.id}/approve`, {
      region_id: quickApproveRegionId.value
    });
    Swal.fire({
      title: 'Approved!',
      text: 'Franchise approved! Login credentials have been sent.',
      icon: 'success',
      confirmButtonColor: '#4F46E5'
    });
    await fetchData();
    closeViewPanel();
  } catch (error) {
    console.error('Error approving franchise:', error);
    Swal.fire({
      title: 'Error!',
      text: error.response?.data?.message || 'Failed to approve franchise',
      icon: 'error',
      confirmButtonColor: '#4F46E5'
    });
  } finally {
    loading.value = false;
  }
};

const getNextStageName = (currentStatus) => {
  const currentIndex = kanbanColumns.indexOf(currentStatus);
  if (currentIndex >= 0 && currentIndex < kanbanColumns.length - 1) {
    return kanbanColumns[currentIndex + 1];
  }
  return 'Completed';
};

const moveToNextStage = async () => {
  const nextStage = getNextStageName(viewingFranchise.value.onboarding_status);
  if (nextStage === 'Completed') return;

  const result = await Swal.fire({
    title: 'Advance Pipeline',
    text: `Are you sure you want to move this franchise to ${nextStage}?`,
    icon: 'question',
    showCancelButton: true,
    confirmButtonColor: '#4F46E5',
    cancelButtonColor: '#94a3b8',
    confirmButtonText: 'Yes, move them!'
  });

  if (result.isConfirmed) {
    loading.value = true;
    try {
      const payload = { ...viewingFranchise.value, onboarding_status: nextStage };
      if (nextStage === 'Active') {
        payload.is_active = true;
      }
      await axios.put(`/api/franchises/${viewingFranchise.value.id}`, payload);
      await fetchData();
      closeViewPanel();
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: `Moved to ${nextStage}`,
        showConfirmButton: false,
        timer: 3000
      });
    } catch (error) {
      console.error('Error advancing pipeline:', error);
      Swal.fire({
        title: 'Error!',
        text: 'Failed to advance pipeline.',
        icon: 'error',
        confirmButtonColor: '#4F46E5'
      });
    } finally {
      loading.value = false;
    }
  }
};

const deleteFranchise = async (id) => {
  const result = await Swal.fire({
    title: 'Delete Franchise',
    text: "You won't be able to revert this!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#94a3b8',
    confirmButtonText: 'Yes, delete it!'
  });

  if (result.isConfirmed) {
    try {
      await axios.delete(`/api/franchises/${id}`);
      await fetchData();
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: 'Franchise deleted successfully',
        showConfirmButton: false,
        timer: 3000
      });
    } catch (error) {
      console.error('Error deleting franchise:', error);
      Swal.fire({
        title: 'Error!',
        text: 'Failed to delete franchise',
        icon: 'error',
        confirmButtonColor: '#4F46E5'
      });
    }
  }
};

onMounted(() => {
  fetchData();
});
</script>
