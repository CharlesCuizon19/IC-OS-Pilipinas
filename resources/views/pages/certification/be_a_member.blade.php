@extends('layouts.app')

@section('title', 'Be a Member | ICOS')


@section('content')
    <div>
        <div class="flex flex-col">

            <x-banner title="Be a Member" img_path="assets/members2.png" page="Certifications /" breadcrumb="Be a Member" />

            <div class="container mx-auto mt-20">
                <div class="lg:mt-[8rem]">
                    <div class="flex flex-col lg:flex-row lg:gap-10 lg:mx-3">
                        <div class="flex w-full mt-10">
                            <img class="lg:w-[40rem] object-cover rounded-xl" src="{{ asset('assets/image1.png') }}"
                                alt="">
                        </div>
                        <div
                            class="flex flex-col items-center justify-center gap-5 my-6 lg:items-start lg:justify-start lg:w-full">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('assets/aboutus-icon.png') }}" alt="aboutus-icon" class="h-5 w-7">
                                <span class="bg-[#E94B4D]/10 w-fit text-[#E94B4D] px-4 py-2 text-xs rounded-full">
                                    Be a Member
                                </span>
                            </div>
                            <div class="flex flex-col items-center justify-center gap-6 lg:items-start lg:justify-start">
                                <div class="flex flex-col items-center justify-center mt-5 lg:items-start lg:justify-start">
                                    <span class="text-[#-5947] text-2xl lg:text-[50px] xl:text-[70px] font-semibold">
                                        Become a
                                        Member
                                    </span>
                                </div>
                                <div class="border-2 border-[#E94B4D] w-1/3 lg:w-1/3 rounded-full"></div>
                                <div class="flex flex-col gap-5 mx-3 text-sm text-center lg:text-xl lg:text-left">
                                    <p class="text-justify text-gray-500"> Join the first and only cardio-oncology society
                                        in the Philippines and become part
                                        of a community dedicated to protecting the hearts of those fighting and surviving
                                        cancer. As a member, you will have the opportunity to learn from cutting-edge
                                        research, engage in educational programs, and collaborate with experts both locally
                                        and globally. More importantly, you will help shape the future of cancer care—one
                                        that ensures life after cancer is lived with strength, vitality, and a healthy
                                        heart.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container lg:mx-auto lg:pt-[8rem] lg:pb-[13rem] border-b border-gray-500">
                <div class="py-10 mx-3">
                    <div class="flex gap-10 lg:gap-[3rem] lg:flex-row flex-col items-center justify-center">
                        <div
                            class="flex flex-col items-center justify-center w-auto gap-5 lg:items-start lg:justify-start lg:w-full lg:mt-10">
                            <div
                                class="flex flex-col items-center justify-center gap-1 text-3xl font-semibold lg:items-start lg:justify-start">
                                <span>Prove Your Knowledge.</span>
                                <span>Show Your Commitment</span>
                            </div>
                            <div class="text-gray-500">
                                <p class="text-sm leading-7 text-center lg:text-left lg:text-xl">IC-OS Pilipinas Membershhip
                                    provides assurance
                                    that
                                    patients are
                                    receiving care
                                    from physicians who
                                    are committed to maintaining superior, best-in-class knowledge and clinical experience
                                    in
                                    cardio-oncology.</p>
                            </div>
                            {{-- <div class="w-fit">
                                <button class="hover:bg-red-600 text-white bg-[#e94b4d] py-4 px-10 rounded-full">
                                    Apply Today
                                </button>
                            </div> --}}

                            <x-modal title="Join the International Cardio-Oncology Society(IC-OS Pilipinas)"
                                button="Apply Today" modal_button="Be a Member" image="assets/image4.png"
                                context="Be part of a global community dedicated to advancing cardio-oncology. As a member, you'll gain access to educational resources, research updates, networking opportunities, and exclusive events.">
                            </x-modal>
                        </div>
                        <div class="flex items-end justify-end text-white lg:relative lg:w-full">
                            <img class="w-auto lg:w-[38rem] lg:flex hidden" src="{{ asset('assets/image2.png') }}"
                                alt="">

                            <div class="lg:absolute flex gap-10 lg:left-[5rem] lg:-bottom-[9rem] ">
                                <div class="bg-[#17509e] p-5 rounded-2xl flex flex-col gap-2">
                                    <div class="flex flex-col gap-5 lg:flex-row">
                                        <div
                                            class=" bg-[#1b4174] p-5 rounded-xl flex items-center justify-center lg:justify-start lg:items-start flex-col gap-1">
                                            <div class="flex items-center justify-start gap-3">
                                                <div>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-calendar-days-icon lucide-calendar-days">
                                                        <path d="M8 2v4" />
                                                        <path d="M16 2v4" />
                                                        <rect width="18" height="18" x="3" y="4" rx="2" />
                                                        <path d="M3 10h18" />
                                                        <path d="M8 14h.01" />
                                                        <path d="-5 14h.01" />
                                                        <path d="M16 14h.01" />
                                                        <path d="M8 18h.01" />
                                                        <path d="-5 18h.01" />
                                                        <path d="M16 18h.01" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    Application Deadline
                                                </div>
                                            </div>
                                            <div class="text-3xl">
                                                Nov 8th, 2025
                                            </div>
                                        </div>
                                        <div
                                            class=" bg-[#1b4174] p-5 rounded-xl flex items-center justify-center lg:justify-start lg:items-start flex-col gap-1">
                                            <div class="flex items-center justify-start gap-3">
                                                <div>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-calendar-days-icon lucide-calendar-days">
                                                        <path d="M8 2v4" />
                                                        <path d="M16 2v4" />
                                                        <rect width="18" height="18" x="3" y="4" rx="2" />
                                                        <path d="M3 10h18" />
                                                        <path d="M8 14h.01" />
                                                        <path d="-5 14h.01" />
                                                        <path d="M16 14h.01" />
                                                        <path d="M8 18h.01" />
                                                        <path d="-5 18h.01" />
                                                        <path d="M16 18h.01" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    Next Exam Date
                                                </div>
                                            </div>
                                            <div class="text-3xl">
                                                Nov 22nd, 2025
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="flex flex-col items-center justify-center gap-1 text-base italic text-center lg:flex-row">
                                        <span class="font-semibold">
                                            NOTE:
                                        </span>
                                        <span>
                                            This exam will only be offered ONCE in 2025
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="be-member-section" class="container mx-auto lg:mt-[5rem] lg:pb-[5rem] border-b border-gray-500">
                <div class="flex flex-col gap-5 py-10 lg:grid lg:grid-cols-2">
                    <!-- Sticky Section -->
                    <div
                        class="flex flex-col items-center self-start justify-center w-auto gap-5 mx-3 lg:sticky lg:top-[10rem] lg:items-start lg:justify-start lg:w-full lg:h-fit">
                        <div
                            class="flex flex-row items-center justify-center gap-3 lg:justify-start lg:gap-3 lg:flex lg:items-center">
                            <img src="{{ asset('assets/aboutus-icon.png') }}" alt="aboutus-icon" class="h-5 w-7">
                            <span class="bg-[#E94B4D]/10 w-fit text-[#E94B4D] px-4 py-2 text-xs rounded-full">
                                Requirements
                            </span>
                        </div>
                        <div class="text-3xl font-semibold lg:w-[34rem] text-center lg:text-start">
                            What You Need to Get Started on Your Membership Journey
                        </div>
                        <div class="text-center text-gray-500 lg:text-start">
                            Understand the qualifications, documents, and steps needed to apply with confidence.
                        </div>
                        <div class="w-fit">
                            <a href="{{ route('resources') }}"
                                class="flex items-center gap-2 px-4 py-2 border border-gray-500 rounded-full">
                                <span class="text-gray-600">
                                    Get Materials
                                </span>
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="1"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-arrow-up-right">
                                        <path d="M7 7h10v10" />
                                        <path d="M7 17L17 7" />
                                    </svg>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="flex flex-col gap-12 mx-3 lg:w-full">
                        <div class="flex flex-col gap-5">
                            <span class="text-3xl font-semibold">1. General Membership (Healthcare Professionals)</span>
                            <div @click="open = !open" class="p-7 bg-[#e9e9e9] rounded-xl cursor-pointer"
                                x-data="{ open: false }">
                                <button class="flex items-center justify-between w-full text-lg font-semibold">
                                    Eligibility
                                    <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" x-collapse class="mt-4">
                                    <ul class="flex flex-col space-y-5 leading-7 text-gray-700 list-disc list-inside">
                                        <li class="text-justify text-gray-700">
                                            Licensed physicians, nurses, pharmacists, allied health professionals, or
                                            researchers with interest in cardio-oncology.
                                        </li>
                                        <li class="text-justify text-gray-700">
                                            Demonstrated involvement in the care of patients with cancer and cardiovascular
                                            disease, or interest in advocacy, research, or education in cardio-oncology.
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div @click="open = !open" class="p-7 bg-[#e9e9e9] rounded-xl cursor-pointer"
                                x-data="{ open: false }">
                                <button class="flex items-center justify-between w-full text-lg font-semibold">
                                    Requirements
                                    <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" x-collapse class="mt-4">
                                    <ul
                                        class="flex flex-col gap-3 leading-7 text-justify text-gray-700 list-disc list-inside lg:flex-col">
                                        <li>Completion of a membership application form.</li>
                                        <li>Updated professional license (PRC or equivalent), if
                                            applicable.
                                        <li>Payment of annual membership dues.
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-5">
                            <span class="text-3xl font-semibold">2. Advanced Membership (Leadership Role)</span>
                            <div @click="open = !open" class="p-7 bg-[#e9e9e9] rounded-xl cursor-pointer"
                                x-data="{ open: false }">
                                <button class="flex items-center justify-between w-full text-lg font-semibold">
                                    Eligibility
                                    <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" x-collapse class="mt-4">
                                    <ul class="flex flex-col space-y-5 leading-7 text-gray-700 list-disc list-inside">
                                        <li class="text-justify text-gray-700">
                                            Physicians with recognized specialization in Cardiology, Oncology, Hematology,
                                            Internal Medicine, or related subspecialties.
                                        </li>
                                        <li class="text-justify text-gray-700">
                                            At least 3 years of clinical practice post-specialty certification OR equivalent
                                            academic/research experience in cardio-oncology.
                                        </li>
                                        <li class="text-justify text-gray-700">
                                            Significant contributions in at least two of the following areas:
                                            <ul class="ml-10 space-y-2 list-disc list-inside">
                                                <li>Patient care in cardio-oncology</li>
                                                <li>Research and publications related to cardio-oncology</li>
                                                <li>Teaching and training of healthcare professionals</li>
                                                <li>Leadership in professional or advocacy organizations</li>
                                            </ul>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div @click="open = !open" class="p-7 bg-[#e9e9e9] rounded-xl cursor-pointer"
                                x-data="{ open: false }">
                                <button class="flex items-center justify-between w-full text-lg font-semibold">
                                    Requirements
                                    <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" x-collapse class="mt-4">
                                    <ul
                                        class="flex flex-col gap-3 leading-7 text-justify text-gray-700 list-disc list-inside lg:flex-col">
                                        <li>Endorsement by at least one ICOS Pilipinas member in good standing.</li>
                                        <li>Curriculum Vitae and supporting documents.</li>
                                        <li>Approval by the Membership Committee and Board.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-5">
                            <span class="text-3xl font-semibold">3. Associate Membership (Trainees / Early Career)</span>
                            <div @click="open = !open" class="p-7 bg-[#e9e9e9] rounded-xl cursor-pointer"
                                x-data="{ open: false }">
                                <button class="flex items-center justify-between w-full text-lg font-semibold">
                                    Eligibility
                                    <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" x-collapse class="mt-4">
                                    <ul class="space-y-5 leading-7 text-justify text-gray-700 list-disc list-inside">
                                        <li>Fellows-in-training, residents, or graduate students in Cardiology, Oncology,
                                            Internal Medicine, or related health fields.</li>
                                        <li>Nurses, pharmacists, allied health professionals, or researchers with interest
                                            in
                                            cardio-oncology</li>
                                        <li>Demonstrated interest in cardio-oncology through rotations, research, or
                                            advocacy.</li>
                                    </ul>
                                </div>
                            </div>
                            <div @click="open = !open" class="p-7 bg-[#e9e9e9] rounded-xl cursor-pointer"
                                x-data="{ open: false }">
                                <button class="flex items-center justify-between w-full text-lg font-semibold">
                                    Requirements
                                    <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" x-collapse class="mt-4">
                                    <ul
                                        class="flex flex-col gap-3 leading-7 text-justify text-gray-700 list-disc list-inside lg:flex-col">
                                        <li>Application form and certification of training status.</li>
                                        <li>Reduced membership dues.
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-5">
                            <span class="text-3xl font-semibold">4. Institutional / Organizational Membership</span>
                            <div @click="open = !open" class="p-7 bg-[#e9e9e9] rounded-xl cursor-pointer"
                                x-data="{ open: false }">
                                <button class="flex items-center justify-between w-full text-lg font-semibold">
                                    Eligibility
                                    <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" x-collapse class="mt-4">
                                    <ul class="space-y-5 leading-7 text-justify text-gray-700 list-disc list-inside">
                                        <li>Hospitals, universities, cancer centers, and research institutions actively
                                            engaged in cardio-oncology services or research.</li>
                                    </ul>
                                </div>
                            </div>
                            <div @click="open = !open" class="p-7 bg-[#e9e9e9] rounded-xl cursor-pointer"
                                x-data="{ open: false }">
                                <button class="flex items-center justify-between w-full text-lg font-semibold">
                                    Requirements
                                    <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" x-collapse class="mt-4">
                                    <ul
                                        class="flex flex-col gap-3 leading-7 text-justify text-gray-700 list-disc list-inside lg:flex-col">
                                        <li>Institutional application with designated liaison officer.</li>
                                        <li>Commitment to participate in ICOS Pilipinas programs, training, and data-sharing
                                            initiatives.</li>
                                        <li>Payment of annual dues.
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-5">
                            <span class="text-3xl font-semibold">5. Honorary Membership</span>
                            <div @click="open = !open" class="p-7 bg-[#e9e9e9] rounded-xl cursor-pointer"
                                x-data="{ open: false }">
                                <button class="flex items-center justify-between w-full text-lg font-semibold">
                                    Eligibility
                                    <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" x-collapse class="mt-4">
                                    <ul class="space-y-5 leading-7 text-justify text-gray-700 list-disc list-inside">
                                        <li>Individuals, local or international, who have made outstanding contributions to
                                            the advancement of cardio-oncology in the Philippines or globally.</li>
                                    </ul>
                                </div>
                            </div>
                            <div @click="open = !open" class="p-7 bg-[#e9e9e9] rounded-xl cursor-pointer"
                                x-data="{ open: false }">
                                <button class="flex items-center justify-between w-full text-lg font-semibold">
                                    Requirements
                                    <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" x-collapse class="mt-4">
                                    <ul
                                        class="flex flex-col gap-3 leading-7 text-justify text-gray-700 list-disc list-inside lg:flex-col">
                                        <li>Nomination by at least two members.</li>
                                        <li>Approval by the Board of ICOS Pilipinas.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-5">
                            <span class="text-3xl font-semibold">6. Member Responsibilities</span>
                            <div @click="open = !open" class="p-7 bg-[#e9e9e9] rounded-xl cursor-pointer"
                                x-data="{ open: false }">
                                <button class="flex items-center justify-between w-full text-lg font-semibold">
                                    Requirements
                                    <svg :class="{ 'rotate-180': open }" class="w-5 h-5 transition-transform"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                <div x-show="open" x-collapse class="mt-4">
                                    <ul
                                        class="flex flex-col gap-3 leading-7 text-justify text-gray-700 list-disc list-inside lg:flex-col">
                                        <li>Uphold the mission and values of ICOS Pilipinas.</li>
                                        <li>Actively participate in scientific meetings, research, and advocacy activities.
                                        </li>
                                        <li>Maintain good professional standing and ethical practice.</li>
                                        <li>Pay annual dues on time.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class=" mb-14">
                @include('components.moreaboutcerts')
            </div>
        </div>
    </div>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            const scrollTarget = urlParams.get("scroll");

            if (scrollTarget === "be-member") {
                const targetSection = document.getElementById("be-member-section");
                if (targetSection) {
                    targetSection.scrollIntoView({
                        behavior: "smooth"
                    });
                }
            }
        });
    </script>

@endsection
