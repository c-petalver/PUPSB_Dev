@extends('layouts.webhead')

@section('content')
<link rel="stylesheet" href="{{ asset('css/enrollmentdata.css') }}">

<h1 class="page-title">
  Enrollment Statistical Datasets
  <small class="page-count-small">
    ({{ $importedFiles->total() }} {{ $importedFiles->total() == 1 ? 'dataset' : 'datasets' }} found)
  </small>
</h1>

<!-- Step-by-step navigation -->

<div class="step-navigation">
  <a href="{{ url('/enrollmentdata') }}"
     class="{{ request()->is('enrollmentdata') ? 'active' : '' }}">
    Step 1: Select Dataset
  </a>

  @php $step1Complete = isset($selectedDataset) && $selectedDataset; @endphp
  <a href="#" 
     class="{{ $step1Complete ? (request()->is('enrollmentdata/variable*') ? 'active' : '') : 'disabled-step' }}"
    @if(!$step1Complete) class="disabled-step" @endif>
    Step 2: Select Variable
  </a>

 <a href="{{ $step1Complete ? url('/enrollmentdata/step3') : '#' }}"
     class="{{ $step1Complete ? (request()->routeIs('enrollmentdata.step3') ? 'active' : '') : 'disabled-step' }}"
    @if(!$step1Complete) class="disabled-step" @endif>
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
        <h5><i class="icon-maroon">🔍</i> Active Filters:</h5>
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
        <a href="javascript:void(0)" onclick="resetFilters()" class="clear-filters-link">
          Clear All Filters
        </a>
      </div>
    </div>
    @endif
    
    <form action="{{ route('enrollmentdata.page') }}" method="GET" id="filterForm">
      <!-- Preserve existing search parameter -->
      @if(request('search'))
        <input type="hidden" name="search" value="{{ request('search') }}">
      @endif
      
      <div class="filter-controls-row">
        <div class="filter-dropdown-wrapper">
          <label for="schoolYearDropdown" class="filter-label">School Year:</label>
          <select name="school_years" id="schoolYearDropdown" class="filter-dropdown">
            <option value="">All School Years</option>
            @foreach($availableSchoolYears as $schoolYear)
              <option value="{{ $schoolYear->school_year_id }}" {{ request('school_years') && request('school_years')[0] == $schoolYear->school_year_id ? 'selected' : '' }}>
                {{ $schoolYear->school_year }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="filter-dropdown-wrapper">
          <label for="semesterDropdown" class="filter-label">Semester:</label>
          <select name="semesters" id="semesterDropdown" class="filter-dropdown">
            <option value="">All Semesters</option>
            @foreach($availableSemesters as $semester)
              <option value="{{ $semester->semester_id }}" {{ request('semesters') && request('semesters')[0] == $semester->semester_id ? 'selected' : '' }}>
                {{ $semester->semester_type }}
              </option>
            @endforeach
          </select>
        </div>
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
<div id="selected-datasets-summary" class="selected-datasets-summary">
  <div class="selected-datasets-header">
    <div class="selected-datasets-title">Selected Datasets (<span id="selected-datasets-count">0</span>)</div>
    <button type="button" id="clear-selected-datasets" class="btn-clear-selected">Clear All</button>
  </div>
  <div class="selected-datasets-list-wrapper">
    <ul id="selected-datasets-list"></ul>
    <div id="selected-datasets-summary-message"></div>
  </div>
</div>
--}}



