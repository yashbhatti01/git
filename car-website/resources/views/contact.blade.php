@extends('layouts.app')

@section('title', 'Contact Us - Luxury Cars')

@section('styles')
<style>
     .contact-hero {
          background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1568605114967-8130f3a36994?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
          background-size: cover;
          background-position: center;
          height: 50vh;
          display: flex;
          align-items: center;
          color: white;
     }

     .contact-info-card {
          background: #f8f9fa;
          border-radius: 10px;
          padding: 30px;
          text-align: center;
          transition: all 0.3s ease;
          height: 100%;
     }

     .contact-info-card:hover {
          background: #e9ecef;
          transform: translateY(-5px);
     }

     .form-control {
          border: 1px solid #e2e8f0;
          border-radius: 8px;
          padding: 12px 15px;
          width: 100%;
          transition: border-color 0.3s ease;
     }

     .form-control:focus {
          border-color: #000;
          outline: none;
     }

     .map-container {
          border-radius: 10px;
          overflow: hidden;
          height: 400px;
     }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="contact-hero">
     <div class="container mx-auto px-6 text-center">
          <h1 class="text-4xl md:text-5xl font-bold mb-4 heading-font">Contact Us</h1>
          <p class="text-xl md:text-2xl max-w-2xl mx-auto">Get in touch with our team of luxury vehicle specialists</p>
     </div>
</section>

<!-- Contact Info -->
<section class="py-16 bg-white">
     <div class="container mx-auto px-6">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
               <div class="contact-info-card">
                    <i class="fas fa-map-marker-alt text-4xl text-yellow-500 mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">Visit Our Showroom</h3>
                    <p class="text-gray-700">123 Luxury Avenue<br>Beverly Hills, CA 90210</p>
               </div>
               <div class="contact-info-card">
                    <i class="fas fa-phone text-4xl text-yellow-500 mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">Call Us</h3>
                    <p class="text-gray-700">Sales: (555) 123-4567<br>Service: (555) 987-6543</p>
               </div>
               <div class="contact-info-card">
                    <i class="fas fa-envelope text-4xl text-yellow-500 mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">Email Us</h3>
                    <p class="text-gray-700">Sales: info@luxurymotors.com<br>Service: service@luxurymotors.com</p>
               </div>
          </div>
     </div>
</section>

