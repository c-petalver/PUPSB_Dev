@extends('layouts.webhead')

@section('content')
<style>
:root {
  --maroon: #800000;
  --maroon-light: #a03030;
}

/* Breadcrumb container */
.breadcrumb-container {
  font-family: Arial, sans-serif;
  font-size: 14px;
  margin-bottom: 20px;
}

/* Breadcrumb links */
.breadcrumb-container a {
  color: var(--maroon);
  text-decoration: none;
  margin-right: 8px;
}

/* Breadcrumb separators */
.breadcrumb-container span {
  color: var(--maroon);
  margin: 0 8px;
}

/* Current breadcrumb item (no link) */
.breadcrumb-current {
  color: #444;
  font-weight: bold;
}

/* Page title styling */
.page-title {
  font-size: 1.8rem;
  font-weight: 700;
  color: var(--maroon);
  border-bottom: 3px solid var(--maroon);
  padding-bottom: 8px;
  margin-bottom: 20px;
  font-family: Arial, sans-serif;
}

/* List container */
.table-list {
  list-style: none;
  padding-left: 0;
  max-width: 600px;
}

/* Individual list items */
.table-list li {
  padding: 12px 15px;
  border: 1px solid var(--maroon);
  margin-bottom: 10px;
  border-radius: 6px;
  background: #fafafa;
  cursor: pointer;
  transition: background 0.3s, color 0.3s;
}

/* Hover effect for list items */
.table-list li:hover {
  background: var(--maroon);
  color: white;
}

/* Links inside list items */
.table-list li a {
  color: inherit;
  text-decoration: none;
  display: block;
}
</style>


<h1 class="page-title">Population Datasets</h1>

<ul class="table-list">
  <li><a href="{{ route('variable') }}">Population by Age and Sex</a></li>
  <li><a href="/DB/DB__1A__PO/0012A6DPHH0.px/?rxid=b5740b37-06ee-488f-b641-e7b905f6875d">Population Growth Rates</a></li>
  <li><a href="/DB/DB__1A__PO/0013A6DPHH0.px/?rxid=b5740b37-06ee-488f-b641-e7b905f6875d">Migration Statistics</a></li>
  <!-- Add more dataset links here -->
</ul>
@endsection
