@extends('layouts.app')

@section('hide_footer', true)

@section('content')
<style>
    /* Make Quill editors span full width and images responsive */
    #create-editor,
    [id^="edit-editor-"] {
        width: 100%;
    }
    .ql-container.ql-snow {
        border-radius: 0.5rem;
    }
    .ql-editor {
        max-width: 100%;
        overflow-wrap: break-word;
        word-break: break-word;
    }
    .ql-editor img {
        max-width: 100%;
        height: auto !important;
        display: block;
    }
    /* Ensure editor container doesn't get overlapped by floating elements */
    .ql-container {
        overflow: hidden;
    }
</style>
<main class="max-w-6xl mx-auto py-10 font-['Plus_Jakarta_Sans']">
    <h1 class="text-3xl md:text-4xl font-extrabold text-[var(--primary-color)] mb-8 text-center">News Management</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Create News Section -->
    <div class="bg-white shadow-xl rounded-2xl p-8 mb-12 border border-gray-200">
        <h2 class="text-xl md:text-2xl font-bold text-[var(--primary-color)] mb-6">Create News</h2>
        <form method="POST" action="{{ route('superadmin.news.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-semibold mb-1 text-[var(--text-primary)]">Title</label>
                    <input type="text" name="title" class="border p-3 rounded-lg w-full" required>
                </div>
                <div>
                    <label class="block font-semibold mb-1 text-[var(--text-primary)]">Slug (optional)</label>
                    <input type="text" name="slug" class="border p-3 rounded-lg w-full" placeholder="auto-generated if blank">
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1 text-[var(--text-primary)]">Thumbnail</label>
                <div class="space-y-2">
                    <input type="file" name="thumbnail_file" accept="image/*" class="border p-3 rounded-lg w-full">
                    <div class="text-xs text-gray-500">Or provide a URL:</div>
                    <input type="url" name="thumbnail_url" placeholder="https://example.com/image.jpg" class="border p-3 rounded-lg w-full">
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1 text-[var(--text-primary)]">Excerpt (optional)</label>
                <textarea name="excerpt" class="border p-3 rounded-lg w-full" rows="3"></textarea>
            </div>
            <div>
                <label class="block font-semibold mb-1 text-[var(--text-primary)]">Content</label>
                <div id="create-editor" style="height: 400px;"></div>
                <textarea name="content" id="create-content" style="display: none;" required></textarea>
            </div>
            <div class="flex items-center gap-2">
                <input id="create_is_published" type="checkbox" name="is_published" value="1" class="h-4 w-4">
                <label for="create_is_published" class="text-sm">Publish immediately</label>
            </div>
            <button type="submit" class="bg-[var(--primary-color)] text-white px-6 py-3 rounded-lg font-semibold shadow hover:bg-opacity-90 transition">Create</button>
        </form>
    </div>

    <!-- Existing News Section -->
    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <h2 class="text-xl md:text-2xl font-bold text-[var(--primary-color)]">Existing News</h2>
            <div class="w-full md:w-80">
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M10 2a8 8 0 105.293 14.293l4.707 4.707 1.414-1.414-4.707-4.707A8 8 0 0010 2zm0 2a6 6 0 110 12A6 6 0 0110 4z"/></svg>
                    </span>
                    <input type="text" id="news-search" value="{{ $q ?? '' }}" placeholder="Search news..." class="w-full border border-gray-300 rounded-xl pl-10 pr-4 py-2.5 shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300"/>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border rounded-xl overflow-hidden">
                <thead>
                    <tr class="bg-[var(--primary-color)] text-white">
                        <th class="p-3 text-left">Title</th>
                        <th class="p-3 text-center">Status</th>
                        <th class="p-3 text-center">Author</th>
                        <th class="p-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($news as $post)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="p-3 text-left">
                                <div class="font-bold text-[var(--primary-color)]">{{ $post->title }}</div>
                                <div class="text-xs text-gray-500">{{ $post->slug }}</div>
                            </td>
                            <td class="p-3 text-center">
                                @if($post->is_published)
                                    <span class="inline-flex items-center text-green-700 bg-green-50 px-2.5 py-1 rounded-full text-xs font-semibold">Published</span>
                                    <div class="text-xs text-gray-500">{{ optional($post->published_at)->diffForHumans() }}</div>
                                @else
                                    <span class="inline-flex items-center text-yellow-700 bg-yellow-50 px-2.5 py-1 rounded-full text-xs font-semibold">Draft</span>
                                @endif
                            </td>
                            <td class="p-3 text-center">{{ $post->author->name ?? '-' }}</td>
                            <td class="p-3 text-center">
                                <div class="flex flex-wrap gap-1 justify-center">
                                <button onclick="openEditModal({{ $post->id }})" class="px-2 py-1 border rounded text-xs hover:bg-gray-50">Edit</button>
                                <form method="POST" action="{{ route('superadmin.news.toggle', $post) }}" class="inline">
                                    @csrf
                                    <button class="px-2 py-1 border rounded text-xs">{{ $post->is_published ? 'Unpublish' : 'Publish' }}</button>
                                </form>
                                <form method="POST" action="{{ route('superadmin.news.delete', $post) }}" class="inline" onsubmit="return confirm('Delete this news?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-2 py-1 bg-red-600 text-white rounded text-xs">Delete</button>
                                </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-gray-500">No news found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ method_exists($news, 'links') ? $news->links() : '' }}</div>
    </div>
