@extends('layouts.app')

@section('title', 'About Us - Luxury Cars')

@section('styles')
<style>
     .about-hero {
          background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1493238792000-8113da705763?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
          background-size: cover;
          background-position: center;
          height: 50vh;
          display: flex;
          align-items: center;
          color: white;
     }

     .team-member {
          transition: transform 0.3s ease;
     }

     .team-member:hover {
          transform: translateY(-10px);
     }

     .stat-card {
          background: #f8f9fa;
          border-radius: 10px;
          padding: 30px;
          text-align: center;
          transition: all 0.3s ease;
     }

     .stat-card:hover {
          background: #e9ecef;
          transform: scale(1.05);
     }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="about-hero">
     <div class="container mx-auto px-6 text-center">
          <h1 class="text-4xl md:text-5xl font-bold mb-4 heading-font">About Luxury Motors</h1>
          <p class="text-xl md:text-2xl max-w-2xl mx-auto">Your premier destination for luxury and performance vehicles since 1995</p>
     </div>
</section>

<!-- History Section -->
<section class="py-16 bg-white">
     <div class="container mx-auto px-6">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
               <div>
                    <h2 class="text-3xl font-bold mb-6 heading-font">Our Story</h2>
                    <p class="text-gray-700 mb-4">Founded in 1995, Luxury Motors has established itself as the leading provider of premium vehicles for discerning clients. What began as a small family business has grown into a renowned dealership with an international reputation for excellence.</p>
                    <p class="text-gray-700 mb-4">Our mission is simple: to connect automotive enthusiasts with their dream vehicles while providing an unparalleled customer experience. We believe that purchasing a luxury car should be as exceptional as the vehicle itself.</p>
                    <p class="text-gray-700">Over the years, we've built relationships with clients across the globe, helping them find the perfect vehicle to match their lifestyle and aspirations. Our team of experts brings decades of industry experience to ensure every client receives personalized service.</p>
               </div>
               <div>
                    <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1973&q=80" alt="Luxury Motors dealership" class="rounded-lg shadow-lg">
               </div>
          </div>
     </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-gray-900 text-white">
     <div class="container mx-auto px-6">
          <h2 class="text-3xl font-bold text-center mb-12 heading-font">By The Numbers</h2>
          <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
               <div class="stat-card">
                    <p class="text-4xl font-bold text-yellow-500">28</p>
                    <p class="text-lg">Years in Business</p>
               </div>
               <div class="stat-card">
                    <p class="text-4xl font-bold text-yellow-500">5,000+</p>
                    <p class="text-lg">Vehicles Sold</p>
               </div>
               <div class="stat-card">
                    <p class="text-4xl font-bold text-yellow-500">98%</p>
                    <p class="text-lg">Customer Satisfaction</p>
               </div>
               <div class="stat-card">
                    <p class="text-4xl font-bold text-yellow-500">50+</p>
                    <p class="text-lg">Brands Available</p>
               </div>
          </div>
     </div>
</section>

<!-- Team Section -->
<section class="py-16 bg-white">
     <div class="container mx-auto px-6">
          <h2 class="text-3xl font-bold text-center mb-12 heading-font">Our Leadership Team</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
               <div class="team-member text-center">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1974&q=80" alt="John Smith" class="w-48 h-48 object-cover rounded-full mx-auto mb-4">
                    <h3 class="text-xl font-bold">John Smith</h3>
                    <p class="text-yellow-600">Founder & CEO</p>
               </div>
               <div class="team-member text-center">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1976&q=80" alt="Sarah Johnson" class="w-48 h-48 object-cover rounded-full mx-auto mb-4">
                    <h3 class="text-xl font-bold">Sarah Johnson</h3>
                    <p class="text-yellow-600">Sales Director</p>
               </div>
               <div class="team-member text-center">
                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1974&q=80" alt="Michael Chen" class="w-48 h-48 object-cover rounded-full mx-auto mb-4">
                    <h3 class="text-xl font-bold">Michael Chen</h3>
                    <p class="text-yellow-600">Finance Manager</p>
               </div>
          </div>
     </div>
</section>

<!-- Values Section -->
<section class="py-16 bg-gray-100">
     <div class="container mx-auto px-6">
          <h2 class="text-3xl font-bold text-center mb-12 heading-font">Our Values</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
               <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <i class="fas fa-star text-4xl text-yellow-500 mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">Excellence</h3>
                    <p class="text-gray-700">We strive for excellence in every aspect of our business, from vehicle selection to customer service.</p>
               </div>
               <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <i class="fas fa-shield-alt text-4xl text-yellow-500 mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">Integrity</h3>
                    <p class="text-gray-700">We conduct business with honesty and transparency, building trust with our clients.</p>
               </div>
               <div class="bg-white p-6 rounded-lg shadow-md text-center">
                    <i class="fas fa-users text-4xl text-yellow-500 mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">Community</h3>
                    <p class="text-gray-700">We believe in giving back to the community that has supported us for nearly three decades.</p>
               </div>
          </div>
     </div>
</section>
@endsection