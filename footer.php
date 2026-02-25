<footer class="py-10 md:py-20 bg-[#25765F]">
    <div class="max-w-[1384px] mx-auto px-4 md:px-8 lg:px-16">
        <div class="flex flex-col items-center gap-8">
            <div class="max-w-4xl flex flex-col items-center gap-6 md:gap-11">
                <h2 class="text-white text-2xl md:text-3xl lg:text-5xl font-normal font-['Outfit'] text-center">
                    Our team of experts are ready to discuss your needs and tailor a solution that works for you
                </h2>

                <a href="https://wa.link/3zfxlk">
                    <button class="px-6 py-2 md:px-7 md:py-3 bg-rose-100 rounded-full shadow-[0px_4px_0px_0px_rgba(0,0,0,1.00)] border border-black text-black text-base font-medium font-['Outfit'] hover:bg-rose-200 transition-colors">
                        Book an appointment
                    </button>
                </a>

                <div class="w-32 h-32 md:w-44 md:h-44 relative">
                    <img class="w-full h-full rounded-full object-cover footer-logo-image"
                        src="https://theeatwellplate.in/wp-content/uploads/2026/02/the-eat-well-plate-logo.png"
                        alt="Company Logo" />
                </div>

                <nav class="flex flex-wrap justify-center items-center gap-4 md:gap-6 lg:gap-10">
                    <a href="/terms-and-conditions/" class="text-white hover:text-gray-300">Terms & Conditions</a>
                    <a href="/blog" class="text-white hover:text-gray-300">Our Blog</a>
                    <a href="/contact-us/" class="text-white hover:text-gray-300">Contact us</a>
                    <a href="/packages/" class="text-white hover:text-gray-300">Our Packages</a>
                </nav>
            </div>

            <div class="w-full flex flex-col items-center gap-4 md:gap-8">
                <div class="w-full h-px bg-white"></div>
                <p class="text-white text-center">
                    Copyright © The Eat Well Plate <?php echo date('Y'); ?>. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</footer>
<button id="backToTop" aria-label="Back to top">
    ↑
</button>
  <!-- Phone Popup Modal -->
<div id="phoneModal"
  class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

  <div class="bg-white rounded-xl p-6 text-center shadow-xl max-w-sm w-full">
    <h3 class="text-xl font-semibold mb-2">Call Us</h3>
    <p class="text-lg mb-4">+91 82838 20521</p>

    <button onclick="closeModal()"
      class="px-4 py-2 bg-teal-700 text-white rounded-lg">
      Close
    </button>
  </div>
</div>



    <script>
  const buttons = document.querySelectorAll(".callBtn");
  const modal = document.getElementById("phoneModal");

  function isMobile() {
    return /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);
  }

  buttons.forEach(btn => {
    btn.addEventListener("click", function () {
      if (isMobile()) {
        window.location.href = "tel:+918283820521";
      } else {
        modal.classList.remove("hidden");
        modal.classList.add("flex");
      }
    });
  });

  function closeModal() {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
  }
</script>


<script>
const backToTopBtn = document.getElementById("backToTop");

window.addEventListener("scroll", () => {
  if (window.scrollY > 300) {
    backToTopBtn.style.display = "flex";
  } else {
    backToTopBtn.style.display = "none";
  }
});

backToTopBtn.addEventListener("click", () => {
  window.scrollTo({
    top: 0,
    behavior: "smooth"
  });
});
</script>

<style>
#backToTop {
    position: fixed;
    bottom: 25px;
    left: 25px;   /* moved from right to left */
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #fff1f2;
    color: #000;
    border: 1px solid #000;
    font-size: 20px;
    font-weight: bold;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
    z-index: 999;
}

#backToTop:hover {
    transform: translateY(-4px);
}

    
.footer-logo-image {
    background: url(https://theeatwellplate.in/wp-content/uploads/2025/08/Ellipse-10-1.png);
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
}
.welcome-message{
    display: none;
}
</style>

<?php wp_footer(); ?>
</body>
</html>
