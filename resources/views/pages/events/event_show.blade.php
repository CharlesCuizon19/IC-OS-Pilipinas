@extends('layouts.app')

@section('title', $event->title)

@section('content')

    <x-banner title="News & Events" img_path="assets/news and events.png" page="News & Events /"
        breadcrumb="{!! $event->title !!}" />

    <div class="container mx-auto my-10 lg:my-[10rem]">
        <div class="flex flex-col gap-10 lg:mx-3">
            <div class="flex flex-col items-center justify-center gap-5 pt-14">
                <div class="text-center lg:w-[40rem] flex justify-center items-center">
                    <h1 class="mt-2 text-3xl font-bold">{{ $event->title }}</h1>
                </div>
                <div class="flex items-center justify-center gap-2">
                    <div
                        class="flex flex-col justify-center items-center lg:flex-row gap-2 lg:gap-10 text-[#17509E] font-semibold">
                        <div class="flex items-center gap-1">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="#17509E"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                    class="w-4 h-4 lucide lucide-calendar-days-icon lucide-calendar-days">
                                    <path d="M8 2v4" />
                                    <path d="M16 2v4" />
                                    <rect width="18" height="18" x="3" y="4" rx="2" />
                                    <path d="M3 10h18" />
                                    <path d="M8 14h.01" />
                                    <path d="M12 14h.01" />
                                    <path d="M16 14h.01" />
                                    <path d="M8 18h.01" />
                                    <path d="M12 18h.01" />
                                    <path d="M16 18h.01" />
                                </svg>
                            </div>
                            <div>
                                {{ \Carbon\Carbon::parse($event->date_issued)->format('M d, Y ') }}
                            </div>
                        </div>
                        @foreach ($event->authors_channel as $author)
                            <div class="flex items-center gap-1">
                                <div>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        viewBox="0 0 24 24">
                                        <path fill="currentColor"
                                            d="M12 4a4 4 0 0 1 4 4a4 4 0 0 1-4 4a4 4 0 0 1-4-4a4 4 0 0 1 4-4m0 10c4.42 0 8 1.79 8 4v2H4v-2c0-2.21 3.58-4 8-4"
                                            stroke-width="2" stroke="currentColor" />
                                    </svg>
                                </div>
                                <div>
                                    {{ $author->authors->name }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <img src="{{ asset($event->images->files->image_path ?? 'assets/main-logo.png') }}"
                class="w-full mx-auto rounded-2xl lg:h-[30rem] object-contain">
            <div class="mx-10 ">
                <div class="flex flex-col gap-5 mt-6">
                    <p class="text-gray-600">{!! $event->context !!}</p>
                </div>
            </div>
            <div class="flex flex-col gap-5 mt-10 lg:flex-row">
                @foreach ($event->blog_images as $related)
                    <img id="preview"
                        src="{{ $related->images && $related->images->files ? asset($related->images->files->image_path) : '' }}"
                        class="{{ $related->images && $related->images->files ? '' : 'hidden' }} mx-auto border rounded-lg max-h-48" />
                @endforeach
            </div>
        </div>
    </div>
@endsection
