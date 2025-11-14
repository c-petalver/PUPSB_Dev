// resources/js/enrollment/utils.js

export function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
  });
}

export function showLoadingState() {
  const filterSection = document.querySelector('.filter-section');
  const datasetGrid = document.getElementById('datasetGrid');
  if (filterSection) filterSection.classList.add('filter-loading');
  if (datasetGrid) {
    datasetGrid.style.opacity = '0.6';
    datasetGrid.style.pointerEvents = 'none';
  }
}

export function hideLoadingState() {
  const filterSection = document.querySelector('.filter-section');
  const datasetGrid = document.getElementById('datasetGrid');
  if (filterSection) filterSection.classList.remove('filter-loading');
  if (datasetGrid) {
    datasetGrid.style.opacity = '1';
    datasetGrid.style.pointerEvents = 'auto';
  }
}

export function updateBrowserURL(currentFilters) {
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

  // Add filters
  currentFilters.school_years.forEach(id => url.searchParams.append('school_years[]', id));
  currentFilters.semesters.forEach(id => url.searchParams.append('semesters[]', id));
  currentFilters.campuses.forEach(id => url.searchParams.append('campuses[]', id));

  window.history.replaceState({}, '', url.toString());
}
