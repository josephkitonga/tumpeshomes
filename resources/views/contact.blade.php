@extends('layouts.app-inner')

@section('content')
<main>

<!-- contact section -->
<section class="pt-115px pb-70px">
  <div class="container">
    <!-- section heading -->
    <div class="text-center mb-50px">
      <p class="text-sm md:text-15px lg:text-base text-secondary-color bg-secondary-color bg-opacity-10 capitalize 1b-15px py-0.5 px-5 mb-15px rounded-full inline-block font-semibold">
        <span class="leading-1.3">Contact Us</span>
      </p>
      <h2 class="text-2xl sm:text-3xl md:text-26px lg:text-3xl xl:text-44px text-heading-color font-bold">
        <span class="leading-1.3">Get In Touch</span>
      </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-30px">
      <!-- contact form -->
      <div class="contact-form">
        <form class="bg-white p-30px lg:p-50px shadow-box-shadow-1">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-30px mb-30px">
            <div>
              <input type="text" placeholder="Your Name" class="text-paragraph-color pl-5 pr-10 placeholder:text-paragraph-color outline-none border-2 border-border-color-9 focus:border focus:border-secondary-color h-65px block w-full rounded-none placeholder:opacity-50">
            </div>
            <div>
              <input type="email" placeholder="Your Email" class="text-paragraph-color pl-5 pr-10 placeholder:text-paragraph-color outline-none border-2 border-border-color-9 focus:border focus:border-secondary-color h-65px block w-full rounded-none placeholder:opacity-50">
            </div>
          </div>
          <div class="mb-30px">
            <input type="text" placeholder="Subject" class="text-paragraph-color pl-5 pr-10 placeholder:text-paragraph-color outline-none border-2 border-border-color-9 focus:border focus:border-secondary-color h-65px block w-full rounded-none placeholder:opacity-50">
          </div>
          <div class="mb-30px">
            <textarea placeholder="Your Message" class="text-paragraph-color pl-5 pr-10 placeholder:text-paragraph-color outline-none border-2 border-border-color-9 focus:border focus:border-secondary-color h-200px block w-full rounded-none placeholder:opacity-50"></textarea>
          </div>
          <div>
            <button type="submit" class="text-sm md:text-base text-white relative group whitespace-nowrap font-normal mb-0 transition-all duration-300 border border-secondary-color hover:border-heading-color inline-block">
              <span class="inline-block absolute top-0 right-0 w-full h-full bg-secondary-color group-hover:bg-black hover:bg-primary-cogroup-lor z-1 group-hover:w-0 transition-all duration-300"></span>
              <span class="relative z-10 px-5 md:px-25px lg:px-10 py-10px md:py-3 lg:py-17px group-hover:text-heading-color leading-23px">Send Message</span>
            </button>
          </div>
        </form>
      </div>

      <!-- contact info -->
      <div class="contact-info">
        <div class="bg-white p-30px lg:p-50px shadow-box-shadow-1 h-full">
          <h3 class="text-2xl font-bold text-heading-color mb-30px">Contact Information</h3>
          
          <div class="mb-30px">
            <h4 class="text-lg font-semibold text-heading-color mb-15px">Office Location</h4>
            <p class="text-sm leading-1.8">
              <i class="flaticon-pin text-secondary-color mr-2"></i>
              Westlands Business District,<br>
              Nairobi, Kenya
            </p>
          </div>

          <div class="mb-30px">
            <h4 class="text-lg font-semibold text-heading-color mb-15px">Contact Details</h4>
            <ul class="space-y-2">
              <li class="text-sm leading-1.8">
                <i class="fas fa-phone text-secondary-color mr-2"></i>
                <a href="tel:+254700000000" class="hover:text-secondary-color">+254 700 000 000</a>
              </li>
              <li class="text-sm leading-1.8">
                <i class="fas fa-envelope text-secondary-color mr-2"></i>
                <a href="mailto:info@patahome.com" class="hover:text-secondary-color">info@patahome.com</a>
              </li>
            </ul>
          </div>

          <div class="mb-30px">
            <h4 class="text-lg font-semibold text-heading-color mb-15px">Business Hours</h4>
            <ul class="space-y-2">
              <li class="text-sm leading-1.8">
                <i class="far fa-clock text-secondary-color mr-2"></i>
                Monday - Friday: 8:00 AM - 6:00 PM
              </li>
              <li class="text-sm leading-1.8">
                <i class="far fa-clock text-secondary-color mr-2"></i>
                Saturday: 9:00 AM - 4:00 PM
              </li>
              <li class="text-sm leading-1.8">
                <i class="far fa-clock text-secondary-color mr-2"></i>
                Sunday: Closed
              </li>
            </ul>
          </div>

          <div>
            <h4 class="text-lg font-semibold text-heading-color mb-15px">Follow Us</h4>
            <ul class="flex gap-4">
              <li>
                <a href="#" class="w-10 h-10 flex items-center justify-center bg-section-bg-1 hover:bg-secondary-color hover:text-white transition-all duration-300">
                  <i class="fab fa-facebook-f"></i>
                </a>
              </li>
              <li>
                <a href="#" class="w-10 h-10 flex items-center justify-center bg-section-bg-1 hover:bg-secondary-color hover:text-white transition-all duration-300">
                  <i class="fab fa-twitter"></i>
                </a>
              </li>
              <li>
                <a href="#" class="w-10 h-10 flex items-center justify-center bg-section-bg-1 hover:bg-secondary-color hover:text-white transition-all duration-300">
                  <i class="fab fa-instagram"></i>
                </a>
              </li>
              <li>
                <a href="#" class="w-10 h-10 flex items-center justify-center bg-section-bg-1 hover:bg-secondary-color hover:text-white transition-all duration-300">
                  <i class="fab fa-linkedin-in"></i>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- map section -->
<section class="pb-70px">
  <div class="container">
    <div class="h-400px lg:h-500px">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.8192213761124!2d36.8052!3d-1.2657!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f10d5e2b3d0c1%3A0x1f0a98c6f5c5c5c5!2sWestlands%2C%20Nairobi!5e0!3m2!1sen!2ske!4v1620000000000!5m2!1sen!2ske" 
        width="100%" 
        height="100%" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy">
      </iframe>
    </div>
  </div>
</section>
</main>
@endsection 