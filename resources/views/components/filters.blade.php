@props(['availableSchoolYears', 'availableSemesters', 'availableCampuses', 'currentFilters'])

<div class="filter-section">
    <form action="{{ route('enrollmentdata.page') }}" method="GET" id="filterForm">
        <div class="filter-row">
            <x-filter-dropdown :options="$availableSchoolYears" name="school_years" label="School Year" :selected="$currentFilters['school_years'][0] ?? null"/>
            <x-filter-dropdown :options="$availableSemesters" name="semesters" label="Semester" :selected="$currentFilters['semesters'][0] ?? null"/>
            <x-filter-dropdown :options="$availableCampuses" name="campuses" label="Campus" :selected="$currentFilters['campuses'][0] ?? null"/>
        </div>
    </form>
</div>