</main>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b">
                <div class="flex justify-between items-center">
                    <h3 class="text-xl font-bold text-[var(--primary-color)]">Edit News</h3>
                    <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="p-6">
                <form id="editForm" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold mb-1 text-[var(--text-primary)]">Title</label>
                            <input type="text" name="title" id="edit_title" class="border p-3 rounded-lg w-full" required>
                        </div>
                        <div>
                            <label class="block font-semibold mb-1 text-[var(--text-primary)]">Slug (optional)</label>
                            <input type="text" name="slug" id="edit_slug" class="border p-3 rounded-lg w-full" placeholder="auto-generated if blank">
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1 text-[var(--text-primary)]">Thumbnail</label>
                        <div class="space-y-2">
                            <div id="current_thumbnail" class="mb-2"></div>
                            <input type="file" name="thumbnail_file" accept="image/*" class="border p-3 rounded-lg w-full">
                            <div class="text-xs text-gray-500">Or provide a URL:</div>
                            <input type="url" name="thumbnail_url" id="edit_thumbnail_url" placeholder="https://example.com/image.jpg" class="border p-3 rounded-lg w-full">
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1 text-[var(--text-primary)]">Excerpt (optional)</label>
                        <textarea name="excerpt" id="edit_excerpt" class="border p-3 rounded-lg w-full" rows="3"></textarea>
                    </div>
                    <div>
                        <label class="block font-semibold mb-1 text-[var(--text-primary)]">Content</label>
                        <div id="modal-editor" style="height: 400px;"></div>
                        <textarea name="content" id="modal-content" style="display: none;"></textarea>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="hidden" name="is_published" value="0">
                        <input id="edit_is_published" type="checkbox" name="is_published" value="1" class="h-4 w-4">
                        <label for="edit_is_published" class="text-sm">Publish immediately</label>
                    </div>
                    <div class="flex gap-3 justify-end pt-4">
                        <button type="button" onclick="closeEditModal()" class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</button>
                        <button type="submit" class="bg-[var(--primary-color)] text-white px-6 py-3 rounded-lg font-semibold shadow hover:bg-opacity-90 transition">Update News</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Quill Editor -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<!-- Image resize module (UMD build exposes either ImageResize or QuillImageResizeModule) -->
