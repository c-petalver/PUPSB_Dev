<script>
// --- AJAX Filtering for Dataset Table ---
function applyFiltersAjax(page = 1) {
  if (isLoading) return;
  isLoading = true;
  showLoadingState && showLoadingState();

  // Build query params
  const params = new URLSearchParams();
  if (currentFilters.search) params.append('search', currentFilters.search);
  if (currentFilters.school_years && currentFilters.school_years.length)
    currentFilters.school_years.forEach(id => params.append('school_years[]', id));
  if (currentFilters.semesters && currentFilters.semesters.length)
    currentFilters.semesters.forEach(id => params.append('semesters[]', id));
  if (currentFilters.campuses && currentFilters.campuses.length)
    currentFilters.campuses.forEach(id => params.append('campuses[]', id));
  if (page) params.append('page', page);

  fetch('/graduationdata/filter?' + params.toString(), {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
    .then(res => res.json())
    .then(data => {
      console.log('[AJAX] Response:', data);
      if (data.success) {
        // Build table rows
        let html = '';
        const highlight = currentFilters.search && currentFilters.search.trim().length > 0;
        if (data.datasets.length > 0) {
          data.datasets.forEach(dataset => {
            html += `<tr class=\"selection-item\"${highlight ? ' style=\\"background:#ffeaea;\\"' : ''}>\n              <td style=\"text-align:center;\"><input type=\"checkbox\" class=\"dataset-checkbox\" name=\"dataset_ids[]\" value=\"${dataset.upload_id}\"></td>\n              <td>${dataset.school_year ?? '-'}<\/td>\n              <td>${dataset.semester_name ?? '-'}<\/td>\n              <td>${dataset.campus_name ?? '-'}<\/td>\n              <td>${dataset.file_name ?? '-'}<\/td>\n            <\/tr>`;
          });
        } else {
          html = '<tr><td colspan=\"5\" style=\"text-align:center;padding:30px;color:#888;\">No datasets found.<\/td><\/tr>';
        }
  updateDatasetsDisplay(html, '');
  // Update pagination
  updatePagination(data.pagination);
      } else {
        console.error('[AJAX] Error: No success in response', data);
      }
    })
    .catch((err) => { console.error('[AJAX] Fetch error', err); })
    .finally(() => {
      isLoading = false;
      hideLoadingState && hideLoadingState();
    });
}
</script>
<style>
.dataset-view:disabled,
.dataset-view.disabled {
  background-color: #aaa !important;
  color: #fff !important;
  cursor: not-allowed !important;
  opacity: 0.7;
  pointer-events: none;
}
</style>
@extends('layouts.webhead')

@section('content')
<style>
:root {
  --maroon: #800000;
  --maroon-light: #a03030;
}

body {
  font-family: Arial, sans-serif;
}

.page-title {
  font-size: 1.8rem;
  font-weight: 700;
  color: var(--maroon);
  border-bottom: 2px solid var(--maroon);
  padding-bottom: 6px;
  margin-bottom: 20px;
  margin-top: 20px;
}

.step-navigation {
  display: flex;
  gap: 12px;
  margin-bottom: 30px;
  margin-top: 10px;
}

.step-navigation a {
  background-color: white !important;
  color: var(--maroon) !important;
  padding: 8px 16px;
  font-size: 14px;
  border-radius: 4px;
  border: 2px solid var(--maroon);
  text-decoration: none !important;
  transition: background-color 0.2s;
}

.step-navigation a.active {
  background-color: var(--maroon) !important;
  color: white !important;
  font-weight: bold;
  border: none;
}

.step-navigation a:hover {
  background-color: var(--maroon-light) !important;
  color: white !important;
}

.dataset-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 20px;
  padding: 20px 0;
}

.dataset-card {
  background: white;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 16px;
  transition: transform 0.2s, box-shadow 0.2s;
}

.dataset-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.dataset-title {
  color: var(--maroon);
  font-weight: 600;
  font-size: 1.1rem;
  margin-bottom: 10px;
}

.dataset-meta {
  color: #666;
  font-size: 0.9rem;
  margin-bottom: 15px;
}

.dataset-desc {
  color: #444;
  font-size: 0.95rem;
  line-height: 1.4;
  margin-bottom: 15px;
}

.dataset-actions {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.dataset-view {
  background-color: var(--maroon);
  color: white;
  padding: 6px 12px;
  border-radius: 4px;
  text-decoration: none;
  font-size: 0.9rem;
}

.dataset-view:hover {
  background-color: var(--maroon-light);
}

.dataset-date {
  color: #888;
  font-size: 0.85rem;
}

.search-section {
  margin-bottom: 30px;
  padding: 20px;
  background: #f8f8f8;
  border-radius: 8px;
}

.search-box {
  display: flex;
  gap: 10px;
  max-width: 600px;
  margin: 0 auto;
}

.search-input {
  flex: 1;
  padding: 8px 12px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 1rem;
}

.search-button {
  background-color: var(--maroon);
  color: white;
  border: none;
  padding: 8px 20px;
  border-radius: 4px;
  cursor: pointer;
}

.search-button:hover {
  background-color: var(--maroon-light);
}

/* Filter Section Styling - Matching variable.blade.php */
.filter-section {
  margin-top: 20px;
  padding: 24px;
  background: #fdf7f7;
  border-radius: 8px;
  box-shadow: 0 0 12px rgba(0,0,0,0.06);
}

.filter-tables-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
  margin-bottom: 20px;
}

/* Variable Box Styling - Copied from variable.blade.php */
.variable-box {
  background: white;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 20px;
}

.variable-box header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 15px;
  border-bottom: 2px solid var(--maroon);
  padding-bottom: 10px;
}

