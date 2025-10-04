@extends('admin.layouts.adminapp')

@section('admin-content')
    <div class="max-w-4xl p-6 mx-auto">
        <h1 class="mb-6 text-2xl font-bold">EDIT BLOG</h1>

        <form action="{{ route('update.blog', $blog->id) }}" method="POST" enctype="multipart/form-data"
            class="flex flex-col gap-6 p-6 bg-white shadow rounded-2xl">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div>
                <label class="block mb-2 font-medium">Title</label>
                <input type="text" id="titleInput" name="title" value="{{ old('title', $blog->title) }}"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30" required>
                @error('title')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            {{-- Slug --}}
            <div>
                <label class="block mb-2 font-medium">Slug</label>
                <input type="text" id="slugInput" name="slug" value="{{ old('slug', $blog->slug) }}"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30">
                @error('slug')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            {{-- Context --}}
            <div>
                <label class="block mb-2 font-medium">Context</label>
                <textarea name="context" id="context" rows="5"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30">{{ old('context', $blog->context) }}</textarea>
                @error('context')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            {{-- Category Description --}}
            <div>
                <label class="block mb-2 font-medium">Category Description</label>
                <input type="text" name="description"
                    value="{{ old('description', $blog->categories->description ?? '') }}"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30">
                @error('description')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            {{-- Authors Section --}}
            <div class="p-6 border-2 border-dashed rounded-lg">
                <p class="mb-2 font-medium">Authors</p>
                <div id="authorsPreview" class="flex flex-wrap gap-2 mb-4">
                    @foreach ($blog->authors_channel as $author)
                        <div class="relative flex items-center px-3 py-1 bg-gray-100 rounded-full"
                            data-author-name="{{ $author->authors->name }}">
                            <span>{{ $author->authors->name }}</span>
                            <button type="button"
                                class="ml-2 text-white bg-red-500 rounded-full remove-author w-5 h-5 flex items-center justify-center"
                                data-author-name="{{ $author->authors->name }}">x</button>
                        </div>
                    @endforeach
                </div>
                <label class="block mb-2 font-medium">Add New Author</label>
                <div class="flex gap-2">
                    <input type="text" id="authorInput" name="new_author"
                        class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30"
                        placeholder="Enter author name">
                    <button type="button" id="addAuthorButton"
                        class="px-4 py-2 text-white bg-black rounded-lg hover:bg-gray-800">Add</button>
                </div>
                <input type="hidden" name="authors" id="authorsInput"
                    value="{{ json_encode($blog->authors_channel->pluck('authors.name')->toArray()) }}">
            </div>

            {{-- Date Issued --}}
            <div>
                <label class="block mb-2 font-medium">Date Issued</label>
                <input type="date" name="date_issued"
                    value="{{ old('date_issued', $blog->date_issued ? \Carbon\Carbon::parse($blog->date_issued)->format('Y-m-d') : now()->format('Y-m-d')) }}"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30">
                @error('date_issued')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            {{-- Read Duration --}}
            <div class="hidden">
                <label class="block mb-2 font-medium">Read Duration (minutes)</label>
                <input type="number" name="read_duration" value="{{ old('read_duration', $blog->read_duration) }}"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30">
                @error('read_duration')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            {{-- Thumbnail Image Upload with Preview --}}
            <div class="p-6 text-center border-2 border-dashed rounded-lg">
                <div class="mt-4">
                    <img id="preview"
                        src="{{ $blog->cover_image_id && $blog->images && $blog->images->files ? asset($blog->images->files->image_path) : '' }}"
                        class="{{ $blog->cover_image_id && $blog->images && $blog->images->files ? '' : 'hidden' }} mx-auto border rounded-lg max-h-48" />
                </div>
                <p class="mb-1 font-medium">Blog Thumbnail Image</p>
                <label
                    class="flex flex-col items-center justify-center w-full h-40 transition border border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <svg id="uploadIcon" class="w-12 h-12 mb-2 text-gray-400" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12V4m0 8l-4-4m4 4l4-4" />
                    </svg>
                    <span class="text-sm text-gray-600">Click to upload an image</span>
                    <input type="file" name="file" id="fileInput" class="hidden" accept="image/*">
                </label>
                <label class="block mt-4 mb-2 font-medium">Alt Text</label>
                <input type="text" name="alt_text" value="{{ old('alt_text', $blog->images->alt_text ?? '') }}"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30"
                    placeholder="Enter alt text for thumbnail">
                @error('alt_text')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            {{-- Related Images Upload with Preview --}}
            <div class="p-6 text-center border-2 border-dashed rounded-lg">
                <p class="mb-1 font-medium">Related Images</p>
                <div class="grid grid-cols-3 gap-4 mt-4" id="relatedImagesPreview">
                    @foreach ($blog->blog_images as $index => $item)
                        <div class="relative w-fit">
                            <img src="{{ $item->images && $item->images->files ? asset($item->images->files->image_path) : '' }}"
                                class="border rounded-lg max-h-48 mx-auto {{ $item->images && $item->images->files ? '' : 'hidden' }}"
                                data-existing-image="{{ $item->images && $item->images->files ? asset($item->images->files->image_path) : '' }}" />
                            <button type="button"
                                class="absolute top-0 right-0 px-3 py-1 text-white bg-red-500 rounded-full remove-existing-image"
                                data-index="{{ $index }}">x</button>
                        </div>
                    @endforeach
                </div>

                <label
                    class="flex flex-col items-center justify-center w-full h-40 mt-4 transition border border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <svg class="w-12 h-12 mb-2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12V4m0 8l-4-4m4 4l4-4" />
                    </svg>
                    <span class="text-sm text-gray-600">Click to upload images</span>
                    <input type="file" name="files[]" id="fileInput2" class="hidden" accept="image/*" multiple>
                </label>

                <input type="hidden" name="existing_images" id="existingImagesInput"
                    value="{{ json_encode($blog->blog_images->pluck('images.files.image_path')->filter()->map(fn($path) => asset($path))->toArray()) }}">
            </div>

            {{-- Buttons --}}
            <div class="flex justify-between mt-4">
                <a href="{{ route('show.blogs') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-100">Cancel</a>
                <button type="submit" class="px-6 py-2 text-white bg-black rounded-lg hover:bg-gray-800">Update
                    Blog</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Slug auto-generate
        const titleInput = document.getElementById('titleInput');
        const slugInput = document.getElementById('slugInput');
        let slugEdited = false;

        function slugify(text) {
            return text
                .toString()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        }

        slugInput.addEventListener('input', () => {
            slugEdited = true;
        });

        titleInput.addEventListener('input', () => {
            if (!slugEdited) {
                slugInput.value = slugify(titleInput.value);
            }
        });

        // Thumbnail Image preview
        document.getElementById('fileInput').addEventListener('change', function(e) {
            const [file] = e.target.files;
            const preview = document.getElementById('preview');
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            } else {
                preview.src =
                    '{{ $blog->cover_image_id && $blog->images && $blog->images->files ? asset($blog->images->files->image_path) : '' }}';
                preview.classList.toggle('hidden', !
                    '{{ $blog->cover_image_id && $blog->images && $blog->images->files ? 'true' : '' }}');
            }
        });

        // Related Images handling
        const fileInput2 = document.getElementById('fileInput2');
        const previewContainer = document.getElementById('relatedImagesPreview');
        const existingImagesInput = document.getElementById('existingImagesInput');
        let existingImages = JSON.parse(existingImagesInput.value || '[]');

        // Handle removal of existing images
        document.querySelectorAll('.remove-existing-image').forEach(button => {
            button.addEventListener('click', function() {
                const index = this.getAttribute('data-index');
                const imgElement = this.parentElement.querySelector('img');
                const imagePath = imgElement.getAttribute('data-existing-image');
                existingImages = existingImages.filter(img => img !== imagePath);
                existingImagesInput.value = JSON.stringify(existingImages);
                this.parentElement.remove();
            });
        });

        // Handle new image uploads and previews
        fileInput2.addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            files.forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const imgContainer = document.createElement('div');
                    imgContainer.className = 'relative';
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'border rounded-lg max-h-48 mx-auto';
                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.className =
                        'absolute top-0 right-0 px-3 py-1 text-white bg-red-500 rounded-full';
                    removeButton.textContent = 'x';
                    removeButton.addEventListener('click', function() {
                        imgContainer.remove();
                    });
                    imgContainer.appendChild(img);
                    imgContainer.appendChild(removeButton);
                    previewContainer.appendChild(imgContainer);
                };
                reader.readAsDataURL(file);
            });
        });

        // Ensure existing images are sent to backend
        document.querySelector('form').addEventListener('submit', function(e) {
            existingImagesInput.value = JSON.stringify(existingImages);
        });

        ClassicEditor
            .create(document.querySelector('#context'))
            .catch(error => {
                console.error(error);
            });

        // Authors handling
        const authorInput = document.getElementById('authorInput');
        const addAuthorButton = document.getElementById('addAuthorButton');
        const authorsPreview = document.getElementById('authorsPreview');
        const authorsInput = document.getElementById('authorsInput');
        let authors = JSON.parse(authorsInput.value || '[]');

        // Handle adding a new author
        addAuthorButton.addEventListener('click', function() {
            const authorName = authorInput.value.trim();
            if (authorName) {
                // Check if author name already exists in preview to avoid duplicates
                if (authors.includes(authorName)) {
                    alert('This author is already added.');
                    return;
                }

                // Add to authors array
                authors.push(authorName);
                authorsInput.value = JSON.stringify(authors);

                // Create preview element
                const authorContainer = document.createElement('div');
                authorContainer.className = 'relative flex items-center px-3 py-1 bg-gray-100 rounded-full';
                authorContainer.setAttribute('data-author-name', authorName);
                const authorSpan = document.createElement('span');
                authorSpan.textContent = authorName;
                const removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className =
                    'ml-2 text-white bg-red-500 rounded-full remove-author w-5 h-5 flex items-center justify-center';
                removeButton.setAttribute('data-author-name', authorName);
                removeButton.textContent = 'x';
                removeButton.addEventListener('click', function() {
                    authors = authors.filter(name => name !== authorName);
                    authorsInput.value = JSON.stringify(authors);
                    authorContainer.remove();
                });
                authorContainer.appendChild(authorSpan);
                authorContainer.appendChild(removeButton);
                authorsPreview.appendChild(authorContainer);

                // Clear input
                authorInput.value = '';
            }
        });

        // Handle removal of existing authors
        document.querySelectorAll('.remove-author').forEach(button => {
            button.addEventListener('click', function() {
                const authorName = this.getAttribute('data-author-name');
                authors = authors.filter(name => name !== authorName);
                authorsInput.value = JSON.stringify(authors);
                this.parentElement.remove();
            });
        });

        // Ensure authors are sent to backend
        document.querySelector('form').addEventListener('submit', function(e) {
            // Create individual hidden inputs for each author
            const authorsContainer = document.querySelector('form');
            authors.forEach(author => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'authors[]';
                input.value = author;
                authorsContainer.appendChild(input);
            });
            // Remove the single authorsInput to avoid duplicate data
            authorsInput.remove();
        });
    </script>

    @if (isset($error))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '{{ $error }}'
            });
        </script>
    @endif

    @if (isset($success))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: '{{ $success }}'
            });
        </script>
    @endif
@endsection
