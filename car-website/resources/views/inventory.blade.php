@extends('layouts.app')

@section('title', 'Inventory - Luxury Cars')

@section('styles')
<style>
     .car-card {
          transition: transform 0.3s ease, box-shadow 0.3s ease;
     }

     .car-card:hover {
          transform: translateY(-5px);
          box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
     }

     .filter-section {
          background: #f8f9fa;
          border-radius: 10px;
          padding: 20px;
     }
</style>
@endsection

@section('content')
<div class="pt-24 pb-16 bg-gray-100 min-h-screen">
     <div class="container mx-auto px-6">
          <h1 class="text-4xl font-bold mb-8 text-center heading-font">Our Inventory</h1>

          <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
               <!-- Filters -->
               <div class="lg:col-span-1 filter-section">
                    <h2 class="text-xl font-bold mb-4">Filters</h2>
                    <div class="mb-4">
                         <label class="block text-gray-700 mb-2">Make</label>
                         <select class="w-full p-2 border rounded">
                              <option>All Makes</option>
                              <option>Audi</option>
                              <option>BMW</option>
                              <option>Mercedes-Benz</option>
                              <option>Porsche</option>
                         </select>
                    </div>
                    <div class="mb-4">
                         <label class="block text-gray-700 mb-2">Price Range</label>
                         <select class="w-full p-2 border rounded">
                              <option>All Prices</option>
                              <option>Under $50,000</option>
                              <option>$50,000 - $100,000</option>
                              <option>$100,000 - $150,000</option>
                              <option>Over $150,000</option>
                         </select>
                    </div>
                    <div class="mb-4">
                         <label class="block text-gray-700 mb-2">Year</label>
                         <select class="w-full p-2 border rounded">
                              <option>All Years</option>
                              <option>2023</option>
                              <option>2022</option>
                              <option>2021</option>
                              <option>2020</option>
                         </select>
                    </div>
                    <button class="w-full bg-black text-white py-2 rounded hover:bg-yellow-500 hover:text-black transition">
                         Apply Filters
                    </button>
               </div>

               <!-- Car Listing -->
               <div class="lg:col-span-3">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                         @foreach($cars as $car)
                         <div class="bg-white rounded-lg overflow-hidden shadow-md car-card">
                              <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->make }} {{ $car->model }}" class="w-full h-48 object-cover">
                              <div class="p-4">
                                   <h3 class="text-xl font-bold">{{ $car->make }} {{ $car->model }}</h3>
                                   <p class="text-gray-600">{{ $car->year }}</p>
                                   <p class="text-2xl font-bold text-yellow-600 my-2">${{ number_format($car->price) }}</p>
                                   <div class="flex justify-between items-center mt-4">
                                        <a href="#" class="text-blue-600 hover:underline">View Details</a>
                                        <button class="bg-black text-white py-1 px-3 rounded text-sm hover:bg-yellow-500 hover:text-black transition">
                                             <i class="fas fa-car mr-1"></i> Inquire
                                        </button>
                                   </div>
                              </div>
                         </div>
                         @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8 flex justify-center">
                         <nav class="inline-flex rounded-md shadow">
                              <a href="#" class="py-2 px-4 border border-gray-300 bg-white text-black font-medium rounded-l-md hover:bg-gray-50">
                                   Previous
                              </a>
                              <a href="#" class="py-2 px-4 border border-gray-300 bg-white text-black font-medium hover:bg-gray-50">
                                   1
                              </a>
                              <a href="#" class="py-2 px-4 border border-gray-300 bg-white text-black font-medium hover:bg-gray-50">
                                   2
                              </a>
                              <a href="#" class="py-2 px-4 border border-gray-300 bg-white text-black font-medium rounded-r-md hover:bg-gray-50">
                                   Next
                              </a>
                         </nav>
                    </div>
               </div>
          </div>
     </div>
</div>
@endsection