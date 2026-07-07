<template>
  <section class="home-view">
    <!-- Hero Section -->
    <div class="hero">
      <div class="hero-bg-orbs">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
      </div>
      <div class="hero-content">
        <div class="hero-badge">
          <span class="badge-dot"></span>
          Marketing Platform
        </div>
        <h1 class="hero-title">
          Grow Your Career <br />
          <span class="gradient-text">With Jobscribe</span>
        </h1>
        <p class="hero-subtitle">
          Powerful marketing tools designed to connect top talent with exceptional opportunities.
          Scale your recruitment campaigns effortlessly.
        </p>
        <div class="hero-actions">
          <router-link to="/dashboard" class="btn btn-primary">
            Go to Dashboard
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </router-link>
          <a href="#features" class="btn btn-ghost">Learn More</a>
        </div>

        <!-- Stats row -->
        <div class="stats-row">
          <div class="stat-item" v-for="stat in stats" :key="stat.label">
            <div class="stat-value">{{ stat.value }}</div>
            <div class="stat-label">{{ stat.label }}</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Features -->
    <section id="features" class="features-section">
      <div class="section-header">
        <h2>Everything You Need</h2>
        <p>A complete suite of marketing tools built for modern recruitment</p>
      </div>
      <div class="features-grid">
        <div class="feature-card" v-for="feature in features" :key="feature.title">
          <div class="feature-icon" :style="{ background: feature.gradient }">
            <span v-html="feature.icon"></span>
          </div>
          <h3>{{ feature.title }}</h3>
          <p>{{ feature.description }}</p>
        </div>
      </div>
    </section>
  </section>
</template>

<script setup>
const stats = [
  { value: '10K+', label: 'Job Listings' },
  { value: '95%', label: 'Match Rate' },
  { value: '500+', label: 'Companies' },
  { value: '24/7', label: 'Support' },
];

const features = [
  {
    title: 'Smart Campaigns',
    description: 'AI-powered job marketing campaigns that reach the right candidates at the right time.',
    icon: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>',
    gradient: 'linear-gradient(135deg, #667eea, #764ba2)',
  },
  {
    title: 'Analytics Dashboard',
    description: 'Real-time insights into your job posting performance and candidate engagement metrics.',
    icon: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
    gradient: 'linear-gradient(135deg, #f093fb, #f5576c)',
  },
  {
    title: 'Candidate Tracking',
    description: 'Streamline your hiring pipeline with advanced applicant tracking and automation.',
    icon: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    gradient: 'linear-gradient(135deg, #4facfe, #00f2fe)',
  },
  {
    title: 'Email Marketing',
    description: 'Automated email sequences to nurture candidates and keep them engaged throughout the process.',
    icon: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
    gradient: 'linear-gradient(135deg, #43e97b, #38f9d7)',
  },
  {
    title: 'SEO Optimization',
    description: 'Boost your job posting visibility with built-in SEO tools and structured data markup.',
    icon: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
    gradient: 'linear-gradient(135deg, #fa709a, #fee140)',
  },
  {
    title: 'Social Integration',
    description: 'One-click sharing to LinkedIn, Twitter, and other platforms to maximize your reach.',
    icon: '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>',
    gradient: 'linear-gradient(135deg, #a18cd1, #fbc2eb)',
  },
];
</script>
