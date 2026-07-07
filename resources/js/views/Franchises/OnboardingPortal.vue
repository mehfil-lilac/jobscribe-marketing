<template>
  <div class="max-w-4xl mx-auto py-10">
    <div class="bg-white rounded-[24px] shadow-sm border border-slate-100 overflow-hidden">
      <div class="px-8 py-10 border-b border-slate-100 bg-[#EEEDFE]/30 text-center">
        <h1 class="text-3xl font-bold text-slate-900 mb-3">Welcome to Your Partner Portal</h1>
        <p class="text-slate-500 max-w-xl mx-auto">Complete the following steps to fully activate your franchise account and start receiving leads.</p>
      </div>
      
      <div class="p-8 space-y-8">
        <!-- Step 1: Agreement -->
        <div class="flex gap-6" :class="{ 'opacity-50': user.franchise.onboarding_status !== 'Agreement Pending' && user.franchise.onboarding_status !== 'Agreement Signed' }">
          <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg"
               :class="user.franchise.onboarding_status === 'Agreement Pending' ? 'bg-[#4F46E5] text-white' : 'bg-emerald-100 text-emerald-600'">
            <span v-if="user.franchise.onboarding_status === 'Agreement Pending'">1</span>
            <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
          </div>
          <div class="flex-1">
            <h3 class="text-xl font-bold text-slate-800 mb-2">Upload Signed Agreement</h3>
            <p class="text-slate-500 mb-4">Please read the Terms and Conditions, download the blank agreement, and upload your signed copy.</p>
            
            <div v-if="user.franchise.onboarding_status === 'Agreement Pending'">
              <!-- Terms and conditions -->
              <div class="mb-4">
                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 h-48 overflow-y-auto text-sm text-slate-700 prose prose-sm max-w-none" v-html="termsAndConditions"></div>
              </div>
              
              <div class="mb-6 flex items-center gap-2">
                <input type="checkbox" id="terms" v-model="acceptedTerms" class="w-4 h-4 text-[#4F46E5] rounded border-slate-300 focus:ring-[#4F46E5]">
                <label for="terms" class="text-[14px] font-medium text-slate-700">I have read and agree to the Terms and Conditions</label>
              </div>

              <!-- Document Download & Upload -->
              <div v-if="acceptedTerms" class="p-5 bg-indigo-50 border border-indigo-100 rounded-[14px] space-y-4">
                <div v-if="blankAgreementPdf" class="flex items-center justify-between p-4 bg-white rounded-lg border border-indigo-100">
                  <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <div>
                      <p class="text-[14px] font-bold text-slate-800">Master Franchise Agreement</p>
                      <p class="text-[12px] text-slate-500">Download and sign this document</p>
                    </div>
                  </div>
                  <a :href="blankAgreementPdf" target="_blank" download class="px-4 py-2 text-[13px] font-medium text-[#4F46E5] bg-[#4F46E5]/10 rounded-lg hover:bg-[#4F46E5]/20 transition-colors">Download PDF</a>
                </div>

                <div>
                  <label class="block text-[13px] font-bold text-slate-700 mb-2">Upload your signed copy</label>
                  <div class="flex items-center gap-3">
                    <input type="file" ref="fileInput" @change="handleFileUpload" accept=".pdf,.doc,.docx,.jpg,.png" class="block w-full text-[14px] text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-[10px] file:border-0 file:text-[14px] file:font-semibold file:bg-white file:border file:border-slate-200 file:text-slate-700 hover:file:bg-slate-50 cursor-pointer bg-white rounded-[10px] border border-slate-200">
                    <button @click="submitAgreement" :disabled="!file || loading" class="shrink-0 px-6 py-2.5 bg-[#4F46E5] text-white rounded-[10px] font-medium hover:bg-[#4338ca] disabled:opacity-50 transition-colors flex items-center gap-2">
                      <svg v-if="loading" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                      {{ loading ? 'Uploading...' : 'Submit Agreement' }}
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <div v-else class="text-sm font-medium text-emerald-600 bg-emerald-50 px-4 py-2.5 rounded-lg inline-flex items-center gap-2 border border-emerald-100">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
              Agreement Submitted Successfully
            </div>
          </div>
        </div>

        <!-- Step 2: Training -->
        <div class="flex gap-6" :class="{ 'opacity-50': user.franchise.onboarding_status !== 'Training' }">
          <div class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg"
               :class="user.franchise.onboarding_status === 'Training' ? 'bg-[#4F46E5] text-white' : (['Agreement Pending', 'Agreement Signed'].includes(user.franchise.onboarding_status) ? 'bg-slate-100 text-slate-400' : 'bg-emerald-100 text-emerald-600')">
            <span v-if="['Agreement Pending', 'Agreement Signed', 'Training'].includes(user.franchise.onboarding_status)">2</span>
            <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
          </div>
          <div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Partner Training</h3>
            <p class="text-slate-500 mb-4">Once your agreement is verified, our team will move you to the training phase. Please complete the mandatory training modules.</p>
            <div v-if="user.franchise.onboarding_status === 'Training'" class="flex gap-3">
              <button @click="completeTraining" class="px-6 py-2.5 bg-[#4F46E5] text-white rounded-lg font-medium hover:bg-[#4338ca] transition-colors">Mark Training as Completed</button>
            </div>
            <div v-else-if="!['Agreement Pending', 'Agreement Signed'].includes(user.franchise.onboarding_status)" class="text-sm font-medium text-emerald-600 bg-emerald-50 px-4 py-2.5 rounded-lg inline-flex items-center gap-2 border border-emerald-100">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
              Training Completed
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Swal from 'sweetalert2';

const props = defineProps({
  user: Object
});

const emit = defineEmits(['userUpdated']);

const termsAndConditions = ref('');
const blankAgreementPdf = ref('');
const acceptedTerms = ref(false);
const file = ref(null);
const fileInput = ref(null);
const loading = ref(false);

const loadSettings = async () => {
  try {
    const { data } = await axios.get('/api/system-settings');
    termsAndConditions.value = data.franchise_terms_and_conditions || 'No Terms and Conditions provided.';
    blankAgreementPdf.value = data.franchise_blank_agreement_pdf || '';
  } catch (error) {
    console.error('Failed to load settings', error);
  }
};

const handleFileUpload = (e) => {
  file.value = e.target.files[0];
};

const submitAgreement = async () => {
  if (!file.value) return;
  loading.value = true;
  
  try {
    const formData = new FormData();
    formData.append('agreement_document_file', file.value);
    
    await axios.post('/api/franchise-onboarding/agreement', formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    });
    Swal.fire({
      title: 'Success!',
      text: 'Agreement submitted successfully!',
      icon: 'success',
      confirmButtonColor: '#4F46E5'
    });
    emit('userUpdated');
  } catch (error) {
    Swal.fire({
      title: 'Error!',
      text: error.response?.data?.message || 'Failed to submit agreement.',
      icon: 'error',
      confirmButtonColor: '#4F46E5'
    });
  } finally {
    loading.value = false;
  }
};

const completeTraining = async () => {
  try {
    await axios.post('/api/franchise-onboarding/training');
    Swal.fire({
      title: 'Congratulations!',
      text: 'Training marked as completed! Your account is now Active.',
      icon: 'success',
      confirmButtonColor: '#4F46E5'
    });
    emit('userUpdated');
  } catch (error) {
    Swal.fire({
      title: 'Error!',
      text: 'Failed to complete training.',
      icon: 'error',
      confirmButtonColor: '#4F46E5'
    });
  }
};

onMounted(() => {
  loadSettings();
});
</script>