.variable-box header h2 {
  font-size: 1.1rem;
  color: var(--maroon);
  margin: 0;
  font-weight: 600;
}

.selection-box {
  border: 1px solid #ddd;
  border-radius: 6px;
  max-height: 250px;
  overflow-y: auto;
}

.selection-item {
  padding: 10px 15px;
  border-bottom: 1px solid #eee;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 10px;
  transition: all 0.2s ease;
}

.selection-item:last-child {
  border-bottom: none;
}

.selection-item:hover {
  background-color: #f5f5f5;
  transform: translateX(2px);
}

.selection-item.selected {
  background-color: var(--maroon);
  color: white;
  transform: translateX(0);
}

.selection-item.selected .count-badge {
  background-color: rgba(255,255,255,0.2);
  color: white;
}

.selection-item input[type="checkbox"] {
  accent-color: var(--maroon);
  width: 16px;
  height: 16px;
}

.selection-item label {
  flex: 1;
  cursor: pointer;
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin: 0;
}

.count-badge {
  background: #e9ecef;
  color: #6c757d;
  padding: 2px 8px;
  border-radius: 12px;
  font-size: 0.75rem;
  font-weight: 500;
}

.selection-controls {
  display: flex;
  justify-content: space-between;
  margin-top: 10px;
  color: #666;
  font-size: 0.9rem;
}

.selection-actions {
  display: flex;
  gap: 10px;
}

.selection-button {
  background: var(--maroon);
  color: white;
  border: 1px solid var(--maroon);
  font-size: 0.85rem;
  cursor: pointer;
  padding: 6px 12px;
  border-radius: 4px;
  font-weight: 500;
  transition: all 0.2s ease;
}

.selection-button:hover {
  background: var(--maroon-light);
  border-color: var(--maroon-light);
  transform: translateY(-1px);
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.selection-button:active {
  transform: translateY(0);
  box-shadow: 0 1px 2px rgba(0,0,0,0.1);
}

/* Loading States */
.filter-loading {
  opacity: 0.6;
  pointer-events: none;
  position: relative;
}

.filter-loading::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 32px;
  height: 32px;
  border: 3px solid #f3f3f3;
  border-top: 3px solid var(--maroon);
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
  background: white;
  z-index: 10;
}