<!-- Dataset Table with Multi-Select (Checkbox UI) -->
<form id="dataset-select-form" method="GET" action="{{ route('enrollmentdata.variable') }}">
  <div class="dataset-container">
    <div class="datasets-header">
      <div class="datasets-title">Datasets</div>
      <div class="search-wrapper">
        <input type="text" id="dataset-search" placeholder="Search datasets..." autocomplete="off" value="{{ request('search') ?? '' }}" />
        <button type="button" id="clear-search-btn" title="Clear search">
          ×
        </button>
      </div>
    </div>
    <div class="variable-box no-padding">
      <div class="selection-box flat">
        
        <table id="dataset-table" class="table table-striped table-bordered">
          <colgroup>
            <col style="width:150px;" />
            <col style="width:240px;" />
            <col style="width:110px;" />
            <col style="width:240px;" />
            <col />
          </colgroup>
        
          <thead>
            <tr>
              <th class="">
                <label class="checkbox-label">
                  <input type="checkbox" id="select-all-datasets">
                  <span id="select-all-label">Select All</span>
                </label>
              </th>
              <th>School Year</th>
              <th>Semester</th>
              <th>Campus</th>
              <th>File Name</th>
            </tr>
          </thead>
          <tbody id="dataset-table-body">
            @if (isset($importedFiles) && count($importedFiles) > 0)
              @foreach ($importedFiles as $dataset)
                <tr class="">
                  <td class="table-td-center"><input type="checkbox" class="dataset-checkbox" name="dataset_ids[]" value="{{ $dataset->upload_id }}"></td>
                  <td>{{ $dataset->school_year ?? '-' }}</td>
                  <td>{{ $dataset->semester_name ?? '-' }}</td>
                  <td>{{ $dataset->campus_name ?? '-' }}</td>
                  <td>{{ $dataset->file_name ?? '-' }}</td>
                </tr>
              @endforeach
            @else
              <tr class="no-datasets-row"><td colspan="5">No datasets found.</td></tr>
            @endif
          </tbody>
        </table>
      </div>
      <!-- Pagination Controls -->
      <div id="dataset-pagination" style="display: block !important; width: 100%; text-align: center; margin-top: 20px; padding: 20px 0; visibility: visible !important; opacity: 1 !important;">
        {{ $importedFiles->appends(request()->query())->links('pagination::bootstrap-5') }}
      </div>
    </div>
    <div class="no-margin-center">
      <button type="submit" id="continue-btn" class="dataset-view continue-btn" disabled>Continue →</button>
    </div>
  </div>
</form>


@endsection

