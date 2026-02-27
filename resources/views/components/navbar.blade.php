<!-- Navbar component extracted from welcome.blade.php. Inline styles converted to utility classes + brand classes. -->
<header class="fixed top-0 left-0 w-full z-50 bg-white shadow-md">
  <nav aria-label="Global" class="flex items-center justify-between p-6 lg:px-8">
    <div class="flex lg:flex-1 items-center justify-between">
        <a href="#" class="flex items-center gap-3 -m-1.5 p-1.5">
          <img src="{{ asset('https://inzpect.com/assets/logos-C1wbPqBH.gif') }}" 
              alt="Inzpect logo"
              class="h-8 w-auto" />
          <!-- Text container -->
          <div class="flex flex-col sm:flex-row sm:items-center gap-0 sm:gap-1">
            <span class="text-black font-light text-xl sm:text-2xl italic mr-2 brand-handwriting">Inzpect</span>
            <span class="text-black font-light text-base sm:text-2xl italic brand-times">Technologies Inc.</span>
          </div>
        </a>
    </div>
    <div class="flex lg:hidden">
      <button type="button" command="show-modal" commandfor="mobile-menu" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-black-200">
        <span class="sr-only">Open main menu</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
          <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
      </button>
    </div>
    <div class="hidden lg:flex lg:gap-x-12 lg:justify-end items-center">
      <a href="#" class="font-['Inter'] text-base font-medium text-black hover:text-[var(--brand-yellow)] transition-colors duration-300">Home</a>
                <el-dropdown class="inline-block">
          <button class="inline-flex w-full justify-center items-center gap-x-4 rounded-md px-3 py-2 text-base font-medium text-black inset-ring-1 inset-ring-gray-300 hover:text-[var(--brand-yellow)] transition-colors duration-300">
            Products
            <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="mr-1 h-5 w-5 text-black-400 transition-transform duration-300 data-open:rotate-180">
              <path d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" fill-rule="evenodd" />
            </svg>
          </button>
          <el-menu anchor="bottom end" popover class="w-56 origin-top-right rounded-md bg-gray-800 outline-1 -outline-offset-1 outline-white/10 transition transition-discrete [--anchor-gap:--spacing(2)] data-closed:scale-95 data-closed:transform data-closed:opacity-0 data-enter:duration-100 data-enter:ease-out data-leave:duration-75 data-leave:ease-in">
            <div class="py-1">
              <a href="#" class="block px-4 py-2 text-sm text-black-300 focus:bg-white/5 focus:text-white focus:outline-hidden">Account settings</a>
              <a href="#" class="block px-4 py-2 text-sm text-black-300 focus:bg-white/5 focus:text-white focus:outline-hidden">Support</a>
              <a href="#" class="block px-4 py-2 text-sm text-black-300 focus:bg-white/5 focus:text-white focus:outline-hidden">License</a>
            </div>
          </el-menu>
        </el-dropdown>
      <a href="#" class="font-['Inter'] text-base font-medium text-black hover:text-[var(--brand-yellow)] transition-colors duration-300">About Us</a>
      <a href="#" class="font-['Inter'] text-base font-medium text-black hover:text-[var(--brand-yellow)] transition-colors duration-300">Careers</a>
      <a href="#" class="font-['Inter'] text-base font-medium text-black hover:text-[var(--brand-yellow)] transition-colors duration-300">Blog</a>
      <a href="#" class="font-['Inter'] text-base font-medium text-black hover:text-[var(--brand-yellow)] transition-colors duration-300">Contacts</a>
      <a href="#" class="font-['Inter'] text-base font-medium text-black bg-[var(--brand-yellow)] px-2 py-2 rounded-lg hover:opacity-90 transition">Send Inquiry</a>
    </div>
  </nav>
  <el-dialog>
    <dialog id="mobile-menu" class="backdrop:bg-transparent lg:hidden">
      <div tabindex="0" class="fixed inset-0 focus:outline-none">
        <el-dialog-panel class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-gray-900 p-6 sm:max-w-sm sm:ring-1 sm:ring-gray-100/10">
          <div class="flex items-center justify-between">
            <a href="#" class="flex items-center gap-2 -m-1.5 p-1.5">
              <img src="{{ asset('https://inzpect.com/assets/logos-C1wbPqBH.gif ') }}" alt="Inzpect Logo" class="h-8 w-auto" />
              <span class="text-white font-light text-l brand-handwriting">Inzpect</span>
              <span class="text-white font-light text-xl italic font-[Times_New_Roman]">Technologies Inc.</span>
            </a>
            <button type="button" command="close" commandfor="mobile-menu" class="-m-2.5 rounded-md p-2.5 text-gray-200">
              <span class="sr-only">Close menu</span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </button>
          </div>
          <div class="mt-6 flow-root">
            <div class="-my-6 divide-y divide-white/10">
              <div class="space-y-2 py-6">
                <a href="#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">Home</a>
                <a href="#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">Products</a>
                <a href="#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">About Us</a>
                <a href="#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">Careers</a>
                <a href="#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">Blog</a>
                <a href="#" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">Contacts</a>
              </div>
              <div class="py-6">
                <a href="#" class="-mx-3 block rounded-lg px-3 py-2.5 text-base/7 font-semibold text-white hover:bg-white/5">Log in</a>
              </div>
            </div>
          </div>
        </el-dialog-panel>
      </div>
    </dialog>
  </el-dialog>
</header>
