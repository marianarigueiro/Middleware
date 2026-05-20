<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso Bloqueado</title>

    @vite('resources/css/app.css')
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-lg p-8 border border-slate-200">

        <h1 class="text-3xl font-bold text-slate-800 mb-4">
            Acesso Bloqueado
        </h1>

        <p class="text-slate-600 leading-relaxed mb-6">
            O acesso ao painel está disponível apenas entre
            <span class="font-semibold text-red-600">08:00</span>
            e
            <span class="font-semibold text-red-600">18:00</span>.
        </p>

        <a href="/"
           class="inline-block bg-slate-900 hover:bg-slate-800 text-white px-5 py-3 rounded-xl transition">
            Voltar
        </a>

    </div>

</body>
</html>