<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    @vite('resources/css/app.css')
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center font-sans">

    <div class="bg-white w-full max-w-md p-10 rounded-2xl shadow-lg border border-slate-200 text-center">

        <h1 class="text-3xl font-bold text-slate-900 mb-4">
            Sistema Financeiro
        </h1>

        <p class="text-slate-600 leading-relaxed mb-8">
            Controle de acesso utilizando middleware no Laravel.
        </p>

        <a href="/painel"
           class="inline-block bg-slate-900 hover:bg-slate-800 text-white px-6 py-3 rounded-xl transition">
            Acessar Painel
        </a>

    </div>

</body>
</html>