.loading-spinner {
  display: inline-block;
  width: 16px;
  height: 16px;
  border: 2px solid #f3f3f3;
  border-top: 2px solid var(--maroon);
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

/* Filter Notification */
.filter-notification {
  position: fixed;
  top: 20px;
  right: 20px;
  background: var(--maroon);
  color: white;
  padding: 12px 20px;
  border-radius: 6px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  z-index: 1000;
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 0.9rem;
  font-weight: 500;
  animation: slideInRight 0.3s ease-out;
}

.filter-notification.success {
  background: #4CAF50;
}

.filter-notification.error {
  background: #ff6b6b;
}

@keyframes slideInRight {
  from {
    transform: translateX(100%);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Responsive Design */
@media (max-width: 768px) {
  .filter-tables-container {
    grid-template-columns: 1fr;
    gap: 15px;
  }
  
  .variable-box {
    padding: 15px;
  }
  
  .variable-box header {
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
  }
  
  .selection-actions {
    width: 100%;
    justify-content: flex-end;
  }
  
  .selection-item {
    padding: 12px 15px;
  }
  
  .selection-item label {
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
  }
  
  .count-badge {
    align-self: flex-start;
  }
}

@media (max-width: 576px) {
  .filter-section {
    padding: 15px;
  }
  
  .selection-actions {
    flex-direction: column;
    gap: 6px;
  }
  
  .selection-button {
    width: 100%;
    text-align: center;
  }
}

/* Active Filters Indicator */
.active-filters-indicator {
  background: var(--maroon);
  color: white;
  padding: 8px 15px;
  border-radius: 6px;
  margin-top: 10px;
  font-size: 0.9rem;
  text-align: center;
}

/* Active Filters Display */
.active-filters-display {
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
  border: 1px solid #dee2e6;
  border-radius: 8px;
  padding: 15px;
  margin: 20px 0;
  box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.active-filters-content {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 15px;
}

.active-filters-content h5 {
  margin: 0;
  color: #495057;
  font-size: 1rem;
  font-weight: 600;
}

.active-filter-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  flex: 1;
}

.filter-tag {
  background: var(--maroon);
  color: white;
  padding: 4px 12px;
  border-radius: 15px;
  font-size: 0.85rem;
  font-weight: 500;
}

.semester-tag {
  background: #6f42c1;
}

  .clear-filters-link {
    background: #800000;
    color: #fff;
    padding: 6px 15px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    transition: background-color 0.2s;
    border: none;
    box-shadow: 0 2px 8px rgba(128,0,0,0.07);
  }
  .clear-filters-link:hover {
    background: #a03030;
    color: #fff;
    text-decoration: none;
  }

@media (max-width: 768px) {
  .active-filters-content {
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
  }
}

.no-results-filtered h4 {
  color: #495057;
  margin-bottom: 10px;
}

.no-results-filtered p {
  color: #6c757d;
  margin-bottom: 15px;
}

/* Responsive Design */
@media (max-width: 576px) {
  .filter-actions {
    flex-direction: column;
    align-items: stretch;
  }
  
  .apply-filters-btn, .reset-filters-btn {
    width: 100%;
  }
  
  .select-all-controls {
    flex-direction: column;
    gap: 4px;
  }
  
  .filter-table-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
  }
}
</style>

<h1 class="page-title">
  Statistical Datasets
  <small style="font-size: 0.6em; color: #666; font-weight: normal;">
    ({{ $importedFiles->total() }} {{ $importedFiles->total() == 1 ? 'dataset' : 'datasets' }} found)
  </small>
</h1>

<!-- Step-by-step navigation -->

<div class="step-navigation">
  <a href="{{ url('/graduationdata') }}"
     class="{{ request()->is('graduationdata') ? 'active' : '' }}">
    Step 1: Select Dataset
  </a>

  @php $step1Complete = isset($selectedDataset) && $selectedDataset; @endphp
  <a href="#" 
     class="{{ $step1Complete ? (request()->is('graduationdata/variable*') ? 'active' : '') : 'disabled-step' }}"
     @if(!$step1Complete) style="pointer-events:none; color:#aaa; background:#eee;" @endif>
    Step 2: Select Variable
  </a>

 <a href="{{ $step1Complete ? url('/graduationdata/step3') : '#' }}"
     class="{{ $step1Complete ? (request()->routeIs('graduationdata.step3') ? 'active' : '') : 'disabled-step' }}"
     @if(!$step1Complete) style="pointer-events:none; color:#aaa; background:#eee;" @endif>
    Step 3: Show Output
  </a>
</div>

<!-- Search and Filter Section -->
<div class="search-section">

  
  <!-- Filter Section - Always Visible -->
  <div class="filter-section">
    <!-- Active Filters Display -->
    @if(request('school_years') || request('semesters'))
    <div class="active-filters-display">
      <div class="active-filters-content">
        <h5><i style="color: var(--maroon);">🔍</i> Active Filters:</h5>
        <div class="active-filter-tags">
          @if(request('school_years'))
            @foreach(request('school_years') as $schoolYearId)
              @php
                $schoolYear = $availableSchoolYears->firstWhere('school_year_id', $schoolYearId);
              @endphp
              @if($schoolYear)
                <span class="filter-tag school-year-tag">{{ $schoolYear->school_year }}</span>
              @endif
            @endforeach
          @endif
          
          @if(request('semesters'))
            @foreach(request('semesters') as $semesterId)
              @php
                $semester = $availableSemesters->firstWhere('semester_id', $semesterId);
              @endphp
              @if($semester)
                <span class="filter-tag semester-tag">{{ $semester->semester_type }}</span>
              @endif
            @endforeach
          @endif
        </div>
        <a href="javascript:void(0)" onclick="resetFilters()" class="clear-filters-link" style="background: #800000; color: #fff;">
          Clear All Filters
        </a>
      </div>
    </div>
    @endif
    
    <form action="{{ route('graduationdata.page') }}" method="GET" id="filterForm">
      <!-- Preserve existing search parameter -->
      @if(request('search'))
        <input type="hidden" name="search" value="{{ request('search') }}">
      @endif
      <style>
        .filter-dropdown {
          font-size: 1.08rem;
          padding: 10px 18px;
          min-width: 160px;
          width: auto;
          max-width: 240px;
          border-radius: 6px;
          border: 1.5px solid #800000;
          background: #fff;
          margin-right: 16px;
          box-shadow: 0 2px 8px rgba(128,0,0,0.07);
          transition: border-color 0.2s;
        }
        .filter-dropdown:focus {
          border-color: #a03030;
          outline: none;
        }
        .filter-label {
          font-size: 1.05rem;
          margin-right: 8px;
          color: #800000;
          font-weight: 500;
        }
      </style>
      <div style="display: flex; justify-content: center; align-items: center; gap: 16px; margin-bottom: 24px;">
        <label for="schoolYearDropdown" class="filter-label">School Year:</label>
  <select name="school_years" id="schoolYearDropdown" class="filter-dropdown">
          <option value="">All School Years</option>
          @foreach($availableSchoolYears as $schoolYear)
            <option value="{{ $schoolYear->school_year_id }}" {{ request('school_years') && request('school_years')[0] == $schoolYear->school_year_id ? 'selected' : '' }}>
              {{ $schoolYear->school_year }}
            </option>
          @endforeach
        </select>
        <label for="semesterDropdown" class="filter-label">Semester:</label>
  <select name="semesters" id="semesterDropdown" class="filter-dropdown">
          <option value="">All Semesters</option>
          @foreach($availableSemesters as $semester)
            <option value="{{ $semester->semester_id }}" {{ request('semesters') && request('semesters')[0] == $semester->semester_id ? 'selected' : '' }}>
              {{ $semester->semester_type }}
            </option>
          @endforeach
        </select>
        {{--
        <label for="campusDropdown" class="filter-label">Campus:</label>
        <select name="campuses" id="campusDropdown" class="filter-dropdown" onchange="handleDropdownChange('campuses')">
          <option value="">All Campuses</option>
          @if(isset($availableCampuses))
            @foreach($availableCampuses as $campus)
              <option value="{{ $campus->campus_id ?? $campus['campus_id'] }}" {{ request('campuses') && request('campuses')[0] == ($campus->campus_id ?? $campus['campus_id']) ? 'selected' : '' }}>
                {{ $campus->campus_name ?? $campus['campus_name'] }}
              </option>
            @endforeach
          @endif
        </select>
        --}}
      </div>
    </form>
  </div>
</div>




{{--
<!-- Selected Datasets Summary (Commented out for now due to bugs) -->
<div id="selected-datasets-summary" style="max-width:900px;margin:0 auto 20px auto;display:none;background:#f8f8f8;border:1.5px solid #800000;border-radius:8px;padding:18px 20px 10px 20px;box-shadow:0 2px 8px rgba(128,0,0,0.07);">
  <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
    <div style="font-weight:600;color:#800000;font-size:1.1em;">Selected Datasets (<span id="selected-datasets-count">0</span>)</div>
    <button type="button" id="clear-selected-datasets" style="background:#a03030;color:#fff;border:none;padding:6px 16px;border-radius:5px;font-size:0.95em;cursor:pointer;">Clear All</button>
  </div>
  <div style="margin:12px 0 0 0; padding:0; overflow-x:auto;">
    <ul id="selected-datasets-list" style="min-width:200px; padding:0; list-style:none; display:flex; flex-wrap:nowrap; gap:10px; white-space:nowrap;"></ul>
    <div id="selected-datasets-summary-message" style="margin-top:8px; color:#800000; font-size:0.98em; font-weight:500;"></div>
  </div>
</div>
--}}

<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof updateSelectedDatasetsSummary === 'function') {
    updateSelectedDatasetsSummary();
  }
});

