<?php
/**
 * Template Name: Packages
 */
get_header();
?>

<style>
.package-content {
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.4s ease-in-out;
}

.package-content.expanded {
  max-height: 2000px;
}

.read-more-btn {
  transition: transform 0.3s ease;
}

.read-more-btn.rotated {
  transform: rotate(180deg);
}

/* ✅ Apply same font family to all paragraphs and strong text */
p,
p strong,
ul,
ul li,
ul li strong {
  font-family: 'Nunito Sans', sans-serif !important;
  font-weight: 400;
  color: #374151; /* same gray tone as text-gray-700 */
  line-height: 1.75;
}

/* Optional: make <strong> text bold but keep same font */
p strong,
ul li strong {
  font-weight: 600 !important;
}
</style>

<div class="min-h-screen bg-white">
  <!-- Hero Section -->
  <section class="relative h-40 md:h-96 bg-[#25765F] overflow-hidden">
    <div class="absolute inset-0 flex items-center justify-center">
      <div class="relative z-10 text-center">
        <h2 class="text-4xl sm:text-5xl lg:text-6xl font-medium font-['Outfit'] text-white">Our Packages</h2>
      </div>
    </div>
    <div class="absolute right-0 top-0 w-full h-full opacity-20">
      <img class="w-full h-full object-contain" src="https://theeatwellplate.in/wp-content/uploads/2025/11/fcc410bd-3355-435c-bc0d-19b04d868a09_removalai_preview-2.png" alt="Background pattern" />
    </div>
  </section>

  <!-- Main Content -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
    
    <!-- Intro Section -->
    <section class="text-center mb-20">
      <p class="max-w-4xl mx-auto text-2xl sm:text-3xl lg:text-4xl font-normal font-['Outfit']">
        Choose a plan that fits your journey. Whether you're looking for a quick reset or a complete transformation, we're here to support you every step of the way.
      </p>
    </section>

    <!-- Packages Grid -->
    <section class="max-w-[1384px] mx-auto mb-10">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        
        <!-- Package 1: The Reboot Plan -->
        <div class="bg-white rounded-[30px] border-4 border-black p-6 shadow-[0px_12px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[0px_16px_0px_0px_rgba(0,0,0,1.00)] transition-all duration-300 flex flex-col">
          <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-teal-700" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
            </svg>
          </div>
          
          <h3 class="text-3xl font-medium font-['Outfit'] text-teal-700 mb-2">The Reboot Plan</h3>
          <p class="text-base font-normal font-['Outfit'] text-gray-600 mb-4">2-Week Program</p>
          
          <p class="text-lg font-medium font-['Outfit'] mb-4 text-gray-700">
            Perfect for a quick reset & kickstart to healthy eating
          </p>
          
          <div class="mb-4">
            <p class="text-4xl font-bold font-['Outfit'] text-teal-700">₹4,000</p>
          </div>
          
          <!-- Preview items (first 3) -->
          <ul class="space-y-2 mb-4">
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Brief body assessment (weight, BCA, goals)</span>
            </li>
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Discussion of lifestyle, food habits & preferences</span>
            </li>
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Setting short-term health goals</span>
            </li>
          </ul>
          
          <!-- Hidden content -->
          <div class="package-content" data-package="1">
            <ul class="space-y-2 mb-4">
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">14-days customized diet plan based on goals</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Easy-to-follow meal options using local foods</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Mid-week check-in for progress and adjustments</span>
              </li>
                 <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Suggestions for continuing with a longer plan</span>
              </li>
            </ul>
          </div>
          
          <div class="mt-auto pt-4 space-y-3">
            <button onclick="toggleReadMore(1)" class="w-full text-teal-700 hover:text-teal-800 font-medium font-['Outfit'] text-sm flex items-center justify-center gap-2 transition-colors duration-300">
              <span class="read-more-text">Read More</span>
              <svg class="w-4 h-4 read-more-btn" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
              </svg>
            </button>
            <a href="/product/the-reboot-plan/">
            <button class="w-full bg-teal-700 hover:bg-teal-800 text-white px-6 py-3 rounded-full text-base font-medium font-['Outfit'] transition-colors duration-300 shadow-lg hover:shadow-xl">
              Get Started
            </button></a>
          </div>
        </div>


        <!-- Package 2: The Progress Plan -->
        <div class="bg-white rounded-[30px] border-4 border-black p-6 shadow-[0px_12px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[0px_16px_0px_0px_rgba(0,0,0,1.00)] transition-all duration-300 flex flex-col">
          <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-teal-700" fill="currentColor" viewBox="0 0 20 20">
              <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path>
            </svg>
          </div>
          
          <h3 class="text-3xl font-medium font-['Outfit'] text-teal-700 mb-2">The Progress Plan</h3>
          <p class="text-base font-normal font-['Outfit'] text-gray-600 mb-4">3-Month Package</p>
          
          <p class="text-lg font-medium font-['Outfit'] mb-4 text-gray-700">
            Best for short-term goals & visible progress
          </p>
          
          <div class="mb-4">
            <p class="text-4xl font-bold font-['Outfit'] text-teal-700">₹26,000</p>
          </div>
          
          <!-- Preview items (first 3) -->
          <ul class="space-y-2 mb-4">
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Initial detailed consultation & body composition analysis</span>
            </li>
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Customized diet plan (everyday a new diet plan)</span>
            </li>
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Weekly follow-ups (online or in-person)</span>
            </li>
          </ul>
          
          <!-- Hidden content -->
          <div class="package-content" data-package="2">
            <ul class="space-y-2 mb-4">
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Progress tracking: weight, inch loss, energy levels</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Recipe guides & healthy swaps</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Supplement/nutrient advice (if required)</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Lifestyle guidance (sleep, stress, hydration, activity)</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">WhatsApp and email support</span>
              </li>
            </ul>
          </div>
          
          <div class="mt-auto pt-4 space-y-3">
            <button onclick="toggleReadMore(2)" class="w-full text-teal-700 hover:text-teal-800 font-medium font-['Outfit'] text-sm flex items-center justify-center gap-2 transition-colors duration-300">
              <span class="read-more-text">Read More</span>
              <svg class="w-4 h-4 read-more-btn" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
              </svg>
            </button>
            <a href="/product/the-progress-plan">
            <button class="w-full bg-teal-700 hover:bg-teal-800 text-white px-6 py-3 rounded-full text-base font-medium font-['Outfit'] transition-colors duration-300 shadow-lg hover:shadow-xl">
              Get Started
            </button> </a>
          </div>
        </div>

          <!-- Package 3: The Balance Plan (Recommended) -->
        <div class="bg-gradient-to-br from-rose-100 to-rose-50 rounded-[30px] border-4 border-teal-700 p-6 shadow-[0px_16px_0px_0px_rgba(37,118,95,1.00)] hover:shadow-[0px_20px_0px_0px_rgba(37,118,95,1.00)] transition-all duration-300 flex flex-col relative">
          <div class="absolute -top-3 right-4 bg-teal-700 text-white px-4 py-1 rounded-full text-xs font-bold font-['Outfit'] shadow-lg">
            RECOMMENDED
          </div>
          
          <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-4 shadow-md">
            <svg class="w-8 h-8 text-teal-700" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path>
            </svg>
          </div>
          
          <h3 class="text-3xl font-medium font-['Outfit'] text-teal-700 mb-2">The Balance Plan</h3>
          <p class="text-base font-normal font-['Outfit'] text-gray-600 mb-4">4-Month Package</p>
          
          <p class="text-lg font-medium font-['Outfit'] mb-4 text-gray-700">
            For extended support & building healthy habits
          </p>
          
          <div class="mb-4">
            <p class="text-4xl font-bold font-['Outfit'] text-teal-700">₹28,000</p>
          </div>
          
          <!-- Preview items (first 3) -->
          <ul class="space-y-2 mb-4">
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Comprehensive health assessment + diet history review</span>
            </li>
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Personalized diet chart</span>
            </li>
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Bi-weekly follow-ups</span>
            </li>
          </ul>
          
          <!-- Hidden content -->
          <div class="package-content" data-package="3">
            <ul class="space-y-2 mb-4">
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Monthly Body Composition analysis to measure progress</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Festive/holiday diet adjustments</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Meal prep strategies</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Supplement guidance & lifestyle coaching</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Emotional eating & motivation counseling (if required)</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">WhatsApp and email support</span>
              </li>
            </ul>
          </div>
          <div class="mt-auto pt-4 space-y-3">
            <button onclick="toggleReadMore(3)" class="w-full text-teal-700 hover:text-teal-800 font-medium font-['Outfit'] text-sm flex items-center justify-center gap-2 transition-colors duration-300">
              <span class="read-more-text">Read More</span>
              <svg class="w-4 h-4 read-more-btn" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
              </svg>
            </button>
            <a href="/product/the-balance-plan/">
            <button class="w-full bg-teal-700 hover:bg-teal-800 text-white px-6 py-3 rounded-full text-base font-medium font-['Outfit'] transition-colors duration-300 shadow-lg hover:shadow-xl">
              Get Started
            </button>
            </a>
          </div>
        </div>
