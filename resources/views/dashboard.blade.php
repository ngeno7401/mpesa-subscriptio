<style>
    .dashboard-container {
        background: linear-gradient(135deg, #e8f8ee 0%, #f0fdf4 100%);
        min-height: 100vh;
        padding: 3rem 0;
    }
    
    .dashboard-header {
        background: linear-gradient(135deg, #64ed88 0%, #4ade80 100%);
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(100, 237, 136, 0.3);
        margin-bottom: 2rem;
    }

    .video-preview {
        width: 40%;
        height: 200px;
        background: #000;
    }

    .video-info {
        padding: 0.75rem;
        background: #f9fafb;
    }

    .video-title {
        font-weight: 600;
        color: #047857;
        margin-bottom: 0.25rem;
        font-size: 0.95rem;
    }

    .video-description {
        font-size: 0.85rem;
        color: #6b7280;
        line-height: 1.4;
    }
    
    .card {
        background: white;
        padding: 2rem;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 2px solid #e0f2e9;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(100, 237, 136, 0.2);
    }
    
    .card-title {
        color: #047857;
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 3px solid #64ed88;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #64ed88 0%, #4ade80 100%);
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 10px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(100, 237, 136, 0.3);
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(100, 237, 136, 0.4);
    }
    
    .btn-delete {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-delete:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
    }
    
    .subscribe-link {
        display: inline-block;
        background: linear-gradient(135deg, #64ed88 0%, #34d399 100%);
        color: white;
        padding: 1rem 2.5rem;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 6px 12px rgba(100, 237, 136, 0.4);
        transition: all 0.3s ease;
        font-size: 1.1rem;
    }
    
    .subscribe-link:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 16px rgba(100, 237, 136, 0.5);
    }
    
    .image-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 1rem;
        margin-top: 1.5rem;
    }
    
    .image-container {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        border: 3px solid #64ed88;
        transition: transform 0.3s ease;
    }
    
    .image-container:hover {
        transform: scale(1.05);
    }
    
    .image-preview {
        width: 100%;
        height: 120px;
        object-fit: cover;
    }
    
    .input-field {
        border: 2px solid #d1fae5;
        padding: 0.75rem;
        width: 100%;
        border-radius: 10px;
        transition: all 0.3s ease;
        font-size: 1rem;
    }
    
    .input-field:focus {
        outline: none;
        border-color: #64ed88;
        box-shadow: 0 0 0 3px rgba(100, 237, 136, 0.2);
    }
    
    .label-text {
        display: block;
        font-weight: 600;
        color: #047857;
        margin-bottom: 0.5rem;
        font-size: 1rem;
    }
    
    .table-styled {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }
    
    .table-styled thead {
        background: linear-gradient(135deg, #64ed88 0%, #4ade80 100%);
        color: white;
    }
    
    .table-styled th {
        padding: 1rem;
        font-weight: 700;
        text-align: left;
        font-size: 1rem;
    }
    
    .table-styled td {
        padding: 1rem;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .table-styled tbody tr:hover {
        background-color: #f0fdf4;
    }
    
    .table-styled tbody tr:last-child td {
        border-bottom: none;
    }
    
    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 1rem;
        border-left: 4px solid #dc2626;
        font-weight: 600;
    }
    
    .alert-success {
        background: #d1fae5;
        color: #065f46;
        padding: 1rem;
        border-radius: 10px;
        margin-top: 1rem;
        border-left: 4px solid #64ed88;
        font-weight: 600;
    }
    
    .image-count {
        display: inline-block;
        background: #64ed88;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 700;
        font-size: 1rem;
    }

    .video-preview {
        width: 100%;
        height: 200px;
        background: #000;
    }

    .video-info {
        padding: 0.75rem;
        background: #f9fafb;
    }

    .video-title {
        font-weight: 600;
        color: #047857;
        margin-bottom: 0.25rem;
        font-size: 0.95rem;
    }

    .video-description {
        font-size: 0.85rem;
        color: #6b7280;
        line-height: 1.4;
    }

    .video-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-top: 1.5rem;
    }

    .video-container {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        border: 3px solid #64ed88;
        background: white;
        transition: transform 0.3s ease;
    }

    .video-container:hover {
        transform: scale(1.02);
    }

    .video-delete-btn {
        position: absolute;
        bottom: 0.5rem;
        right: 0.5rem;
        z-index: 10;
    }
</style>

<x-app-layout>
    <x-slot name="header">
        <div class="dashboard-header">
            <a href="{{ route('welcome') }}" 
       style="display: block; 
              width: 20%; 
              background: #3b82f6; 
              color: white; 
              padding: 1rem; 
              border-radius: 0.75rem; 
              text-align: center; 
              font-weight: 600; 
              text-decoration: none; 
              transition: background 0.3s;">
        🏠 Go to Homepage
    </a>
        </div>
    </x-slot>

    <div class="dashboard-container">
        <div style="max-width: 80rem; margin: 0 auto; padding: 0 1.5rem;">

            <!-- Subscribe Button -->
            <div style="text-align: center; margin-bottom: 2rem;">
                <a href="{{ route('subscribe') }}" class="subscribe-link">
                    🎉 Subscribe Now - Get Premium Access!
                </a>
            </div>

            <div style="display: grid; gap: 2rem;">

               <!-- Upload Images -->
<div class="card">
    <h3 class="card-title">
        📷 Your Images <span class="image-count">{{ $images->count() }}/5</span>
                <span class="premium-badge">⭐ PREMIUM</span>

    </h3>

    @if($errors->has('limit'))
        <div class="alert-error">
            {{ $errors->first('limit') }}
        </div>
    @endif

    @if(!$hasActivePaidSubscription)
        <div class="alert-error">
            You need an active paid subscription to upload videos. 
            <a href="{{ route('subscribe') }}" style="color: #dc2626; font-weight: 700; text-decoration: underline;">Please subscribe to continue.</a>
        </div>
    @endif

    <form method="POST" action="{{ route('dashboard.upload') }}" enctype="multipart/form-data" style="margin-bottom: 1.5rem;">
        @csrf
        <div style="display: flex; gap: 1rem; align-items: center;">
            <input type="file" name="image" {{ !$hasActivePaidSubscription ? 'disabled' : '' }} required class="input-field" style="flex: 1;">
            <button class="btn-primary" type="submit" {{ !$hasActivePaidSubscription ? 'disabled' : '' }}>Upload Image</button>
        </div>
    </form>

    <div class="image-grid">
        @foreach($images as $img)
            <div class="image-container">
                <img src="{{ asset('storage/' . $img->image_path) }}" class="image-preview" alt="User image">
                <form method="POST" action="{{ route('dashboard.image.delete', $img->id) }}" style="position: absolute; top: 0.5rem; right: 0.5rem;">
                    @csrf
                    @method('DELETE')
                    <button class="btn-delete" type="submit">✕ Delete</button>
                </form>
            </div>
        @endforeach
    </div>
</div>

           <!-- Upload Videos (Premium Only) -->
<div class="card">
    <h3 class="card-title">
        🎥 Your Videos <span class="video-count">{{ $videos->count() }}/5</span>
        <span class="premium-badge">⭐ PREMIUM</span>
    </h3>

    @if($errors->has('video_limit'))
        <div class="alert-error">
            {{ $errors->first('video_limit') }}
        </div>
    @endif

    @if(!$hasActivePaidSubscription)
        <div class="alert-error">
            You need an active paid subscription to upload videos. 
            <a href="{{ route('subscribe') }}" style="color: #dc2626; font-weight: 700; text-decoration: underline;">Please subscribe to continue.</a>
        </div>
    @endif

    <form method="POST" action="{{ route('dashboard.video.upload') }}" enctype="multipart/form-data" style="margin-bottom: 1.5rem;">
        @csrf
        
        <div style="margin-bottom: 1rem;">
            <label class="label-text">Video File (MP4, AVI, MOV - Max 50MB)</label>
            <input 
                type="file" 
                name="video" 
                accept="video/mp4,video/avi,video/mpeg,video/quicktime" 
                required 
                class="input-field"
                {{ !$hasActivePaidSubscription ? 'disabled' : '' }}
            >
        </div>

        <div style="margin-bottom: 1rem;">
            <label class="label-text">Video Title (Optional)</label>
            <input 
                type="text" 
                name="title" 
                maxlength="150" 
                class="input-field"
                placeholder="Enter video title"
                {{ !$hasActivePaidSubscription ? 'disabled' : '' }}
            >
        </div>

        <div style="margin-bottom: 1rem;">
            <label class="label-text">Description (Optional - Max 500 characters)</label>
            <textarea 
                name="description" 
                rows="3" 
                maxlength="500" 
                class="input-field"
                placeholder="Enter video description"
                {{ !$hasActivePaidSubscription ? 'disabled' : '' }}
            ></textarea>
        </div>

        <button 
            class="btn-primary" 
            type="submit"
            {{ !$hasActivePaidSubscription || $videos->count() >= 5 ? 'disabled' : '' }}
        >
            📤 Upload Video
        </button>
    </form>

    @if($videos->count() > 0)
        <div class="video-grid">
            @foreach($videos as $video)
                <div class="video-container">
                    <video class="video-preview" controls>
                        <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    
                    @if($video->title || $video->description)
                        <div class="video-info">
                            @if($video->title)
                                <div class="video-title">{{ $video->title }}</div>
                            @endif
                            @if($video->description)
                                <div class="video-description">{{ Str::limit($video->description, 80) }}</div>
                            @endif
                        </div>
                    @endif

                    <form method="POST" action="{{ route('dashboard.video.delete', $video->id) }}" style="position: absolute; top: 0.5rem; right: 0.5rem;" onsubmit="return confirm('Are you sure you want to delete this video?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn-delete" type="submit" title="Delete video">✕</button>
                    </form>
                </div>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 2rem; color: #6b7280;">
            <p>No videos uploaded yet.</p>
        </div>
    @endif
</div>
                
  <!-- Leave Review or Comment -->
<div class="card">
    <h3 class="card-title">
        📝 Write Something
        <span class="premium-badge">⭐ PREMIUM</span>
    </h3>

    @if($errors->has('story_error'))
        <div class="alert-error">
            {{ $errors->first('story_error') }}
        </div>
    @endif

    @if(!$hasActivePaidSubscription)
        <div class="alert-error">
            You need an active paid subscription to write your mind. 
            <a href="{{ route('subscribe') }}" style="color: #dc2626; font-weight: 700; text-decoration: underline;">Please subscribe to continue.</a>
        </div>
    @endif

    <form method="POST" action="{{ route('dashboard.stories.store') }}">
        @csrf

        <div style="margin-bottom: 1.5rem;">
            <label class="label-text">Write Your Mind</label>
            <input
                type="text"
                name="title"
                required
                maxlength="150"
                class="input-field"
                placeholder="Enter story title"
                {{ !$hasActivePaidSubscription ? 'disabled' : '' }}
            >
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label class="label-text">
                Story Content <small>(max 200 characters)</small>
            </label>

            <textarea
                name="content"
                rows="5"
                required
                maxlength="200"
                class="input-field"
                placeholder="Write your story here..."
                oninput="updateCounter(this)"
                style="resize: vertical;"
                {{ !$hasActivePaidSubscription ? 'disabled' : '' }}
            ></textarea>

            <div style="text-align:right; font-size:0.875rem; color:#6b7280;">
                <span id="charCount">0</span>/200
            </div>
        </div>

        <button 
            class="btn-primary" 
            type="submit"
            {{ !$hasActivePaidSubscription ? 'disabled' : '' }}
        >
            📤 Publish Story
        </button>
    </form>

    @if(session('success'))
        <div class="alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif
</div>


<!-- Services Section -->
<div class="card">
    <h3 class="card-title">
        💼 My Services ({{ $services->count() }}/2)
        <span class="premium-badge">⭐ PREMIUM</span>
    </h3>

    @if($errors->has('service_error'))
        <div class="alert-error">
            {{ $errors->first('service_error') }}
        </div>
    @endif

    @if(!$hasActivePaidSubscription)
        <div class="alert-error">
            You need an active paid subscription to add services. 
            <a href="{{ route('subscribe') }}" style="color: #dc2626; font-weight: 700; text-decoration: underline;">Please subscribe to continue.</a>
        </div>
    @endif

    <!-- Add Service Form -->
    @if($services->count() < 20)
    <form method="POST" action="{{ route('dashboard.services.store') }}" style="margin-bottom: 2rem;">
        @csrf

        <div style="margin-bottom: 1.5rem;">
            <label class="label-text">Service Name *</label>
            <input
                type="text"
                name="service_name"
                required
                maxlength="150"
                class="input-field"
                placeholder="e.g., Professional Photography, Web Development"
                {{ !$hasActivePaidSubscription ? 'disabled' : '' }}
            >
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label class="label-text">Description (Optional)</label>
            <textarea
                name="description"
                rows="3"
                maxlength="500"
                class="input-field"
                placeholder="Describe your service..."
                style="resize: vertical;"
                {{ !$hasActivePaidSubscription ? 'disabled' : '' }}
            ></textarea>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label class="label-text">Price (Optional)</label>
            <input
                type="number"
                name="price"
                step="0.01"
                min="0"
                class="input-field"
                placeholder="Enter price (e.g., 5000.00)"
                {{ !$hasActivePaidSubscription ? 'disabled' : '' }}
            >
            <small style="color: #6b7280; font-size: 0.875rem;">Leave empty if price varies</small>
        </div>

        <button 
            class="btn-primary" 
            type="submit"
            {{ !$hasActivePaidSubscription ? 'disabled' : '' }}
        >
            ➕ Add Service
        </button>
    </form>
    @endif

    <!-- Services List -->
    @if($services->count() > 0)
    <div style="margin-top: 2rem;">
        <h4 style="font-size: 1.125rem; font-weight: 600; margin-bottom: 1rem; color: #1f2937;">
            Your Services:
        </h4>
        
        <div style="display: grid; gap: 1rem;">
            @foreach($services as $service)
            <div style="border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 1rem; background: #f9fafb;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.75rem;">
                    <h5 style="font-weight: 600; color: #1f2937; font-size: 1rem;">
                        {{ $service->service_name }}
                    </h5>
                    
                    @if($service->price)
                    <span style="background: #10b981; color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.875rem; font-weight: 600;">
                        KES {{ number_format($service->price, 2) }}
                    </span>
                    @endif
                </div>

                @if($service->description)
                <p style="color: #6b7280; font-size: 0.875rem; margin-bottom: 0.75rem;">
                    {{ $service->description }}
                </p>
                @endif

                <div style="display: flex; gap: 0.5rem;">
                    <button 
                        onclick="editService({{ $service->id }}, '{{ addslashes($service->service_name) }}', '{{ addslashes($service->description) }}', {{ $service->price ?? 'null' }})"
                        style="background: #3b82f6; color: white; padding: 0.375rem 0.75rem; border-radius: 0.375rem; font-size: 0.875rem; border: none; cursor: pointer;"
                    >
                        ✏️ Edit
                    </button>

                    <form method="POST" action="{{ route('dashboard.services.delete', $service) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button 
                            type="submit" 
                            onclick="return confirm('Are you sure you want to delete this service?')"
                            style="background: #ef4444; color: white; padding: 0.375rem 0.75rem; border-radius: 0.375rem; font-size: 0.875rem; border: none; cursor: pointer;"
                        >
                            🗑️ Delete
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <p style="text-align: center; color: #6b7280; padding: 2rem;">
        No services added yet. Add your first service above!
    </p>
    @endif

    @if(session('success'))
        <div class="alert-success" style="margin-top: 1rem;">
            ✓ {{ session('success') }}
        </div>
    @endif
</div>

<!-- Edit Service Modal -->
<div id="editServiceModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; padding: 1rem;">
    <div style="max-width: 600px; margin: 2rem auto; background: white; border-radius: 0.5rem; padding: 2rem; max-height: 90vh; overflow-y: auto;">
        <h3 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 1.5rem;">Edit Service</h3>
        
        <form id="editServiceForm" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label class="label-text">Service Name *</label>
                <input
                    type="text"
                    id="edit_service_name"
                    name="service_name"
                    required
                    maxlength="150"
                    class="input-field"
                >
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label class="label-text">Description</label>
                <textarea
                    id="edit_description"
                    name="description"
                    rows="3"
                    maxlength="500"
                    class="input-field"
                    style="resize: vertical;"
                ></textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label class="label-text">Price</label>
                <input
                    type="number"
                    id="edit_price"
                    name="price"
                    step="0.01"
                    min="0"
                    class="input-field"
                >
            </div>

            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn-primary">
                    💾 Save Changes
                </button>
                <button type="button" onclick="closeEditModal()" style="background: #6b7280; color: white; padding: 0.5rem 1rem; border-radius: 0.375rem; border: none; cursor: pointer;">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function editService(id, name, description, price) {
    document.getElementById('editServiceModal').style.display = 'block';
    document.getElementById('editServiceForm').action = '/dashboard/services/' + id;
    document.getElementById('edit_service_name').value = name;
    document.getElementById('edit_description').value = description || '';
    document.getElementById('edit_price').value = price || '';
}

function closeEditModal() {
    document.getElementById('editServiceModal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('editServiceModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeEditModal();
    }
});
</script>

