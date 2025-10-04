@extends('layouts.app')

@section('title', 'Why Be a Member | ICOS')

@section('content')
    <div class="overflow-x-hidden">
        <div class="flex flex-col">

            <x-banner title="Why Be a Member" img_path="assets/why get certified.png" page="Certifications /"
                breadcrumb="Why Be a Member" />

            <div class="container mx-auto">
                <div class="lg:mt-[8rem]">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:gap-10 lg:mx-3">
                        <div class="flex w-full mt-10">
                            <img class="lg:w-[40rem] lg:h-[24rem] object-cover rounded-xl"
                                src="{{ asset('assets/whygetcert_image.png') }}" alt="">
                        </div>
                        <div
                            class="flex flex-col items-center justify-center my-6 lg:items-start lg:justify-start lg:w-full">
                            <div class="flex items-center gap-3">
                                <img src="{{ asset('assets/aboutus-icon.png') }}" alt="aboutus-icon" class="h-5 w-7">
                                <span class="bg-[#E94B4D]/10 w-fit text-[#E94B4D] px-4 py-2 text-xs rounded-full">
                                    Get Certificate
                                </span>
                            </div>
                            <div
                                class="flex flex-col items-center justify-center gap-6 lg:gap-2 lg:items-start lg:justify-start">
                                <div
                                    class="flex flex-col items-center justify-center mt-5 lg:mb-5 lg:items-start lg:justify-start">
                                    <span
                                        class="text-center text-[#112947] lg:text-start text-2xl lg:text-[70px] lg:leading-tight font-semibold">
                                        Why Be a Member of ICOS Pilipinas.
                                    </span>
                                    <div class="border-2 border-[#E94B4D] w-1/3 lg:w-1/3 rounded-full"></div>
                                </div>
                                <div class="flex flex-col gap-5 mx-3 text-sm text-center lg:text-xl lg:text-left">
                                    <p class="text-justify text-gray-500">
                                        Joining ICOS Pilipinas means becoming part of the first and only national society
                                        dedicated to
                                        cardio-oncology in the Philippines. Membership offers professional growth,
                                        collaboration, and
                                        impact in patient care.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container mx-auto mt-[5rem] lg:mt-[5rem] lg:pb-[5rem] pb-[3rem] border-b border-gray-500">
                <div class="flex flex-col gap-16">
                    <div class="text-2xl font-bold text-center text-gray-600">
                        Being IC-OS Pilipinas Member
                    </div>
                    <div class="flex flex-col gap-6 mx-3 lg:grid lg:grid-cols-3">
                        <div class="bg-[#f5f5f5] rounded-[40px] p-5 lg:w-[31rem] border opacity-80">
                            <div class="flex flex-col gap-3 px-5 text-left">
                                <div class="text-2xl">Professional Development & Education</div>
                                <div>
                                    <ul class="space-y-2 list-disc">
                                        <li>Access to local and international scientific meetings, workshops, and webinars
                                            on cardio-oncology.</li>
                                        <li>Priority slots for training programs, fellowships, and certification pathways
                                            developed with ICOS Global.</li>
                                        <li>Continuous updates on the latest research, guidelines, and best practices in
                                            managing cardiovascular health of cancer patients and survivors.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="bg-[#f5f5f5] rounded-[40px] p-5 lg:w-[31rem] border opacity-80">
                            <div class="flex flex-col gap-3 px-5 text-left">
                                <div class="text-2xl">Networking & Collaboration</div>
                                <div>
                                    <ul class="space-y-2 list-disc">
                                        <li>Opportunities to connect with a multidisciplinary community of cardiologists,
                                            oncologists, hematologists, internists, nurses, pharmacists, and allied health
                                            professionals.</li>
                                        <li>Partnerships with international experts through the ICOS Global network.</li>
                                        <li>Platforms to collaborate on multicenter research, registries, and advocacy
                                            projects.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="bg-[#f5f5f5] rounded-[40px] p-5 lg:w-[31rem] border opacity-80">
                            <div class="flex flex-col gap-3 px-5 text-left">
                                <div class="text-2xl">Research & Academic Opportunities</div>
                                <div>
                                    <ul class="space-y-2 list-disc">
                                        <li>Access to mentorship programs for research and publication in cardio-oncology.
                                        </li>
                                        <li>Eligibility to apply for research grants, poster/oral presentations, and
                                            abstract competitions.</li>
                                        <li>Recognition of member contributions through awards and distinctions.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="bg-[#f5f5f5] rounded-[40px] p-5 lg:w-[31rem] border opacity-80">
                            <div class="flex flex-col gap-3 px-5 text-left">
                                <div class="text-2xl">Advocacy & Impact</div>
                                <div>
                                    <ul class="space-y-2 list-disc">
                                        <li>Be part of the national voice for cardio-oncology in the Philippines.
                                        </li>
                                        <li>Contribute to shaping policies and guidelines that will impact patient care at
                                            the national level.</li>
                                        <li>Participate in public awareness campaigns on heart health in cancer survivors
                                            and patients.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="bg-[#f5f5f5] rounded-[40px] p-5 lg:w-[31rem] border opacity-80">
                            <div class="flex flex-col gap-3 px-5 text-left">
                                <div class="text-2xl">Career Advancement</div>
                                <div>
                                    <ul class="space-y-2 list-disc">
                                        <li>Use of ICOS Pilipinas membership as a credential of credibility in a rapidly
                                            growing subspecialty.
                                        </li>
                                        <li>Opportunity to progress from General Member to Leadership positions.</li>
                                        <li>Enhanced visibility in both national and international cardio-oncology
                                            communities.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="bg-[#f5f5f5] rounded-[40px] p-5 lg:w-[31rem] border opacity-80">
                            <div class="flex flex-col gap-3 px-5 text-left">
                                <div class="text-2xl">Member Privileges</div>
                                <div>
                                    <ul class="space-y-2 list-disc">
                                        <li>Discounts on ICOS Pilipinas events, symposia, and educational materials.
                                        </li>
                                        <li>Subscription to newsletters and resource materials.</li>
                                        <li>Eligibility for leadership positions, committee roles, and speaking engagements
                                            in national and international meetings.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container mx-auto lg:mt-[5rem] lg:pb-[5rem]  border-b border-gray-500">
                <div class="flex flex-col py-5 gap-10 lg:gap-[125px] lg:flex-row">
                    <div
                        class="flex flex-col items-center justify-center w-auto gap-5 mx-3 lg:items-start lg:justify-start lg:max-w-[55%]">
                        <div
                            class="flex flex-row items-center justify-center gap-3 lg:justify-start lg:gap-3 lg:flex lg:items-center">
                            <img src="{{ asset('assets/aboutus-icon.png') }}" alt="aboutus-icon" class="h-5 w-7">
                            <span class="bg-[#E94B4D]/10 w-fit text-[#E94B4D] px-4 py-2 text-xs rounded-full">
                                FAQ's
                            </span>
                        </div>
                        <p class="text-xl font-semibold text-justify lg:text-3xl lg:w-full lg:text-start">
                            Learn how becoming IC-OS Pilipinas Member can elevate your career, strengthen your practice, and
                            position you as a leader in the growing field of cardio-oncology.
                        </p>
                    </div>
                    <div class="flex flex-col gap-2 mx-3 lg:mt-8">
                        <div id="faqContainer1" class="flex flex-col gap-3 p-5 bg-white border cursor-pointer rounded-xl"
                            onclick="toggleContent('faqContainer1', 'content1')">
                            <div class="flex flex-row items-center justify-between">
                                <div class="font-bold">
                                    Professional Development & Education
                                </div>
                                <div class="flex">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-chevron-down-icon lucide-chevron-down">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="hidden lucide lucide-chevron-up-icon lucide-chevron-up">
                                        <path d="m18 15-6-6-6 6" />
                                    </svg>
                                </div>
                            </div>
                            <div id="content1" class="overflow-hidden text-justify transition-all duration-300"
                                style="max-height: 0;">
                                Access training, workshops, and resources designed to expand your knowledge and keep you
                                updated with the latest in cardio-oncology.
                            </div>
                        </div>
                        <div id="faqContainer2" class="flex flex-col gap-3 p-5 bg-white border cursor-pointer rounded-xl"
                            onclick="toggleContent('faqContainer2', 'content2')">
                            <div class="flex flex-row items-center justify-between cursor-pointer">
                                <div class="font-bold">
                                    Networking & Collaboration
                                </div>
                                <div class="flex">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-chevron-down-icon lucide-chevron-down">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="hidden lucide lucide-chevron-up-icon lucide-chevron-up">
                                        <path d="m18 15-6-6-6 6" />
                                    </svg>
                                </div>
                            </div>
                            <div id="content2" class="overflow-hidden text-justify transition-all duration-300"
                                style="max-height: 0;">
                                Connect with fellow professionals, build partnerships, and exchange insights to advance the
                                practice of cardio-oncology together.
                            </div>
                        </div>
                        <div id="faqContainer3" class="flex flex-col gap-3 p-5 bg-white border cursor-pointer rounded-xl"
                            onclick="toggleContent('faqContainer3', 'content3')">
                            <div class="flex flex-row items-center justify-between cursor-pointer">
                                <div class="font-bold">
                                    Research & Academic Opportunities
                                </div>
                                <div class="flex">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-chevron-down-icon lucide-chevron-down">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="hidden lucide lucide-chevron-up-icon lucide-chevron-up">
                                        <path d="m18 15-6-6-6 6" />
                                    </svg>
                                </div>
                            </div>
                            <div id="content3" class="overflow-hidden text-justify transition-all duration-300"
                                style="max-height: 0;">
                                Gain access to collaborative studies, research grants, and opportunities to publish or
                                present your work in recognized platforms.
                            </div>
                        </div>
                        <div id="faqContainer4" class="flex flex-col gap-3 p-5 bg-white border cursor-pointer rounded-xl"
                            onclick="toggleContent('faqContainer4', 'content4')">
                            <div class="flex flex-row items-center justify-between cursor-pointer">
                                <div class="font-bold">
                                    Advicacy & Impact
                                </div>
                                <div class="flex">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-chevron-down-icon lucide-chevron-down">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="hidden lucide lucide-chevron-up-icon lucide-chevron-up">
                                        <path d="m18 15-6-6-6 6" />
                                    </svg>
                                </div>
                            </div>
                            <div id="content4" class="overflow-hidden text-justify transition-all duration-300"
                                style="max-height: 0;">
                                Be part of initiatives that raise awareness, shape healthcare policies, and make a
                                difference in patient care at a national and global level.
                            </div>
                        </div>
                        <div id="faqContainer5" class="flex flex-col gap-3 p-5 bg-white border cursor-pointer rounded-xl"
                            onclick="toggleContent('faqContainer5', 'content5')">
                            <div class="flex flex-row items-center justify-between cursor-pointer">
                                <div class="font-bold">
                                    Career Advancement
                                </div>
                                <div class="flex">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-chevron-down-icon lucide-chevron-down">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="hidden lucide lucide-chevron-up-icon lucide-chevron-up">
                                        <path d="m18 15-6-6-6 6" />
                                    </svg>
                                </div>
                            </div>
                            <div id="content5" class="overflow-hidden text-justify transition-all duration-300"
                                style="max-height: 0;">
                                Certification validates your expertise, enhances your credibility, and demonstrates your
                                commitment to delivering high-quality, integrated care.
                            </div>
                        </div>
                        <div id="faqContainer6" class="flex flex-col gap-3 p-5 bg-white border cursor-pointer rounded-xl"
                            onclick="toggleContent('faqContainer6', 'content6')">
                            <div class="flex flex-row items-center justify-between cursor-pointer">
                                <div class="font-bold">
                                    Member Priledges
                                </div>
                                <div class="flex">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-chevron-down-icon lucide-chevron-down">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="hidden lucide lucide-chevron-up-icon lucide-chevron-up">
                                        <path d="m18 15-6-6-6 6" />
                                    </svg>
                                </div>
                            </div>
                            <div id="content6" class="overflow-hidden text-justify transition-all duration-300"
                                style="max-height: 0;">
                                Enjoy exclusive benefits such as discounts, priority event access, and member-only updates
                                tailored to support your professional journey.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container mx-auto mb-14">
                @include('components.moreaboutcerts')
            </div>
        </div>
    </div>

    <script>
        function toggleContent(containerId, contentId) {
            const allContainers = document.querySelectorAll('[id^="faqContainer"]');
            const allContents = document.querySelectorAll('[id^="content"]');
            const allDownIcons = document.querySelectorAll('.lucide-chevron-down');
            const allUpIcons = document.querySelectorAll('.lucide-chevron-up');

            // Close all FAQs first
            allContents.forEach(content => {
                content.style.maxHeight = '0px';
            });
            allContainers.forEach(container => {
                container.classList.remove('bg-gray-200');
                container.classList.add('bg-white');
            });
            allDownIcons.forEach(icon => icon.classList.remove('hidden'));
            allUpIcons.forEach(icon => icon.classList.add('hidden'));

            // Open the clicked one
            const container = document.getElementById(containerId);
            const content = document.getElementById(contentId);
            const downIcon = container.querySelector('.lucide-chevron-down');
            const upIcon = container.querySelector('.lucide-chevron-up');

            if (content.style.maxHeight === '0px' || content.style.maxHeight === '') {
                content.style.maxHeight = content.scrollHeight + 'px';
                container.classList.remove('bg-white');
                container.classList.add('bg-gray-200');
                downIcon.classList.add('hidden');
                upIcon.classList.remove('hidden');
            }
        }
    </script>

@endsection