// Ensure checkboxes are restored and logic is attached on every page load and browser navigation (bfcache)
function restoreDatasetCheckboxesAndLogic() {
  restoreCheckedDatasets();
  attachDatasetCheckboxLogic();
  if (typeof updateSelectedDatasetsSummary === 'function') {
    updateSelectedDatasetsSummary();
  }
}
document.addEventListener('DOMContentLoaded', restoreDatasetCheckboxesAndLogic);
window.addEventListener('pageshow', function(event) {
  // Only run if persisted (bfcache) or always for safety
  restoreDatasetCheckboxesAndLogic();
});
</script>



<!-- Dataset Table with Multi-Select (Checkbox UI) -->
<form id="dataset-select-form" method="GET" action="{{ route('graduationdata.variable') }}">
  <div style="max-width:1200px;margin:0 auto;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
      <div style="font-weight:600;font-size:1.1em;color:#800000;">Datasets</div>
  <input type="text" id="dataset-search" placeholder="Search datasets..." style="padding:7px 12px;border:1px solid #ddd;border-radius:5px;width:260px;" autocomplete="off" value="{{ request('search') ?? '' }}" />
    </div>
    <div class="variable-box" style="padding:0;">
      <div class="selection-box" style="border:none;max-height:none;overflow:visible;">
        <style>
        #dataset-table {
          width: 100%;
          border-collapse: collapse;
          table-layout: auto;
          background: #fff;
          box-shadow: 0 2px 8px rgba(128,0,0,0.04);
        }
        #dataset-table th, #dataset-table td {
          padding: 12px 8px;
          text-align: left;
          vertical-align: middle;
        }
        #dataset-table th {
          background: #fdf7f7;
          color: #800000;
          font-weight: bold;
          border-bottom: 2px solid #800000;
          position: sticky;
          top: 0;
          z-index: 2;
        }
        #dataset-table tr:nth-child(even) {
          background: #faf6f6;
        }
        #dataset-table tr.selection-item:hover {
          background: #ffeaea;
        }
        #dataset-table td {
          border-bottom: 1px solid #eee;
        }
        #dataset-table th:first-child, #dataset-table td:first-child {
          text-align: center;
          width: 40px;
        }
        </style>
        <table id="dataset-table">
          <thead>
            <tr>
              <th style="text-align:left; padding-left:16px;">
                <label style="cursor:pointer;display:flex;align-items:center;gap:8px;">
                  <input type="checkbox" id="select-all-datasets" style="margin-left:0;">
                  <span id="select-all-label">Select All</span>
                </label>
              </th>
            </tr>
          </thead>
          <tbody id="dataset-table-body">
            @if (isset($importedFiles) && count($importedFiles) > 0)
              @foreach ($importedFiles as $dataset)
                <tr class="selection-item">
                  <td style="text-align:center;"><input type="checkbox" class="dataset-checkbox" name="dataset_ids[]" value="{{ $dataset->upload_id }}"></td>
                  <td>{{ $dataset->school_year ?? '-' }}</td>
                  <td>{{ $dataset->semester_name ?? '-' }}</td>
                  <td>{{ $dataset->campus_name ?? '-' }}</td>
                  <td>{{ $dataset->file_name ?? '-' }}</td>
                </tr>
              @endforeach
            @else
              <tr><td colspan="5" style="text-align:center;padding:30px;color:#888;">No datasets found.</td></tr>
            @endif
          </tbody>
        </table>
      </div>
      <!-- Pagination Controls -->
      <div class="d-flex justify-content-center mt-4" id="dataset-pagination">
        {{ $importedFiles->appends(request()->query())->links() }}
      </div>
    </div>
    <div style="display: flex; justify-content: center; margin-top: 30px;">
      <button type="submit" id="continue-btn" class="dataset-view" style="font-size:1.1em; padding: 10px 32px;" disabled>Continue →</button>
    </div>
  </div>