<script>
function updateCounter(textarea) {
    document.getElementById('charCount').innerText = textarea.value.length;
}
</script>


                <!-- Update Location -->
                <div class="card">
                    <h3 class="card-title">📍 Update Location</h3>
                    <form method="POST" action="{{ route('dashboard.location.update') }}">
                        @csrf

                        <div style="margin-bottom: 1.5rem;">
                            <label for="county" class="label-text">County</label>
                            <select id="county" name="county" class="input-field">
                                <option value="">Select County</option>
                                @foreach($counties as $county => $towns)
                                    <option value="{{ $county }}" {{ $user->county == $county ? 'selected' : '' }}>{{ $county }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <label for="town" class="label-text">Town</label>
                            <select id="town" name="town" class="input-field">
                                @if($user->county && isset($counties[$user->county]))
                                    @foreach($counties[$user->county] as $town)
                                        <option value="{{ $town }}" {{ $user->town == $town ? 'selected' : '' }}>{{ $town }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <button class="btn-primary" type="submit">Update Location</button>
                    </form>

                    @if(session('success'))
                        <div class="alert-success">
                            ✓ {{ session('success') }}
                        </div>
                    @endif
                </div>

                <!-- Subscription History -->
                <div class="card">
                    <h3 class="card-title">💳 Subscription History</h3>
                    <div style="overflow-x: auto;">
                        <table class="table-styled">
                            <thead>
                                <tr>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Starts At</th>
                                    <th>Ends At</th>
                                    <th>Receipt</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($subscriptions as $sub)
                                    <tr>
                                        <td style="font-weight: 600; color: #047857;">{{ $sub->amount }}</td>
                                        <td>
                                            <span style="background: #d1fae5; color: #065f46; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                                                {{ $sub->status }}
                                            </span>
                                        </td>
                                        <td>{{ $sub->starts_at?->format('d M Y') }}</td>
                                        <td>{{ $sub->ends_at?->format('d M Y') }}</td>
                                        <td style="font-family: monospace; color: #6b7280;">{{ $sub->mpesa_receipt }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: #9ca3af; padding: 2rem;">
                                            No subscriptions yet. Subscribe to get started! 🚀
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

<script>
    const counties = @json($counties);

    document.getElementById('county').addEventListener('change', function() {
        const selectedCounty = this.value;
        const townSelect = document.getElementById('town');
        townSelect.innerHTML = '';

        if (selectedCounty && counties[selectedCounty]) {
            counties[selectedCounty].forEach(town => {
                const option = document.createElement('option');
                option.value = town;
                option.textContent = town;
                townSelect.appendChild(option);
            });
        }
    });
</script>

</x-app-layout>