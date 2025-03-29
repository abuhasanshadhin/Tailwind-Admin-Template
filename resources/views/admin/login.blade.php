<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ARC iGaming</title>
    <link rel="shortcut icon" href="{{ asset('assets/img/favicon.png') }}" type="image/x-icon" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Jost:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    @vite(['resources/css/admin/app.css'])
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-7xl p-6">
        <div class="order-last sm:order-none flex items-center justify-center">
            <img src="{{ asset('assets/img/showcase-right-logo.png') }}" />
        </div>

        <div class="flex items-center justify-center">
            <form action="{{ route('admin.login') }}" method="POST"
                class="w-full max-w-md p-6 bg-white rounded-lg shadow">
                @csrf
                <div class="space-y-5">
                    <div class="flex flex-col items-center mb-6">
                        <img src="{{ asset('assets/img/arc-logo.png') }}" class="h-20 w-15" />
                        <div class="text-3xl font-semibold text-gray-800 dark:text-white">
                            ARC iGaming
                        </div>
                        <div class="text-lg text-gray-800 dark:text-white">
                            Welcome to ARC iGaming Admin Panel
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Email Address <span class="text-error-500">*</span>
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-none focus:ring focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800"
                            placeholder="Enter your email address">
                        @error('email')
                            <p class="mt-1.5 text-xs text-error-500"> {{ $message }} </p>
                        @enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
                            Password <span class="text-error-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="password" placeholder="Password"
                                class="dark:bg-dark-900 h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pl-4 pr-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:outline-none focus:ring focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-800">
                            <span onclick="togglePassword()"
                                class="absolute z-30 text-gray-500 -translate-y-1/2 cursor-pointer right-4 top-1/2 dark:text-gray-400">
                                <img id="password-icon" src="{{ asset('img/eye-password-hide.svg') }}"
                                    alt="eye icon" width="20" height="20">
                            </span>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-error-500"> {{ $message }} </p>
                        @enderror
                    </div>
                    <div>
                        <button
                            type="submit"
                            class="text-center w-full px-4 py-3 text-sm font-medium text-white transition rounded-lg bg-gray-600 hover:bg-gray-700 cursor-pointer">
                            Sign in
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            var passwordEl = document.getElementById("password");
            var passwordIconEl = document.getElementById("password-icon");

            if (passwordEl.type === "password") {
                passwordEl.type = "text";
                passwordIconEl.src = "{{ asset('img/eye-password-show.svg') }}";
            } else {
                passwordEl.type = "password";
                passwordIconEl.src = "{{ asset('img/eye-password-hide.svg') }}";
            }
        }
    </script>
</body>

</html>