</div>
</section>

         <section class="max-w-[1384px] mx-auto ">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8 justify-center" >
        <!-- Package 4: The Evolve Plan -->
        <div class="bg-white rounded-[30px] border-4 border-black p-6 shadow-[0px_12px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[0px_16px_0px_0px_rgba(0,0,0,1.00)] transition-all duration-300 flex flex-col">
          <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-teal-700" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path>
            </svg>
          </div>
          
          <h3 class="text-3xl font-medium font-['Outfit'] text-teal-700 mb-2">The Evolve Plan</h3>
          <p class="text-base font-normal font-['Outfit'] text-gray-600 mb-4">6-Month Package</p>
          
          <p class="text-lg font-medium font-['Outfit'] mb-4 text-gray-700">
            For consistent results & sustainable transformation
          </p>
          
          <div class="mb-4">
            <p class="text-4xl font-bold font-['Outfit'] text-teal-700">₹37,000</p>
          </div>
          
          <!-- Preview items (first 3) -->
          <ul class="space-y-2 mb-4">
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Complete health analysis + lab test recommendations</span>
            </li>
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Advanced personalized diet plan (PCOS, diabetes, thyroid, weight loss, etc.)</span>
            </li>
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Bi-weekly follow-ups + monthly progress reviews</span>
            </li>
          </ul>
          
          <!-- Hidden content -->
          <div class="package-content" data-package="4">
            <ul class="space-y-2 mb-4">
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Seasonal/festive diet modifications</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Customized recipe collections & prep guides</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Habit-building sessions (portion control, mindful eating)</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Counseling for stress/emotional eating</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Integration of fitness/exercise guidance</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Guidance for Maintenance diet planning towards the end</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Prompt WhatsApp and email support</span>
              </li>
            </ul>
          </div>
          
          <div class="mt-auto pt-4 space-y-3">
            <button onclick="toggleReadMore(4)" class="w-full text-teal-700 hover:text-teal-800 font-medium font-['Outfit'] text-sm flex items-center justify-center gap-2 transition-colors duration-300">
              <span class="read-more-text">Read More</span>
              <svg class="w-4 h-4 read-more-btn" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
              </svg>
            </button>
             <a href="/product/the-evolve-plan/">
            <button class="w-full bg-teal-700 hover:bg-teal-800 text-white px-6 py-3 rounded-full text-base font-medium font-['Outfit'] transition-colors duration-300 shadow-lg hover:shadow-xl">
              Get Started
            </button>
            </a>
          </div>
        </div>

        <!-- Package 5: The Transformation Plan -->
        <div class="bg-white rounded-[30px] border-4 border-black p-6 shadow-[0px_12px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[0px_16px_0px_0px_rgba(0,0,0,1.00)] transition-all duration-300 flex flex-col md:col-span-2 lg:col-span-1">
          <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-teal-700" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
            </svg>
          </div>
          
          <h3 class="text-3xl font-medium font-['Outfit'] text-teal-700 mb-2">The Transformation Plan</h3>
          <p class="text-base font-normal font-['Outfit'] text-gray-600 mb-4">12-Month Package</p>
          
          <p class="text-lg font-medium font-['Outfit'] mb-4 text-gray-700">
            For lifestyle change, disease management & long-term success
          </p>
          
          <div class="mb-4">
            <p class="text-4xl font-bold font-['Outfit'] text-teal-700">₹67,000</p>
          </div>
          
          <!-- Preview items (first 3) -->
          <ul class="space-y-2 mb-4">
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Full health history evaluation + lab test recommendations</span>
            </li>
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Highly personalized & evolving diet plans (updated every 2–3 weeks)</span>
            </li>
            <li class="flex items-start gap-2">
              <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
              <span class="text-base font-normal font-['Outfit']">Weekly/bi-weekly follow-ups with detailed monthly reports</span>
            </li>
          </ul>
          
          <!-- Hidden content -->
          <div class="package-content" data-package="5">
            <ul class="space-y-2 mb-4">
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Annual transformation roadmap with milestones</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Seasonal, festive & travel diet adjustments</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Specialized diet support (thyroid, diabetes, PCOS, cholesterol, post-pregnancy, etc.)</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Recipe libraries, grocery plans & workshops/webinars</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Behavioral & emotional eating counseling</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">Integration with fitness routines (collaboration with trainers if possible)</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">End-of-program maintenance & lifestyle plan</span>
              </li>
              <li class="flex items-start gap-2">
                <svg class="w-5 h-5 text-teal-700 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-base font-normal font-['Outfit']">24/7 priority support</span>
              </li>
            </ul>
          </div>
          
          <div class="mt-auto pt-4 space-y-3">
            <button onclick="toggleReadMore(5)" class="w-full text-teal-700 hover:text-teal-800 font-medium font-['Outfit'] text-sm flex items-center justify-center gap-2 transition-colors duration-300">
              <span class="read-more-text">Read More</span>
              <svg class="w-4 h-4 read-more-btn" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
              </svg>
            </button>
             <a href="/product/the-transformation-plan/">
            <button class="w-full bg-teal-700 hover:bg-teal-800 text-white px-6 py-3 rounded-full text-base font-medium font-['Outfit'] transition-colors duration-300 shadow-lg hover:shadow-xl">
              Get Started
            </button>
            </a>
          </div>
        </div>      
      </div>
    </section>

 <!-- Add-ons Section -->
    <section class="max-w-[1384px] mx-auto mb-32 mt-32">
      <div class="text-center mb-12">
        <h2 class="text-4xl lg:text-6xl font-medium font-['Outfit'] text-teal-700 mb-4">Add-ons</h2>
        <p class="text-xl font-normal font-['Outfit'] text-gray-600">Available for any package</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Add-on 1 -->
        <div class="bg-rose-100 rounded-[20px] border-2 border-black p-8 shadow-[0px_8px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[0px_12px_0px_0px_rgba(0,0,0,1.00)] transition-all duration-300">
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 bg-teal-700 rounded-full flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-2xl font-medium font-['Outfit'] text-teal-700 mb-2">Family Diet Planning</h3>
              <p class="text-lg font-normal font-['Outfit'] text-gray-700">Customized diet plans for your entire family's nutritional needs</p>
            </div>
          </div>
        </div>

        <!-- Add-on 2 -->
        <div class="bg-rose-100 rounded-[20px] border-2 border-black p-8 shadow-[0px_8px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[0px_12px_0px_0px_rgba(0,0,0,1.00)] transition-all duration-300">
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 bg-teal-700 rounded-full flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 000 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-2xl font-medium font-['Outfit'] text-teal-700 mb-2">Detox/Cleanse Diets</h3>
              <p class="text-lg font-normal font-['Outfit'] text-gray-700">Specialized cleansing programs to reset and rejuvenate your body</p>
            </div>
          </div>
        </div>

        <!-- Add-on 3 -->
        <div class="bg-rose-100 rounded-[20px] border-2 border-black p-8 shadow-[0px_8px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[0px_12px_0px_0px_rgba(0,0,0,1.00)] transition-all duration-300">
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 bg-teal-700 rounded-full flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2 6a2 2 0 012-2h12a2 2 0 012 2v2a2 2 0 100 4v2a2 2 0 01-2 2H4a2 2 0 01-2-2v-2a2 2 0 100-4V6z"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-2xl font-medium font-['Outfit'] text-teal-700 mb-2">Travel/Festival Meal Plans</h3>
              <p class="text-lg font-normal font-['Outfit'] text-gray-700">Stay on track during holidays, festivals, and travels</p>
            </div>
          </div>
        </div>

        <!-- Add-on 4 -->
        <div class="bg-rose-100 rounded-[20px] border-2 border-black p-8 shadow-[0px_8px_0px_0px_rgba(0,0,0,1.00)] hover:shadow-[0px_12px_0px_0px_rgba(0,0,0,1.00)] transition-all duration-300">
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 bg-teal-700 rounded-full flex items-center justify-center flex-shrink-0">
              <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 0l-2 2a1 1 0 101.414 1.414L8 10.414l1.293 1.293a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-2xl font-medium font-['Outfit'] text-teal-700 mb-2">Special Condition-Specific Diet Support</h3>
              <p class="text-lg font-normal font-['Outfit'] text-gray-700">Targeted nutrition plans for specific health conditions</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-rose-200/50 rounded-[30px] max-w-[1384px] mx-auto">
      <div class="max-w-4xl mx-auto px-8 text-center">
        <h2 class="text-4xl lg:text-5xl font-medium font-['Outfit'] text-teal-700 mb-6">
          Not sure which package is right for you?
        </h2>
        <p class="text-xl font-normal font-['Outfit'] text-gray-700 mb-8">
          We'd love to learn more about you and your unique needs. Schedule a free consultation and let's find the perfect plan together.
        </p>
        <a href="https://wa.link/3zfxlk" target="_blank" rel="noopener noreferrer">
        <button class="bg-teal-700 hover:bg-teal-800 text-white px-12 py-5 rounded-full text-xl font-medium font-['Outfit'] transition-colors duration-300 shadow-lg hover:shadow-xl">
          Book Free Consultation
        </button>
        </a>
      </div>
    </section>
    
    
    <!---- footer content --->
        <?php
        global $post;
        if (!empty($post->post_content)) :
        ?>
        <section class="py-10 md:py-20">
            <div class="max-w-[1384px] mx-auto px-4 md:px-8 lg:px-16">
                
                <div class="bg-rose-100 rounded-lg p-8 lg:p-10 shadow-[0px_14px_0px_0px_rgba(0,0,0,1.00)] border border-black flex flex-col h-full max-h-[400px] overflow-y-auto >
                    <?php the_content(); ?>
                </div>
        
            </div>
        </section>
        <?php endif; ?>

  </main>

</div>


<script>
function toggleReadMore(packageId) {
  const content = document.querySelector(`.package-content[data-package="${packageId}"]`);
  const button = document.querySelector(`button[onclick="toggleReadMore(${packageId})"]`);
  const arrow = button.querySelector(".read-more-btn");
  const text = button.querySelector(".read-more-text");

  if (content.classList.contains("expanded")) {
    content.classList.remove("expanded");
    arrow.classList.remove("rotated");
    text.textContent = "Read More";
  } else {
    // Collapse all others
    document.querySelectorAll(".package-content").forEach((el) => el.classList.remove("expanded"));
    document.querySelectorAll(".read-more-btn").forEach((el) => el.classList.remove("rotated"));
    document.querySelectorAll(".read-more-text").forEach((el) => (el.textContent = "Read More"));

    // Expand this one
    content.classList.add("expanded");
    arrow.classList.add("rotated");
    text.textContent = "Read Less";
  }
}
</script>

<?php get_footer(); ?>


