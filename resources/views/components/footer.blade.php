<!-- Footer component extracted from welcome.blade.php. Converted inline styles into brand classes and Tailwind utilities. -->
<footer class="footer-gradient text-white">
  <div class="max-w-7xl mx-auto px-8 py-10">
    
    <div class="grid md:grid-cols-4 gap-8 items-start">
      
      <!-- Logo + About -->
      <div>
        <div class="flex items-center gap-3 mb-3">
          <img src="{{ asset('https://inzpect.com/assets/logos-C1wbPqBH.gif ') }} " class="footer-logo" alt="logo">
          <h2>
          <span class="text-white font-light text-2xl whitespace-nowrap brand-handwriting">Inzpect</span>
          <span class="text-white font-light text-2xl italic brand-times">Technologies Inc.</span>
          </h2>
        </div>
        <p class="text-sm leading-relaxed text-gray-200">
          Inzpect Technologies, Inc. is engaged in the Design and Manufacture of Machines,
          System Integration, Machine Rehabilitation/Upgrade, Vision Development &
          Integrations and other related Services.
        </p>
      </div>

      <!-- Contact -->
      <div class="border-l border-white/40 pl-6 font-['Inter']">
        <h3 class="text-xl font-semibold mb-4">Contact Us</h3>
        <p class="text-sm text-gray-200 leading-relaxed">
          Lot 23 Block 6 Phase 1 C5 Service Rd.<br>
          Pinagsama Village, Taguig City Metro Manila,<br>
          Philippines 1630
        </p>
        <div class="mt-4 text-base text-gray-200 space-y-2">
          <p>+63 (2) 85539142</p>
          <p>+63 (2) 85539143</p>
          <p>+63 (2) 88015198</p>
        </div>
      </div>

      <!-- Links -->
      <div class="border-l border-white/40 pl-6">
        <ul class="space-y-4 text-base font-['Inter'] font-medium leading-relaxed">
          <li><a href="#" class="hover:text-[var(--brand-yellow)] transition-colors duration-300">Home</a></li>
          <li><a href="#" class="hover:text-[var(--brand-yellow)] transition-colors duration-300">Products</a></li>
          <li><a href="#" class="hover:text-[var(--brand-yellow)] transition-colors duration-300">About Us</a></li>
          <li><a href="#" class="hover:text-[var(--brand-yellow)] transition-colors duration-300">Careers</a></li>
          <li><a href="#" class="hover:text-[var(--brand-yellow)] transition-colors duration-300">Blog</a></li>
          <li><a href="#" class="hover:text-[var(--brand-yellow)] transition-colors duration-300">Contacts</a></li>
        </ul>
      </div>

      <!-- Social -->
      <div class="flex flex-col justify-center border-l border-white/40 pl-6">
        <h3 class="text-lg font-semibold mb-4 text-center">GET IN TOUCH</h3>
        <div class="flex gap-6 text-2xl justify-center">
          <a href="#" class="hover:text-gray-300"><i class="fab fa-facebook hover:text-[var(--brand-yellow)]"></i></a>
          <a href="#" class="hover:text-gray-300"><i class="fab fa-linkedin hover:text-[var(--brand-yellow)]"></i></a>
          <a href="#" class="hover:text-gray-300"><i class="fab fa-facebook-messenger hover:text-[var(--brand-yellow)]"></i></a>
          <a href="#" class="hover:text-gray-300"><i class="fas fa-envelope hover:text-[var(--brand-yellow)]"></i></a>
        </div>
      </div>
    </div>
  </div>
    <div class="border-t border-white/30">
    <div class="max-w-7xl mx-auto px-8 py-4 text-center text-sm text-gray-200">
      © {{ date('Y') }} Inzpect Technologies Inc. All rights reserved.
    </div>
  </div>
</footer>