@section('scripts')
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

  fetch('/enrollmentdata/filter?' + params.toString(), {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
    .then(res => res.json())
    .then(data => {
      console.log('[AJAX] Response:', data);
      if (data.success) {
        let html = '';
        const highlight = currentFilters.search && currentFilters.search.trim().length > 0;
        if (data.datasets.length > 0) {
          data.datasets.forEach(dataset => {
            html += `<tr class=\"\"${highlight ? ' style=\\"background:#ffeaea;\\"' : ''}>\n              <td style=\"text-align:center;\"><input type=\"checkbox\" class=\"dataset-checkbox\" name=\"dataset_ids[]\" value=\"${dataset.upload_id}\"></td>\n              <td>${dataset.school_year ?? '-'}<\/td>\n              <td>${dataset.semester_name ?? '-'}<\/td>\n              <td>${dataset.campus_name ?? '-'}<\/td>\n              <td>${dataset.file_name ?? '-'}<\/td>\n            <\/tr>`;
          });
        } else {
          html = '<tr><td colspan=\"5\" style=\"text-align:center;padding:30px;color:#888;\">No datasets found.<\/td><\/tr>';
        }
        updateDatasetsDisplay(html, data.pagination_html || '');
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

// Ensure checkboxes are restored and logic is attached on every page load and browser navigation (bfcache)
function restoreDatasetCheckboxesAndLogic() {
  if (typeof restoreCheckedDatasets === 'function') restoreCheckedDatasets();
  if (typeof attachDatasetCheckboxLogic === 'function') attachDatasetCheckboxLogic();
  if (typeof updateSelectedDatasetsSummary === 'function') {
    updateSelectedDatasetsSummary();
  }
}
document.addEventListener('DOMContentLoaded', restoreDatasetCheckboxesAndLogic);
window.addEventListener('pageshow', function(event) {
  restoreDatasetCheckboxesAndLogic();
});

// --- AJAX filtering and dataset selection scripts (moved into scripts section) ---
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
  const clearSearchBtn = document.getElementById('clear-search-btn');
  
  if (searchInput) {
    // Show/hide clear button based on input value
    const toggleClearButton = () => {
      if (clearSearchBtn) {
        clearSearchBtn.style.display = searchInput.value.trim() ? 'block' : 'none';
      }
    };
    
    // Initial check
    toggleClearButton();
    
    // Handle input changes
    searchInput.addEventListener('input', function() {
      toggleClearButton();
      clearTimeout(filterTimeout);
      filterTimeout = setTimeout(function() {
        currentFilters.search = searchInput.value;
        applyFiltersAjax(1); // Always go to first page on new search
      }, 300); // Debounce for 300ms
    });
    
    // Handle clear button click
    if (clearSearchBtn) {
      clearSearchBtn.addEventListener('click', function() {
        searchInput.value = '';
        currentFilters.search = '';
        toggleClearButton();
        applyFiltersAjax(1); // Refresh the table
      });
    }
  }
});

// Attach change listeners for School Year and Semester filters
document.addEventListener('DOMContentLoaded', function() {
  const schoolYearDropdown = document.getElementById('schoolYearDropdown');
  const semesterDropdown = document.getElementById('semesterDropdown');
  
  // Function to update dropdown styling based on selection
  function updateDropdownStyling(dropdown) {
    if (dropdown && dropdown.value) {
      dropdown.classList.add('has-selection');
    } else if (dropdown) {
      dropdown.classList.remove('has-selection');
    }
  }
  
  // Initial styling on page load
  updateDropdownStyling(schoolYearDropdown);
  updateDropdownStyling(semesterDropdown);
  
  if (schoolYearDropdown) {
    schoolYearDropdown.addEventListener('change', function() {
      const selectedValue = this.value;
      currentFilters.school_years = selectedValue ? [selectedValue] : [];
      updateDropdownStyling(this);
      applyFiltersAjax(1); // Always go to first page on filter change
    });
  }
  if (semesterDropdown) {
    semesterDropdown.addEventListener('change', function() {
      const selectedValue = this.value;
      currentFilters.semesters = selectedValue ? [selectedValue] : [];
      updateDropdownStyling(this);
      applyFiltersAjax(1);
    });
  }
});


// --- Persistent Selection Logic for Table ---


// Only clear selections on a true new session (not on reload or AJAX pagination)
(function() {
  const ENROLLMENT_SESSION_KEY = 'enrollmentFlowActive';
  const ref = document.referrer;
  const isFromEnrollmentFlow = ref.includes('/enrollmentdata/variable') || ref.includes('/enrollmentdata/step3') || ref.includes('/enrollmentdata?page=');
  if (!isFromEnrollmentFlow && !sessionStorage.getItem(ENROLLMENT_SESSION_KEY)) {
    // First visit from outside, clear selections and mark session
    localStorage.removeItem('selectedDatasetIds');
    sessionStorage.setItem(ENROLLMENT_SESSION_KEY, '1');
  } else if (isFromEnrollmentFlow) {
    // Mark as in enrollment flow for reloads/pagination
    sessionStorage.setItem(ENROLLMENT_SESSION_KEY, '1');
  }

  // Clear session flag when leaving enrollment flow (e.g., clicking Home or unrelated links)
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', function(e) {
        const href = link.getAttribute('href') || '';
        if (!href.includes('/enrollmentdata')) {
          sessionStorage.removeItem(ENROLLMENT_SESSION_KEY);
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
  if (typeof restoreCheckedDatasets === 'function') restoreCheckedDatasets();
  // Re-attach checkbox logic
  if (typeof attachDatasetCheckboxLogic === 'function') attachDatasetCheckboxLogic();
  // Update summary
  if (typeof updateSelectedDatasetsSummary === 'function') updateSelectedDatasetsSummary();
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
      const res = await fetch('/enrollmentdata/all-ids?' + params.toString(), {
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
    if (typeof updateSelectedDatasetsSummary === 'function') updateSelectedDatasetsSummary();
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
      if (typeof updateSelectedDatasetsSummary === 'function') updateSelectedDatasetsSummary();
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
  if (typeof updateSelectedDatasetsSummary === 'function') updateSelectedDatasetsSummary();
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
        const res = await fetch('/enrollmentdata/dataset-names?ids=' + encodeURIComponent(JSON.stringify(missingIds)), {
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
      if (typeof updateSelectedDatasetsSummary === 'function') updateSelectedDatasetsSummary();
      restoreCheckedDatasets();
      attachDatasetCheckboxLogic();
    };
  }
});

document.addEventListener('DOMContentLoaded', function() {
  // Restore from previous navigation if needed
  selectedDatasetIds = loadSelectedDatasetIds();
  attachDatasetCheckboxLogic();
  if (typeof updateSelectedDatasetsSummary === 'function') updateSelectedDatasetsSummary();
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

// Reset all filters
function resetFilters() {
  // Reset dropdowns
  const sy = document.getElementById('schoolYearDropdown'); if (sy) sy.value = '';
  const sm = document.getElementById('semesterDropdown'); if (sm) sm.value = '';
  const cu = document.getElementById('campusDropdown'); if (cu) cu.value = '';
  currentFilters.school_years = [];
  currentFilters.semesters = [];
  currentFilters.campuses = [];
  if (typeof applyFiltersAjax === 'function') applyFiltersAjax();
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
      if (typeof applyFiltersAjax === 'function') applyFiltersAjax();
    });
  }
  console.log('AJAX filter functionality initialized');
});

// Pagination functions
function updatePagination(pagination) {
  const paginationContainer = document.getElementById('dataset-pagination'); 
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
  if (typeof applyFiltersAjax === 'function') applyFiltersAjax(page);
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
@endsection
