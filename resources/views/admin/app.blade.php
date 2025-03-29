<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name') }}</title>
    <link rel="shortcut icon" href="{{ asset('assets/img/favicon.png') }}" type="image/x-icon" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Jost:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    @vite(['resources/css/admin/app.css', 'resources/js/admin/app.js'])

    @php
        $storageUrl = url(Storage::url('/'));
        $admin = auth('admin')->user();
        $isSuperAdmin = $admin->hasRole('Super Admin');
        $permissions = !$isSuperAdmin ? $admin->getPermissionsViaRoles()->pluck('name') : [];
    @endphp

    <script>
        window.$storageUrl = {{ Js::from($storageUrl) }};
        window.$admin = {
            user: {{ Js::from($admin) }},
            isSuperAdmin: {{ Js::from($isSuperAdmin) }},
            permissions: {{ Js::from($permissions) }},
        };
    </script>
</head>

<body>
    <div id="app"></div>

    <form id="logout__form" action="{{ route('admin.logout') }}" method="post">
        @csrf
        @method('DELETE')
    </form>
</body>

</html>
