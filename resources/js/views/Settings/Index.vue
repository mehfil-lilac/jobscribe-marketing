<template>
  <div class="space-y-6 max-w-4xl">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold text-slate-800 tracking-tight">System Settings</h1>
    </div>

    <div class="bg-white rounded-[16px] shadow-sm border border-slate-200 overflow-hidden">
      <div class="p-6">
        <h2 class="text-lg font-bold text-slate-800 mb-6">Franchise Onboarding Configuration</h2>
        
        <form @submit.prevent="saveSettings" class="space-y-6">
          
          <div>
            <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Franchise Terms and Conditions (HTML supported)</label>
            <p class="text-[12px] text-slate-500 mb-3">This text is shown to the franchise partners in their onboarding portal before they upload their signed agreement.</p>
            <textarea v-model="form.franchise_terms_and_conditions" rows="8" class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[14px] focus:outline-none focus:border-[#4F46E5] focus:ring-1 focus:ring-[#4F46E5] font-mono"></textarea>
          </div>

          <div>
            <label class="block text-[14px] font-medium text-slate-700 mb-1.5">Master Franchise Agreement PDF</label>
            <p class="text-[12px] text-slate-500 mb-3">Upload a blank PDF copy of the agreement that franchise partners will download, sign, and re-upload.</p>
            
            <div class="flex items-center gap-4">
              <input type="file" ref="fileInput" @change="handleFileUpload" accept=".pdf" class="block w-full text-[14px] text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-[10px] file:border-0 file:text-[14px] file:font-semibold file:bg-[#4F46E5]/10 file:text-[#4F46E5] hover:file:bg-[#4F46E5]/20 cursor-pointer">
              <a v-if="existingPdfUrl" :href="existingPdfUrl" target="_blank" class="shrink-0 px-4 py-2 text-[13px] font-medium text-indigo-600 bg-indigo-50 rounded-[10px] hover:bg-indigo-100 transition-colors">
                View Current File
              </a>
            </div>
          </div>

          <div class="pt-4 border-t border-slate-100 flex justify-end">
            <button type="submit" :disabled="loading" class="px-6 py-2.5 text-[14px] font-medium text-white bg-[#4F46E5] rounded-[10px] hover:bg-[#4338ca] transition-colors disabled:opacity-70 flex items-center gap-2">
              <svg v-if="loading" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
              {{ loading ? 'Saving Changes...' : 'Save Settings' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const form = ref({
  franchise_terms_and_conditions: ''
});

const fileInput = ref(null);
const file = ref(null);
const existingPdfUrl = ref('');
const loading = ref(false);

const fetchData = async () => {
  try {
    const { data } = await axios.get('/api/system-settings');
    form.value.franchise_terms_and_conditions = data.franchise_terms_and_conditions || '';
    existingPdfUrl.value = data.franchise_blank_agreement_pdf || '';
  } catch (error) {
    console.error('Failed to load settings', error);
  }
};

const handleFileUpload = (e) => {
  file.value = e.target.files[0];
};

const saveSettings = async () => {
  loading.value = true;
  try {
    const formData = new FormData();
    formData.append('franchise_terms_and_conditions', form.value.franchise_terms_and_conditions);
    
    if (file.value) {
      formData.append('franchise_blank_agreement_pdf_file', file.value);
    }
    
    await axios.post('/api/system-settings', formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    });
    
    alert('Settings saved successfully!');
    await fetchData();
  } catch (error) {
    console.error('Failed to save settings', error);
    alert('Failed to save settings');
  } finally {
    loading.value = false;
  }
};

onMounted(() => {
  fetchData();
});
</script>