<!-- Contact Form & Map -->
<section class="py-16 bg-gray-100">
     <div class="container mx-auto px-6">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
               <!-- Contact Form -->
               <div>
                    <h2 class="text-3xl font-bold mb-6 heading-font">Send Us a Message</h2>
                    <form action="{{ route('contact.submit') }}" method="POST">
                         @csrf
                         <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                              <div>
                                   <label for="first_name" class="block text-gray-700 mb-2">First Name</label>
                                   <input type="text" id="first_name" name="first_name" class="form-control" required>
                              </div>
                              <div>
                                   <label for="last_name" class="block text-gray-700 mb-2">Last Name</label>
                                   <input type="text" id="last_name" name="last_name" class="form-control" required>
                              </div>
                         </div>
                         <div class="mb-6">
                              <label for="email" class="block text-gray-700 mb-2">Email Address</label>
                              <input type="email" id="email" name="email" class="form-control" required>
                         </div>
                         <div class="mb-6">
                              <label for="phone" class="block text-gray-700 mb-2">Phone Number</label>
                              <input type="tel" id="phone" name="phone" class="form-control" required>
                         </div>
                         <div class="mb-6">
                              <label for="subject" class="block text-gray-700 mb-2">Subject</label>
                              <select id="subject" name="subject" class="form-control" required>
                                   <option value="">Select a subject</option>
                                   <option value="sales">Vehicle Sales Inquiry</option>
                                   <option value="service">Service Appointment</option>
                                   <option value="financing">Financing Options</option>
                                   <option value="trade-in">Trade-In Valuation</option>
                                   <option value="other">Other Inquiry</option>
                              </select>
                         </div>
                         <div class="mb-6">
                              <label for="message" class="block text-gray-700 mb-2">Message</label>
                              <textarea id="message" name="message" rows="5" class="form-control" required></textarea>
                         </div>
                         <button type="submit" class="bg-black text-white hover:bg-yellow-500 hover:text-black font-bold py-3 px-8 rounded-full text-lg transition duration-300 w-full">
                              Send Message
                         </button>
                    </form>
               </div>

               <!-- Map & Hours -->
               <div>
                    <div class="map-container mb-8">
                         <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3305.015771409378!2d-118.406582324054!3d34.07307307307017!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80c2bcbb6de6b2c3%3A0x2fcd8b60c46c4e4a!2sBeverly%20Hills%2C%20CA%2090210%2C%20USA!5e0!3m2!1sen!2s!4v1685481296323!5m2!1sen!2s" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md">
                         <h3 class="text-xl font-bold mb-4 heading-font">Business Hours</h3>
                         <table class="w-full">
                              <tr class="border-b">
                                   <td class="py-2 font-semibold">Monday - Friday</td>
                                   <td class="py-2 text-right">9:00 AM - 8:00 PM</td>
                              </tr>
                              <tr class="border-b">
                                   <td class="py-2 font-semibold">Saturday</td>
                                   <td class="py-2 text-right">10:00 AM - 6:00 PM</td>
                              </tr>
                              <tr>
                                   <td class="py-2 font-semibold">Sunday</td>
                                   <td class="py-2 text-right">11:00 AM - 5:00 PM</td>
                              </tr>
                         </table>
                    </div>

                    <div class="bg-black text-white p-6 rounded-lg shadow-md mt-6">
                         <h3 class="text-xl font-bold mb-4 heading-font">Emergency Service</h3>
                         <p class="mb-4">For after-hours assistance with your vehicle, call our emergency hotline:</p>
                         <p class="text-2xl font-bold text-yellow-500">(555) EMERGENCY</p>
                         <p class="mt-2 text-sm">Available 24/7 for existing clients</p>
                    </div>
               </div>
          </div>
     </div>
</section>

<!-- FAQ Section -->
<section class="py-16 bg-white">
     <div class="container mx-auto px-6">
          <h2 class="text-3xl font-bold text-center mb-12 heading-font">Frequently Asked Questions</h2>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
               <div>
                    <div class="mb-6">
                         <h3 class="text-xl font-bold mb-2">Do you offer test drives?</h3>
                         <p class="text-gray-700">Yes, we encourage test drives for all our vehicles. Simply schedule an appointment with our sales team.</p>
                    </div>
                    <div class="mb-6">
                         <h3 class="text-xl font-bold mb-2">What financing options are available?</h3>
                         <p class="text-gray-700">We offer various financing options including loans, leases, and lease-to-own programs through our financial partners.</p>
                    </div>
                    <div class="mb-6">
                         <h3 class="text-xl font-bold mb-2">Do you ship vehicles internationally?</h3>
                         <p class="text-gray-700">Yes, we can arrange international shipping for any vehicle in our inventory. Additional fees apply.</p>
                    </div>
               </div>
               <div>
                    <div class="mb-6">
                         <h3 class="text-xl font-bold mb-2">What is your return policy?</h3>
                         <p class="text-gray-700">We offer a 7-day/500-mile return policy on all vehicles for a full refund, excluding certain fees.</p>
                    </div>
                    <div class="mb-6">
                         <h3 class="text-xl font-bold mb-2">Do you service vehicles not purchased from you?</h3>
                         <p class="text-gray-700">Yes, our service department works on all luxury vehicles regardless of where they were purchased.</p>
                    </div>
                    <div class="mb-6">
                         <h3 class="text-xl font-bold mb-2">How often should I service my vehicle?</h3>
                         <p class="text-gray-700">We recommend following the manufacturer's maintenance schedule, typically every 10,000 miles or 12 months.</p>
                    </div>
               </div>
          </div>
     </div>
</section>
@endsection