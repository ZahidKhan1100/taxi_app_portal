<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Launching Soon</title>
    @vite('resources/css/app.css')
</head>
<body class="flex items-center justify-center h-screen bg-gray-100">
    <div class="text-center">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-24 mx-auto mb-6">
        <h1 class="mb-4 text-4xl font-bold text-gray-800">🚀 We’re Launching Soon!</h1>
        <p class="mb-6 text-lg text-gray-600">
            Our taxi app is under construction. Stay tuned for updates!
        </p>
        <p class="text-sm text-gray-500">© {{ date('Y') }} Trceless App. All rights reserved.</p>
    </div>
</body>
</html>
