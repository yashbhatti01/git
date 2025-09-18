@extends('layouts.app')

@section('title', 'Services - Luxury Cars')

@section('styles')
<style>
     .services-hero {
          background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1486496572940-2bb2341fdbdf?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
          background-size: cover;
          background-position: center;
          height: 50vh;
          display: flex;
          align-items: center;
          color: white;
     }

     .service-card {
          transition: transform 0.3s ease;
          border-radius: 10px;
          overflow: hidden;
          height: 100%;
     }

     .service-card:hover {
          transform: translateY(-10px);
     }

     .process-step {
          position: relative;
          padding-left: 80px;
          margin-bottom: 40px;
     }

     .process-number {
          position: absolute;
          left: 0;
          top: 0;
          width: 60px;
          height: 60px;
          background: #000;
          color: #fff;
          border-radius: 50%;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 24px;
          font-weight: bold;
     }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="services-hero">
     <div class="container mx-auto px-6 text-center">
          <h1 class="text-4xl md:text-5xl font-bold mb-4 heading-font">Our Services</h1>
          <p class="text-xl md:text-2xl max-w-2xl mx-auto">Comprehensive automotive solutions for luxury vehicle owners</p>
     </div>
</section>

<!-- Services Grid -->
<section class="py-16 bg-white">
     <div class="container mx-auto px-6">
          <h2 class="text-3xl font-bold text-center mb-12 heading-font">What We Offer</h2>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
               <div class="service-card bg-gray-100 shadow-md">
                    <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Luxury Vehicle Sales" class="w-full h-48 object-cover">
                    <div class="p-6">
                         <h3 class="text-xl font-bold mb-2">Luxury Vehicle Sales</h3>
                         <p class="text-gray-700 mb-4">Browse our extensive collection of premium vehicles from the world's most prestigious manufacturers.</p>
                         <a href="{{ route('inventory') }}" class="text-yellow-600 font-semibold hover:underline">Explore Inventory →</a>
                    </div>
               </div>
               <div class="service-card bg-gray-100 shadow-md">
                    <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1974&q=80" alt="Vehicle Financing" class="w-full h-48 object-cover">
                    <div class="p-6">
                         <h3 class="text-xl font-bold mb-2">Vehicle Financing</h3>
                         <p class="text-gray-700 mb-4">Flexible financing options tailored to your needs, with competitive rates and personalized service.</p>
                         <a href="#financing" class="text-yellow-600 font-semibold hover:underline">Learn More →</a>
                    </div>
               </div>
               <div class="service-card bg-gray-100 shadow-md">
                    <img src="https://images.unsplash.com/photo-1494905998402-395d579af36f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Maintenance & Repair" class="w-full h-48 object-cover">
                    <div class="p-6">
                         <h3 class="text-xl font-bold mb-2">Maintenance & Repair</h3>
                         <p class="text-gray-700 mb-4">Expert service from certified technicians using genuine parts to keep your vehicle in perfect condition.</p>
                         <a href="#maintenance" class="text-yellow-600 font-semibold hover:underline">Learn More →</a>
                    </div>
               </div>
               <div class="service-card bg-gray-100 shadow-md">
                    <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Vehicle Customization" class="w-full h-48 object-cover">
                    <div class="p-6">
                         <h3 class="text-xl font-bold mb-2">Vehicle Customization</h3>
                         <p class="text-gray-700 mb-4">Personalize your vehicle with our exclusive customization options and premium accessories.</p>
                         <a href="#customization" class="text-yellow-600 font-semibold hover:underline">Learn More →</a>
                    </div>
               </div>
               <div class="service-card bg-gray-100 shadow-md">
                    <img src="https://images.unsplash.com/photo-1563720223485-7449e155d7f9?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Leasing Options" class="w-full h-48 object-cover">
                    <div class="p-6">
                         <h3 class="text-xl font-bold mb-2">Leasing Options</h3>
                         <p class="text-gray-700 mb-4">Experience the benefits of driving a luxury vehicle with our flexible leasing programs.</p>
                         <a href="#leasing" class="text-yellow-600 font-semibold hover:underline">Learn More →</a>
                    </div>
               </div>
               <div class="service-card bg-gray-100 shadow-md">
                    <img src="https://images.unsplash.com/photo-1560179707-f14e90ef3623?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2076&q=80" alt="Trade-In Services" class="w-full h-48 object-cover">
                    <div class="p-6">
                         <h3 class="text-xl font-bold mb-2">Trade-In Services</h3>
                         <p class="text-gray-700 mb-4">Get the best value for your current vehicle when you upgrade to a new luxury model.</p>
                         <a href="#tradein" class="text-yellow-600 font-semibold hover:underline">Learn More →</a>
                    </div>
               </div>
          </div>
     </div>
