<!-- Navbar -->
<div class="w-full border-b border-dashed border-sky-800 bg-sky-900 p-5">
    <div class="container mx-auto">
        <div class="flex justify-between items-center">
            <a href="/" class="flex items-center gap-2">
                <img src="{{ asset('logo1.png') }}" class="w-7 h-7 object-center object-cover" />
                <h1 class="text-white text-2xl font-semibold" style="color: #E6D8C7;">SIPADU</h1>
            </a>
            <div class="flex gap-4 text-white">
                @auth
                    <div class="hidden md:flex items-center gap-4">
                        <!-- Cart -->
                        <a href="{{ route('customer.request') }}" class="relative group">
                            <div class="text-sm absolute -right-2 -top-3 bg-rose-500 rounded-full px-2 group-hover:bg-rose-700"
                                style="background-color: #000000; cart-count">
                                {{ Auth::user()->borrowings()->count() }}
                                {{-- {{ Auth::user()->requestItems()->where('status', 'pending')->count() }} --}}
                            </div>

                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
                                class="bi bi-box-seam" viewBox="0 0 16 16">
                                <path
                                    d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5l2.404.961L10.404 2zm3.564 1.426L5.596 5 8 5.961 14.154 3.5zm3.25 1.7-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464z" />
                            </svg>
                        </a>

                        <!-- Dropdown Logout -->
                        <div class="relative">
                            <!-- <p class="text-xs text-white-500">{{ Auth::user()->email }}</p> -->
                            <button onclick="toggleDropdown()"
                                class="flex items-center gap-- focus:outline-none text-white">
                                <img src="{{ Auth::user()->avatar }}" alt="Avatar"
                                    class="w-6 h-6 rounded-full object-cover border border-white" />
                                <span class="hidden lg:block">{{ Auth::user()->name }}</span>
                                <svg class="w-2 h-2 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1
                                                  0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1
                                                  0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div id="dropdownMenu"
                                class="absolute right-0 mt-2 w-48 bg-white text-black rounded-md shadow-lg hidden z-50"
                                style="background-color: #E6D8C7;">
                                <!-- <p class="text-sm font-semibold">{{ Auth::user()->name }}</p> -->
                                <a href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                    class="flex items-center gap-2 text-sm text-gray-700 hover:bg-gray-100 py-2 px-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" />
                                        <path d="M7 6a7.75 7.75 0 1 0 10 0" />
                                        <line x1="12" y1="4" x2="12" y2="12" />
                                    </svg>
                                    Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                    @csrf
                                </form>
                            </div>
                        </div>
                        <div class="px-4 py-2 border-gray-200">
                            <!-- <p class="text-sm font-semibold">{{ Auth::user()->name }}</p> -->
                            <!-- <p class="text-xs text-white-500">{{ Auth::user()->email }}</p> -->
                        </div>

                        <!-- End Dropdown Logout -->
                    </div>
                    <!-- <div class="px-4 py-2 border-gray-200">
                            <p class="text-sm font-semibold">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-white-500">{{ Auth::user()->email }}</p>
                        </div> -->
                @endauth
            </div>
        </div>
    </div>
</div>

<!-- JavaScript Toggle -->
<script>
    function toggleDropdown() {
        const menu = document.getElementById('dropdownMenu');
        menu.classList.toggle('hidden');
    }

    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('dropdownMenu');
        const button = event.target.closest('button');
        const insideDropdown = event.target.closest('#dropdownMenu');

        if (!button && !insideDropdown && !dropdown.classList.contains('hidden')) {
            dropdown.classList.add('hidden');
        }
    });
</script>
