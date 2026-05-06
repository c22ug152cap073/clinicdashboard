@extends('layouts.admin')

@section('title', 'Doctor Portal — ClinicDash')

@section('content')
<style>
    .section-title-modern {
        font-size: 0.75rem;
        font-weight: 800;
        color: #0ea5e9;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .section-title-modern::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #bae6fd;
    }
    .table-card-modern {
        background: #fff;
        border: 1px solid #bae6fd;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(14, 165, 233, 0.06);
    }

    /* Pagination Styling */
    .pag-toolbar {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 1.5rem;
        padding: .9rem 1.25rem;
        border-top: 1px solid #bae6fd;
        background: #fafcff;
        flex-wrap: wrap;
    }
    .pag-label {
        font-size: .82rem;
        color: #64748b;
        font-weight: 500;
        white-space: nowrap;
    }
    .pag-select {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
    }
    .pag-select select {
        appearance: none;
        -webkit-appearance: none;
        background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%230ea5e9' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right .55rem center;
        border: 1.5px solid #bae6fd;
        border-radius: 8px;
        padding: .25rem 1.8rem .25rem .65rem;
        font-size: .82rem;
        font-weight: 600;
        color: #0f172a;
        cursor: pointer;
        min-width: 58px;
        transition: border-color .2s, box-shadow .2s;
    }
    .pag-select select:focus {
        outline: none;
        border-color: #0ea5e9;
        box-shadow: 0 0 0 3px rgba(14,165,233,.15);
    }
    .pag-range {
        font-size: .82rem;
        color: #64748b;
        font-weight: 500;
        white-space: nowrap;
    }
    .pag-range strong { color: #0f172a; }
    .pag-nav {
        display: flex;
        align-items: center;
        gap: .3rem;
    }
    .pag-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1.5px solid #bae6fd;
        background: #fff;
        color: #0ea5e9;
        font-size: .78rem;
        cursor: pointer;
        text-decoration: none;
        transition: background .15s, border-color .15s, color .15s, transform .1s;
        font-weight: 700;
    }
    .pag-btn:hover:not(.disabled) {
        background: #e0f2fe;
        border-color: #0ea5e9;
        color: #0369a1;
        transform: translateY(-1px);
    }
    .pag-btn.disabled {
        opacity: .35;
        pointer-events: none;
        cursor: default;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold m-0">Doctor Portal</h2>
        <p class="text-muted m-0">Welcome back, Dr. {{ $user->name }}. You have <strong>{{ count($patients) }}</strong> patients to review.</p>
    </div>
</div>

<div class="section-title-modern">
    <i class="bi bi-funnel"></i> Queue Filters
</div>

<div class="filter-bar-modern mb-4 p-3 bg-white border rounded-4 shadow-sm">
    <form method="GET" action="{{ route('doctor.dashboard') }}" id="searchForm">
        <div class="row g-3 align-items-end">
            <div class="col-md-9">
                <label class="form-label-modern mb-1">Search Patient</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" id="searchInput" class="form-control border-start-0 ps-0" placeholder="Name, phone or symptom..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100 fw-bold rounded-pill" style="height: 40px; background: linear-gradient(135deg, #0ea5e9, #38bdf8); border: none;">
                    Apply Filters
                </button>
            </div>
        </div>
    </form>
</div>

<div class="section-title-modern">
    <i class="bi bi-journal-medical"></i> Patient Queue
</div>

<div class="table-card-modern" id="tableContainer">
    @include('dashboard.partials.doctor_table')
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('searchForm');
    const searchInput = document.getElementById('searchInput');
    const tableContainer = document.getElementById('tableContainer');
    let searchTimeout;

    function fetchResults(query = null, url = null) {
        let fetchUrl;
        
        if (url) {
            // Preservation of search query during pagination
            const urlObj = new URL(url);
            const currentQuery = query || searchInput.value || document.getElementById('pageSearch').value;
            if (currentQuery) urlObj.searchParams.set('search', currentQuery);
            fetchUrl = urlObj.toString();
        } else {
            const currentQuery = query !== null ? query : (searchInput.value || document.getElementById('pageSearch').value);
            const params = new URLSearchParams(new FormData(searchForm));
            params.set('search', currentQuery);
            fetchUrl = searchForm.action + '?' + params.toString();
        }

        tableContainer.style.opacity = '0.5';
        tableContainer.style.pointerEvents = 'none';

        fetch(fetchUrl, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.text())
        .then(html => {
            tableContainer.innerHTML = html;
            tableContainer.style.opacity = '1';
            tableContainer.style.pointerEvents = 'auto';
            initPagination();
        })
        .catch(error => {
            console.error('Error:', error);
            tableContainer.style.opacity = '1';
            tableContainer.style.pointerEvents = 'auto';
        });
    }

    // Register with global search bridge
    window.pageSearchHandler = (query) => {
        // Sync local input for visual consistency
        if (searchInput) searchInput.value = query;
        fetchResults(query);
    };

    function initPagination() {
        document.querySelectorAll('.ajax-pag-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                fetchResults(null, this.href);
            });
        });

        const perPageSelect = document.getElementById('perPageSelect');
        if (perPageSelect) {
            perPageSelect.addEventListener('change', function() {
                const url = new URL(window.location.href);
                url.searchParams.set('per_page', this.value);
                fetchResults(null, url.toString());
            });
        }
    }

    // Local input handling
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => fetchResults(), 500);
        });
    }

    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            clearTimeout(searchTimeout);
            fetchResults();
        });
    }

    initPagination();
});
</script>
@endpush
@endsection