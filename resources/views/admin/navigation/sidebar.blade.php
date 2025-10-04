<div class="fixed inset-y-0 left-0 w-64 text-white bg-blue-500">
    <div class="flex items-center justify-center h-auto gap-5 py-3">
        <img src="{{ asset('assets/rweb_logo.png') }}" alt="" class="w-10 h-10">
        <img src="{{ asset('assets/footer-logo.png') }}" alt="Logo" class="h-10 w-30">
    </div>
    <nav class="mt-6">
        <ul class="px-3 space-y-10">
            <div class="space-y-2">
                <li>
                    <a href="{{ route('show.homepageBanner') }}"
                        class="block py-2 pl-4 pr-6 text-white 
              {{ Route::is('show.homepageBanner') ? 'bg-blue-800' : '' }} 
              hover:bg-gray-800 hover:pl-4 hover:border-l-4 rounded-xl hover:border-red-500">
                        Homepage Banners
                    </a>

                </li>
                <li>
                    <a href="{{ route('show.blogs') }}"
                        class="block py-2 pl-4 pr-6 text-white 
              {{ Route::is('show.blogs') ? 'bg-blue-800' : '' }} 
              hover:bg-gray-800 hover:pl-4 hover:border-l-4 rounded-xl hover:border-red-500">
                        Blogs
                    </a>

                </li>
                <li>
                    <a href="{{ route('show.doctors') }}"
                        class="block py-2 pl-4 pr-6 text-white 
              {{ Route::is('show.doctors') ? 'bg-blue-800' : '' }} 
              hover:bg-gray-800 hover:pl-4 hover:border-l-4 rounded-xl hover:border-red-500">
                        Members
                    </a>
                </li>
                <li>
                    <a href="{{ route('show.messages') }}"
                        class="block py-2 pl-4 pr-6 text-white 
              {{ Route::is('show.messages') ? 'bg-blue-800' : '' }} 
              hover:bg-gray-800 hover:pl-4 hover:border-l-4 rounded-xl hover:border-red-500">
                        Contact Us
                    </a>
                </li>
                <li>
                    <a href="{{ route('show.users') }}"
                        class="block py-2 pl-4 pr-6 text-white 
              {{ Route::is('show.users') ? 'bg-blue-800' : '' }} 
              hover:bg-gray-800 hover:pl-4 hover:border-l-4 rounded-xl hover:border-red-500">
                        User Management
                    </a>
                </li>

                <li>
                    <a href="{{ route('show.newsletters') }}"
                        class="block py-2 pl-4 pr-6 text-white 
              {{ Route::is('show.newsletters') ? 'bg-blue-800' : '' }} 
              hover:bg-gray-800 hover:pl-4 hover:border-l-4 rounded-xl hover:border-red-500">
                        Newsletters
                    </a>
                </li>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-4 py-2 text-white bg-red-500 rounded hover:bg-red-600">
                    Logout
                </button>
            </form>
        </ul>
    </nav>
</div>
