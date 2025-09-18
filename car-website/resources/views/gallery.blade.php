@extends('layouts.app')

@section('title', 'Gallery - Luxury Cars')

@section('styles')
<style>
     .gallery-hero {
          background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1535732820275-9ffd998cac22?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
          background-size: cover;
          background-position: center;
          height: 50vh;
          display: flex;
          align-items: center;
          color: white;
     }

     .gallery-filter {
          display: flex;
          justify-content: center;
          flex-wrap: wrap;
          gap: 10px;
          margin-bottom: 30px;
     }

     .gallery-filter-btn {
          background: #f8f9fa;
          border: none;
          padding: 10px 20px;
          border-radius: 30px;
          cursor: pointer;
          transition: all 0.3s ease;
     }

     .gallery-filter-btn:hover,
     .gallery-filter-btn.active {
          background: #000;
          color: #fff;
     }

     .gallery-item {
          position: relative;
          overflow: hidden;
          border-radius: 8px;
          margin-bottom: 20px;
     }

     .gallery-item img {
          width: 100%;
          height: 250px;
          object-fit: cover;
          transition: transform 0.5s ease;
     }

     .gallery-item:hover img {
          transform: scale(1.1);
     }

     .gallery-overlay {
          position: absolute;
          bottom: 0;
          left: 0;
          right: 0;
          background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
          padding: 20px;
          color: white;
          transform: translateY(100%);
          transition: transform 0.3s ease;
     }

     .gallery-item:hover .gallery-overlay {
          transform: translateY(0);
     }

     .video-gallery-item {
          position: relative;
          cursor: pointer;
     }

     .video-play-btn {
          position: absolute;
          top: 50%;
          left: 50%;
          transform: translate(-50%, -50%);
          width: 60px;
          height: 60px;
          background: rgba(0, 0, 0, 0.7);
          border-radius: 50%;
          display: flex;
          align-items: center;
          justify-content: center;
          color: white;
          font-size: 20px;
          transition: all 0.3s ease;
     }

     .video-gallery-item:hover .video-play-btn {
          background: rgba(255, 193, 7, 0.9);
          color: black;
     }

     .modal-video {
          width: 100%;
          height: 400px;
     }

     @media (min-width: 768px) {
          .modal-video {
               height: 500px;
          }
     }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="gallery-hero">
     <div class="container mx-auto px-6 text-center">
          <h1 class="text-4xl md:text-5xl font-bold mb-4 heading-font">Gallery</h1>
          <p class="text-xl md:text-2xl max-w-2xl mx-auto">Explore our collection of luxury vehicles through images and videos</p>
     </div>
</section>

