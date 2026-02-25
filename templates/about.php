<?php
/**
 * Template Name: About
 */
get_header();
?>

<style>
       @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .stat-card {
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }
        
        .stat-card:nth-child(1) {
            animation-delay: 0.1s;
        }
        
        .stat-card:nth-child(2) {
            animation-delay: 0.2s;
        }
        
        .stat-card:nth-child(3) {
            animation-delay: 0.3s;
        }
        
        .stat-number {
            background: linear-gradient(135deg, #25765F 0%, #1a5445 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
</style>

<div class="min-h-screen bg-white">
  <!-- Hero Section -->
  <section class="relative h-40 md:h-96 bg-[#25765F] overflow-hidden">
    <div class="absolute inset-0 flex items-center justify-center">
      <div class="relative z-10 text-center">
        <h2 class="text-4xl sm:text-5xl lg:text-6xl font-medium font-['Outfit'] text-white">Our Story</h2>
      </div>
    </div>
    <div class="absolute right-0 top-0 w-full h-full opacity-20">
      <img class="w-full h-full object-contain" src="https://theeatwellplate.in/wp-content/uploads/2025/11/fcc410bd-3355-435c-bc0d-19b04d868a09_removalai_preview-2.png" alt="Background pattern" />
    </div>
  </section>

  <!-- Main Content -->
  
  
   <!-- Stats Section -->
    <section class="py-16 lg:py-24 bg-gradient-to-b from-white to-rose-50/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">
                
                <!-- Stat 1: Years of Experience -->
                <div class="stat-card bg-white rounded-2xl p-8 lg:p-10 border-2 border-[#25765F] shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="flex flex-col items-center text-center space-y-4">
                      
                        <div>
                            <h3 class="stat-number text-5xl lg:text-6xl font-bold mb-2">12+</h3>
                            <p class="text-xl lg:text-2xl font-medium text-gray-700">Years of Experience</p>
                        </div>
                    </div>
                </div>

                <!-- Stat 2: Lifestyles Changed -->
                <div class="stat-card bg-white rounded-2xl p-8 lg:p-10 border-2 border-[#25765F] shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="flex flex-col items-center text-center space-y-4">
                        
                        <div>
                            <h3 class="stat-number text-5xl lg:text-6xl font-bold mb-2">10,000+</h3>
                            <p class="text-xl lg:text-2xl font-medium text-gray-700">Lifestyles Changed</p>
                        </div>
                    </div>
                </div>

                <!-- Stat 3: Health Experts -->
                <div class="stat-card bg-white rounded-2xl p-8 lg:p-10 border-2 border-[#25765F] shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2">
                    <div class="flex flex-col items-center text-center space-y-4">
                      
                        <div>
                            <h3 class="stat-number text-5xl lg:text-6xl font-bold mb-2">10+</h3>
                            <p class="text-xl lg:text-2xl font-medium text-gray-700">Health Experts</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
  
  <!-- <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24"> -->
    <!-- Mission Statement -->
    <section class="max-w-[1200px] mx-auto text-center mb-14 mt-14">
      <p class=" text-2xl sm:text-3xl lg:text-4xl font-normal font-['Outfit'] text-left">
The Eatwell Plate is a nutrition clinic built on one belief: health should be practical, personal, and sustainable. For over a decade, we’ve guided people through weight management, lifestyle conditions, and everyday nutrition, helping them achieve results they can maintain.
      </p>
    </section>
    
    <!-- Mission, Vision, Goal Cards -->
    <section class="max-w-[1384px] mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-20 px-10">
      <!-- Mission Card -->
      <div class="bg-rose-100 rounded-lg p-8 lg:p-10 shadow-[0px_14px_0px_0px_rgba(0,0,0,1.00)] border border-black flex flex-col h-full">
        <div class="flex items-center gap-4 mb-8 pb-[65px]">
          <div class="w-16 h-16 bg-teal-700 rounded-full flex items-center justify-center flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 50 50" fill="none">
              <path d="M46.627 8.5293C46.4855 8.30934 46.2909 8.12845 46.0613 8.00321C45.8316 7.87797 45.5742 7.8124 45.3126 7.8125H29.6876C29.3877 7.81262 29.0941 7.89905 28.842 8.06148C28.5899 8.22391 28.3898 8.45547 28.2657 8.72852L26.5509 12.5H5.46884C5.16618 12.5 4.87005 12.588 4.61641 12.7531C4.36278 12.9183 4.16257 13.1535 4.04011 13.4303C3.91765 13.7071 3.87821 14.0135 3.92658 14.3122C3.97495 14.611 4.10905 14.8893 4.31259 15.1133L11.17 22.6563L4.31259 30.1992C4.10905 30.4232 3.97495 30.7015 3.92658 31.0003C3.87821 31.299 3.91765 31.6054 4.04011 31.8822C4.16257 32.159 4.36278 32.3942 4.61641 32.5594C4.87005 32.7245 5.16618 32.8125 5.46884 32.8125H19.7442C20.0442 32.8124 20.3377 32.726 20.5898 32.5635C20.842 32.4011 21.042 32.1695 21.1661 31.8965L22.881 28.125H35.0743L28.2657 43.1035C28.1743 43.2911 28.1214 43.4952 28.1101 43.7035C28.0989 43.9119 28.1295 44.1205 28.2001 44.3169C28.2707 44.5132 28.38 44.6935 28.5215 44.8469C28.6629 45.0004 28.8337 45.1239 29.0236 45.2103C29.2136 45.2967 29.419 45.3441 29.6276 45.3498C29.8362 45.3556 30.0439 45.3194 30.2383 45.2436C30.4327 45.1677 30.61 45.0537 30.7596 44.9082C30.9092 44.7627 31.0282 44.5887 31.1095 44.3965L46.7345 10.0215C46.8428 9.78362 46.8897 9.52239 46.871 9.2617C46.8522 9.00101 46.7683 8.74919 46.627 8.5293ZM18.7384 29.6875H9.00009L14.4376 23.707C14.6989 23.4195 14.8437 23.0448 14.8437 22.6563C14.8437 22.2677 14.6989 21.8931 14.4376 21.6055L9.00009 15.625H25.131L18.7384 29.6875ZM36.4942 25H24.3009L30.6935 10.9375H42.8868L36.4942 25Z" fill="white"/>
            </svg>
          </div>
          <h3 class="text-3xl lg:text-4xl font-medium text-teal-700">Our Mission</h3>
        </div>
        <p class="text-lg lg:text-xl font-normal">
          We aim to simplify healthy eating, inspire confidence, and create lasting habits that help our clients thrive, whether it's managing weight, improving chronic conditions, or enhancing overall vitality.
        </p>
      </div>

      <!-- Vision Card -->
      <div class="bg-rose-100 rounded-lg p-8 lg:p-10 shadow-[0px_14px_0px_0px_rgba(0,0,0,1.00)] border border-black flex flex-col h-full">
        <div class="flex items-center gap-4 mb-8 pb-[65px]">
          <div class="w-16 h-16 bg-teal-700 rounded-full flex items-center justify-center flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 50 50" fill="none">
              <path d="M43.7207 9.20311C43.6744 8.44125 43.3509 7.72268 42.8112 7.18296C42.2715 6.64325 41.5529 6.31973 40.791 6.27343C38.334 6.12694 32.0547 6.35155 26.8438 11.5605L25.916 12.5H14.5235C14.1115 12.4977 13.7032 12.5773 13.3223 12.7342C12.9414 12.8911 12.5955 13.1222 12.3047 13.4141L5.6055 20.1172C5.19465 20.5277 4.90636 21.0447 4.77297 21.61C4.63959 22.1753 4.66639 22.7666 4.85036 23.3175C5.03434 23.8684 5.36821 24.3571 5.81451 24.7289C6.26081 25.1006 6.80188 25.3406 7.37698 25.4219L14.8907 26.4707L23.5254 35.1055L24.5742 42.623C24.6549 43.1982 24.8948 43.7393 25.2669 44.1852C25.639 44.6311 26.1283 44.9641 26.6797 45.1465C27.0009 45.2538 27.3372 45.3085 27.6758 45.3086C28.0858 45.3094 28.4919 45.229 28.8707 45.0721C29.2495 44.9152 29.5935 44.6849 29.8828 44.3945L36.586 37.6953C36.8778 37.4045 37.1089 37.0586 37.2658 36.6777C37.4227 36.2968 37.5023 35.8885 37.5 35.4766V24.084L38.4317 23.1523C43.6426 17.9414 43.8672 11.6621 43.7207 9.20311ZM14.5235 15.625H22.791L15.0703 23.3437L7.81253 22.332L14.5235 15.625ZM29.0567 13.7793C30.5581 12.2686 32.3646 11.0957 34.3555 10.3389C36.3463 9.58208 38.4758 9.25879 40.6016 9.39061C40.7385 11.5175 40.4186 13.6491 39.6633 15.6421C38.908 17.6351 37.7348 19.4433 36.2227 20.9453L25 32.1641L17.836 25L29.0567 13.7793ZM34.375 35.4766L27.67 42.1875L26.6563 34.9277L34.375 27.209V35.4766ZM19.8907 37.332C19.0117 39.2578 16.0723 43.75 7.81253 43.75C7.39813 43.75 7.0007 43.5854 6.70767 43.2923C6.41465 42.9993 6.25003 42.6019 6.25003 42.1875C6.25003 33.9277 10.7422 30.9883 12.668 30.1074C12.8547 30.0223 13.0564 29.9747 13.2615 29.9675C13.4666 29.9603 13.6711 29.9935 13.8633 30.0654C14.0556 30.1372 14.2318 30.2462 14.3819 30.3861C14.5321 30.526 14.6532 30.6941 14.7383 30.8808C14.8235 31.0676 14.871 31.2692 14.8782 31.4743C14.8854 31.6794 14.8522 31.8839 14.7804 32.0762C14.7085 32.2684 14.5996 32.4447 14.4596 32.5948C14.3197 32.7449 14.1516 32.866 13.9649 32.9512C12.709 33.5234 9.93753 35.3652 9.44925 40.5508C14.6348 40.0625 16.4805 37.291 17.0489 36.0351C17.134 35.8484 17.2551 35.6803 17.4052 35.5404C17.5554 35.4005 17.7316 35.2915 17.9238 35.2197C18.1161 35.1478 18.3206 35.1146 18.5257 35.1218C18.7308 35.129 18.9324 35.1766 19.1192 35.2617C19.3059 35.3469 19.474 35.468 19.6139 35.6181C19.7539 35.7682 19.8628 35.9444 19.9347 36.1367C20.0065 36.3289 20.0397 36.5334 20.0325 36.7385C20.0253 36.9436 19.9778 37.1453 19.8926 37.332H19.8907Z" fill="white"/>
            </svg>
          </div>
          <h3 class="text-3xl lg:text-4xl font-medium text-teal-700">Our Vision</h3>
        </div>
        <p class="text-lg lg:text-xl font-normal">
          To empower individuals to achieve their healthiest, happiest selves through personalized, sustainable nutrition that transforms lives and fosters long-term well-being.
        </p>
      </div>

      <!-- Goal Card -->
      <div class="bg-rose-100 rounded-lg p-8 lg:p-10 shadow-[0px_14px_0px_0px_rgba(0,0,0,1.00)] border border-black flex flex-col h-full">
        <div class="flex items-center gap-4 mb-8 pb-[65px]">
          <div class="w-16 h-16 bg-teal-700 rounded-full flex items-center justify-center flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 50 50" fill="none">
              <path d="M45.3125 12.5H40.625V9.375C40.625 8.9606 40.4604 8.56317 40.1674 8.27015C39.8743 7.97712 39.4769 7.8125 39.0625 7.8125H10.9375C10.5231 7.8125 10.1257 7.97712 9.83265 8.27015C9.53962 8.56317 9.375 8.9606 9.375 9.375V12.5H4.6875C3.8587 12.5 3.06384 12.8292 2.47779 13.4153C1.89174 14.0013 1.5625 14.7962 1.5625 15.625V18.75C1.5625 20.822 2.3856 22.8091 3.85073 24.2743C4.57619 24.9997 5.43743 25.5752 6.38529 25.9678C7.33314 26.3604 8.34905 26.5625 9.375 26.5625H10.0879C11.0083 29.4793 12.7632 32.0625 15.1357 33.9928C17.5083 35.9231 20.3944 37.116 23.4375 37.4238V42.1875H18.75C18.3356 42.1875 17.9382 42.3521 17.6451 42.6451C17.3521 42.9382 17.1875 43.3356 17.1875 43.75C17.1875 44.1644 17.3521 44.5618 17.6451 44.8549C17.9382 45.1479 18.3356 45.3125 18.75 45.3125H31.25C31.6644 45.3125 32.0618 45.1479 32.3549 44.8549C32.6479 44.5618 32.8125 44.1644 32.8125 43.75C32.8125 43.3356 32.6479 42.9382 32.3549 42.6451C32.0618 42.3521 31.6644 42.1875 31.25 42.1875H26.5625V37.418C32.8008 36.7871 37.9766 32.4102 39.8594 26.5625H40.625C42.697 26.5625 44.6841 25.7394 46.1493 24.2743C47.6144 22.8091 48.4375 20.822 48.4375 18.75V15.625C48.4375 14.7962 48.1083 14.0013 47.5222 13.4153C46.9362 12.8292 46.1413 12.5 45.3125 12.5ZM9.375 23.4375C8.1318 23.4375 6.93951 22.9436 6.06044 22.0646C5.18136 21.1855 4.6875 19.9932 4.6875 18.75V15.625H9.375V21.875C9.375 22.3958 9.40039 22.9167 9.45117 23.4375H9.375ZM37.5 21.6992C37.5 28.6367 31.8359 34.3242 25 34.375C21.6848 34.375 18.5054 33.058 16.1612 30.7138C13.817 28.3696 12.5 25.1902 12.5 21.875V10.9375H37.5V21.6992ZM45.3125 18.75C45.3125 19.9932 44.8186 21.1855 43.9396 22.0646C43.0605 22.9436 41.8682 23.4375 40.625 23.4375H40.5273C40.5915 22.8603 40.6241 22.28 40.625 21.6992V15.625H45.3125V18.75Z" fill="white"/>
            </svg>
          </div>
          <h3 class="text-3xl lg:text-4xl font-medium text-teal-700">Core Values</h3>
        </div>
        <p class="text-lg lg:text-xl font-normal">
          We are guided by empathy, driven by personalization, and committed to sustainability. Our purpose is to empower lives through knowledge, foster balance in every plan, and deliver transformative, lasting results.
        </p>
      </div>
    </section>

     <section class="max-w-[1384px] mx-auto space-y-8 p-6">
      <!-- Content -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-center">
        <div class="space-y-6">
          <div>
            <h3 class="text-2xl lg:text-3xl font-medium font-['Outfit'] mb-3">Our Founder’s Story </h3>

                 <svg xmlns="http://www.w3.org/2000/svg" width="300" height="6" viewBox="0 0 300 6" fill="none">
                  <path d="M168.601 0.81889C170.414 0.801283 172.046 0.862917 173.661 1.26789C174.324 1.43516 175.019 1.43516 175.688 1.56722C176.013 1.63178 176.331 1.80488 176.633 1.96922C176.899 2.11301 177.054 2.69699 176.928 2.99338C176.837 3.1988 176.657 3.37488 176.62 3.5891C176.455 4.54577 175.92 5.00361 175.125 5.25599C174.063 5.59346 172.992 5.75773 171.891 5.7724C170.528 5.79001 169.167 5.81646 167.803 5.96025C166.439 6.10111 165.078 5.84285 163.735 5.57287C162.604 5.34398 161.731 4.63673 161.072 3.57735C160.835 3.19586 160.907 2.60896 161.243 2.34779C161.925 1.81957 162.635 1.45566 163.48 1.29719C165.238 0.965584 166.992 0.719115 168.601 0.81889Z" fill="#D61682"/>
                  <path d="M31.894 0.0764281C33.6709 -0.0703001 35.4375 -0.00576547 37.2092 0.270084C39.1024 0.566475 41.0161 0.678046 42.9221 0.842381C43.8855 0.924549 44.8152 1.14172 45.6985 1.58777C46.0239 1.75211 46.2564 2.04551 46.2538 2.48276C46.2487 3.04619 46.1505 3.59208 45.6572 3.86206C45.3576 4.0264 45.009 4.15839 44.681 4.16426C43.7279 4.1848 42.7646 4.21415 41.8193 4.09383C40.4531 3.92069 39.0946 3.88847 37.7284 4.00291C37.4572 4.02639 37.173 4.11441 36.9122 4.05865C35.0113 3.65368 33.0924 3.92071 31.1838 3.82387C30.2902 3.77986 29.4018 3.7094 28.5624 3.36019C28.1208 3.17531 27.6946 2.90242 27.3201 2.57962C27.1316 2.41822 26.9869 2.05728 26.9818 1.78143C26.9663 1.04485 27.6171 0.214336 28.2059 0.132168C28.4771 0.0940183 28.7509 0.0764281 29.0221 0.0764281C29.9802 0.070559 30.9359 0.0764281 31.894 0.0764281Z" fill="#D61682"/>
                  <path d="M146.062 0.736722C147.302 0.75433 148.505 0.942159 149.711 1.2679C150.902 1.5907 152.126 1.75796 153.335 1.98979C153.952 2.10717 154.525 2.32728 154.957 2.88484C155.047 3.00223 155.125 3.12841 155.21 3.24873C155.383 3.49817 155.282 3.95592 155.034 4.01755C154.704 4.10265 154.373 4.21122 154.037 4.2347C153.151 4.29633 152.266 4.32865 151.38 4.34919C150.69 4.3668 150.013 4.45482 149.404 4.84805C148.614 5.35867 147.754 5.52304 146.86 5.61988C144.734 5.84584 142.642 5.78127 140.587 5.01828C139.747 4.70722 138.861 4.55756 138.007 4.29639C137.658 4.19074 137.441 3.86499 137.351 3.47176C137.237 2.98168 137.353 2.53269 137.691 2.21575C137.95 1.97512 138.252 1.77264 138.562 1.63472C139.205 1.34713 139.887 1.29433 140.574 1.28846C141.462 1.27965 142.335 1.16227 143.213 0.995001C144.151 0.813058 145.112 0.815955 146.062 0.736722Z" fill="#D61682"/>
                  <path d="M123.786 1.43515C125.072 1.43515 126.498 1.43808 127.926 1.43221C128.611 1.42928 129.282 1.52905 129.946 1.71686C130.871 1.97804 131.805 2.18933 132.727 2.45931C133.055 2.55615 133.334 2.79086 133.531 3.13127C133.668 3.36897 133.608 3.81503 133.383 3.94415C133.203 4.04686 133.027 4.19358 132.836 4.23173C131.496 4.49584 130.153 4.74822 128.804 4.97125C128.476 5.027 128.128 4.97715 127.792 4.93019C127.247 4.85683 126.697 4.80694 126.173 5.00356C125.488 5.2618 124.824 4.85681 124.148 4.98006C123.543 5.08864 122.939 5.18553 122.33 5.25303C122.061 5.28237 121.777 5.27351 121.519 5.19721C119.589 4.64552 117.611 4.61328 115.646 4.44014C115.178 4.39906 114.793 3.9178 114.752 3.34556C114.698 2.59724 115.284 1.70508 115.901 1.66986C118.481 1.52607 121.054 1.1593 123.786 1.43515Z" fill="#D61682"/>
                  <path d="M80.1077 0.942159C81.882 0.857056 83.6589 0.79842 85.4022 1.29143C85.9963 1.4587 86.5877 1.6582 87.1611 1.90177C87.9178 2.22164 88.3569 2.89366 88.5996 3.75056C88.7184 4.17314 88.5144 4.7718 88.158 4.93613C87.2024 5.37045 86.2158 5.69909 85.1853 5.70789C83.5479 5.72256 81.9079 5.70501 80.2756 5.61697C79.6041 5.57882 78.9016 5.43206 78.2869 5.13566C76.8897 4.46365 75.4641 4.00291 73.9506 3.87966C73.5503 3.84738 73.2868 3.30159 73.385 2.82032C73.5399 2.0544 74.01 1.61421 74.6273 1.42053C75.4795 1.15348 76.3525 0.945099 77.2461 0.948034C78.1966 0.945099 79.1521 0.942159 80.1077 0.942159Z" fill="#D61682"/>
                  <path d="M80.1077 0.942159C81.882 0.857056 83.6589 0.79842 85.4022 1.29143C85.9963 1.4587 86.5877 1.6582 87.1611 1.90177C87.9178 2.22164 88.3569 2.89366 88.5996 3.75056C88.7184 4.17314 88.5144 4.7718 88.158 4.93613C87.2024 5.37045 86.2158 5.69909 85.1853 5.70789C83.5479 5.72256 81.9079 5.70501 80.2756 5.61697C79.6041 5.57882 78.9016 5.43206 78.2869 5.13566C76.8897 4.46365 75.4641 4.00291 73.9506 3.87966C73.5503 3.84738 73.2868 3.30159 73.385 2.82032C73.5399 2.0544 74.01 1.61421 74.6273 1.42053C75.4795 1.15348 76.3525 0.945099 77.2461 0.948034C78.1966 0.945099 79.1521 0.942159 80.1077 0.942159Z" fill="#D61682" transform="translate(20,0)"/>

                  <path d="M8.89772 3.84447C7.06659 3.76817 5.29745 3.75346 3.5438 4.17017C2.93945 4.31396 2.31701 4.33743 1.72558 4.08506C1.41049 3.953 1.11091 3.75642 0.83456 3.53927C0.465235 3.25168 0.390362 2.48869 0.66671 2.06905C0.788097 1.88417 0.904267 1.66994 1.06698 1.54669C1.46213 1.25323 1.86246 0.930444 2.3041 0.757304C3.53862 0.273101 4.8274 -0.029168 6.12649 0.161579C8.64462 0.531334 11.1653 0.346485 13.686 0.411045C14.5719 0.434522 15.4578 0.431582 16.3436 0.478535C17.0461 0.51375 17.6634 0.815961 18.1773 1.38233C18.5983 1.84893 18.5054 2.69996 17.9785 2.93473C17.7254 3.04624 17.4645 3.19008 17.2011 3.20182C14.9516 3.28692 12.7356 3.8474 10.4784 3.8386C9.93341 3.84153 9.38843 3.84447 8.89772 3.84447Z" fill="#D61682"/>
                  <path d="M187.979 5.07991C186.584 5.11512 185.221 5.15917 183.857 5.18265C183.245 5.19438 182.625 5.21782 182.018 5.14446C181.553 5.08577 181.091 4.90972 180.644 4.73365C180.272 4.58985 180.006 4.00878 180.102 3.59794C180.223 3.07558 180.363 2.55616 180.525 2.04848C180.623 1.74622 180.846 1.55549 181.13 1.48506C181.261 1.45278 181.396 1.40876 181.53 1.40289C183.439 1.32952 185.352 1.15933 187.253 1.41464C189.425 1.70516 191.6 1.82837 193.785 1.8137C194.126 1.81076 194.477 1.79903 194.802 1.88706C195.262 2.01031 195.709 2.20106 196.151 2.39767C196.458 2.53266 196.566 2.98462 196.461 3.38959C196.225 4.29344 195.727 4.83339 194.89 4.99479C193.875 5.18847 192.858 5.23835 191.832 5.20607C190.538 5.16205 189.245 5.12099 187.979 5.07991Z" fill="#D61682"/>
                  <path d="M100.188 1.89293C101.898 1.89293 103.608 1.91347 105.315 1.88706C106.849 1.86065 108.28 2.35952 109.703 2.91709C109.977 3.02567 110.088 3.34262 110.108 3.66542C110.129 3.99703 110.01 4.28169 109.796 4.48711C109.643 4.63091 109.452 4.74539 109.264 4.81582C108.543 5.08873 107.797 5.2002 107.043 5.20607C103.967 5.23248 100.891 5.25594 97.8147 5.26768C96.5104 5.27355 95.2268 5.01237 93.9484 4.74826C93.6849 4.69544 93.4344 4.55168 93.1891 4.41962C92.9386 4.28463 92.6958 3.72117 92.7371 3.43358C92.8198 2.87014 93.0832 2.4212 93.4731 2.08372C93.6255 1.95167 93.8451 1.87243 94.0388 1.86069C94.5166 1.82548 94.9943 1.83719 95.4721 1.83719C97.045 1.83426 98.6179 1.83719 100.191 1.83719C100.188 1.85773 100.188 1.87532 100.188 1.89293Z" fill="#D61682"/>
                  <path d="M168.601 0.81889C170.414 0.801283 172.046 0.862917 173.661 1.26789C174.324 1.43516 175.019 1.43516 175.688 1.56722C176.013 1.63178 176.331 1.80488 176.633 1.96922C176.899 2.11301 177.054 2.69699 176.928 2.99338C176.837 3.1988 176.657 3.37488 176.62 3.5891C176.455 4.54577 175.92 5.00361 175.125 5.25599C174.063 5.59346 172.992 5.75773 171.891 5.7724C170.528 5.79001 169.167 5.81646 167.803 5.96025C166.439 6.10111 165.078 5.84285 163.735 5.57287C162.604 5.34398 161.731 4.63673 161.072 3.57735C160.835 3.19586 160.907 2.60896 161.243 2.34779C161.925 1.81957 162.635 1.45566 163.48 1.29719C165.238 0.965584 166.992 0.719115 168.601 0.81889Z" fill="#D61682" transform="translate(20,0)" />
                  <path d="M168.601 0.81889C170.414 0.801283 172.046 0.862917 173.661 1.26789C174.324 1.43516 175.019 1.43516 175.688 1.56722C176.013 1.63178 176.331 1.80488 176.633 1.96922C176.899 2.11301 177.054 2.69699 176.928 2.99338C176.837 3.1988 176.657 3.37488 176.62 3.5891C176.455 4.54577 175.92 5.00361 175.125 5.25599C174.063 5.59346 172.992 5.75773 171.891 5.7724C170.528 5.79001 169.167 5.81646 167.803 5.96025C166.439 6.10111 165.078 5.84285 163.735 5.57287C162.604 5.34398 161.731 4.63673 161.072 3.57735C160.835 3.19586 160.907 2.60896 161.243 2.34779C161.925 1.81957 162.635 1.45566 163.48 1.29719C165.238 0.965584 166.992 0.719115 168.601 0.81889Z" fill="#D61682" transform="translate(40,0)" />
                  <path d="M168.601 0.81889C170.414 0.801283 172.046 0.862917 173.661 1.26789C174.324 1.43516 175.019 1.43516 175.688 1.56722C176.013 1.63178 176.331 1.80488 176.633 1.96922C176.899 2.11301 177.054 2.69699 176.928 2.99338C176.837 3.1988 176.657 3.37488 176.62 3.5891C176.455 4.54577 175.92 5.00361 175.125 5.25599C174.063 5.59346 172.992 5.75773 171.891 5.7724C170.528 5.79001 169.167 5.81646 167.803 5.96025C166.439 6.10111 165.078 5.84285 163.735 5.57287C162.604 5.34398 161.731 4.63673 161.072 3.57735C160.835 3.19586 160.907 2.60896 161.243 2.34779C161.925 1.81957 162.635 1.45566 163.48 1.29719C165.238 0.965584 166.992 0.719115 168.601 0.81889Z" fill="#D61682" transform="translate(60,0)" />


                  <path d="M52.3722 1.54961C53.1703 1.18866 53.9787 1.01553 54.7819 0.90108C57.2174 0.548932 59.6632 0.29071 62.1167 0.261365C63.891 0.240823 65.6576 0.478477 67.3725 1.02137C67.8916 1.18571 68.3952 1.44398 68.8834 1.71102C69.2656 1.91938 69.4929 2.31263 69.653 2.75868C69.777 3.10496 69.5549 3.58912 69.2398 3.67129C68.4288 3.88552 67.6075 3.85033 66.7991 3.7036C64.4953 3.28983 62.1787 3.32503 59.862 3.38959C59.3171 3.40426 58.7695 3.4336 58.2323 3.5275C56.4684 3.82976 54.694 3.69186 52.9223 3.69479C52.7234 3.69479 52.5246 3.6097 52.3258 3.55981C52.0933 3.50112 51.8505 3.09903 51.9254 2.84079C52.0571 2.40354 52.2198 1.98392 52.3722 1.54961Z" fill="#D61682"/>
                </svg>

          </div>
          
          <!-- Description -->
          <p class="text-lg font-normal font-['Outfit'] leading-relaxed text-gray-700">
              The Eatwell Plate began with a personal journey. As a teenager, our founder discovered how the right balance of food and movement could completely change how she felt—more energy, more confidence, more control. What started as self-discipline turned into a lifelong passion to help others experience the same.
          </p>
                    <p class="text-lg font-normal font-['Outfit'] leading-relaxed text-gray-700">
                Our founder discovered this as a teenager, long before nutrition clinics or gyms were commonplace. With nothing more than a workout DVD playing on the television and an old cassette player for company, she learned how movement and food could change not just her body, but her energy, confidence, and outlook on life.
          </p>
          <p class="text-lg font-normal font-['Outfit'] leading-relaxed text-gray-700">
          Today, that passion has grown into a trusted practice, where nutrition isn’t about restrictions but about building a healthier way of living.
          </p>
          </div>

        <div class="order-first lg:order-last">
          <img class="w-full h-[591px] object-cover rounded-[20px]" src="https://theeatwellplate.in/wp-content/uploads/2025/08/Screen-Shot-2025-04-30-at-2.01.32-PM-1-1.png" alt="Losing weight" />
        </div>

      </div>
    </section>

    <!-- Our Team Section -->
    <section class="mb-5 max-w-[1384px] mx-auto mx-auto px-6 py-6 ">
      <h2 class="text-4xl lg:text-6xl font-medium font-['Outfit'] text-teal-700 text-center mb-16">Our Team</h2>
      <div class="max-w-5xl mx-auto">
        <img class="w-full h-auto rounded-lg mb-10" src="https://theeatwellplate.in/wp-content/uploads/2026/01/WhatsApp-Image-2026-01-21-at-10.57.26-AM.jpeg" alt="Our Team" />
        <p class="text-lg lg:text-xl font-normal font-['Outfit'] leading-loose text-center">
        Our team is driven by a shared purpose: transforming lives through thoughtful and impactful nutrition. With expertise and dedication, we guide each client on their journey to lasting health, one meaningful step at a time.
        </p>
      </div>
    </section>

    <!-- What Sets Us Apart -->
    <!--<section class="mb-32 max-w-[1384px] mx-auto px-10">-->
    <!--  <h2 class="text-4xl lg:text-6xl font-medium font-['Outfit'] text-teal-700 text-center mb-10">What sets us apart</h2>-->
    <!--  <p class="max-w-4xl mx-auto text-lg lg:text-xl font-normal font-['Outfit'] leading-loose text-center">-->
    <!--    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.-->
    <!--  </p>-->
    <!--</section>-->
    
    <!--- divider -->
    <div class="w-full h-px bg-teal-700"></div>
     <!--- divider -->
 
   <!-- Experts Section -->
       <section class="mb-32 max-w-[1384px] mx-auto px-10 pt-16">
      <h2 class="text-4xl lg:text-6xl font-medium font-['Outfit'] text-teal-700 text-center mb-16">Experts behind your success</h2>
      
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Expert 1 -->
        <div class="bg-white rounded-[50px] border border-black p-6 flex flex-col sm:flex-row gap-6">
          <div class="w-full sm:w-72 h-64 bg-rose-100 rounded-[20px] flex items-end justify-center p-8 relative">
            <img class="w-56 h-64 rounded-md object-cover absolute top-0 bottom-0 " src="https://theeatwellplate.in/wp-content/uploads/2026/01/Bhavya-Atreja-2.png" alt="Bhavya-Atreja" />
          </div>
          <div class="flex-1">
          <h3 class="text-base font-bold font-['Outfit'] mb-2">
            Bhavya Atreja<br/>
            B.Sc Home Science (Food & Nutrition), M.Sc Dietetics
          </h3>
          <p class="text-base font-normal font-['Outfit'] leading-relaxed">
            Nutrition and dietetics professional with 7 years of experience, specializing in personalized diet planning and balanced lifestyle management.
          </p>
        </div>


        </div>
        
             <!-- Expert 2 -->
        <div class="bg-white rounded-[50px] border border-black p-6 flex flex-col sm:flex-row gap-6">
          <div class="w-full sm:w-72 h-64 bg-green-200 rounded-[20px] flex items-end justify-center p-8 relative">
            <img class="w-56 h-64 rounded-md object-cover absolute top-0 bottom-0 " src="https://theeatwellplate.in/wp-content/uploads/2026/01/Gunjan-Chugh.png" alt="Gunjan Chugh" />
          </div>
         <div class="flex-1">
          <h3 class="text-base font-bold font-['Outfit'] mb-2">
            Gunjan Chugh<br/>
            Post Graduate Diploma in Nutrition & Dietetics
          </h3>
          <p class="text-base font-normal font-['Outfit'] leading-relaxed">
            Certified nutrition professional specializing in practical, balanced diet planning for healthier lifestyles.
          </p>
        </div>

        </div>
        
        
        <!-- Expert 3 -->
        <div class="bg-white rounded-[50px] border border-black p-6 flex flex-col sm:flex-row gap-6">
          <div class="w-full sm:w-72 h-64 bg-rose-100 rounded-[20px] flex items-end justify-center p-8 relative">
            <img class="w-56 h-64 rounded-md object-cover absolute top-0 bottom-0 " src="https://theeatwellplate.in/wp-content/uploads/2026/01/Gauri-Sharma-.png" alt=" Gauri Sharma" />
          </div>
        <div class="flex-1">
          <h3 class="text-base font-bold font-['Outfit'] mb-2">
          Gauri Sharma</br>
                Master’s in Public Health Nutrition | B.Sc. Nutrition & Dietetics

          </h3>
          <p class="text-base font-normal font-['Outfit'] leading-relaxed">
Nutrition professional focused on improving public health through simple, sustainable, and evidence-based nutrition.          </p>
        </div>

        </div>

        <!-- Expert 4 -->
        <div class="bg-white rounded-[50px] border border-black p-6 flex flex-col sm:flex-row gap-6">
          <div class="w-full sm:w-72 h-64 bg-green-200 rounded-[20px] flex items-end justify-center p-8 relative">
            <img class="w-56 h-64 rounded-md object-cover absolute top-0 bottom-0 " src="https://theeatwellplate.in/wp-content/uploads/2026/01/Vaishali-Bansal-.png" alt="Vaishali Bansal " />
          </div>
                    <div class="flex-1">
              <h3 class="text-base font-bold font-['Outfit'] mb-2">
                Vaishali Bansal<br/>
                B.Sc Biotechnology, Master’s Diploma in Nutrition & Dietetics
              </h3>
              <p class="text-base font-normal font-['Outfit'] leading-relaxed">
                Nutrition professional with 4 years of experience, focused on personalized diet plans and holistic health improvement.
              </p>
            </div>

        </div>
       </div>
    </section>
    
      <!--- divider -->
    <div class="w-full h-px bg-teal-700"></div>
     <!--- divider -->
     
    <!-- Our Journey Section -->
            <section class="py-20 max-w-[1384px] mx-auto flex flex-col lg:flex-row justify-between items-center">
          <div class="max-w-[1384px] mx-auto px-16">
            
    <style>
  
        .header {
            text-align: center;
            margin-bottom: 50px;
        }

        .header h1 {
            font-size: 2.5rem;
            color: #000;
            margin-bottom: 15px;
        }

        .header p {
            font-size: 1.1rem;
            color: #666;
            max-width: 800px;
            margin: 0 auto;
        }

        .timeline {
            position: relative;
            margin: 50px 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(to bottom, #000, #666);
            transform: translateX(-50%);
        }

        .timeline-item {
            position: relative;
            margin: 40px 0;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .timeline-item.animate {
            opacity: 1;
            transform: translateY(0);
        }

        .timeline-item:nth-child(odd) .timeline-content {
            margin-right: 55%;
            text-align: right;
        }

        .timeline-item:nth-child(even) .timeline-content {
            margin-left: 55%;
            text-align: left;
        }

        .timeline-content {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border: 2px solid #e0e0e0;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .timeline-content:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            border-color: #000;
        }

        .timeline-content.expanded {
            background: #000;
            color: #fff;
            border-color: #000;
        }

        .year {
            font-size: 2rem;
            font-weight: bold;
            color: #000;
            margin-bottom: 10px;
            display: inline-block;
            padding: 5px 15px;
            background: #f0f0f0;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .timeline-content.expanded .year {
            background: #fff;
            color: #000;
        }

        .milestone-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
            transition: color 0.3s ease;
        }

        .timeline-content.expanded .milestone-title {
            color: #fff;
        }

        .milestone-description {
            font-size: 1rem;
            color: #666;
            transition: color 0.3s ease;
        }

        .timeline-content.expanded .milestone-description {
            color: #e0e0e0;
        }

        .timeline-dot {
            position: absolute;
            left: 50%;
            top: 30px;
            width: 20px;
            height: 20px;
            background: #fff;
            border: 4px solid #000;
            border-radius: 50%;
            transform: translateX(-50%);
            z-index: 10;
            transition: all 0.3s ease;
        }

        .timeline-item:hover .timeline-dot {
            width: 25px;
            height: 25px;
            background: #000;
        }

        .ongoing {
            position: relative;
        }

        .ongoing::after {
            content: 'ONGOING';
            position: absolute;
            top: -10px;
            right: -10px;
            background: #000;
            color: #fff;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .click-hint {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .timeline::before {
                left: 30px;
            }

            .timeline-item:nth-child(odd) .timeline-content,
            .timeline-item:nth-child(even) .timeline-content {
                margin-left: 70px;
                margin-right: 0;
                text-align: left;
            }

            .timeline-dot {
                left: 30px;
            }

            .header h1 {
                font-size: 22px;
            }
        }
    </style>


    <div class="container">
        <div class="header">
            <h2 class="text-4xl lg:text-6xl font-medium font-['Outfit'] text-teal-700 text-center mb-16">Our Journey</h2>
           </div>

        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content" onclick="toggleExpand(this)">
                    <div class="year">2014 </div>
                    <div class="milestone-title"></div>
                    <div class="milestone-description"> The Eatwell Plate was founded with a vision to bring truly personalized nutrition to Chandigarh.</div>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content" onclick="toggleExpand(this)">
                    <div class="year">2016 </div>
                    <!-- <div class="milestone-title">Fijian Migrants Support</div> -->
                    <div class="milestone-description">Crossed our first 1,000 success stories and expanded our team with two passionate dietitians.</div>
            </div></div>

         
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content" onclick="toggleExpand(this)">
                    <div class="year">2018 </div>
                    <!-- <div class="milestone-title">Culturally Arranged Marriage Policy</div> -->
                    <div class="milestone-description">Moved into a larger space to welcome our growing family of clients.
            </div>
            </div> </div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content" onclick="toggleExpand(this)">
                    <div class="year">2020 </div>
                    <!--   -->
                    <div class="milestone-description">Our team grew again, making it possible to support more people on their health journeys.</div>
            </div></div>

            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content ongoing" onclick="toggleExpand(this)">
                    <div class="year">2024 </div>
                    
                    <div class="milestone-description">Celebrated 10 years of The Eatwell Plate and over 10,000 lives transformed.</div>
            </div>
        </div>

    </div>

    <script>
        // Animate timeline items on scroll
        function animateOnScroll() {
            const items = document.querySelectorAll('.timeline-item');
            
            items.forEach(item => {
                const itemTop = item.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (itemTop < windowHeight * 0.8) {
                    item.classList.add('animate');
                }
            });
        }

        // Toggle expand functionality
        function toggleExpand(element) {
            // Remove expanded class from all other items
            const allItems = document.querySelectorAll('.timeline-content');
            allItems.forEach(item => {
                if (item !== element) {
                    item.classList.remove('expanded');
                }
            });
            
            // Toggle expanded class on clicked item
            element.classList.toggle('expanded');
        }

        // Event listeners
        window.addEventListener('scroll', animateOnScroll);
        window.addEventListener('load', animateOnScroll);

        // Initial animation
        setTimeout(() => {
            animateOnScroll();
        }, 100);
    </script>
          </div>
          </section>

      <!-- Testimonials Section -->
   <section class="py-20 bg-stone-100">
        <div class="max-w-[1384px] mx-auto px-16">
            <h2 class="text-teal-700 text-4xl md:text-6xl font-medium font-['Outfit'] text-center mb-16">
                These members said it best
            </h2>
          <?php echo do_shortcode('[grw id=113]'); ?>
        </div>
    </section>
    

    <!-- Join Section -->
    <section class="py-20 bg-rose-200/50">
        <div class="max-w-[1384px] mx-auto px-16 text-center">
            <div class="flex flex-col items-center mb-16">
            <h2 class="text-teal-700 text-4xl md:text-6xl font-medium font-['Outfit'] mb-8">
                Join thousands of people on their health journey
            </h2>
            <svg xmlns="http://www.w3.org/2000/svg" width="323" height="41" viewBox="0 0 323 41" fill="none">
                <path d="M187.79 35.5278C189.538 35.6327 191.244 35.3954 192.894 34.5377C193.508 34.2184 194.169 34.0359 194.82 33.8945C194.985 33.858 195.218 34.1956 195.38 34.4145C195.42 34.4693 195.346 34.8115 195.265 34.8799C194.81 35.2357 194.361 35.6464 193.865 35.8608C189.291 37.818 184.711 39.7112 179.874 40.1263C178.417 40.2541 176.977 40.724 175.523 40.8974C172.16 41.2989 168.881 40.4685 165.65 39.3416C163.073 38.4383 160.516 37.4074 157.977 36.3307C153.268 34.3371 148.525 32.6765 143.584 31.9921C140.525 31.5679 137.489 31.2759 134.423 31.3854C133.758 31.4082 133.077 31.3534 132.43 31.5222C129.266 32.348 126.068 32.2385 122.87 32.3023C122.071 32.3206 121.268 32.3297 120.476 32.4484C117.039 32.973 113.605 33.5478 110.171 34.0861C109.247 34.2321 108.319 34.3872 107.388 34.4374C105.392 34.5469 103.402 34.6838 101.425 35.1628C100.383 35.4137 99.3034 35.4319 98.2409 35.4501C91.5253 35.5642 84.9952 34.1454 78.6203 31.2667C74.4512 29.3826 70.2485 27.6353 66.039 25.9337C63.6172 24.9528 61.1751 23.981 58.6926 23.3651C55.6873 22.6169 52.6347 22.211 49.5923 21.7411C48.8098 21.6179 47.9901 21.7365 47.2042 21.8824C42.455 22.7401 37.7261 23.753 33.0174 25.0075C29.1115 26.0477 25.2258 27.3068 21.2727 28.023C20.615 28.1416 19.9201 28.2147 19.3231 28.5614C16.9586 29.9255 14.4187 30.2084 11.9396 30.8471C9.44019 31.4903 6.90035 31.3717 4.37061 31.1527C2.65038 31.0021 1.36194 29.8388 0.444485 27.8908C0.070083 27.1016 -0.0344928 26.2256 0.00935606 25.3086C0.0768158 23.9491 0.795233 22.9273 1.74979 22.7676C2.83252 22.5897 3.89839 22.6581 4.87318 23.3287C7.67951 25.2676 10.5195 25.1125 13.3765 23.6343C14.638 22.982 15.9366 22.7173 17.2757 22.5942C18.3348 22.4984 19.4007 22.3341 20.4396 22.033C24.8683 20.7648 29.2768 19.3596 33.7156 18.1552C36.7142 17.3432 39.7499 16.7821 42.7721 16.1251C44.0842 15.8377 45.3963 15.491 46.7185 15.3359C51.9129 14.72 57.0668 14.5329 62.106 17.0193C64.5987 18.2465 67.1925 19.1589 69.7931 19.8934C73.1964 20.8515 76.4278 22.5531 79.7569 23.8168C81.6795 24.5467 83.5347 25.2812 85.6057 25.2128C87.5755 25.1489 89.5892 25.701 91.3971 26.9784C92.7294 27.9182 94.1191 28.3789 95.6268 28.274C96.153 28.2375 96.7062 28.2968 97.2088 28.4884C99.7722 29.4692 102.224 28.534 104.683 27.7357C104.842 27.6855 104.903 27.1563 105.031 26.8643C105.152 26.5861 105.294 26.0978 105.439 26.0933C106.097 26.0659 106.781 26.0386 107.405 26.2621C109.507 27.0194 111.622 26.9783 113.753 26.6498C114.414 26.5449 115.099 26.1799 115.727 26.3168C119.211 27.0741 122.604 25.555 126.061 25.6782C127.788 25.742 129.502 25.4364 131.101 24.4281C131.033 23.9309 130.972 23.461 130.908 22.9866C131.65 22.4209 132.463 22.658 133.242 22.6671C134.305 22.6808 135.381 22.7082 136.43 22.9181C143.28 24.2912 150.064 26.1617 156.833 28.1371C157.865 28.4382 158.857 29.0221 159.852 29.5285C161.737 30.4866 163.667 31.0432 165.694 31.1481C167.286 31.2348 168.871 31.545 170.453 31.8233C173.907 32.4301 177.341 32.608 180.775 31.4994C182.967 30.7877 185.197 30.2905 187.318 29.7202C189.629 32.202 189.625 32.1837 192.034 31.2348C194.074 30.4318 196.047 29.2639 198.206 29.0632L198.172 29.0085C196.459 31.1253 194.29 32.024 192.172 33.0413C190.678 33.7576 189.109 34.2092 187.814 35.5551C186.9 35.6737 185.976 35.7239 185.068 35.9201C181.176 36.7777 177.29 37.7221 173.33 37.859C173.179 37.8635 173.034 38.1555 172.865 38.3334C173.155 38.4384 173.401 38.5753 173.651 38.6072C177.489 39.0452 181.264 38.297 185.035 37.453C186.107 37.2294 187.025 36.5679 187.79 35.5278ZM178.056 34.3644C178.221 34.3644 178.36 34.41 178.471 34.3553C178.697 34.2458 178.909 34.0861 179.125 33.9492C178.926 33.7895 178.734 33.6026 178.521 33.4748C178.413 33.411 178.272 33.4474 178.147 33.4474C177.553 33.4474 177.091 33.8717 177.398 34.0907C177.611 34.2366 177.86 34.2869 178.056 34.3644ZM135.634 24.565C135.482 24.3278 135.354 23.94 135.175 23.8898C134.979 23.8397 134.737 24.0951 134.514 24.2183C134.666 24.4601 134.794 24.8433 134.98 24.898C135.172 24.9528 135.411 24.6882 135.634 24.565ZM182.596 33.0733L182.751 32.7631L182.448 32.7586L182.596 33.0733Z" fill="#D61682"/>
                <path d="M223.001 17.1653C222.087 17.3067 221.132 17.2656 220.269 17.6261C217.628 18.7255 215.014 19.9435 212.406 21.1844C211.287 21.7182 210.251 22.5166 209.381 23.6526L209.408 23.6161C208.602 23.6161 207.796 23.6206 206.989 23.6206L207.013 23.6617C207.654 22.1836 208.693 21.3441 209.799 20.7191C212.008 19.4736 214.251 18.3469 216.484 17.1744C217.473 16.6543 218.535 16.3075 219.443 15.5958C221.446 14.0128 223.639 13.4015 225.865 12.8084C229.781 11.7683 233.687 10.6596 237.593 9.57387C237.984 9.46438 238.422 9.41877 238.739 9.13592C240.682 7.41145 242.855 7.80841 244.939 8.05476C247.067 8.30568 249.186 8.43794 251.314 8.35582C254.933 8.21896 258.492 8.82569 261.986 10.0438C267.649 12.0237 273.4 13.584 278.878 16.4627C279.249 16.6589 279.634 16.8642 280.025 16.9189C283.857 17.4481 287.644 18.5111 291.533 18.2601C294.798 18.0503 297.787 16.595 300.721 14.8705C303.282 13.365 305.838 11.8276 308.314 10.0849C310.075 8.84398 311.758 7.36121 313.367 5.77816C315.208 3.967 316.989 2.15595 319.313 1.55376C320.197 1.32565 321.007 0.554628 321.853 0.0436715C322.191 -0.161623 322.693 0.394918 322.622 0.919561C322.531 1.62213 322.339 2.30648 322.292 3.01361C322.255 3.61581 322.639 3.91692 323 4.16784L322.993 4.1587C322.481 5.46803 321.735 6.47162 320.733 7.05557C319.499 7.77183 318.467 8.86674 317.455 10.0255C314.082 13.8805 310.294 16.709 306.074 18.5111C304.945 18.9901 303.841 19.6288 302.776 20.3359C299.514 22.5029 296.063 23.5659 292.444 23.6708C289.8 23.7484 287.162 23.7894 284.548 22.9728C283.529 22.6535 282.447 22.6945 281.394 22.5713C281.279 22.5166 281.161 22.4664 281.047 22.4117C281.172 22.4482 281.296 22.4847 281.421 22.5258C282.77 23.7712 284.285 24.3597 285.884 24.6654C286.531 24.7885 287.179 24.9984 287.8 25.2767C287.948 25.3452 288.019 25.8333 288.063 26.148C288.076 26.2393 287.901 26.4537 287.786 26.4948C287.533 26.586 287.256 26.691 287.007 26.6408C284.238 26.0933 281.522 25.2584 278.986 23.5932C272.598 19.3915 265.808 16.8823 258.842 15.3677C255.591 14.6606 252.255 14.2227 248.926 14.7154C247.462 14.9344 246.008 14.8067 244.565 14.428C243.242 14.0813 241.934 14.1314 240.608 14.4736C237.35 15.3221 234.064 16.0156 230.816 16.9372C227.703 17.8222 224.62 18.9217 221.517 19.8888C221.355 19.939 221.112 19.6151 220.94 19.4098C220.9 19.3596 220.957 19.0494 221.035 18.949C221.22 18.7027 221.439 18.502 221.655 18.3012C222.09 17.8952 222.532 17.5028 222.974 17.1059C225.656 17.1607 228.212 16.3394 230.715 15.1305C231.035 14.9754 231.11 14.6561 230.931 14.3869C230.857 14.2774 230.692 14.1953 230.584 14.2226C227.99 14.9024 225.406 15.6142 223.001 17.1653ZM247.995 10.7509C246.028 10.7509 240.736 11.4079 237.765 12.2153C237.39 12.3157 237.036 12.6076 236.692 12.8586C236.618 12.9133 236.557 13.1871 236.594 13.3012C236.638 13.438 236.793 13.6068 236.898 13.6022C239.411 13.4289 241.866 12.5667 244.413 12.7035C247.33 12.8586 250.258 12.7035 253.179 12.8039C254.633 12.8541 256.09 13.0868 257.527 13.4015C260.148 13.9718 262.755 14.6652 265.369 15.2856C265.467 15.3084 265.588 15.1305 265.7 15.0438C265.572 14.7838 265.477 14.3504 265.308 14.282C260.06 12.2199 254.751 10.6688 247.995 10.7509Z" fill="#D61682"/>
                <path d="M199.448 23.4883C199.434 23.616 199.464 23.8441 199.393 23.9354C198.618 24.9391 197.65 25.2858 196.611 25.3542C196.52 25.3588 196.375 25.1809 196.341 25.0486C196.307 24.9163 196.344 24.6654 196.419 24.5878C197.228 23.721 198.098 23.0321 199.181 23.1188C199.272 23.1233 199.353 23.3469 199.448 23.4883Z" fill="#D61682"/>
                <path d="M202.972 25.7739C201.808 28.0322 200.125 28.8899 198.172 29.0222L198.206 29.0769C198.837 27.8725 199.697 27.106 200.736 26.6909C201.488 26.3898 202.247 26.1161 203.003 25.8287L202.972 25.7739Z" fill="#D61682"/>
                <path d="M203.003 25.8241C204.112 24.3323 205.495 23.753 207.016 23.6663L206.993 23.6252C205.87 25.085 204.5 25.7009 202.972 25.7739L203.003 25.8241Z" fill="#D61682"/>
                <path d="M236.931 8.3878C236.729 8.37868 236.534 8.1004 236.338 7.94073C236.557 7.80842 236.776 7.56661 236.992 7.57573C237.195 7.58942 237.39 7.8677 237.589 8.02738C237.367 8.15512 237.144 8.39693 236.931 8.3878Z" fill="#D61682"/>
                <path d="M224.991 11.417L224.843 11.0976L225.146 11.1068L224.991 11.417Z" fill="#D61682"/>
                <path d="M229.005 10.3038L228.873 10.0255L229.147 10.0346L229.005 10.3038Z" fill="#D61682"/>
                <path d="M111.514 25.1079L111.436 25.4409L111.23 25.2173L111.514 25.1079Z" fill="#D61682"/>
                <path d="M191.008 27.9911L190.981 27.9546C190.981 27.9592 191.008 27.9911 191.008 27.9911Z" fill="#D61682"/>
                <path d="M209.378 23.6571L209.405 23.6206C209.408 23.6206 209.378 23.6571 209.378 23.6571Z" fill="#D61682"/>
                </svg>
            </div>
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                <div class="bg-white rounded-[10px] p-16 shadow-[0px_16px_0px_0px_rgba(37,118,95,1.00)] border-4 border-teal-700 flex flex-col items-center gap-4">
                    <div class="flex gap-3">
                       <svg width="249" height="48" viewBox="0 0 289 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M40.0926 20.9757L32.8562 27.4484L35.0609 37.1283C35.1826 37.6538 35.1512 38.2049 34.9709 38.7119C34.7906 39.2189 34.4693 39.6592 34.0477 39.9771C33.6261 40.2949 33.1231 40.4761 32.6022 40.4978C32.0813 40.5195 31.5659 40.3806 31.1211 40.0988L23.0003 34.918L14.8747 40.0988C14.43 40.379 13.9152 40.5165 13.3952 40.4941C12.8752 40.4716 12.3732 40.2901 11.9525 39.9725C11.5318 39.6549 11.2111 39.2154 11.0309 38.7093C10.8507 38.2032 10.819 37.6531 10.9397 37.1283L13.1525 27.4484L5.9161 20.9757C5.5226 20.6232 5.23802 20.1583 5.09788 19.6391C4.95775 19.1199 4.96829 18.5694 5.12817 18.0564C5.28805 17.5434 5.5902 17.0905 5.99687 16.7544C6.40355 16.4184 6.89673 16.2139 7.41483 16.1666L16.9025 15.3732L20.5625 6.19171C20.7606 5.69132 21.0978 5.2633 21.5311 4.96207C21.9645 4.66084 22.4745 4.5 22.9963 4.5C23.5181 4.5 24.0281 4.66084 24.4615 4.96207C24.8948 5.2633 25.232 5.69132 25.4301 6.19171L29.0885 15.3732L38.5762 16.1666C39.0953 16.2122 39.5899 16.4155 39.9981 16.7511C40.4062 17.0867 40.7098 17.5397 40.8706 18.0534C41.0315 18.567 41.0426 19.1185 40.9025 19.6386C40.7623 20.1588 40.4773 20.6245 40.0829 20.9774L40.0926 20.9757Z" fill="#FFD650"/>
                            <path d="M100.093 20.9757L92.8562 27.4484L95.0609 37.1283C95.1826 37.6538 95.1512 38.2049 94.9709 38.7119C94.7906 39.2189 94.4693 39.6592 94.0477 39.9771C93.6261 40.2949 93.1231 40.4761 92.6022 40.4978C92.0813 40.5195 91.5659 40.3806 91.1211 40.0988L83.0003 34.918L74.8747 40.0988C74.43 40.379 73.9152 40.5165 73.3952 40.4941C72.8752 40.4716 72.3732 40.2901 71.9525 39.9725C71.5318 39.6549 71.2111 39.2154 71.0309 38.7093C70.8507 38.2032 70.819 37.6531 70.9397 37.1283L73.1525 27.4484L65.9161 20.9757C65.5226 20.6232 65.238 20.1583 65.0979 19.6391C64.9578 19.1199 64.9683 18.5694 65.1282 18.0564C65.2881 17.5434 65.5902 17.0905 65.9969 16.7544C66.4036 16.4184 66.8967 16.2139 67.4148 16.1666L76.9025 15.3732L80.5625 6.19171C80.7606 5.69132 81.0978 5.2633 81.5311 4.96207C81.9645 4.66084 82.4745 4.5 82.9963 4.5C83.5181 4.5 84.0281 4.66084 84.4615 4.96207C84.8948 5.2633 85.232 5.69132 85.4301 6.19171L89.0885 15.3732L98.5762 16.1666C99.0953 16.2122 99.5899 16.4155 99.9981 16.7511C100.406 17.0867 100.71 17.5397 100.871 18.0534C101.032 18.567 101.043 19.1185 100.902 19.6386C100.762 20.1588 100.477 20.6245 100.083 20.9774L100.093 20.9757Z" fill="#FFD650"/>
                            <path d="M160.093 20.9757L152.856 27.4484L155.061 37.1283C155.183 37.6538 155.151 38.2049 154.971 38.7119C154.791 39.2189 154.469 39.6592 154.048 39.9771C153.626 40.2949 153.123 40.4761 152.602 40.4978C152.081 40.5195 151.566 40.3806 151.121 40.0988L143 34.918L134.875 40.0988C134.43 40.379 133.915 40.5165 133.395 40.4941C132.875 40.4716 132.373 40.2901 131.953 39.9725C131.532 39.6549 131.211 39.2154 131.031 38.7093C130.851 38.2032 130.819 37.6531 130.94 37.1283L133.152 27.4484L125.916 20.9757C125.523 20.6232 125.238 20.1583 125.098 19.6391C124.958 19.1199 124.968 18.5694 125.128 18.0564C125.288 17.5434 125.59 17.0905 125.997 16.7544C126.404 16.4184 126.897 16.2139 127.415 16.1666L136.902 15.3732L140.562 6.19171C140.761 5.69132 141.098 5.2633 141.531 4.96207C141.965 4.66084 142.475 4.5 142.996 4.5C143.518 4.5 144.028 4.66084 144.461 4.96207C144.895 5.2633 145.232 5.69132 145.43 6.19171L149.089 15.3732L158.576 16.1666C159.095 16.2122 159.59 16.4155 159.998 16.7511C160.406 17.0867 160.71 17.5397 160.871 18.0534C161.032 18.567 161.043 19.1185 160.902 19.6386C160.762 20.1588 160.477 20.6245 160.083 20.9774L160.093 20.9757Z" fill="#FFD650"/>
                            <path d="M220.093 20.9757L212.856 27.4484L215.061 37.1283C215.183 37.6538 215.151 38.2049 214.971 38.7119C214.791 39.2189 214.469 39.6592 214.048 39.9771C213.626 40.2949 213.123 40.4761 212.602 40.4978C212.081 40.5195 211.566 40.3806 211.121 40.0988L203 34.918L194.875 40.0988C194.43 40.379 193.915 40.5165 193.395 40.4941C192.875 40.4716 192.373 40.2901 191.953 39.9725C191.532 39.6549 191.211 39.2154 191.031 38.7093C190.851 38.2032 190.819 37.6531 190.94 37.1283L193.152 27.4484L185.916 20.9757C185.523 20.6232 185.238 20.1583 185.098 19.6391C184.958 19.1199 184.968 18.5694 185.128 18.0564C185.288 17.5434 185.59 17.0905 185.997 16.7544C186.404 16.4184 186.897 16.2139 187.415 16.1666L196.902 15.3732L200.562 6.19171C200.761 5.69132 201.098 5.2633 201.531 4.96207C201.965 4.66084 202.475 4.5 202.996 4.5C203.518 4.5 204.028 4.66084 204.461 4.96207C204.895 5.2633 205.232 5.69132 205.43 6.19171L209.089 15.3732L218.576 16.1666C219.095 16.2122 219.59 16.4155 219.998 16.7511C220.406 17.0867 220.71 17.5397 220.871 18.0534C221.032 18.567 221.043 19.1185 220.902 19.6386C220.762 20.1588 220.477 20.6245 220.083 20.9774L220.093 20.9757Z" fill="#FFD650"/>
                            <path d="M280.093 20.9757L272.856 27.4484L275.061 37.1283C275.183 37.6538 275.151 38.2049 274.971 38.7119C274.791 39.2189 274.469 39.6592 274.048 39.9771C273.626 40.2949 273.123 40.4761 272.602 40.4978C272.081 40.5195 271.566 40.3806 271.121 40.0988L263 34.918L254.875 40.0988C254.43 40.379 253.915 40.5165 253.395 40.4941C252.875 40.4716 252.373 40.2901 251.953 39.9725C251.532 39.6549 251.211 39.2154 251.031 38.7093C250.851 38.2032 250.819 37.6531 250.94 37.1283L253.152 27.4484L245.916 20.9757C245.523 20.6232 245.238 20.1583 245.098 19.6391C244.958 19.1199 244.968 18.5694 245.128 18.0564C245.288 17.5434 245.59 17.0905 245.997 16.7544C246.404 16.4184 246.897 16.2139 247.415 16.1666L256.902 15.3732L260.562 6.19171C260.761 5.69132 261.098 5.2633 261.531 4.96207C261.965 4.66084 262.475 4.5 262.996 4.5C263.518 4.5 264.028 4.66084 264.461 4.96207C264.895 5.2633 265.232 5.69132 265.43 6.19171L269.089 15.3732L278.576 16.1666C279.095 16.2122 279.59 16.4155 279.998 16.7511C280.406 17.0867 280.71 17.5397 280.871 18.0534C281.032 18.567 281.043 19.1185 280.902 19.6386C280.762 20.1588 280.477 20.6245 280.083 20.9774L280.093 20.9757Z" fill="url(#paint0_linear_610_162)"/>
                            <defs>
                            <linearGradient id="paint0_linear_610_162" x1="251.861" y1="40.0613" x2="267.299" y2="40.0613" gradientUnits="userSpaceOnUse">
                            <stop offset="0.7249" stop-color="#FFD54F"/>
                            <stop offset="0.725" stop-color="#D2DEE4"/>
                            </linearGradient>
                            </defs>
                            </svg>

                    </div>
                    <h3 class="text-black text-3xl font-bold font-['Outfit'] text-center">10+ Health Experts </h3>
                </div>
                
            <div class="bg-white rounded-[10px] p-16 shadow-[0px_16px_0px_0px_rgba(37,118,95,1.00)] border-4 border-teal-700 flex flex-col items-center gap-4">
            <svg xmlns="http://www.w3.org/2000/svg" width="110" height="110" viewBox="0 0 110 110" fill="none">
  <path d="M58.4359 34.3757V53.0542L73.9562 62.3655C74.7379 62.835 75.3012 63.5959 75.522 64.4806C75.7428 65.3654 75.603 66.3017 75.1335 67.0835C74.664 67.8652 73.9032 68.4285 73.0184 68.6493C72.1336 68.8701 71.1973 68.7303 70.4156 68.2608L53.2281 57.9483C52.7194 57.6427 52.2985 57.2106 52.0063 56.694C51.7141 56.1775 51.5607 55.5941 51.5609 55.0006V34.3757C51.5609 33.464 51.923 32.5896 52.5677 31.945C53.2124 31.3003 54.0867 30.9382 54.9984 30.9382C55.9101 30.9382 56.7844 31.3003 57.4291 31.945C58.0737 32.5896 58.4359 33.464 58.4359 34.3757ZM97.5632 24.3253C96.9352 24.0647 96.244 23.9963 95.577 24.1286C94.9101 24.2609 94.2973 24.588 93.8163 25.0686L88.514 30.3839C87.1261 28.8757 85.6952 27.376 84.1742 25.8335C78.4415 20.1002 71.1464 16.1834 63.2004 14.5724C55.2544 12.9615 47.0098 13.728 39.4969 16.7759C31.984 19.8239 25.5359 25.0183 20.9583 31.7101C16.3806 38.4018 13.8765 46.2942 13.7587 54.401C13.641 62.5078 15.9149 70.4695 20.2962 77.2914C24.6776 84.1132 30.9721 89.4927 38.3933 92.7576C45.8146 96.0225 54.0334 97.028 62.0228 95.6486C70.0122 94.2691 77.418 90.5658 83.3148 85.0014C83.6432 84.6911 83.9072 84.3191 84.0919 83.9067C84.2765 83.4943 84.3781 83.0495 84.3909 82.5979C84.4037 82.1462 84.3274 81.6964 84.1663 81.2743C84.0053 80.8521 83.7626 80.4658 83.4523 80.1374C83.1419 79.809 82.7699 79.5449 82.3575 79.3603C81.9451 79.1756 81.5004 79.074 81.0487 79.0612C80.5971 79.0485 80.1473 79.1248 79.7251 79.2858C79.3029 79.4469 78.9166 79.6895 78.5882 79.9999C73.6747 84.6362 67.504 87.7219 60.8469 88.8716C54.1898 90.0212 47.3416 89.1839 41.1577 86.4641C34.9737 83.7443 29.7283 79.2626 26.0766 73.579C22.425 67.8954 20.529 61.2618 20.6255 54.5069C20.722 47.752 22.8068 41.1752 26.6193 35.5983C30.4319 30.0213 35.8032 25.6914 42.0623 23.1494C48.3214 20.6074 55.1908 19.966 61.8123 21.3054C68.4338 22.6448 74.5138 25.9055 79.2929 30.6803C80.814 32.2186 82.2449 33.7311 83.637 35.2479L76.6288 42.2561C76.1476 42.7369 75.8197 43.3496 75.6869 44.0168C75.554 44.6839 75.6221 45.3755 75.8825 46.004C76.1429 46.6324 76.5839 47.1695 77.1497 47.5472C77.7155 47.9249 78.3806 48.1262 79.0609 48.1256H96.2484C97.1601 48.1256 98.0344 47.7635 98.6791 47.1188C99.3237 46.4742 99.6859 45.5998 99.6859 44.6881V27.5007C99.6857 26.8208 99.484 26.1562 99.1062 25.591C98.7283 25.0258 98.1914 24.5853 97.5632 24.3253Z" fill="#25765F"/>
</svg>
            <h3 class="text-black text-3xl font-bold font-['Outfit'] text-center">12+ Years of Experience</h3>
                </div>
                
                <div class="bg-white rounded-[10px] p-16 shadow-[0px_16px_0px_0px_rgba(37,118,95,1.00)] border-4 border-teal-700 flex flex-col items-center gap-4">
                    <svg width="107" height="108" viewBox="0 0 107 108" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M53.5 10.5312C44.9027 10.5313 36.4985 13.0806 29.3501 17.8571C22.2017 22.6335 16.6302 29.4224 13.3401 37.3652C10.0501 45.3081 9.18926 54.0482 10.8665 62.4803C12.5438 70.9124 16.6838 78.6578 22.763 84.737C28.8422 90.8163 36.5876 94.9563 45.0197 96.6335C53.4518 98.3108 62.1919 97.4499 70.1348 94.1599C78.0777 90.8698 84.8666 85.2983 89.643 78.1499C94.4194 71.0015 96.9688 62.5973 96.9688 54C96.9566 42.4751 92.373 31.4257 84.2236 23.2764C76.0743 15.1271 65.0249 10.5434 53.5 10.5312ZM38.4531 40.625C39.4451 40.625 40.4149 40.9192 41.2397 41.4703C42.0645 42.0214 42.7074 42.8047 43.087 43.7212C43.4666 44.6377 43.5659 45.6462 43.3724 46.6191C43.1789 47.5921 42.7012 48.4858 41.9997 49.1872C41.2983 49.8887 40.4046 50.3663 39.4316 50.5599C38.4587 50.7534 37.4502 50.6541 36.5337 50.2745C35.6173 49.8948 34.8339 49.252 34.2828 48.4272C33.7317 47.6023 33.4375 46.6326 33.4375 45.6406C33.4375 44.3104 33.9659 43.0347 34.9066 42.094C35.8472 41.1534 37.1229 40.625 38.4531 40.625ZM73.1111 65.7031C68.8102 73.1388 61.6629 77.4062 53.5 77.4062C45.3371 77.4062 38.1898 73.143 33.8889 65.7031C33.647 65.3225 33.4845 64.897 33.4114 64.452C33.3382 64.007 33.3557 63.5518 33.463 63.1138C33.5703 62.6757 33.7651 62.264 34.0357 61.9032C34.3062 61.5424 34.647 61.2401 35.0374 61.0144C35.4278 60.7887 35.8599 60.6443 36.3076 60.5899C36.7552 60.5356 37.2093 60.5723 37.6424 60.6979C38.0755 60.8236 38.4787 61.0355 38.8278 61.3211C39.1769 61.6066 39.4646 61.9598 39.6736 62.3594C42.7958 67.7553 47.7028 70.7187 53.5 70.7187C59.2972 70.7187 64.2042 67.7512 67.3264 62.3594C67.5355 61.9598 67.8232 61.6066 68.1722 61.3211C68.5213 61.0355 68.9245 60.8236 69.3576 60.6979C69.7907 60.5723 70.2448 60.5356 70.6925 60.5899C71.1401 60.6443 71.5722 60.7887 71.9626 61.0144C72.3531 61.2401 72.6938 61.5424 72.9644 61.9032C73.2349 62.264 73.4297 62.6757 73.537 63.1138C73.6443 63.5518 73.6619 64.007 73.5887 64.452C73.5155 64.897 73.353 65.3225 73.1111 65.7031ZM68.5469 50.6562C67.5549 50.6562 66.5852 50.3621 65.7604 49.811C64.9355 49.2598 64.2927 48.4765 63.9131 47.56C63.5334 46.6435 63.4341 45.6351 63.6276 44.6621C63.8212 43.6892 64.2989 42.7955 65.0003 42.094C65.7018 41.3926 66.5955 40.9149 67.5684 40.7214C68.5413 40.5278 69.5498 40.6272 70.4663 41.0068C71.3828 41.3864 72.1661 42.0293 72.7172 42.8541C73.2684 43.6789 73.5625 44.6486 73.5625 45.6406C73.5625 46.9708 73.0341 48.2466 72.0935 49.1872C71.1529 50.1278 69.8771 50.6562 68.5469 50.6562Z" fill="#25765F"/>
</svg>
                    <h3 class="text-black text-3xl font-bold font-['Outfit'] text-center">10,000+ Lifestyles Changed </h3>
                </div>
</div>
        </div>   
    </section>
  <!-- </main> -->

</div>

   



<?php get_footer(); ?>