<script src="https://unpkg.com/quill-image-resize-module@3.0.0/image-resize.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Robustly register ImageResize module if present
    const ImageResizeModule = (window.ImageResize && (window.ImageResize.default || window.ImageResize)) || window.QuillImageResizeModule;
    if (window.Quill && ImageResizeModule) {
        Quill.register('modules/imageResize', ImageResizeModule);
    }

    // Initialize create editor
    const createEditor = new Quill('#create-editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'align': [] }],
                ['link', 'image'],
                ['clean']
            ],
            imageResize: {
                displaySize: true,
                modules: ['Resize', 'DisplaySize', 'Toolbar']
            }
        }
    });

    // Sync content on every change
    createEditor.on('text-change', function() {
        const content = createEditor.root.innerHTML;
        document.getElementById('create-content').value = content;
    });

    // Handle create form submission
    const createForm = document.querySelector('form[action*="store"]');
    if (createForm) {
        createForm.addEventListener('submit', function(e) {
            // Sync Quill content to hidden textarea
            const content = createEditor.root.innerHTML;
            document.getElementById('create-content').value = content;
            
            // Check if content is empty
            if (!content || content.trim() === '' || content === '<p><br></p>') {
                e.preventDefault();
                alert('Please enter some content for the news article.');
                return false;
            }
        });
    }

    // Modal editor (will be initialized when modal opens)
    let modalEditor = null;

    // News data for modal
    const newsData = {
        @if($news && count($news) > 0)
            @foreach($news as $post)
            {{ $post->id }}: {
                id: {{ $post->id }},
                title: {!! json_encode($post->title) !!},
                slug: {!! json_encode($post->slug) !!},
                excerpt: {!! json_encode($post->excerpt) !!},
                content: {!! json_encode($post->content) !!},
                thumbnail_url: {!! json_encode($post->thumbnail_url) !!},
                is_published: {{ $post->is_published ? 'true' : 'false' }}
            },
            @endforeach
        @endif
    };

    // Modal functions
    window.openEditModal = function(newsId) {
        console.log('Opening edit modal for news ID:', newsId);
        console.log('Available news data:', newsData);
        
        const news = newsData[newsId];
        if (!news) {
            console.error('News not found for ID:', newsId);
            alert('News article not found!');
            return;
        }
        
        console.log('Found news:', news);

        // Populate form fields
        document.getElementById('edit_title').value = news.title;
        document.getElementById('edit_slug').value = news.slug;
        document.getElementById('edit_excerpt').value = news.excerpt || '';
        document.getElementById('edit_thumbnail_url').value = news.thumbnail_url || '';
        document.getElementById('edit_is_published').checked = news.is_published;

        // Show current thumbnail if exists
        const thumbnailDiv = document.getElementById('current_thumbnail');
        if (news.thumbnail_url) {
                            thumbnailDiv.innerHTML = `<img src="${news.thumbnail_url.startsWith('http') ? news.thumbnail_url : '/images/' + news.thumbnail_url}" alt="Current thumbnail" class="w-20 h-20 object-cover rounded">`;
        } else {
            thumbnailDiv.innerHTML = '';
        }

        // Set form action
        document.getElementById('editForm').action = `/superadmin/news/${newsId}`;

        // Initialize or update modal editor
        if (modalEditor) {
            modalEditor.root.innerHTML = news.content;
        } else {
            modalEditor = new Quill('#modal-editor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        [{ 'align': [] }],
                        ['link', 'image'],
                        ['clean']
                    ],
                    imageResize: {
                        displaySize: true,
                        modules: ['Resize', 'DisplaySize', 'Toolbar']
                    }
                }
            });
            modalEditor.root.innerHTML = news.content;
        }

        // Show modal
        document.getElementById('editModal').classList.remove('hidden');
        // Prevent background scrolling
        document.body.style.overflow = 'hidden';
    }

    window.closeEditModal = function() {
        document.getElementById('editModal').classList.add('hidden');
        // Restore background scrolling
        document.body.style.overflow = '';
    }

    // Test function to verify modal works
    window.testModal = function() {
        console.log('Testing modal...');
        document.getElementById('editModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    // Handle modal form submission
    document.getElementById('editForm').addEventListener('submit', function(e) {
        // Sync Quill content to hidden textarea
        if (modalEditor) {
            const content = modalEditor.root.innerHTML;
            document.getElementById('modal-content').value = content;
            
            // Check if content is empty
            if (!content || content.trim() === '' || content === '<p><br></p>') {
                e.preventDefault();
                alert('Please enter some content for the news article.');
                return false;
            }
        }
        
        // Debug: Log form data
        const formData = new FormData(this);
        console.log('Form data being submitted:');
        for (let [key, value] of formData.entries()) {
            console.log(key + ': ' + value);
        }
    });

    // Close modal when clicking outside
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal();
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !document.getElementById('editModal').classList.contains('hidden')) {
            closeEditModal();
        }
    });

    // Real-time search functionality
    const searchInput = document.getElementById('news-search');
    const newsTable = document.querySelector('table tbody');
    const originalRows = Array.from(newsTable.querySelectorAll('tr'));

    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        
        originalRows.forEach(row => {
            const title = row.querySelector('td:first-child .text-sm')?.textContent.toLowerCase() || '';
            const slug = row.querySelector('td:first-child .text-xs')?.textContent.toLowerCase() || '';
            const status = row.querySelector('td:nth-child(2)')?.textContent.toLowerCase() || '';
            const author = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';
            
            const matches = title.includes(searchTerm) || 
                          slug.includes(searchTerm) || 
                          status.includes(searchTerm) || 
                          author.includes(searchTerm);
            
            row.style.display = matches ? '' : 'none';
        });
    }

    // Debounce search to avoid too many calls
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(performSearch, 300);
    });

    // Initial search if there's a value
    if (searchInput.value) {
        performSearch();
    }

    // Save scroll position before page unload
    window.addEventListener('beforeunload', function() {
        sessionStorage.setItem('newsPageScrollPosition', window.pageYOffset);
    });

    // Restore scroll position on page load
    window.addEventListener('load', function() {
        const savedScrollPosition = sessionStorage.getItem('newsPageScrollPosition');
        if (savedScrollPosition) {
            window.scrollTo(0, parseInt(savedScrollPosition));
            // Clear the saved position after restoring
            sessionStorage.removeItem('newsPageScrollPosition');
        }
    });

    // Also restore scroll position when DOM is ready (faster)
    document.addEventListener('DOMContentLoaded', function() {
        const savedScrollPosition = sessionStorage.getItem('newsPageScrollPosition');
        if (savedScrollPosition) {
            // Use setTimeout to ensure the page is fully rendered
            setTimeout(function() {
                window.scrollTo(0, parseInt(savedScrollPosition));
                sessionStorage.removeItem('newsPageScrollPosition');
            }, 100);
        }
    });
});
</script>
@endpush
