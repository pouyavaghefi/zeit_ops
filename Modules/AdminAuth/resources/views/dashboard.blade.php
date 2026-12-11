<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
</head>
<body>

<h1>Admin Dashboard</h1>

<p>
    Welcome, {{ auth('admin')->user()->name }}
</p>

<p>
    Username: {{ auth('admin')->user()->uname }}
</p>

<form action="{{ route('admin.logout') }}"
      method="POST">

    @csrf

    <button type="submit">Logout</button>

</form>

</body>
</html>
