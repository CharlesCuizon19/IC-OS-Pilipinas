@extends('layouts.app')

@section('title', 'Members | ICOS')

@section('content')

    <x-banner title="Members" img_path="assets/members2.png" page="Certifications /" breadcrumb="Members" />

    <div class="container px-4 py-6 mx-auto lg:mt-[8rem] border-b border-gray-500 lg:pb-[5rem] mt-10">
        <!-- Header -->
        <div
            class="flex flex-col gap-4 pb-5 border-b border-gray-500 md:flex-row md:items-center md:justify-between lg:pb-10">
            <h1 class="text-xl font-bold text-[#17509E]">List of Members</h1>
            <div class="flex flex-col items-center w-full gap-3 md:flex-row md:w-auto">
                <!-- Search -->
                <div class="relative w-full md:w-64">
                    <input type="text" placeholder="Search a physician..."
                        class="w-full py-2 pl-10 pr-4 bg-white border-2 rounded-full focus:outline-none focus:ring-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 absolute left-3 top-2.5 text-gray-400"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1110.5 3a7.5 7.5 0 016.15 13.65z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-6 mt-6 lg:flex-row">
            <!-- Physicians List -->
            <div class="flex flex-col gap-4 lg:col-span-3 lg:w-full">
                <div id="no-members-message" class="hidden p-4 text-center text-gray-500">
                    No member(s) found.
                </div>
                @forelse ($doctors as $doctor)
                    <div
                        class="flex flex-col justify-between gap-4 p-4 border rounded-lg lg:items-start lg:grid lg:grid-cols-3">
                        <!-- Avatar -->
                        <div class="flex flex-col col-span-2 gap-4 lg:flex-row lg:items-center">
                            <div class="overflow-hidden border-4 border-white lg:w-40 lg:h-40 lg:rounded-full">
                                <img src="{{ asset($doctor->user->profiles->images->files->image_path ?? 'assets/sample-doctor.png') }}"
                                    alt="doctor" class="object-cover w-full h-full lg:rounded-full">
                            </div>

                            <!-- Info -->
                            <div class="flex flex-col flex-1 gap-2">
                                <h2 class="font-semibold">{{ $doctor->user->profiles->first_name }}
                                    {{ $doctor->user->profiles->middle_name }} {{ $doctor->user->profiles->last_name }}</h2>
                                <p class="text-sm font-medium text-blue-600">
                                    {{ $doctor->specializations->specialization_name }}
                                </p>
                                <div class="flex items-center gap-3 mt-2 text-sm text-gray-500">
                                    <img src="{{ asset('assets/aboutus-icon.png') }}" alt="aboutus-icon" class="w-6 h-5">
                                    <span
                                        class="px-2 py-1 text-xs font-medium text-red-500 bg-red-100 rounded-full">MEMBER</span>
                                </div>
                                <div class="flex items-center gap-4 mt-2 text-sm text-gray-500">
                                    <span class="flex items-center gap-1">
                                        <img src="{{ asset('assets/location-icon.png') }}" alt="">
                                        {{ ucfirst(preg_replace('/[^A-Za-z0-9 ]/', ' ', $doctor->User->profiles->cities->city_name ?? '')) }}
                                        {{ $doctor->User->profiles->cities->countries->country_name ?? 'Philippines' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- View Profile Button -->
                        <div class="flex justify-end w-full col-span-1">
                            <a href="{{ route('certified-physician', $doctor->id) }}"
                                class="block px-4 py-2 text-center text-white transition bg-red-500 rounded-full hover:bg-red-600">
                                View Profile →
                            </a>
                        </div>
                    </div>
                @empty
                    <div id="no-members-message" class="p-4 text-center text-gray-500">
                        No member(s) found.
                    </div>
                @endforelse
            </div>

            <!-- Filters -->
            <div class="p-4 bg-white border lg:h-fit rounded-lg lg:col-span-1 lg:w-[40rem]">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold">Filters</h3>
                    <a href="#" class="text-sm text-gray-500 hover:underline">Clear all filter</a>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="text-sm text-gray-500">Specialty</label>
                        <select id="specialtyFilter" class="w-full px-3 py-2 border rounded-lg">
                            <option value="">All Specialties</option>
                            @foreach ($specializations as $specialty)
                                <option value="{{ strtolower($specialty->specialization_name) }}">
                                    {{ $specialty->specialization_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">City</label>
                        <select id="cityFilter" class="w-full px-3 py-2 border rounded-lg">
                            <option value="">All Cities</option>
                            @foreach ($cities as $city)
                                <option value="{{ strtolower($city->city_name) }}">
                                    {{ $city->city_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto mb-14">
        @include('components.moreaboutcerts')
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const searchInput = document.querySelector('input[placeholder="Search a physician..."]');
            const specialtyFilter = document.getElementById('specialtyFilter');
            const cityFilter = document.getElementById('cityFilter');
            const physicianCards = document.querySelectorAll(
                '.flex.flex-col.lg\\:items-start.justify-between.gap-4.p-4.border.rounded-lg'
            );
            const noMembersMessage = document.getElementById('no-members-message');

            function filterDoctors() {
                const query = searchInput.value.trim().toLowerCase();
                const selectedSpecialty = specialtyFilter.value;
                const selectedCity = cityFilter.value;
                let visibleCards = 0;

                physicianCards.forEach(card => {
                    const nameElement = card.querySelector('h2.font-semibold');
                    const specializationElement = card.querySelector('p.text-blue-600');
                    const cityElement = card.querySelector('.flex.items-center.gap-4 span');

                    const name = nameElement ? nameElement.textContent.toLowerCase() : '';
                    const specialization = specializationElement ? specializationElement.textContent
                        .toLowerCase() : '';
                    const city = cityElement ? cityElement.textContent.toLowerCase() : '';

                    // Apply all filters
                    const matchesSearch = !query || name.includes(query) || specialization.includes(query);
                    const matchesSpecialty = !selectedSpecialty || specialization.includes(
                        selectedSpecialty);
                    const matchesCity = !selectedCity || city.includes(selectedCity);

                    if (matchesSearch && matchesSpecialty && matchesCity) {
                        card.style.display = '';
                        visibleCards++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Show or hide "No member(s) found" message based on visible cards
                if (visibleCards === 0 && physicianCards.length > 0) {
                    noMembersMessage.classList.remove('hidden');
                } else {
                    noMembersMessage.classList.add('hidden');
                }
            }

            // Attach events
            searchInput.addEventListener('input', filterDoctors);
            specialtyFilter.addEventListener('change', filterDoctors);
            cityFilter.addEventListener('change', filterDoctors);

            // Initial filter check
            filterDoctors();
        });
    </script>

@endsection
