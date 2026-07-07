<template>
  <div class="min-h-screen flex items-center justify-center bg-[#F8FAFC] relative overflow-hidden">
    <!-- Background Decorators -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0 pointer-events-none">
      <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] bg-[#6366F1]/10 blur-[120px] rounded-full"></div>
      <div class="absolute top-[60%] -right-[10%] w-[60%] h-[60%] bg-[#6366F1]/10 blur-[140px] rounded-full"></div>
    </div>

    <!-- Login Card -->
    <div class="relative z-10 w-full max-w-[480px] p-6 sm:p-10 animate-slide-up">
      <div class="bg-white rounded-[24px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 p-8">
        
        <!-- Logo / Branding -->
        <div class="flex items-center justify-center mb-8 gap-3">
          <img src="/logo.svg" alt="JobScribe Logo" class="h-10">
          <h1 class="text-2xl font-bold text-slate-800 tracking-tight leading-tight text-left">Jobscribe<br><span class="text-[#4F46E5] text-[15px]">Marketing CRM</span></h1>
        </div>

        <div class="text-center mb-8">
          <h2 class="text-xl font-semibold text-slate-900 mb-2">Welcome back</h2>
          <p class="text-[15px] text-slate-500">Sign in to manage your business operations.</p>
        </div>

        <div v-if="errorMessage" class="mb-6 p-4 bg-rose-50 border border-rose-100 rounded-lg text-rose-600 text-[14px] text-center">
          {{ errorMessage }}
        </div>

        <form @submit.prevent="handleLogin" class="space-y-5">
          <!-- Email Field -->
          <div>
            <label class="block text-[14px] font-medium text-slate-700 mb-1.5" for="email">Email Address</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                </svg>
              </div>
              <input 
                id="email" 
                type="email" 
                v-model="form.email"
                required
                class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[15px] text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5] transition-colors"
                placeholder="admin@jobscribe.in"
              >
            </div>
          </div>

          <!-- Password Field -->
          <div>
            <div class="flex items-center justify-between mb-1.5">
              <label class="block text-[14px] font-medium text-slate-700" for="password">Password</label>
              <a href="#" class="text-[13px] font-medium text-[#4F46E5] hover:text-[#6366F1]">Forgot password?</a>
            </div>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </div>
              <input 
                id="password" 
                type="password" 
                v-model="form.password"
                required
                class="block w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-[12px] text-[15px] text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4F46E5]/20 focus:border-[#4F46E5] transition-colors"
                placeholder="••••••••"
              >
            </div>
          </div>

          <!-- Remember Me -->
          <div class="flex items-center">
            <input 
              id="remember" 
              type="checkbox" 
              v-model="form.remember"
              class="h-4 w-4 text-[#4F46E5] focus:ring-[#4F46E5] border-slate-300 rounded-[4px] cursor-pointer"
            >
            <label for="remember" class="ml-2 block text-[14px] text-slate-600 cursor-pointer">
              Keep me signed in
            </label>
          </div>

          <!-- Submit Button -->
          <button 
            type="submit" 
            :disabled="isLoading"
            class="w-full flex justify-center items-center py-3.5 px-4 border border-transparent rounded-[14px] shadow-sm text-[15px] font-semibold text-white bg-[#4F46E5] hover:bg-[#6366F1] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#4F46E5] transition-all disabled:opacity-70 disabled:cursor-not-allowed group"
          >
            <span v-if="isLoading">Signing in...</span>
            <span v-else class="flex items-center">
              Sign In to Dashboard
              <svg class="ml-2 w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
              </svg>
            </span>
          </button>
        </form>
      </div>
      
      <p class="text-center text-[13px] text-slate-500 mt-6">
        &copy; 2026 JobScribe Internal CRM. All rights reserved.
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const isLoading = ref(false);
const errorMessage = ref('');

const form = ref({
  email: '',
  password: '',
  remember: false
});

const handleLogin = async () => {
  isLoading.value = true;
  errorMessage.value = '';
  try {
    const response = await axios.post('/api/login', form.value);
    localStorage.setItem('user', JSON.stringify(response.data.user));
    router.push('/dashboard');
  } catch (error) {
    if (error.response && error.response.status === 401) {
      errorMessage.value = error.response.data.message;
    } else {
      errorMessage.value = 'An error occurred during login. Please try again.';
    }
  } finally {
    isLoading.value = false;
  }
};
</script>
