<?php
/**
 * Template Name: Online Diet Consultation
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
<div class="bg-white">

<!-- ================= HERO ================= -->
<!-- <section class="relative py-28 bg-[#25765F] text-center">
  <div class="max-w-5xl mx-auto px-6">
    <h1 class="text-white text-4xl md:text-6xl font-medium font-['Outfit'] mb-6">
      Online Diet Consultation
    </h1>
    <p class="text-white/90 text-xl md:text-2xl font-['Outfit']">
      Expert nutrition support — wherever you are
    </p>
  </div>
</section> -->

  <!-- Hero Section -->
  <section class="relative h-40 md:h-96 bg-[#25765F] overflow-hidden">
    <div class="absolute inset-0 flex items-center justify-center">
      <div class="relative z-10 text-center">
        <h2 class="text-4xl sm:text-5xl lg:text-6xl font-medium font-['Outfit'] text-white">Online Diet Consultation</h2>
      </div>
    </div>
    <div class="absolute right-0 top-0 w-full h-full opacity-20">
      <img class="w-full h-full object-contain" src="https://theeatwellplate.in/wp-content/uploads/2025/11/fcc410bd-3355-435c-bc0d-19b04d868a09_removalai_preview-2.png" alt="Background pattern" />
    </div>
  </section>

<!-- ================= INTRO ================= -->
<section class="py-24">
  <div class="max-w-4xl mx-auto px-6 text-center">
    <p class="text-2xl md:text-3xl font-normal font-['Outfit'] leading-relaxed">
      The Eatwell Plate’s online diet consultation brings our 12+ Years of  nutrition
      expertise to your home. Same care, same commitment — without clinic visits.
    </p>
  </div>
</section>

<!-- ================= WHO IT’S FOR ================= -->
<section class="py-24 bg-stone-100">
  <div class="max-w-[1384px] mx-auto px-6">
    <h2 class="text-center text-4xl md:text-6xl font-medium font-['Outfit'] text-teal-700 mb-16">
      Who is this for?
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
      <?php
      $audience = [
        'Overseas Clients',
        'Working Professionals',
        'Elderly Individuals',
        'Differently-abled Clients'
      ];
      foreach ($audience as $item): ?>
        <div class="bg-white p-10 rounded-[30px] border-4 border-black
                    shadow-[0px_12px_0px_0px_rgba(0,0,0,1)] text-center">
          <p class="text-xl font-medium font-['Outfit']"><?= esc_html($item); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= HOW IT WORKS ================= -->
<section class="py-24">
  <div class="max-w-[1384px] mx-auto px-6">
    <h2 class="text-center text-4xl md:text-6xl font-medium font-['Outfit'] text-teal-700 mb-20">
      How it works
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 max-w-5xl mx-auto">
      <?php
      $steps = [
        ['Consultation', 'Detailed discussion on health, lifestyle & goals'],
        ['Personalised Plan', 'Custom diet designed specifically for you'],
        ['Daily Support', 'WhatsApp guidance, motivation & tracking'],
        ['Weekly Reviews', 'Progress analysis & plan adjustments']
      ];
      foreach ($steps as $index => $step): ?>
        <div class="bg-white p-8 rounded-[25px] border-4 border-black
                    shadow-[0px_10px_0px_0px_rgba(0,0,0,1)]">
          <h3 class="text-2xl font-medium font-['Outfit'] mb-3">
            <?= ($index+1).'. '.$step[0]; ?>
          </h3>
          <p class="text-gray-700 text-lg"><?= $step[1]; ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= WHY ONLINE WORKS ================= -->
<section class="py-24 bg-rose-100/60">
  <div class="max-w-[1384px] mx-auto px-6">
    <h2 class="text-center text-4xl md:text-6xl font-medium font-['Outfit'] text-teal-700 mb-16">
      Why online consultation works
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
      <?php
      $benefits = [
        'No Travel Required',
        'Daily WhatsApp Support',
        'Same Expert Care',
        'Flexible Scheduling'
      ];
      foreach ($benefits as $benefit): ?>
        <div class="bg-white p-8 rounded-[25px] border-2 border-black text-center">
          <p class="text-lg font-medium font-['Outfit']"><?= esc_html($benefit); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= PACKAGES INTRO ================= -->
<section class="py-24 text-center">
  <div class="max-w-4xl mx-auto px-6">
    <h2 class="text-4xl md:text-6xl font-medium font-['Outfit'] text-teal-700 mb-6">
      Online Consultation Packages
    </h2>
    <p class="text-xl text-gray-700 font-['Outfit']">
      Choose a plan that matches your goals, lifestyle & level of support needed.
    </p>
  </div>
</section>

<!-- ================= PACKAGES (REUSE SAME UI) ================= -->
<!-- Packages Grid -->
    <section class="max-w-[1384px] mx-auto mb-6 p-4">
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
              <span class="text-base font-normal font-['Outfit']">Brief body assessment (weight, BMI, goals)</span>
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
                <span class="text-base font-normal font-['Outfit']">7-day customized diet plan based on goals</span>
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
            </button>
            </a>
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

 <section class="max-w-[1384px] mx-auto mb-16 p-4">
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
