@forelse($feedback as $item)
<tr>
    <td style="vertical-align: middle;">
        <div>
            <strong class="text-primary">{{ $item->name }}</strong>
            <br>
            <small class="text-muted">{{ $item->email }}</small>
        </div>
    </td>
    <td style="vertical-align: middle;">
        <div>
            <strong>{{ Str::limit($item->subject, 40) }}</strong>
            @if($item->message)
                <br><small class="text-muted">{{ Str::limit($item->message, 60) }}</small>
            @endif
        </div>
    </td>
    <td style="vertical-align: middle; text-align: center;">
        <span class="badge {{ $item->category_badge_color }}">
            {{ $item->category_label }}
        </span>
    </td>
    <td style="vertical-align: middle; text-align: center;">
        @if($item->rating)
            <div class="text-warning">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= $item->rating)
                        ★
                    @else
                        ☆
                    @endif
                @endfor
                <br><small>{{ $item->rating }}/5</small>
            </div>
        @else
            <span class="text-muted">No rating</span>
        @endif
    </td>
    <td style="vertical-align: middle; text-align: center;">
        <span class="badge {{ $item->status_badge_color }}" 
              id="status-badge-{{ $item->id }}">
            {{ $item->status_label }}
        </span>
    </td>
    <td style="vertical-align: middle; text-align: center;">
        <small>
            {{ $item->created_at->format('M j, Y') }}<br>
            {{ $item->created_at->format('g:i A') }}
        </small>
    </td>
    <td style="vertical-align: middle; text-align: center; padding: 10px;">
        <div class="btn-group-vertical btn-group-sm" role="group" style="gap: 4px;">
            <!-- View Button -->
            <a href="{{ route('admin.feedback.show', $item) }}" 
               class="btn btn-outline-primary btn-sm d-flex align-items-center justify-content-center" 
               title="View Details"
               style="font-size: 0.75rem; padding: 6px 12px; border-radius: 4px;">
                <i class="fas fa-eye me-1"></i>View
            </a>
            
            <!-- Status Button -->
            <button type="button" 
                    class="btn btn-outline-info btn-sm d-flex align-items-center justify-content-center" 
                    onclick="updateStatus({{ $item->id }})" 
                    title="Update Status"
                    style="font-size: 0.75rem; padding: 6px 12px; border-radius: 4px;">
                <i class="fas fa-edit me-1"></i>Status
            </button>
            
            <!-- Resolve/Resolved Button -->
            @if($item->status !== 'resolved')
                <button type="button" 
                        class="btn btn-outline-success btn-sm d-flex align-items-center justify-content-center" 
                        onclick="updateStatus({{ $item->id }}, 'resolved')" 
                        title="Mark as Resolved"
                        style="font-size: 0.75rem; padding: 6px 12px; border-radius: 4px;">
                    <i class="fas fa-check me-1"></i>Resolve
                </button>
            @else
                <span class="btn btn-success btn-sm d-flex align-items-center justify-content-center disabled" 
                      title="Already Resolved"
                      style="font-size: 0.75rem; padding: 6px 12px; border-radius: 4px;">
                    <i class="fas fa-check-circle me-1"></i>Resolved
                </span>
            @endif
            
            <!-- Delete Button -->
            <form method="POST" action="{{ route('admin.feedback.destroy', $item) }}" 
                  style="display: contents;" 
                  onsubmit="return confirm('Are you sure you want to delete this feedback?')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="btn btn-outline-danger btn-sm d-flex align-items-center justify-content-center" 
                        title="Delete Feedback"
                        style="font-size: 0.75rem; padding: 6px 12px; border-radius: 4px;">
                    <i class="fas fa-trash me-1"></i>Delete
                </button>
            </form>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="text-center text-muted py-4">
        <i class="fas fa-comment-slash fa-2x mb-2"></i>
        <br>No feedback found matching your criteria.
    </td>
</tr>
@endforelse