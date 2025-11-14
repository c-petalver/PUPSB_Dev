// resources/js/enrollment/filters.js
import { showLoadingState, hideLoadingState, updateBrowserURL } from './utils.js';
import { updateDatasetsDisplay } from './selection.js';
import { updatePagination } from './pagination.js';

export let currentFilters = {
  search: document.getElementById('dataset-search')?.value || '',
  school_years: window.schoolYears || [],
  semesters: window.semesters || [],
  campuses: window.campuses || [],
};

let filterTimeout;
let isLoading = false;

/**
 * Fetch and update datasets via AJAX
 */
export function applyFiltersAjax(page = 1) {
  if (isLoading) return;
  isLoading = true;
  showLoadingState();

  const params = new URLSearchParams();
  if (currentFilters.search) params.append('search', currentFilters.search);
  if (currentFilters.school_years?.length)
    currentFilters.school_years.forEach(id => params.append('school_years[]', id));
  if (currentFilters.semesters?.length)
    currentFilters.semesters.forEach(id => params.append('semesters[]', id));
  if (currentFilters.campuses?.length)
    currentFilters.campuses.forEach(id => params.append('campuses[]', id));
  if (page) params.append('page', page);

  fetch('/enrollmentdata/filter?' + params.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        let html = '';
        const highlight = currentFilters.search?.trim().length > 0;
        if (data.datasets.length > 0) {
          data.datasets.forEach(dataset => {
            html += `
              <tr class="selection-item"${highlight ? ' style="background:#ffeaea;"' : ''}>
                <td style="text-align:center;">
                  <input type="checkbox" class="dataset-checkbox" name="dataset_ids[]" value="${dataset.upload_id}">
                </td>
                <td>${dataset.school_year ?? '-'}</td>
                <td>${dataset.semester_name ?? '-'}</td>
                <td>${dataset.campus_name ?? '-'}</td>
                <td>${dataset.file_name ?? ''}</td>
              </tr>`;
          });
        } else {
          html = `<tr><td colspan="5" style="text-align:center;padding:30px;color:#888;">No datasets found.</td></tr>`;
        }

        // Update UI sections
        updateDatasetsDisplay(html, '');
        updatePagination(data.pagination);
        updateBrowserURL(currentFilters);
        updateActiveFiltersDisplay(); 

        window.currentPage = data.pagination.current_page;
      } else {
        console.error('[AJAX] Error: no success in response', data);
      }
    })
    .catch(err => console.error('[AJAX] Fetch error', err))
    .finally(() => {
      isLoading = false;
      hideLoadingState();
    });
}

/**
 * Initialize filter dropdowns and search field
 */
export function initFilters() {
  console.log("initFilters loaded");

  const searchInput = document.getElementById('dataset-search');
  const schoolYearDropdown = document.getElementById('schoolYearDropdown');
  const semesterDropdown = document.getElementById('semesterDropdown');
  const campusDropdown = document.getElementById('campusDropdown');

  // Search bar
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      clearTimeout(filterTimeout);
      filterTimeout = setTimeout(() => {
        currentFilters.search = searchInput.value;
        applyFiltersAjax(1);
      }, 300);
    });
  }

  // Dropdown filters
  [schoolYearDropdown, semesterDropdown, campusDropdown].forEach(drop => {
    drop?.addEventListener('change', function () {
      const val = this.value;
      const key =
        this.id === 'schoolYearDropdown'
          ? 'school_years'
          : this.id === 'semesterDropdown'
          ? 'semesters'
          : 'campuses';

      console.log(`Filter changed: ${key} ->`, val);

      currentFilters[key] = val ? [val] : [];
      console.log("Applying filters with:", currentFilters);

      applyFiltersAjax(1);
    });
  });
}

/**
 * Reset all filters
 */
export function resetFilters() {
  const schoolYearDropdown = document.getElementById('schoolYearDropdown');
  const semesterDropdown = document.getElementById('semesterDropdown');
  const campusDropdown = document.getElementById('campusDropdown');

  if (schoolYearDropdown) schoolYearDropdown.value = '';
  if (semesterDropdown) semesterDropdown.value = '';
  if (campusDropdown) campusDropdown.value = '';

  currentFilters = { search: '', school_years: [], semesters: [], campuses: [] };
  applyFiltersAjax();
}


window.resetFilters = resetFilters;

/**
 * 🔥 NEW: Dynamically updates the Active Filters Display in the Blade
 */
function updateActiveFiltersDisplay() {
  const container = document.getElementById('active-filters-display');
  if (!container) return;

  let html = '';
  const hasFilters =
    (currentFilters.school_years && currentFilters.school_years.length > 0) ||
    (currentFilters.semesters && currentFilters.semesters.length > 0);

  if (hasFilters) {
    html += `
      <div class="active-filters-display">
        <div class="active-filters-content">
          <h5><i style="color: var(--maroon);">🔍</i> Active Filters:</h5>
          <div class="active-filter-tags">
    `;

    // Add school year tags
    currentFilters.school_years.forEach(id => {
      const text = document.querySelector(`#schoolYearDropdown option[value="${id}"]`)?.textContent;
      if (text) html += `<span class="filter-tag school-year-tag">${text}</span>`;
    });

    // Add semester tags
    currentFilters.semesters.forEach(id => {
      const text = document.querySelector(`#semesterDropdown option[value="${id}"]`)?.textContent;
      if (text) html += `<span class="filter-tag semester-tag">${text}</span>`;
    });

    html += `
          </div>
          <a href="javascript:void(0)" onclick="resetFilters()" 
             class="clear-filters-link" 
             style="background: #800000; color: #fff;">
            Clear All Filters
          </a>
        </div>
      </div>
    `;
  }

  container.innerHTML = html;
}
