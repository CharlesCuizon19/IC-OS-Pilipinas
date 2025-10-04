@props([
    'title' => 'ICOS-Pilipinas Membership Application',
    'button' => 'Apply Now',
    'modal_button' => 'modal_button',
    'context' => 'Because survivors deserve a strong heart!',
    'image' => null,
    'actionText' => 'Submit Application',
])

<div x-data="{ open: false, uploadOpen: false }" x-cloak x-effect="document.body.classList.toggle('overflow-hidden', open || uploadOpen)">
    <!-- Trigger Button -->
    <button @click="open = true"
        class="cursor-pointer hidden lg:flex hover:bg-[#E94B4D]/20 focus:outline-none hover:bg-red-600 text-white bg-[#e94b4d] py-4 px-10 rounded-full">
        {{ $button }}
    </button>

    <!-- Mobile Trigger Button -->
    <button @click="open = true" class="cursor-pointer lg:hidden text-white bg-[#e94b4d] py-3 px-6 rounded-full">
        {{ $button }}
    </button>

    <!-- Main Modal Background -->
    <div x-show="open"
        class="fixed inset-0 z-40 flex items-center justify-center w-screen h-screen overflow-hidden bg-black bg-opacity-50">
        <div @click.away="open = false"
            class="relative flex flex-col w-[95%] max-w-7xl h-auto max-h-[90vh] overflow-y-auto bg-white shadow-xl rounded-3xl lg:max-h-[75vh] mt-20 p-6 lg:p-8">
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800">{{ $title }}</h2>
                <button @click="open = false" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <p class="mb-6 italic text-gray-600">{{ $context }}</p>

            <!-- Buttons -->
            <div class="flex flex-col justify-center gap-4 sm:flex-row">
                <a href="/download-membership-form"
                    class="bg-[#e94b4d] text-white py-3 px-6 rounded-full hover:bg-[#d43f41] focus:outline-none text-center">
                    Download Application Form
                </a>
            </div>
        </div>
    </div>
</div>