<!-- Gallery Filters -->
<section class="py-12 bg-white">
     <div class="container mx-auto px-6">
          <div class="gallery-filter">
               <button class="gallery-filter-btn active" data-filter="all">All</button>
               <button class="gallery-filter-btn" data-filter="sports">Sports Cars</button>
               <button class="gallery-filter-btn" data-filter="suv">SUVs</button>
               <button class="gallery-filter-btn" data-filter="sedan">Sedans</button>
               <button class="gallery-filter-btn" data-filter="convertible">Convertibles</button>
               <button class="gallery-filter-btn" data-filter="video">Videos</button>
          </div>

          <!-- Image Gallery -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="image-gallery">
               @foreach($cars as $car)
               <div class="gallery-item" data-category="sports">
                    <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->make }} {{ $car->model }}">
                    <div class="gallery-overlay">
                         <h3 class="text-xl font-bold">{{ $car->make }} {{ $car->model }}</h3>
                         <p>{{ $car->year }} • ${{ number_format($car->price) }}</p>
                    </div>
               </div>
               @endforeach

               <!-- Sample additional gallery items -->
               <div class="gallery-item" data-category="suv">
                    <img src="{{ asset('images/range-rover.jpg') }}" alt="Luxury SUV">
                    <div class="gallery-overlay">
                         <h3 class="text-xl font-bold">Range Rover Autobiography</h3>
                         <p>2023 • $125,000</p>
                    </div>
               </div>

               <div class="gallery-item" data-category="sedan">
                    <img src="{{ asset('images/Mercedes-Benz S-Class.jpg') }}" alt="Luxury Sedan">
                    <div class="gallery-overlay">

                         <h3 class="text-xl font-bold">Mercedes-Benz S-Class</h3>
                         <p>2023 • $115,000</p>
                    </div>
               </div>

               <div class="gallery-item" data-category="convertible">
                    <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Luxury SUV">
                    <div class="gallery-overlay">
                         <h3 class="text-xl font-bold">Porsche 911 Cabriolet</h3>
                         <p>2023 • $135,000</p>
                    </div>
               </div>

               <div class="gallery-item" data-category="sports">
                    <img src="https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Sports Car">
                    <div class="gallery-overlay">
                         <h3 class="text-xl font-bold">Audi R8</h3>
                         <p>2023 • $150,000</p>
                    </div>
               </div>

               <div class="gallery-item" data-category="suv">
                    <img src="https://images.unsplash.com/photo-1580273916550-e323be2ae537?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1964&q=80" alt="Luxury Convertible">

                    <div class="gallery-overlay">
                         <h3 class="text-xl font-bold">BMW X7</h3>
                         <p>2023 • $95,000</p>
                    </div>
               </div>
          </div>

          <!-- Video Gallery -->
          <h2 class="text-3xl font-bold text-center my-12 heading-font">Video Gallery</h2>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="video-gallery">
               <div class="video-gallery-item gallery-item" data-category="video">
                    <img src="https://images.unsplash.com/photo-1544829099-b9a0c07fad1a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2072&q=80" alt="Car Video">
                    <div class="video-play-btn">
                         <i class="fas fa-play"></i>
                    </div>
                    <div class="gallery-overlay">
                         <h3 class="text-xl font-bold">Audi RS7 Test Drive</h3>
                         <p>Experience the thrill of driving</p>
                    </div>
               </div>

               <div class="video-gallery-item gallery-item" data-category="video">
                    <img src="https://images.unsplash.com/photo-1503736334956-4c8f8e92946d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1974&q=80" alt="Car Video">
                    <div class="video-play-btn">
                         <i class="fas fa-play"></i>
                    </div>
                    <div class="gallery-overlay">
                         <h3 class="text-xl font-bold">BMW M8 Review</h3>
                         <p>In-depth look at performance features</p>
                    </div>
               </div>

               <div class="video-gallery-item gallery-item" data-category="video">
                    <img src="https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Car Video">
                    <div class="video-play-btn">
                         <i class="fas fa-play"></i>
                    </div>
                    <div class="gallery-overlay">
                         <h3 class="text-xl font-bold">Mercedes AMG GT Tour</h3>
                         <p>Luxury meets performance</p>
                    </div>
               </div>
          </div>
     </div>
</section>

<!-- Video Modal -->
<div id="videoModal" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center p-4">
     <div class="bg-white rounded-lg w-full max-w-4xl relative">
          <button id="closeModal" class="absolute -top-10 right-0 text-white text-3xl">&times;</button>
          <div class="p-2">
               <video id="modalVideo" class="modal-video" controls>
                    <source src="" type="video/mp4">
                    Your browser does not support the video tag.
               </video>
          </div>
     </div>
</div>

<!-- CTA Section -->
<section class="py-16 bg-black text-white">
     <div class="container mx-auto px-6 text-center">
          <h2 class="text-3xl font-bold mb-6 heading-font">See These Vehicles in Person</h2>
          <p class="text-xl mb-8 max-w-2xl mx-auto">Schedule a private viewing of any vehicle in our gallery</p>
          <a href="{{ route('contact') }}" class="bg-yellow-500 text-black hover:bg-yellow-600 font-bold py-3 px-8 rounded-full text-lg transition duration-300 inline-block">
               Schedule Viewing
          </a>
     </div>
</section>
@endsection

@section('scripts')
<script>
     // Gallery filtering
     document.addEventListener('DOMContentLoaded', function() {
          const filterButtons = document.querySelectorAll('.gallery-filter-btn');
          const galleryItems = document.querySelectorAll('.gallery-item');

          filterButtons.forEach(button => {
               button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));

                    // Add active class to clicked button
                    this.classList.add('active');

                    const filterValue = this.getAttribute('data-filter');

                    galleryItems.forEach(item => {
                         if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                              item.style.display = 'block';
                         } else {
                              item.style.display = 'none';
                         }
                    });
               });
          });

          // Video modal functionality
          const videoItems = document.querySelectorAll('.video-gallery-item');
          const videoModal = document.getElementById('videoModal');
          const modalVideo = document.getElementById('modalVideo');
          const closeModal = document.getElementById('closeModal');

          videoItems.forEach(item => {
               item.addEventListener('click', function() {
                    // In a real application, you would set the video source based on the item clicked
                    modalVideo.src = 'https://static.videezy.com/system/resources/previews/000/039/366/original/13-11-2019_4K_16.mp4';
                    videoModal.classList.remove('hidden');
                    modalVideo.play();
               });
          });

          closeModal.addEventListener('click', function() {
               videoModal.classList.add('hidden');
               modalVideo.pause();
          });

          videoModal.addEventListener('click', function(e) {
               if (e.target === videoModal) {
                    videoModal.classList.add('hidden');
                    modalVideo.pause();
               }
          });
     });
</script>
@endsection