@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">
                <i class="fas fa-envelope text-blue-600 mr-3"></i>
                Contact Us
            </h1>
            <p class="text-gray-600 mt-1">Get in touch with our hospital team</p>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Contact Information -->
        <div class="card">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">
                <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                Hospital Information
            </h2>
            
            <div class="space-y-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-map-marker-alt text-blue-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-900">Address</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            123 Hospital Street<br>
                            Medical District<br>
                            City, State 12345
                        </p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-phone text-green-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-900">Phone Numbers</h3>
                        <div class="text-sm text-gray-600 mt-1 space-y-1">
                            <p><strong>Emergency:</strong> <a href="tel:+1-555-123-4567" class="text-blue-600 hover:text-blue-800">+1 (555) 123-4567</a></p>
                            <p><strong>General:</strong> <a href="tel:+1-555-987-6543" class="text-blue-600 hover:text-blue-800">+1 (555) 987-6543</a></p>
                            <p><strong>Appointments:</strong> <a href="tel:+1-555-456-7890" class="text-blue-600 hover:text-blue-800">+1 (555) 456-7890</a></p>
                        </div>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-envelope text-purple-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-900">Email</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            <a href="mailto:info@hospital.com" class="text-blue-600 hover:text-blue-800">info@hospital.com</a><br>
                            <a href="mailto:emergency@hospital.com" class="text-blue-600 hover:text-blue-800">emergency@hospital.com</a>
                        </p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-yellow-600"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-sm font-medium text-gray-900">Operating Hours</h3>
                        <div class="text-sm text-gray-600 mt-1 space-y-1">
                            <p><strong>Emergency Department:</strong> 24/7</p>
                            <p><strong>Outpatient Clinic:</strong> Mon-Fri 8:00 AM - 6:00 PM</p>
                            <p><strong>Weekend Clinic:</strong> Sat-Sun 9:00 AM - 4:00 PM</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Emergency Notice -->
            <div class="mt-8 p-4 bg-red-50 border border-red-200 rounded-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Emergency Notice</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <p>For medical emergencies, please call 911 or visit our Emergency Department immediately.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="card">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">
                <i class="fas fa-paper-plane text-blue-600 mr-2"></i>
                Send us a Message
            </h2>

            <form action="{{ route('contact.submit') }}" method="POST" onsubmit="return validateContactForm(this)">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name *</label>
                        <input type="text" id="name" name="name" class="form-input" required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" id="email" name="email" class="form-input" required>
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-input">
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="subject" class="form-label">Subject *</label>
                    <select id="subject" name="subject" class="form-input" required>
                        <option value="">Select a subject</option>
                        <option value="General Inquiry">General Inquiry</option>
                        <option value="Appointment Booking">Appointment Booking</option>
                        <option value="Medical Records">Medical Records</option>
                        <option value="Billing Question">Billing Question</option>
                        <option value="Feedback">Feedback</option>
                        <option value="Emergency">Emergency</option>
                        <option value="Other">Other</option>
                    </select>
                    @error('subject')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="message" class="form-label">Message *</label>
                    <textarea id="message" name="message" rows="5" class="form-input" placeholder="Please describe your inquiry or concern..." required></textarea>
                    @error('message')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="flex items-center">
                        <input type="checkbox" name="urgent" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-600">This is an urgent matter</span>
                    </label>
                </div>

                <div class="flex items-center justify-between">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Send Message
                    </button>
                    <p class="text-sm text-gray-500">* Required fields</p>
                </div>
            </form>
        </div>
    </div>

    <!-- Map Section -->
    <div class="card mt-8">
        <h2 class="text-xl font-semibold text-gray-800 mb-6">
            <i class="fas fa-map text-blue-600 mr-2"></i>
            Find Us
        </h2>
        <div class="bg-gray-200 rounded-lg h-64 flex items-center justify-center">
            <div class="text-center text-gray-500">
                <i class="fas fa-map-marked-alt text-4xl mb-4"></i>
                <p class="text-lg font-medium">Interactive Map</p>
                <p class="text-sm">Map integration would be displayed here</p>
            </div>
        </div>
    </div>

    <script>
        function validateContactForm(form) {
            const name = form.querySelector('#name').value.trim();
            const email = form.querySelector('#email').value.trim();
            const subject = form.querySelector('#subject').value;
            const message = form.querySelector('#message').value.trim();

            if (!name || !email || !subject || !message) {
                alert('Please fill in all required fields.');
                return false;
            }

            // Basic email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('Please enter a valid email address.');
                return false;
            }

            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = showLoading(submitBtn);

            // Simulate form submission delay
            setTimeout(function() {
                hideLoading(submitBtn, originalText);
            }, 2000);

            return true;
        }

        // Auto-resize textarea
        document.getElementById('message').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });

        // Phone number formatting
        document.getElementById('phone').addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.length > 0) {
                value = '(' + value;
                if (value.length > 4) {
                    value = value.substring(0, 4) + ') ' + value.substring(4);
                }
                if (value.length > 9) {
                    value = value.substring(0, 9) + '-' + value.substring(9);
                }
                if (value.length > 14) {
                    value = value.substring(0, 14);
                }
            }
            this.value = value;
        });
    </script>
@endsection 