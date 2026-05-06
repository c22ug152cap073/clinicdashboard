@extends('layouts.admin')

@section('title', 'Clinic Settings — Admin')

@section('content')
<style>
    .settings-card-modern {
        background: #fff;
        border: 1px solid #bae6fd;
        border-radius: 24px;
        box-shadow: 0 4px 16px rgba(14, 165, 233, 0.08);
    }
</style>

<div class="mb-4">
    <h2 class="fw-bold m-0">Clinic Settings</h2>
    <p class="text-muted m-0">Manage global clinic information and contact details.</p>
</div>

@if(session('status'))
    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
        {{ session('status') }}
    </div>
@endif

<div class="row">
    <div class="col-lg-10">
        <div class="settings-card-modern p-4 p-md-5">
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <h4 class="fw-bold border-bottom pb-3 mb-4">Contact Information</h4>
                
                <div class="mb-4">
                    <label class="form-label-modern">Clinic Name</label>
                    <input type="text" name="clinic_name" class="form-control form-control-modern" value="{{ $settings['clinic_name'] ?? 'Central Clinic' }}">
                </div>

                <div class="mb-4">
                    <label class="form-label-modern">Email Support</label>
                    <input type="email" name="email_support" class="form-control form-control-modern" value="{{ $settings['email_support'] ?? 'admin@clinicdashboard.com' }}">
                </div>

                <div class="row">
                    <div class="col-md-4 mb-4">
                        <label class="form-label-modern">Primary Contact (+)</label>
                        <input type="text" name="primary_contact" class="form-control form-control-modern" value="{{ $settings['primary_contact'] ?? '+1 (555) 123-4567' }}">
                    </div>
                    <div class="col-md-4 mb-4">
                        <label class="form-label-modern">Toll-Free (+)</label>
                        <input type="text" name="toll_free" class="form-control form-control-modern" value="{{ $settings['toll_free'] ?? '+1 (800) 987-6543' }}">
                    </div>
                    <div class="col-md-4 mb-4">
                        <label class="form-label-modern">Fax (+)</label>
                        <input type="text" name="fax" class="form-control form-control-modern" value="{{ $settings['fax'] ?? '+1 (555) 765-4321' }}">
                    </div>
                </div>

                <h4 class="fw-bold border-bottom pb-3 mb-4 mt-2">Location Information</h4>

                <div class="mb-4">
                    <label class="form-label-modern">Branch Type</label>
                    <select name="branch" class="form-select form-control-modern">
                        <option value="Head Office" {{ ($settings['branch'] ?? '') === 'Head Office' ? 'selected' : '' }}>Head Office</option>
                        <option value="Branch 1" {{ ($settings['branch'] ?? '') === 'Branch 1' ? 'selected' : '' }}>Branch 1</option>
                        <option value="Branch 2" {{ ($settings['branch'] ?? '') === 'Branch 2' ? 'selected' : '' }}>Branch 2</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label-modern">Full Address</label>
                    <textarea name="address" rows="2" class="form-control form-control-modern">{{ $settings['address'] ?? '123 Health Avenue, Medical District' . "\n" . 'New York, NY 10001' }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label-modern">Google Maps Embed URL</label>
                    <input type="text" name="google_maps_url" class="form-control form-control-modern" placeholder="https://www.google.com/maps/embed?pb=..." value="{{ $settings['google_maps_url'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.617546452296!2d-73.98822558459424!3d40.74844097932847!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a9b3117469%3A0xd134e199a405a163!2sEmpire%20State%20Building!5e0!3m2!1sen!2sus!4v1621535451965!5m2!1sen!2sus' }}">
                    <div class="form-text">Paste the 'src' URL from Google Maps embed code.</div>
                </div>

                <div class="mt-5 text-end">
                    <button type="submit" class="btn px-5 py-3 rounded-pill fw-bold shadow-sm" style="background: linear-gradient(135deg, #0ea5e9, #38bdf8); border: none; color: white;">
                        Save General Settings
                    </button>
                </div>
            </form>
        </div>

        {{-- Multi-Location Google Maps Feature --}}
        <div class="settings-card-modern p-4 p-md-5 mt-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold m-0">Clinic Locations & Network</h4>
                    <p class="text-muted small m-0">Interactive map of head office and branch locations.</p>
                </div>
                <a href="{{ route('admin.branches.index') }}" class="btn btn-sm rounded-pill px-3" style="background: #e0f2fe; color: #0ea5e9; border: 1px solid #bae6fd; text-decoration: none;">
                    <i class="bi bi-gear-fill me-1"></i> Manage Branches
                </a>
            </div>

            <div id="clinicMap" style="height: 450px; border-radius: 20px; border: 1px solid #e2e8f0;"></div>

            <div class="row mt-4 g-4">
                @foreach($branches as $branch)
                    <div class="col-md-4">
                        <div class="branch-card-modern">
                            <div class="branch-card-header">
                                <div class="branch-icon-wrapper" style="background: {{ $branch->color }}20;">
                                    <i class="bi bi-buildings" style="color: {{ $branch->color }};"></i>
                                </div>
                                <div class="branch-badge-mini">{{ $branch->type }}</div>
                            </div>
                            
                            <h5 class="branch-name">{{ $branch->name }}</h5>
                            
                            <div class="branch-info-item">
                                <i class="bi bi-geo-alt"></i>
                                <span>{{ $branch->address }}</span>
                            </div>
                            
                            @if($branch->phone_numbers && count($branch->phone_numbers) > 0)
                                <div class="branch-info-item">
                                    <i class="bi bi-telephone"></i>
                                    <span>{{ $branch->phone_numbers[0] }}</span>
                                </div>
                            @elseif($branch->phone)
                                <div class="branch-info-item">
                                    <i class="bi bi-telephone"></i>
                                    <span>{{ $branch->phone }}</span>
                                </div>
                            @endif

                            <div class="branch-card-footer">
                                <div class="branch-status">
                                    <span class="status-dot" style="background: {{ $branch->color }};"></span>
                                    <span>Active</span>
                                </div>
                                <a href="{{ route('admin.branches.index') }}" class="btn-edit-mini">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .leaflet-popup-content-wrapper { border-radius: 12px; padding: 5px; }
    .custom-marker-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #fff;
        border-radius: 50%;
        color: white;
        font-weight: 800;
        font-size: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .form-label-modern { color: #0ea5e9; font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; margin-bottom: .35rem; display: block; }
    .form-control-modern { background: #f0f9ff; border: 1.5px solid #bae6fd; border-radius: 12px; padding: .75rem 1rem; font-size: .95rem; }

    /* Branch Card Modern Styling */
    .branch-card-modern {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 1.5rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }
    .branch-card-modern:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(14, 165, 233, 0.1), 0 8px 10px -6px rgba(14, 165, 233, 0.1);
        border-color: #bae6fd;
    }
    .branch-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.25rem;
    }
    .branch-icon-wrapper {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    .branch-badge-mini {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        background: #f1f5f9;
        color: #64748b;
        padding: 0.25rem 0.75rem;
        border-radius: 999px;
    }
    .branch-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1rem;
    }
    .branch-info-item {
        display: flex;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
        font-size: 0.85rem;
        color: #64748b;
    }
    .branch-info-item i {
        color: #0ea5e9;
        font-size: 1rem;
    }
    .branch-card-footer {
        margin-top: auto;
        padding-top: 1.25rem;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .branch-status {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
    }
    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }
    .btn-edit-mini {
        color: #94a3b8;
        transition: color 0.2s;
    }
    .btn-edit-mini:hover {
        color: #0ea5e9;
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const branches = @json($branches);
        
        if (branches.length === 0) return;

        // Initialize Leaflet Map
        const map = L.map('clinicMap');

        // Add OpenStreetMap Tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        const markers = [];

        branches.forEach(branch => {
            const lat = parseFloat(branch.lat);
            const lng = parseFloat(branch.lng);
            
            // Custom Marker Icon
            const icon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div class="custom-marker-icon" style="background-color: ${branch.color}; width: 30px; height: 30px;">${branch.name.charAt(0)}</div>`,
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            });

            const marker = L.marker([lat, lng], { icon: icon }).addTo(map);
            
            marker.bindPopup(`
                <div style="padding: 5px; min-width: 150px;">
                    <h6 style="font-weight: 800; margin-bottom: 2px;">${branch.name}</h6>
                    <div style="font-size: 0.65rem; text-transform: uppercase; font-weight: 700; color: ${branch.color}; margin-bottom: 8px;">${branch.type}</div>
                    <p style="font-size: 0.8rem; margin-bottom: 4px; color: #64748b; line-height: 1.2;">${branch.address}</p>
                    <p style="font-size: 0.8rem; font-weight: 600; margin: 0;"><i class="bi bi-telephone-fill small me-1"></i> ${branch.phone || ''}</p>
                </div>
            `);

            markers.push(marker);
        });

        // Fit map to markers
        const group = new L.featureGroup(markers);
        map.fitBounds(group.getBounds().pad(0.1));
    });
</script>
@endpush
@endsection
