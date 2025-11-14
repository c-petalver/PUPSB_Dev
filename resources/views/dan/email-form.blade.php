<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Email</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">PUP Accomplishment Report</h2>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <form action="{{ route('email.send') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="emails" class="form-label">Send to PUP Admin Campuses and Branches Email</label>
            <input type="text" name="emails" id="emails" class="form-control" placeholder="Enter emails separated by commas">
            @error('emails')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
    <label for="message" class="form-label">Message Report</label>
    <select name="message" id="message" class="form-select" aria-label="Default select example">
        <option selected>Select Message</option>
        <option value="Congratulations! You just Accomplished submitting PUP Data complete on-time!">Congratulations! You just Accomplished submitting PUP Data complete on-time!</option>
        <option value="Hello. We Regret to inform you that the submitted data is incomplete. Please kindly double-check or contact this number:0000000 for service. Thank you">Hello. We Regret to inform you that the submitted data is incomplete. Please kindly double-check or contact this number:0000000 for service. Thank you</option>
        <option value="Hello. We Regret to inform you that you have not submitted the PUP Data. We humbly request you to send it on or before the deadline to avoid any convinience. Thank you.">Hello. We Regret to inform you that you have not submitted the PUP Data. We humbly request you to send it on or before the deadline to avoid any convinience. Thank you.</option>
    </select>
    @error('message')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

        <button type="submit" class="btn btn-primary">Send Email</button>
    </form>
</div>
        
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>