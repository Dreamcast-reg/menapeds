<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Closed | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
    </style>
</head>
<body class="text-[#0f172a] min-h-screen flex flex-col justify-between antialiased">

    <!-- Header -->
    <header class="w-full max-w-5xl mx-auto px-6 py-6 flex items-center justify-between border-b border-slate-200/60">
        <span class="font-bold text-lg tracking-tight text-slate-800">
            {{ config('app.name') }}
        </span>
        <span class="text-xs font-semibold uppercase tracking-wider text-rose-600 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-100">
            Closed
        </span>
    </header>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col justify-center items-center px-6 py-12">
        <div class="w-full max-w-md rounded-2xl bg-white border border-slate-200/80 shadow-sm p-8 text-center animate-fade-in">
            
            <!-- Lock Icon -->
            <div class="mx-auto w-16 h-16 rounded-full bg-slate-50 border border-slate-100 flex items-center justify-center mb-6">
                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>

            <!-- Title -->
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 mb-3">
                Registration Closed
            </h1>

            <!-- Message -->
            <p class="text-slate-500 text-sm leading-relaxed mb-6">
                Online registration for this conclave is currently closed. Thank you for your interest!
            </p>

        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full text-center py-6 border-t border-slate-150">
        <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">
            Powered by Dreamcast
        </span>
    </footer>

</body>
</html>
