<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Added</title>
</head>
<body>
    <p>Hello {{ $admin->first_name }} {{ $admin->last_name }},</p>
    <p>
        You have been added to the system as an admin.<br>
        Your role: <strong>{{ ucfirst($role->role_type) }}</strong>
    </p>
    <p>
        Please contact the system administrator if you have any questions.
    </p>
</body>
</html>
