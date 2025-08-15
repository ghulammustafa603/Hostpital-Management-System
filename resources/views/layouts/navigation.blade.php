<nav class="bg-white shadow-lg border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('patients.index') }}" class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-hospital text-white text-xl"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-800">Hospital Management</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:ml-10 md:flex md:space-x-8">
                    <a href="{{ route('patients.index') }}" class="nav-link {{ request()->routeIs('patients.*') ? 'nav-link-active' : '' }}">
                        <i class="fas fa-users mr-2"></i>
                        Patients
                    </a>
                    <a href="{{ route('doctors.index') }}" class="nav-link {{ request()->routeIs('doctors.*') ? 'nav-link-active' : '' }}">
                        <i class="fas fa-user-md mr-2"></i>
                        Doctors
                    </a>
                    <a href="{{ route('appointments.index') }}" class="nav-link {{ request()->routeIs('appointments.*') ? 'nav-link-active' : '' }}">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        Appointments
                    </a>
                    @auth
                        <a href="{{ route('medical_records.index') }}" class="nav-link {{ request()->routeIs('medical_records.*') ? 'nav-link-active' : '' }}">
                            <i class="fas fa-file-medical mr-2"></i>
                            Medical Records
                        </a>
                    @else
                        <span class="nav-link-disabled" title="Login required">
                            <i class="fas fa-file-medical mr-2"></i>
                            Medical Records
                        </span>
                    @endauth
                    <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'nav-link-active' : '' }}">
                        <i class="fas fa-envelope mr-2"></i>
                        Contact
                    </a>
                </div>
            </div>

            <!-- User Menu -->
            <div class="flex items-center space-x-4">
                @auth
                    <div class="relative" id="user-dropdown">
                        <button id="user-menu-button" class="flex items-center space-x-3 text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 hover:bg-gray-50 px-2 py-1 rounded-lg transition-colors">
                            <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                <span class="text-white font-medium">{{ substr(Auth::user()->name, 0, 1) }}</span>
                            </div>
                            <div class="hidden md:block text-left">
                                <div class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</div>
                                <div class="text-xs text-gray-500">{{ ucfirst(Auth::user()->role ?? 'User') }}</div>
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 transition-transform" id="dropdown-arrow"></i>
                        </button>
                        
                        <!-- Dropdown Menu -->
                        <div id="user-dropdown-menu" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 hidden border border-gray-200">
                            <div class="px-4 py-2 text-xs text-gray-500 border-b border-gray-200">
                                Signed in as {{ Auth::user()->email }}
                            </div>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center">
                                <i class="fas fa-user-cog mr-2"></i>
                                Profile Settings
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="block">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center">
                                    <i class="fas fa-sign-out-alt mr-2"></i>
                                    Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-sign-in-alt mr-1"></i>
                            Log in
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-user-plus mr-1"></i>
                            Register
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button id="mobile-menu-button" class="text-gray-500 hover:text-gray-700 focus:outline-none focus:text-gray-700">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="md:hidden hidden bg-white border-t border-gray-200">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ route('patients.index') }}" class="mobile-nav-link {{ request()->routeIs('patients.*') ? 'mobile-nav-link-active' : '' }}">
                <i class="fas fa-users mr-3"></i>
                Patients
            </a>
            <a href="{{ route('doctors.index') }}" class="mobile-nav-link {{ request()->routeIs('doctors.*') ? 'mobile-nav-link-active' : '' }}">
                <i class="fas fa-user-md mr-3"></i>
                Doctors
            </a>
            <a href="{{ route('appointments.index') }}" class="mobile-nav-link {{ request()->routeIs('appointments.*') ? 'mobile-nav-link-active' : '' }}">
                <i class="fas fa-calendar-alt mr-3"></i>
                Appointments
            </a>
            @auth
                <a href="{{ route('medical_records.index') }}" class="mobile-nav-link {{ request()->routeIs('medical_records.*') ? 'mobile-nav-link-active' : '' }}">
                    <i class="fas fa-file-medical mr-3"></i>
                    Medical Records
                </a>
            @else
                <span class="mobile-nav-link-disabled">
                    <i class="fas fa-file-medical mr-3"></i>
                    Medical Records (Login Required)
                </span>
            @endauth
            <a href="{{ route('contact') }}" class="mobile-nav-link {{ request()->routeIs('contact') ? 'mobile-nav-link-active' : '' }}">
                <i class="fas fa-envelope mr-3"></i>
                Contact
            </a>
        </div>
    </div>
</nav>

<style>
    .nav-link {
        @apply inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out;
    }

    .nav-link-active {
        @apply border-blue-500 text-blue-600;
    }

    .nav-link-disabled {
        @apply inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-400 cursor-not-allowed;
    }

    .mobile-nav-link {
        @apply block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 focus:outline-none focus:text-gray-900 focus:bg-gray-50 transition duration-150 ease-in-out;
    }

    .mobile-nav-link-active {
        @apply bg-blue-50 text-blue-700;
    }

    .mobile-nav-link-disabled {
        @apply block px-3 py-2 rounded-md text-base font-medium text-gray-400 cursor-not-allowed;
    }
</style>

<script>
    // Mobile menu toggle and user dropdown
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const userMenuButton = document.getElementById('user-menu-button');
        const userDropdownMenu = document.getElementById('user-dropdown-menu');
        const dropdownArrow = document.getElementById('dropdown-arrow');

        // Mobile menu toggle
        if (mobileMenuButton && mobileMenu) {
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // User dropdown toggle
        if (userMenuButton && userDropdownMenu) {
            userMenuButton.addEventListener('click', function(e) {
                e.stopPropagation();
                userDropdownMenu.classList.toggle('hidden');
                dropdownArrow.classList.toggle('rotate-180');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!userMenuButton.contains(e.target) && !userDropdownMenu.contains(e.target)) {
                    userDropdownMenu.classList.add('hidden');
                    dropdownArrow.classList.remove('rotate-180');
                }
            });

            // Close dropdown when pressing Escape
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    userDropdownMenu.classList.add('hidden');
                    dropdownArrow.classList.remove('rotate-180');
                }
            });
        }
    });
</script>
