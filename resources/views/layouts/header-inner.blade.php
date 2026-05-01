<!-- header area start -->
<header>
  <!-- header top -->
  <div class="bg-section-bg-6">
    <div class="container text-white text-13px md:text-sm font-bold">
      <div
        class="flex justify-center md:justify-between items-center flex-wrap md:flex-nowrap"
      >
        <div class="flex justify-center md:block pt-2 md:pt-0">
          <ul
            class="basis-full md:basis-auto flex gap-6 lg:gap-9 items-center"
          >
            <li>
              <a
                class="hover:text-secondary-color"
                href="mailto:info@patahome.com"
                ><i
                  class="icon-mail text-secondary-color font-bold mr-0.5"
                ></i>
                info@patahome.com</a
              >
            </li>
            <li>
              <a class="hover:text-secondary-color" href="{{ route('home') }}"
                ><i
                  class="icon-placeholder text-secondary-color font-bold mr-0.5"
                ></i>
                Nairobi, Kenya</a
              >
            </li>
          </ul>
        </div>

        <div
          class="basis-full md:basis-auto flex justify-center md:block py-5px md:py-0"
        >
          <ul class="text flex items-center gap-15px">
            <li>
              <a href="https://www.facebook.com" title="Facebook"
                ><i class="fab fa-facebook-f font-bold"></i
              ></a>
            </li>
            <li>
              <a href="https://www.twitter.com" title="Twitter"
                ><i class="fab fa-twitter font-bold"></i
              ></a>
            </li>
            <li>
              <a href="https://www.instagram.com" title="Instagram"
                ><i class="fab fa-instagram font-bold"></i
              ></a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <!-- navbar main -->
  <div class="sticky-header z-xl bg-white transition-all duration-700">
    <div
      class="container flex flex-col md:flex-row justify-center md:justify-between items-center relative py-21px"
    >
      <!-- logo area -->
      <div class="mt-10px mb-22px md:mt-0 md:mb-0 leading-1">
        <a href="{{ route('home') }}">
          <img src="{{ asset('assets/img/logo.png') }}" alt="PataHome" class="h-8 w-auto">
        </a>
      </div>
      <nav class="flex-grow hidden xl:block">
        <ul class="flex items-center justify-center gap-15px xl:gap-5">
          <!-- item 1 -->
          <li class="relative group">
            <a
              href="{{ route('home') }}"
              class="text-lg xl:text-15px 2xl:text-lg text-heading-color hover:text-secondary-color font-semibold whitespace-nowrap pl-10px py-22px"
              >Home</a
            >
          </li>
         
          <li>
            <a href="{{ route('contact') }}" class="text-lg xl:text-15px 2xl:text-lg text-heading-color hover:text-secondary-color font-semibold whitespace-nowrap pl-10px py-22px">Contact</a>
          </li>
        </ul>
      </nav>
      <!-- header right -->
      <div>
        <ul class="flex items-center gap-10px">
          <li class="hidden xl:block" style="display: none;">
            <a
              href="#"
              class="px-30px py-14px ml-43px text-lg xl:text-15px 2xl:text-lg bg-secondary-color hover:bg-section-bg-1 font-semibold text-white hover:text-primary-color inline-block"
              >Add Listing</a
            >
          </li>
          <li class="block xl:hidden">
            <div
              class="show-drawer d-xl-none h-50px w-50px text-heading-color shadow-box-shadow-1 flex justify-center items-center transition-all duration-300 relative bg-white"
            >
              <a href="#ltn__utilize-drawer " class="utilize-toggle">
                <svg viewBox="0 0 800 600">
                  <path
                    d="M300,220 C300,220 520,220 540,220 C740,220 640,540 520,420 C440,340 300,200 300,200"
                    id="top"
                  ></path>
                  <path d="M300,320 L540,320" id="middle"></path>
                  <path
                    d="M300,210 C300,210 520,210 540,210 C740,210 640,530 520,410 C440,330 300,190 300,190"
                    id="bottom"
                    transform="translate(480, 320) scale(1, -1) translate(-480, -318) "
                  ></path>
                </svg>
              </a>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <!-- mobile menu -->
  <div class="drawer-container mobile-menu-container">
    <div
      class="drawer-overlay fixed top-0 left-0 w-full h-full bg-black -z-1 close-drawer opacity-0 transition-all duration-300 invisible cursor-zoom-out block xl:hidden"
    ></div>
    <div
      class="drawer mobile-menu fixed top-0 -left-[300px] xs:-left-[400px] px-5 xs:px-10 py-50px w-300px xs:w-100 h-full transition-all duration-500 shadow-dropdown-secodary bg-whiteColor z-high block xl:hidden bg-white"
    >
      <div class="pr-15px overflow-auto h-full">
        <!-- mobile menu wrapper -->
        <div>
          <!-- mobile logo area -->
          <div
            class="flex justify-between items-center border-b border-border-primary pt-3px pb-10px mb-25px"
          >
            <div>
              <a href="{{ route('home') }}">
                <img src="{{ asset('assets/img/logo.png') }}" alt="PataHome" class="h-6 w-auto">
              </a>
            </div>
            <div>
              <button class="close-drawer text-black text-3xl px-15px py-2">
                ×
              </button>
            </div>
          </div>

          <!-- search input  -->
          <div class="mb-50px">
            <form class="w-full relative">
              <input
                type="text"
                placeholder="Search..."
                class="text-sm text-paragraph-color pl-5 pr-50px placeholder:text-paragraph-color outline-none border-2 border-border-color-9 focus:border focus:border-secondary-color h-65px block w-full rounded-none"
              >
              <button
                type="submit"
                class="absolute top-1/2 -translate-y-1/2 right-7 text-heading-color"
              >
                <i class="icon-search text-lg font-bold"></i>
              </button>
            </form>
          </div>

          <!-- mobile menu accordions -->
          <div
            class="border-b border-border-primary dark:border-borderColor-dark pb-8"
          >
            <ul class="accordion-container">
              <li class="accordion mt-4">
                <!-- accordion header -->
                <div
                  class="accordion-controller flex items-center justify-between cursor-pointer hover:text-secondary-color uppercase text-sm lg:text-base py-2 lg:py-2.5"
                >
                  Home
                  <button class="px-3 h-full">
                    <span
                      class="w-[10px] h-0.5 bg-gray1 block dark:bg-whiteColor bg-opacity-75"
                    ></span
                    ><span
                      class="w-[10px] h-0.5 bg-gray1 block dark:bg-whiteColor bg-opacity-75 rotate-90 -mt-[2px] transition-all duration-500"
                    ></span>
                  </button>
                </div>
              </li>
              <li class="accordion mt-4">
                <!-- accordion header -->
                <div
                  class="accordion-controller flex items-center justify-between cursor-pointer hover:text-secondary-color uppercase text-sm lg:text-base py-2 lg:py-2.5"
                >
                  Properties
                  <button class="px-3 h-full">
                    <span
                      class="w-[10px] h-0.5 bg-gray1 block dark:bg-whiteColor bg-opacity-75"
                    ></span
                    ><span
                      class="w-[10px] h-0.5 bg-gray1 block dark:bg-whiteColor bg-opacity-75 rotate-90 -mt-[2px] transition-all duration-500"
                    ></span>
                  </button>
                </div>
              </li>
              <li class="accordion mt-4">
                <!-- accordion header -->
                <div
                  class="accordion-controller flex items-center justify-between cursor-pointer hover:text-secondary-color uppercase text-sm lg:text-base py-2 lg:py-2.5"
                >
                  About
                  <button class="px-3 h-full">
                    <span
                      class="w-[10px] h-0.5 bg-gray1 block dark:bg-whiteColor bg-opacity-75"
                    ></span
                    ><span
                      class="w-[10px] h-0.5 bg-gray1 block dark:bg-whiteColor bg-opacity-75 rotate-90 -mt-[2px] transition-all duration-500"
                    ></span>
                  </button>
                </div>
              </li>
              <li class="mt-4">
                <!-- accordion header -->
                <a
                  href="{{ route('contact') }}"
                  class="accordion-controller flex items-center justify-between cursor-pointer hover:text-secondary-color uppercase text-sm lg:text-base py-2 lg:py-2.5"
                >
                  CONTACT</a
                >
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>
<!-- header area end --> 