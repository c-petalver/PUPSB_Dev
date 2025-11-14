@extends('layouts.webhead')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Graduation Data Management</h2>
            
            <!-- Search bar -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <form method="GET" action="{{ route('graduationdata.index') }}">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Search by file name, description, campus, or school year..." 
                                   value="{{ request('search') }}"
                                   style="border: 1px solid #ddd; border-radius: 25px 0 0 25px; padding: 10px 15px; box-shadow: none;">
                            <button class="btn" type="submit" 
                                    style="background: #800000; color: white; border: 1px solid #800000; border-radius: 0 25px 25px 0; padding: 10px 20px;">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
                @if(request('search'))
                <div class="col-md-6">
                    <a href="{{ route('graduationdata.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> Clear Search
                    </a>
                    <span class="text-muted">Found {{ $datasets->total() }} result(s) for "{{ request('search') }}"</span>
                </div>
                @endif
            </div>

            @if($datasets->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>File Name</th>
                                <th>Description</th>
                                <th>Upload Date</th>
                                <th>Campus</th>
                                <th>School Year</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($datasets as $dataset)
                            <tr>
                                <td>
                                    <i class="fas fa-file-excel text-success me-2"></i>
                                    {{ $dataset->file_name }}
                                </td>
                                <td>{{ $dataset->description ?? 'No description' }}</td>
                                <td>{{ $dataset->upload_date->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $dataset->campus->campus_name ?? 'Unknown' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $dataset->schoolYear->school_year ?? 'Unknown' }}
                                    </span>
                                </td>
                                <td>
                                    @if($dataset->approved == 1)
                                        <span class="badge bg-success">Approved</span>
                                    @else
                                        <span class="badge bg-warning">Pending</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('graduationdata.show', $dataset->upload_id) }}" 
                                       class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> View Data
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $datasets->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-graduation-cap fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No Graduation Data Found</h4>
                    @if(request('search'))
                        <p class="text-muted">No results found for "{{ request('search') }}". Try adjusting your search terms.</p>
                        <a href="{{ route('graduationdata.index') }}" class="btn btn-primary">View All Data</a>
                    @else
                        <p class="text-muted">Upload some graduation data to get started.</p>
                        <a href="{{ route('admin.upload-statistics') }}" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Upload Data
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