</form>


<!-- Pagination (handled by JS for table) -->

@endsection

<script>
// AJAX-based filtering without page reloads
let filterTimeout;
let isLoading = false;

// Current filter state
let currentFilters = {
  search: document.getElementById('dataset-search') ? document.getElementById('dataset-search').value : '',
  school_years: {!! json_encode(request('school_years', [])) !!},
  semesters: {!! json_encode(request('semesters', [])) !!},
  campuses: {!! json_encode(request('campuses', [])) !!}
};
// --- Live Search for Dataset Table ---
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('dataset-search');
  if (searchInput) {
    searchInput.addEventListener('input', function() {
      clearTimeout(filterTimeout);
      filterTimeout = setTimeout(function() {
        currentFilters.search = searchInput.value;
        applyFiltersAjax(1); // Always go to first page on new search
      }, 300); // Debounce for 300ms
    });
  }
});


// Attach change listeners for School Year and Semester filters
document.addEventListener('DOMContentLoaded', function() {
  const schoolYearDropdown = document.getElementById('schoolYearDropdown');
  const semesterDropdown = document.getElementById('semesterDropdown');
  if (schoolYearDropdown) {
    schoolYearDropdown.addEventListener('change', function() {
      const selectedValue = this.value;
      currentFilters.school_years = selectedValue ? [selectedValue] : [];
      applyFiltersAjax(1); // Always go to first page on filter change
    });
  }
  if (semesterDropdown) {
    semesterDropdown.addEventListener('change', function() {
      const selectedValue = this.value;
      currentFilters.semesters = selectedValue ? [selectedValue] : [];
      applyFiltersAjax(1);
    });
  }
});



// --- Persistent Selection Logic for Table ---



// Only clear selections on a true new session (not on reload or AJAX pagination)
(function() {
  const GRADUATE_SESSION_KEY = 'graduateFlowActive';
  const ref = document.referrer;
  const isFromGraduateFlow = ref.includes('/graduationdata/variable') || ref.includes('/graduationdata/step3') || ref.includes('/graduationdata?page=');
  if (!isFromGraduateFlow && !sessionStorage.getItem(GRADUATE_SESSION_KEY)) {
    // First visit from outside, clear selections and mark session
    localStorage.removeItem('selectedDatasetIds');
    sessionStorage.setItem(GRADUATE_SESSION_KEY, '1');
  } else if (isFromGraduateFlow) {
    // Mark as in graduation flow for reloads/pagination
    sessionStorage.setItem(GRADUATE_SESSION_KEY, '1');
  }

  // Clear session flag when leaving graduation flow (e.g., clicking Home or unrelated links)
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', function(e) {
        const href = link.getAttribute('href') || '';
        if (!href.includes('/graduationdata')) {
          sessionStorage.removeItem(GRADUATE_SESSION_KEY);
        }
      });
    });
  });
})();

// Persistent selection using localStorage
const DATASET_STORAGE_KEY = 'selectedDatasetIds';
function loadSelectedDatasetIds() {
  try {
    const stored = localStorage.getItem(DATASET_STORAGE_KEY);
    if (stored) {
      return new Set(JSON.parse(stored));
    }
  } catch (e) {}
  return new Set();
}
function saveSelectedDatasetIds() {
  try {
    localStorage.setItem(DATASET_STORAGE_KEY, JSON.stringify(Array.from(selectedDatasetIds)));
  } catch (e) {}
}
let selectedDatasetIds = loadSelectedDatasetIds();
// Cache for filtered IDs to avoid repeated fetches
let cachedFilteredIds = [];
let cachedFiltersKey = '';

function updateDatasetsDisplay(datasetsHtml, paginationHtml) {
  // Replace table body
  const tbody = document.getElementById('dataset-table-body');
  if (tbody) {
    tbody.innerHTML = datasetsHtml;
  }
  // Replace pagination
  const pagDiv = document.getElementById('dataset-pagination');
  if (pagDiv) {
    pagDiv.innerHTML = paginationHtml;
  }
  // Always reload selectedDatasetIds from localStorage after AJAX update
  selectedDatasetIds = loadSelectedDatasetIds();
  // Restore checked state
  restoreCheckedDatasets();
  // Re-attach checkbox logic
  attachDatasetCheckboxLogic();
  // Update summary
  updateSelectedDatasetsSummary();
}

function restoreCheckedDatasets() {
  document.querySelectorAll('input.dataset-checkbox').forEach(cb => {
    // Always compare as strings
    cb.checked = selectedDatasetIds.has(String(cb.value));
  });
}

