@extends('layouts.app')

@section('title', 'Home - Luxury Cars')

@section('styles')
<style>
     .video-background {
          position: relative;
          width: 100%;
          height: 100vh;
          overflow: hidden;
     }

     .video-background video {
          position: absolute;
          top: 50%;
          left: 50%;
          min-width: 100%;
          min-height: 100%;
          width: auto;
          height: auto;
          transform: translateX(-50%) translateY(-50%);
     }

     .overlay {
          position: absolute;
          top: 0;
          left: 0;
          width: 100%;
          height: 100%;
          background: rgba(0, 0, 0, 0.6);
     }

     .hero-content {
          position: relative;
          z-index: 1;
          height: 100vh;
          display: flex;
          flex-direction: column;
          justify-content: center;
          align-items: center;
          text-align: center;
          color: white;
     }

     .feature-card {
          transition: transform 0.3s ease;
     }

     .feature-card:hover {
          transform: translateY(-10px);
     }
</style>
@endsection

@section('content')
<!-- Hero Section with Video Background -->
<section class="video-background">
     <div class="overlay"></div>
     <video autoplay muted loop playsinline>
          <source src="{{ asset('videos/car-background (2).mp4') }}" type="video/mp4">
          Your browser does not support the video tag.
     </video>
     <div class="hero-content px-4">
          <h1 class="text-4xl md:text-6xl font-bold mb-4 heading-font">Experience Luxury</h1>
          <p class="text-xl md:text-2xl mb-8 max-w-2xl">Discover the finest collection of premium vehicles for the discerning driver</p>
          <a href="{{ route('inventory') }}" class="bg-yellow-500 hover:bg-yellow-600 text-black font-bold py-3 px-8 rounded-full text-lg transition duration-300 transform hover:scale-105">
               Explore Inventory
          </a>
     </div>
</section>

<!-- Featured Cars Section -->
<section class="py-16 bg-white">
     <div class="container mx-auto px-6">
          <h2 class="text-3xl font-bold text-center mb-12 heading-font">Featured Vehicles</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
               @foreach($featuredCars as $car)
               <div class="bg-gray-100 rounded-lg overflow-hidden shadow-lg feature-card">
                    <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->make }} {{ $car->model }}" class="w-full h-56 object-cover">
                    <div class="p-6">
                         <h3 class="text-xl font-bold mb-2">{{ $car->make }} {{ $car->model }}</h3>
                         <p class="text-gray-600 mb-4">{{ $car->year }} • {{ number_format($car->price) }}$</p>
                         <a href="{{ route('inventory') }}" class="bg-black text-white py-2 px-4 rounded hover:bg-yellow-500 hover:text-black transition">View Details</a>
                    </div>
               </div>
               @endforeach
          </div>
     </div>
</section>

<!-- Services Preview -->
<section class="py-16 bg-gray-900 text-white">
     <div class="container mx-auto px-6">
          <h2 class="text-3xl font-bold text-center mb-12 heading-font">Our Services</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
               <div class="text-center p-6 bg-gray-800 rounded-lg">
                    <i class="fas fa-car text-4xl text-yellow-500 mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">Car Sales</h3>
                    <p>Find your dream car from our extensive collection of luxury vehicles.</p>
               </div>
               <div class="text-center p-6 bg-gray-800 rounded-lg">
                    <i class="fas fa-tools text-4xl text-yellow-500 mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">Maintenance</h3>
                    <p>Keep your vehicle in perfect condition with our expert service team.</p>
               </div>
               <div class="text-center p-6 bg-gray-800 rounded-lg">
                    <i class="fas fa-shield-alt text-4xl text-yellow-500 mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">Financing</h3>
                    <p>Flexible financing options to make your dream car a reality.</p>
               </div>
          </div>
     </div>
</section>
@endsection

@section('scripts')
<script>
     // Simple animation for elements when they come into view
     document.addEventListener('DOMContentLoaded', function() {
          const observer = new IntersectionObserver((entries) => {
               entries.forEach(entry => {
                    if (entry.isIntersecting) {
                         entry.target.classList.add('animate-fadeIn');
                    }
               });
          }, {
               threshold: 0.1
          });

          document.querySelectorAll('.feature-card').forEach(card => {
               observer.observe(card);
          });
     });
</script>
@endsection