</section>

<!-- Financing Section -->
<section id="financing" class="py-16 bg-gray-900 text-white">
     <div class="container mx-auto px-6">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
               <div>
                    <h2 class="text-3xl font-bold mb-6 heading-font">Financing Solutions</h2>
                    <p class="mb-4">We make acquiring your dream vehicle as seamless as possible with our comprehensive financing options. Our financial experts will work with you to create a payment plan that fits your budget and lifestyle.</p>
                    <ul class="list-disc list-inside mb-6 space-y-2">
                         <li>Competitive interest rates</li>
                         <li>Flexible loan terms</li>
                         <li>Quick approval process</li>
                         <li>Lease-to-own options</li>
                         <li>Refinancing available</li>
                    </ul>
                    <a href="{{ route('contact') }}" class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 px-8 rounded-full text-lg transition duration-300 inline-block">
                         Apply for Financing
                    </a>
               </div>
               <div>
                    <img src="https://images.unsplash.com/photo-1582510003544-4d00b7f74220?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Financing services" class="rounded-lg shadow-lg">
               </div>
          </div>
     </div>
</section>

<!-- Process Section -->
<section class="py-16 bg-white">
     <div class="container mx-auto px-6">
          <h2 class="text-3xl font-bold text-center mb-12 heading-font">Our Process</h2>
          <div class="max-w-3xl mx-auto">
               <div class="process-step">
                    <div class="process-number">1</div>
                    <h3 class="text-xl font-bold mb-2">Consultation</h3>
                    <p>We begin by understanding your needs, preferences, and budget to recommend the perfect vehicle.</p>
               </div>
               <div class="process-step">
                    <div class="process-number">2</div>
                    <h3 class="text-xl font-bold mb-2">Vehicle Selection</h3>
                    <p>Browse our inventory or we'll source your desired vehicle from our network of trusted suppliers.</p>
               </div>
               <div class="process-step">
                    <div class="process-number">3</div>
                    <h3 class="text-xl font-bold mb-2">Financing</h3>
                    <p>Our finance experts will work with you to secure the best possible terms for your purchase.</p>
               </div>
               <div class="process-step">
                    <div class="process-number">4</div>
                    <h3 class="text-xl font-bold mb-2">Delivery</h3>
                    <p>We handle all paperwork and deliver your vehicle directly to your doorstep, anywhere in the country.</p>
               </div>
               <div class="process-step">
                    <div class="process-number">5</div>
                    <h3 class="text-xl font-bold mb-2">After-Sales Support</h3>
                    <p>Our relationship continues long after your purchase with comprehensive maintenance and support services.</p>
               </div>
          </div>
     </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-yellow-500">
     <div class="container mx-auto px-6 text-center">
          <h2 class="text-3xl font-bold mb-6 heading-font">Ready to Experience Luxury?</h2>
          <p class="text-xl mb-8 max-w-2xl mx-auto">Contact us today to discuss how we can help you acquire your dream vehicle</p>
          <a href="{{ route('contact') }}" class="bg-black text-white hover:bg-gray-800 font-bold py-3 px-8 rounded-full text-lg transition duration-300 inline-block">
               Get In Touch
          </a>
     </div>
</section>
@endsection