function attachDatasetCheckboxLogic() {
  const selectAll = document.getElementById('select-all-datasets');
  const selectAllLabel = document.getElementById('select-all-label');
  const continueBtn = document.getElementById('continue-btn');

  // Helper to get all filtered IDs from backend, with caching
  function getFiltersKey() {
    // Create a unique key for the current filter set
    return JSON.stringify({
      search: currentFilters.search,
      school_years: currentFilters.school_years,
      semesters: currentFilters.semesters,
      campuses: currentFilters.campuses
    });
  }

  async function fetchAllFilteredIds(force = false) {
    const filtersKey = getFiltersKey();
    if (!force && filtersKey === cachedFiltersKey && cachedFilteredIds.length > 0) {
      return cachedFilteredIds;
    }
    const params = new URLSearchParams();
    if (currentFilters.search) params.append('search', currentFilters.search);
    if (currentFilters.school_years && currentFilters.school_years.length)
      currentFilters.school_years.forEach(id => params.append('school_years[]', id));
    if (currentFilters.semesters && currentFilters.semesters.length)
      currentFilters.semesters.forEach(id => params.append('semesters[]', id));
    if (currentFilters.campuses && currentFilters.campuses.length)
      currentFilters.campuses.forEach(id => params.append('campuses[]', id));
    try {
      const res = await fetch('/graduationdata/all-ids?' + params.toString(), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });
      const data = await res.json();
      if (data.ids) {
        cachedFilteredIds = data.ids.map(String);
        cachedFiltersKey = filtersKey;
        return cachedFilteredIds;
      }
    } catch (e) {}
    cachedFilteredIds = [];
    cachedFiltersKey = filtersKey;
    return [];
  }

  function updateSelectAllLabel() {
    if (!selectAllLabel || !selectAll) return;
    if (selectAll.checked && !selectAll.indeterminate) {
      selectAllLabel.textContent = 'Unselect All';
    } else {
      selectAllLabel.textContent = 'Select All';
    }
  }

  async function handleSelectAllChange() {
    // Use cached filtered IDs for instant response
    let allIds = cachedFilteredIds;
    // If cache is empty, fetch and cache
    if (!allIds || allIds.length === 0) {
      allIds = await fetchAllFilteredIds();
    }
    const allSelected = allIds.length > 0 && allIds.every(id => selectedDatasetIds.has(id));
    if (!allSelected) {
      // Select all
      selectedDatasetIds = new Set(allIds);
    } else {
      // Deselect all
      allIds.forEach(id => selectedDatasetIds.delete(id));
    }
    saveSelectedDatasetIds();
    restoreCheckedDatasets();
    updateSelectedDatasetsSummary();
    updateContinueBtnState();
    updateSelectAllState(); // Ensure state/label is always correct
  }

  function updateSelectAllState() {
    // If all filtered IDs are selected, checked; if some, indeterminate; else, unchecked
    if (!selectAll) return;
    // Use cached filtered IDs for instant UI
    let allIds = cachedFilteredIds;
    if (!allIds || allIds.length === 0) {
      // If cache is empty, fetch and cache, then update state
      fetchAllFilteredIds().then(ids => {
        const allSelected = ids.length > 0 && ids.every(id => selectedDatasetIds.has(id));
        const anySelected = ids.some(id => selectedDatasetIds.has(id));
        selectAll.checked = allSelected;
        selectAll.indeterminate = !allSelected && anySelected;
        updateSelectAllLabel();
      });
      return;
    }
    const allSelected = allIds.length > 0 && allIds.every(id => selectedDatasetIds.has(id));
    const anySelected = allIds.some(id => selectedDatasetIds.has(id));
    selectAll.checked = allSelected;
    selectAll.indeterminate = !allSelected && anySelected;
    updateSelectAllLabel();
  }

  if (selectAll) {
    selectAll.onchange = handleSelectAllChange;
  }

  function updateContinueBtnState() {
      const anyChecked = selectedDatasetIds.size > 0;
      if (continueBtn) {
        continueBtn.disabled = !anyChecked;
        if (!anyChecked) {
          continueBtn.classList.add('disabled');
        } else {
          continueBtn.classList.remove('disabled');
        }
      }
  }

  document.querySelectorAll('input.dataset-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
      if (cb.checked) {
        selectedDatasetIds.add(cb.value);
      } else {
        selectedDatasetIds.delete(cb.value);
      }
      saveSelectedDatasetIds();
      // Immediately update Select All state and label after any change
      updateSelectAllState();
      updateContinueBtnState();
      updateSelectedDatasetsSummary();
    });
    // Restore checked state on page load
    cb.checked = selectedDatasetIds.has(cb.value);
  });
  // Always update Select All state and label after attaching logic
  // Also refresh filtered IDs cache when filters change (search, dropdowns, pagination)
  setTimeout(() => {
    fetchAllFilteredIds(true).then(() => {
      updateSelectAllState();
    });
  }, 0);
  updateContinueBtnState();
  updateSelectedDatasetsSummary();
}

