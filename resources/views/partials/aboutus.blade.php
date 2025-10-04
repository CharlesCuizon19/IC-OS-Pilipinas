<div>
    <div class="flex flex-col lg:grid lg:grid-cols-2 mt-[0rem] lg:mt-[1rem] mb-[5rem] lg:mb-[12rem] mx-3">
        <div class="w-full lg:flex lg:flex-row lg:items-center lg:justify-center lg:bg-center lg:bg-cover lg:relative">
            <img src="{{ asset('assets/about-us.png') }}" alt="" class="z-30 hidden w-auto h-auto lg:flex">

            <!-- Circular Video Container -->
            <div
                class="hidden overflow-hidden lg:absolute lg:w-[20rem] lg:h-[20rem] xl:w-[35rem] xl:h-[35rem] lg:rounded-full lg:border-4 lg:flex lg:border-white lg:z-40 group">
                <video id="aboutVideo" class="object-cover lg:w-full lg:h-full lg:rounded-full" muted autoplay loop>
                    <source src="{{ asset('assets/running-man.mp4') }}" type="video/mp4" class="w-auto h-auto">
                </video>
                {{-- <button onclick="document.getElementById('aboutVideo').play(); this.style.display='none';"
                    class="inset-0 flex items-center justify-center transition duration-200 rounded-full lg:absolute hover:bg-black/70">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24"
                        fill="#E94B4D" stroke="#E94B4D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-play-icon lucide-play">
                        <path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z" />
                    </svg>
                </button> --}}
            </div>
        </div>

        <div
            class="z-30 flex flex-col items-center gap-5 pt-5 lg:items-start lg:gap-10 lg:px-10 lg:flex lg:flex-col lg:w-full lg:pt-32 lg:relative">
            <div class="flex flex-row items-center gap-3 lg:gap-3 lg:flex lg:items-center">
                <img src="{{ asset('assets/aboutus-icon.png') }}" alt="aboutus-icon" class="h-5 w-7">
                <span class="bg-[#E94B4D]/10 w-fit text-[#E94B4D] px-4 py-2 text-xs rounded-full">
                    About Us
                </span>
            </div>
            <span class="text-center lg:text-left font-semibold text-[#112947] text-4xl lg:text-4xl xl:text-7xl z-50">
                Protecting every
                <br> heartbeat on the
                path to
                cancer
                recovery
            </span>
            <div
                class=" lg:absolute lg:w-[35rem] lg:h-[35rem] lg:rounded-full lg:border-4 lg:border-white overflow-hidden group z-50 flex lg:hidden">
                <video id="aboutVideo" class="object-cover lg:w-full lg:h-full lg:rounded-full" muted autoplay loop>
                    <source src="{{ asset('assets/running-man.mp4') }}" type="video/mp4" class="w-fit">
                </video>
                <button onclick="document.getElementById('aboutVideo').play(); this.style.display='none';"
                    class="inset-0 flex items-center justify-center transition duration-200 rounded-full lg:absolute hover:bg-black/70">
                    {{-- <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="#E94B4D"
                        stroke="#E94B4D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-play-icon lucide-play">
                        <path d="M5 5a2 2 0 0 1 3.008-1.728l11.997 6.998a2 2 0 0 1 .003 3.458l-12 7A2 2 0 0 1 5 19z" />
                    </svg> --}}
                </button>
            </div>
            <div
                class="text-sm text-center z-30 text-gray-500  lg:text-base lg:w-3/4 xl:text-xl xl:w-[40rem] lg:text-justify">
                ICOS-Pilipinas is the national chapter of the International Cardio-
                Oncology Society, focused on
                addressing the heart health of Filipino
                cancer patients. We advance cardio-oncology in the
                Philippines through
                research, education, collaboration, and advocacy.
            </div>
            <a href="/abouts/about-company">
                <button
                    class=" text-sm rounded-full lg:text-base xl:text-xl font-normal border-2 border-[#E94B4D] py-2 lg:py-3 px-[5rem] lg:px-10 text-black w-fit hover:cursor-pointer hover:bg-[#E94B4D] hover:text-white transition duration-300">
                    Read More
                </button>
            </a>
            <img src="{{ asset('assets/med-tools.png') }}" alt=""
                class="absolute xl:-bottom-[10rem] lg:bottom-0 lg:w-[10rem] xl:w-auto z-20 hidden lg:flex right-[0rem]">
            <img src="{{ asset('assets/aboutus-arrow.png') }}" alt=""
                class="absolute xl:bottom-[24rem] lg:bottom-56  lg:w-[5rem] xl:w-auto lg:right-0 hidden lg:flex xl:right-[12rem]">
            <img src="{{ asset('assets/aboutus-oval.png') }}" alt=""
                class="absolute top-20 lg:w-[10rem] right-0 hidden lg:flex">
        </div>
    </div>
</div>
