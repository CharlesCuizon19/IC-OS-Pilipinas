@extends('admin.layouts.adminapp')

@section('admin-content')
    <div class="max-w-4xl p-6 mx-auto">
        <h1 class="mb-6 text-2xl font-bold">ADD BLOG</h1>

        <form action="{{ route('store.blog') }}" method="POST" enctype="multipart/form-data"
            class="flex flex-col gap-6 p-6 bg-white shadow rounded-2xl">
            @csrf

            {{-- Title --}}
            <div>
                <label class="block mb-2 font-medium">Title</label>
                <input type="text" id="title" name="title" placeholder="Enter blog title"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30" required>
            </div>

            {{-- Slug --}}
            <div>
                <label class="block mb-2 font-medium">Slug</label>
                <input type="text" id="slug" name="slug" placeholder="Blog slug"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30" required>
            </div>

            {{-- Description --}}
            <div>
                <label class="block mb-2 font-medium">Blog Category Name</label>
                <input type="text" name="description" placeholder="Category name"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30" required>
            </div>


            {{-- Context (Blog content with CKEditor) --}}
            <div>
                <label class="block mb-2 font-medium">Context</label>
                <textarea id="context" name="context" rows="6"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30"></textarea>
            </div>

            <div id="authorContainer">
                <label class="block mb-2 font-medium">Author(s)</label>

                <div class="flex items-center gap-2 mb-2">
                    <input type="text" name="authors[]" placeholder="Enter Author"
                        class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30">
                    <button type="button" id="addAuthorBtn"
                        class="px-3 py-2 text-sm text-white bg-green-600 rounded-lg hover:bg-green-700">Add</button>
                </div>
            </div>

            {{-- Date Issued --}}
            <div>
                <label class="block mb-2 font-medium">Blog Date</label>
                <input type="date" name="date_issued"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30">
            </div>

            {{-- Read Duration --}}
            <div class="hidden">
                <label class="block mb-2 font-medium">Read Duration</label>
                <input type="number" name="read_duration" min="1" placeholder="5" value="111"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30">
            </div>

            {{-- Alt Text for Image --}}
            <div class="hidden">
                <label class="block mb-2 font-medium">Alt Text</label>
                <input type="text" name="alt_text" placeholder="Alternative text for the image" value="blog image"
                    class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30">
            </div>

            {{-- File Upload --}}
            <div class="p-6 text-center border-2 border-dashed rounded-lg">
                {{-- Image Preview --}}
                <div class="mt-4">
                    <img id="preview" class="hidden mx-auto border rounded-lg max-h-48" />
                </div>

                <p class="mb-1 font-medium">Thumbnail Image</p>

                <label
                    class="flex flex-col items-center justify-center w-full h-40 transition border border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <svg class="w-12 h-12 mb-2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12V4m0 8l-4-4m4 4l4-4" />
                    </svg>
                    <span class="text-sm text-gray-600">Click to upload</span>
                    <input type="file" name="file" id="fileInput" class="hidden" accept="image/*">
                </label>

            </div>

            <div class="p-6 text-center border-2 border-dashed rounded-lg">
                {{-- Image Previews --}}
                <div id="previewContainer" class="flex flex-wrap justify-center gap-4 mt-4"></div>

                <p class="mb-1 font-medium">Related Image(s)</p>

                <label
                    class="flex flex-col items-center justify-center w-full h-40 transition border border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <svg class="w-12 h-12 mb-2 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12V4m0 8l-4-4m4 4l4-4" />
                    </svg>
                    <span class="text-sm text-gray-600">Click to upload</span>
                    <input type="file" name="files[]" id="fileInput2" class="hidden" accept="image/*" multiple>
                </label>
            </div>

            {{-- Buttons --}}
            <div class="flex justify-between mt-4">
                <a href="{{ route('show.blogs') }}" class="px-6 py-2 border rounded-lg hover:bg-gray-100">Back</a>
                <button type="submit" class="px-6 py-2 text-white bg-black rounded-lg hover:bg-gray-800">Save</button>
            </div>
        </form>
    </div>


    {{-- swal --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- CKEditor Script --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#context'))
            .catch(error => {
                console.error(error);
            });
    </script>
    {{-- Preview Script --}}
    <script>
        document.getElementById('fileInput').addEventListener('change', function(e) {
            const [file] = e.target.files;
            if (file) {
                const preview = document.getElementById('preview');
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            }
        });
        const fileInput = document.getElementById("fileInput2");
        const previewContainer = document.getElementById("previewContainer");

        fileInput.addEventListener("change", function() {
            previewContainer.innerHTML = ""; // clear old previews

            Array.from(fileInput.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement("img");
                    img.src = e.target.result;
                    img.classList = "border rounded-lg max-h-32 object-cover";
                    previewContainer.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        });
        // document.getElementById('fileSubInput').addEventListener('change', function(e) {
        //     const [file] = e.target.files;
        //     if (file) {
        //         const preview = document.getElementById('subpreview');
        //         preview.src = URL.createObjectURL(file);
        //         preview.classList.remove('hidden');
        //     }
        // });

        const titleInput = document.getElementById('title');
        const slugInput = document.getElementById('slug');
        let slugEdited = false;

        // Track if user manually edits the slug
        slugInput.addEventListener('input', () => {
            slugEdited = true;
        });

        // Auto-generate slug from title (only if not manually edited)
        titleInput.addEventListener('input', () => {
            if (!slugEdited) {
                slugInput.value = titleInput.value
                    .toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '') // remove special chars
                    .trim()
                    .replace(/\s+/g, '-') // replace spaces with dashes
                    .replace(/-+/g, '-'); // remove multiple dashes
            }
        });
    </script>

    <script>
        const authorContainer = document.getElementById('authorContainer');
        const addAuthorBtn = document.getElementById('addAuthorBtn');

        addAuthorBtn.addEventListener('click', function() {
            const div = document.createElement('div');
            div.classList = "flex items-center gap-2 mb-2";

            div.innerHTML = `
            <input type="text" name="authors[]" placeholder="Enter Author"
                class="w-full p-3 border rounded-lg outline-none focus:ring focus:ring-black/30">
            <button type="button" class="removeAuthor px-3 py-2 text-sm text-white bg-red-600 rounded-lg hover:bg-red-700">Remove</button>
        `;

            authorContainer.appendChild(div);

            // remove author event
            div.querySelector('.removeAuthor').addEventListener('click', () => {
                div.remove();
            });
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