// --- Selected Datasets Summary UI ---
async function updateSelectedDatasetsSummary() {
  const summaryDiv = document.getElementById('selected-datasets-summary');
  const list = document.getElementById('selected-datasets-list');
  const countSpan = document.getElementById('selected-datasets-count');
  if (!summaryDiv || !list || !countSpan) return;
  selectedDatasetIds = loadSelectedDatasetIds();
  const ids = Array.from(selectedDatasetIds);
  countSpan.textContent = ids.length;
  const summaryMsg = document.getElementById('selected-datasets-summary-message');
  if (summaryMsg) summaryMsg.textContent = '';
  if (ids.length === 0) {
    summaryDiv.style.display = 'none';
    list.innerHTML = '';
    if (summaryMsg) summaryMsg.textContent = '';
    return;
  }
  // Try to get file names from current page checkboxes, fallback to ID, and batch fetch if needed
  let fileNames = {};
  let allOnPage = true;
  let pageCheckboxes = Array.from(document.querySelectorAll('input.dataset-checkbox'));
  pageCheckboxes.forEach(cb => {
    if (cb && cb.value && cb.closest('tr')) {
      const tds = cb.closest('tr').querySelectorAll('td');
      if (tds && tds.length >= 5) {
        fileNames[cb.value] = tds[4].textContent.trim();
      }
      if (!selectedDatasetIds.has(cb.value)) allOnPage = false;
    }
  });

  // Check if all filtered datasets across all pages are selected
  let allFilteredSelected = false;
  let filteredIds = window.cachedFilteredIds || [];
  if (!filteredIds || filteredIds.length === 0) {
    // If cache is empty, fetch and cache
    filteredIds = await (typeof fetchAllFilteredIds === 'function' ? fetchAllFilteredIds() : []);
  }
  if (filteredIds && filteredIds.length > 0) {
    allFilteredSelected = filteredIds.every(id => selectedDatasetIds.has(id));
  }

  if (allFilteredSelected) {
    list.innerHTML = '';
    if (summaryMsg) summaryMsg.textContent = 'All datasets are selected.';
  } else {
    // Build list
    list.innerHTML = '';
    // Find IDs missing file names
    const missingIds = ids.filter(id => !fileNames[id]);
    let batchNames = {};
    if (missingIds.length > 0) {
      try {
        const res = await fetch('/graduationdata/dataset-names?ids=' + encodeURIComponent(JSON.stringify(missingIds)), {
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if (data && data.names && typeof data.names === 'object') {
          batchNames = data.names;
        }
      } catch (e) {}
    }
    ids.forEach(id => {
      const li = document.createElement('li');
      li.style.background = '#fff';
      li.style.border = '1px solid #800000';
      li.style.color = '#800000';
      li.style.borderRadius = '5px';
      li.style.padding = '4px 12px';
      li.style.fontSize = '0.98em';
      li.style.display = 'flex';
      li.style.alignItems = 'center';
      li.style.gap = '8px';
      // Create a span for the file name
      const nameSpan = document.createElement('span');
      if (fileNames[id]) {
        nameSpan.textContent = fileNames[id];
      } else if (batchNames[id]) {
        nameSpan.textContent = batchNames[id];
      } else {
        nameSpan.textContent = 'Unknown file';
      }
      li.appendChild(nameSpan);
      // Add remove button
      const removeBtn = document.createElement('button');
      removeBtn.textContent = '✕';
      removeBtn.title = 'Remove';
      removeBtn.style.background = 'none';
      removeBtn.style.border = 'none';
      removeBtn.style.color = '#a03030';
      removeBtn.style.fontWeight = 'bold';
      removeBtn.style.cursor = 'pointer';
      removeBtn.onclick = function() {
        selectedDatasetIds.delete(id);
        saveSelectedDatasetIds();
        updateSelectedDatasetsSummary();
        restoreCheckedDatasets();
        attachDatasetCheckboxLogic();
      };
      li.appendChild(removeBtn);
      list.appendChild(li);
    });
    if (summaryMsg) summaryMsg.textContent = '';
  }
  summaryDiv.style.display = '';
}

// Clear all selected datasets (attach after DOM is ready)
document.addEventListener('DOMContentLoaded', function() {
  const clearBtn = document.getElementById('clear-selected-datasets');
  if (clearBtn) {
    clearBtn.onclick = function() {
      selectedDatasetIds = new Set();
      saveSelectedDatasetIds();
      updateSelectedDatasetsSummary();
      restoreCheckedDatasets();
      attachDatasetCheckboxLogic();
    };
  }
});

document.addEventListener('DOMContentLoaded', function() {
  // Restore from previous navigation if needed
  selectedDatasetIds = loadSelectedDatasetIds();
  attachDatasetCheckboxLogic();
  updateSelectedDatasetsSummary();
  // On form submit, only submit selected dataset IDs (from localStorage)
  const form = document.getElementById('dataset-select-form');
  if (form) {
    form.onsubmit = function() {
      // Remove all dataset_ids[] inputs
      form.querySelectorAll('input[name="dataset_ids[]"]').forEach(e => e.remove());
      // Add hidden inputs for all selected dataset IDs
      selectedDatasetIds = loadSelectedDatasetIds();
      selectedDatasetIds.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'dataset_ids[]';
        input.value = id;
        form.appendChild(input);
      });
      return true;
    };
  }
});

