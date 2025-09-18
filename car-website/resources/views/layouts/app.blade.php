<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Motors - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .heading-font {
            font-family: 'Playfair Display', serif;
        }
    </style>
    @yield('styles')
</head>

<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-black text-white py-4 px-6 fixed w-full z-50">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-bold heading-font">Luxury Motors</a>
            <div class="hidden md:flex space-x-8">
                <a href="{{ route('home') }}" class="hover:text-yellow-400 transition">Home</a>
                <a href="{{ route('about') }}" class="hover:text-yellow-400 transition">About</a>
                <a href="{{ route('inventory') }}" class="hover:text-yellow-400 transition">Inventory</a>
                <a href="{{ route('services') }}" class="hover:text-yellow-400 transition">Services</a>
                <a href="{{ route('gallery') }}" class="hover:text-yellow-400 transition">Gallery</a>
                <a href="{{ route('contact') }}" class="hover:text-yellow-400 transition">Contact</a>
            </div>
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-white focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-black px-4 pb-4">
            <a href="{{ route('home') }}" class="block py-2 hover:text-yellow-400 transition">Home</a>
            <a href="{{ route('about') }}" class="block py-2 hover:text-yellow-400 transition">About</a>
            <a href="{{ route('inventory') }}" class="block py-2 hover:text-yellow-400 transition">Inventory</a>
            <a href="{{ route('services') }}" class="block py-2 hover:text-yellow-400 transition">Services</a>
            <a href="{{ route('gallery') }}" class="block py-2 hover:text-yellow-400 transition">Gallery</a>
            <a href="{{ route('contact') }}" class="block py-2 hover:text-yellow-400 transition">Contact</a>
        </div>
    </nav>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4 heading-font">Luxury Motors</h3>
                    <p class="mb-4">Your premier destination for luxury and performance vehicles.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4 heading-font">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="hover:text-yellow-400 transition">Home</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-yellow-400 transition">About Us</a></li>
                        <li><a href="{{ route('inventory') }}" class="hover:text-yellow-400 transition">Inventory</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-yellow-400 transition">Services</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-yellow-400 transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4 heading-font">Contact Info</h3>
                    <p class="mb-2"><i class="fas fa-map-marker-alt mr-2"></i> 123 Luxury Avenue, Beverly Hills, CA 90210</p>
                    <p class="mb-2"><i class="fas fa-phone mr-2"></i> (555) 123-4567</p>
                    <p class="mb-2"><i class="fas fa-envelope mr-2"></i> info@luxurymotors.com</p>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center">
                <p>&copy; 2023 Luxury Motors. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
    @yield('scripts')
</body>

</html>