  <style>
    :root {
      --maroon: #800000;
      --maroon-light: #a03030;
      --gray-bg: #f9f9f9;
      --gray-text: #343a40;
      --gray-border: #dcdcdc;
      --hover-bg: #f2f2f2;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background-color: var(--gray-bg);
      color: var(--gray-text);
    }
.container {
  width: 1400 px;
  padding: 30px 40px;
  background-color: white;
  box-shadow: none;
  border-radius: 0;
}

    .top-banner {
      background-color: var(--maroon);
      color: white;
      padding: 14px 20px;
      font-size: 1.3rem;
      font-weight: bold;
      text-align: center;
      border-radius: 6px;
      margin-bottom: 25px;
    }

    .search-container {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 40px;
    }


   form.input-group input[type="search"] {
  background-color:rgb(212, 208, 208); /* light gray background */
  flex-grow: 1;
  padding: 10px 20px;        /* increased padding */
  font-size: 1rem;
  outline: none;
  color: #000;               /* ensure text is black */
}


    form.input-group button {
      background-color: var(--maroon);
      color: white;
      padding: 10px 20px;
      font-weight: 600;
      border: none;
      cursor: pointer;
    }

    form.input-group button:hover {
      background-color: var(--maroon-light);
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }

    .section-header {
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--maroon);
      border-bottom: 2px solid var(--maroon);
      margin-bottom: 18px;
      padding-bottom: 6px;
    }

    .category-box {
      background-color: white;
      border: 1px solid var(--gray-border);
      padding: 25px 20px;
      border-radius: 8px;
    }

    .category-items {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .category-link {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      color: var(--gray-text);
      font-weight: 600;
      padding: 10px 12px;
      border-radius: 6px;
      transition: background-color 0.2s;
    }

    .category-link:hover {
      background-color: var(--hover-bg);
      color: var(--maroon);
    }

    .icon {
      width: 24px;
      height: 24px;
      fill: var(--gray-text);
    }

    .category-link:hover .icon {
      fill: var(--maroon);
    }

    @media (max-width: 600px) {
      .container {
        padding: 20px 15px;
      }

      .search-container {
        justify-content: center;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Search aligned to right -->
    <div class="search-container">
      <form class="input-group" method="GET" action="{{ route('bulletin.all') }}">
        <input
          id="searchTxt"
          type="search"
          name="search"
          placeholder="Search..."
          value="{{ request('search') }}"
        />
        <button id="btnSearch" type="submit">Search</button>
      </form>
    </div>

    <!-- Statistics Grid -->
    <div class="stats-grid">
      <!-- Population -->
      <div class="category-box">
        <div class="section-header">Population</div>
        <div class="category-items">
          <a href="{{ url('/program') }}" class="category-link">
            <svg class="icon" viewBox="0 0 24 24">
              <path d="M12 2L2 7v7c0 5 3 7 10 7s10-2 10-7V7l-10-5zM7 14l-2-2 7-3 7 3-2 2-5-2-5 2z"/>
            </svg>
            Program
          </a>
          <a href="#" class="category-link">
            <svg class="icon" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="10" opacity="0.3"/>
              <path d="M12 6v6l4 2" />
            </svg>
            Mid Year
          </a>
          <a href="#" class="category-link">
            <svg class="icon" viewBox="0 0 24 24">
              <path d="M19 21H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h3V3h8v2h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2z"/>
            </svg>
            End Year
          </a>
          <a href="#" class="category-link">
            <svg class="icon" viewBox="0 0 24 24">
              <rect x="3" y="4" width="18" height="16" rx="2" ry="2" />
              <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            Semester
          </a>
          <a href="#" class="category-link">
            <svg class="icon" viewBox="0 0 24 24">
              <circle cx="12" cy="7" r="4"/>
              <line x1="12" y1="11" x2="12" y2="21"/>
              <line x1="8" y1="17" x2="16" y2="17"/>
            </svg>
            Gender
          </a>
        </div>
      </div>

      <!-- Enrollment -->
      <div class="category-box">
        <div class="section-header">Enrollment</div>
        <div class="category-items">
          <a href="{{ route('enrollmentdata.page') }}" class="category-link">
            <svg class="icon" viewBox="0 0 24 24">
              <path d="M12 2L2 7v7c0 5 3 7 10 7s10-2 10-7V7l-10-5zM7 14l-2-2 7-3 7 3-2 2-5-2-5 2z"/>
            </svg>
            Program
          </a>
          <a href="#" class="category-link">
            <svg class="icon" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="10" opacity="0.3"/>
              <path d="M12 6v6l4 2"/>
            </svg>
            Year
          </a>
          <a href="#" class="category-link">
            <svg class="icon" viewBox="0 0 24 24">
              <circle cx="12" cy="7" r="4"/>
              <line x1="12" y1="11" x2="12" y2="21"/>
              <line x1="8" y1="17" x2="16" y2="17"/>
            </svg>
            Gender
          </a>
        </div>
      </div>

      <!-- Graduates -->
      <div class="category-box">
        <div class="section-header">Graduates</div>
        <div class="category-items">
          <a href="{{ route('graduationdata.page') }}" class="category-link">
            <svg class="icon" viewBox="0 0 24 24">
              <path d="M12 2L2 7v7c0 5 3 7 10 7s10-2 10-7V7l-10-5zM7 14l-2-2 7-3 7 3-2 2-5-2-5 2z"/>
            </svg>
            Program
          </a>
          <a href="#" class="category-link">
            <svg class="icon" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="10" opacity="0.3"/>
              <path d="M12 6v6l4 2"/>
            </svg>
            Year
          </a>
          <a href="#" class="category-link">
            <svg class="icon" viewBox="0 0 24 24">
              <circle cx="12" cy="7" r="4"/>
              <line x1="12" y1="11" x2="12" y2="21"/>
              <line x1="8" y1="17" x2="16" y2="17"/>
            </svg>
            Gender
          </a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