// Update browser URL without page reload
function updateBrowserURL() {
  const url = new URL(window.location.href);
  
  // Clear existing filter parameters
  url.searchParams.delete('school_years[]');
  url.searchParams.delete('semesters[]');
  url.searchParams.delete('campuses[]');

  // Add search parameter
  if (currentFilters.search) {
    url.searchParams.set('search', currentFilters.search);
  } else {
    url.searchParams.delete('search');
  }

  // Add filter parameters
  currentFilters.school_years.forEach(yearId => {
    url.searchParams.append('school_years[]', yearId);
  });
  currentFilters.semesters.forEach(semesterId => {
    url.searchParams.append('semesters[]', semesterId);
  });
  currentFilters.campuses.forEach(campusId => {
    url.searchParams.append('campuses[]', campusId);
  });

  // Update browser history
  window.history.replaceState({}, '', url.toString());
}

// Show loading state
function showLoadingState() {
  const filterSection = document.querySelector('.filter-section');
  const datasetGrid = document.getElementById('datasetGrid');
  
  if (filterSection) {
    filterSection.classList.add('filter-loading');
  }
  
  if (datasetGrid) {
    datasetGrid.style.opacity = '0.6';
    datasetGrid.style.pointerEvents = 'none';
  }
}

// Hide loading state
function hideLoadingState() {
  const filterSection = document.querySelector('.filter-section');
  const datasetGrid = document.getElementById('datasetGrid');
  
  if (filterSection) {
    filterSection.classList.remove('filter-loading');
  }
  
  if (datasetGrid) {
    datasetGrid.style.opacity = '1';
    datasetGrid.style.pointerEvents = 'auto';
  }
}

// Show filter notification - REMOVED (not needed)

// Reset all filters
function resetFilters() {
  // Reset dropdowns
  document.getElementById('schoolYearDropdown').value = '';
  document.getElementById('semesterDropdown').value = '';
  document.getElementById('campusDropdown').value = '';
  currentFilters.school_years = [];
  currentFilters.semesters = [];
  currentFilters.campuses = [];
  applyFiltersAjax();
}

// Utility function to format dates
function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', { 
    year: 'numeric', 
    month: 'short', 
    day: 'numeric' 
  });
}

// Initialize page functionality
document.addEventListener('DOMContentLoaded', function() {
  // Handle search form submission
  const searchForm = document.getElementById('searchForm');
  if (searchForm) {
    searchForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const searchInput = this.querySelector('input[name="search"]');
      currentFilters.search = searchInput.value;
      applyFiltersAjax();
    });
  }
  console.log('AJAX filter functionality initialized');
});

// Pagination functions
function updatePagination(pagination) {
  const paginationContainer = document.querySelector('.d-flex.justify-content-center.mt-4');
  if (!paginationContainer) return;
  
  if (pagination.total === 0) {
    paginationContainer.innerHTML = '';
    return;
  }
  
  let paginationHtml = '<nav aria-label="Page navigation"><ul class="pagination">';
  
  // Previous page button
  if (pagination.prev_page_url) {
    paginationHtml += `<li class="page-item">
      <a class="page-link" href="javascript:void(0)" onclick="loadPage(${pagination.current_page - 1})" aria-label="Previous">
        <span aria-hidden="true">&laquo;</span>
      </a>
    </li>`;
  } else {
    paginationHtml += `<li class="page-item disabled">
      <span class="page-link">&laquo;</span>
    </li>`;
  }
  
  // Page numbers
  const startPage = Math.max(1, pagination.current_page - 2);
  const endPage = Math.min(pagination.last_page, pagination.current_page + 2);
  
  if (startPage > 1) {
    paginationHtml += `<li class="page-item">
      <a class="page-link" href="javascript:void(0)" onclick="loadPage(1)">1</a>
    </li>`;
    if (startPage > 2) {
      paginationHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
    }
  }
  
  for (let i = startPage; i <= endPage; i++) {
    if (i === pagination.current_page) {
      paginationHtml += `<li class="page-item active">
        <span class="page-link">${i}</span>
      </li>`;
    } else {
      paginationHtml += `<li class="page-item">
        <a class="page-link" href="javascript:void(0)" onclick="loadPage(${i})">${i}</a>
      </li>`;
    }
  }
  
  if (endPage < pagination.last_page) {
    if (endPage < pagination.last_page - 1) {
      paginationHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
    }
    paginationHtml += `<li class="page-item">
      <a class="page-link" href="javascript:void(0)" onclick="loadPage(${pagination.last_page})">${pagination.last_page}</a>
    </li>`;
  }
  
  // Next page button
  if (pagination.next_page_url) {
    paginationHtml += `<li class="page-item">
      <a class="page-link" href="javascript:void(0)" onclick="loadPage(${pagination.current_page + 1})" aria-label="Next">
        <span aria-hidden="true">&raquo;</span>
      </a>
    </li>`;
  } else {
    paginationHtml += `<li class="page-item disabled">
      <span class="page-link">&raquo;</span>
    </li>`;
  }
  
  paginationHtml += '</ul></nav>';
  paginationContainer.innerHTML = paginationHtml;
}

// Load specific page
function loadPage(page) {
  applyFiltersAjax(page);
}

// Ensure search input stays in sync with filter state after AJAX update
function syncSearchInput() {
  const searchInput = document.getElementById('dataset-search');
  if (searchInput) {
    searchInput.value = currentFilters.search || '';
  }
}

// Patch applyFiltersAjax to call syncSearchInput after update (if not already)
// If applyFiltersAjax is defined elsewhere, ensure it calls syncSearchInput after updating DOM
</script>
