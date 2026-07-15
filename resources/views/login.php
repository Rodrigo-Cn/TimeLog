<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TimeLog - Login</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Inter', sans-serif;
        }

        .glass{
            backdrop-filter: blur(18px);
            background: rgba(255,255,255,.10);
            border:1px solid rgba(255,255,255,.15);
        }

        .bg-grid{
            background-image:
            linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px);
            background-size:40px 40px;
        }
    </style>
</head>

<body class="min-h-screen bg-slate-950 overflow-hidden">

    <div class="absolute inset-0 bg-gradient-to-br from-cyan-600 via-blue-900 to-slate-950"></div>
    <div class="absolute inset-0 bg-grid"></div>

    <div class="absolute w-96 h-96 bg-cyan-400/30 rounded-full blur-3xl -top-24 -left-20"></div>
    <div class="absolute w-96 h-96 bg-indigo-500/30 rounded-full blur-3xl bottom-0 right-0"></div>

    <div class="relative flex items-center justify-center min-h-screen px-5">

        <div class="glass w-full max-w-md rounded-3xl shadow-2xl p-8">

            <div class="flex flex-col items-center">

                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-600 flex items-center justify-center shadow-lg shadow-cyan-500/30">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-10 h-10 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">

                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M12 7v5l3 2"></path>

                    </svg>

                </div>

                <h1 class="mt-5 text-4xl font-bold text-white">
                    Time<span class="text-cyan-400">Log</span>
                </h1>

                <p class="text-slate-300 mt-2 text-center">
                    Gerencie seu tempo com eficiência.
                </p>

            </div>

            <form class="mt-10 space-y-6">

                <div>

                    <label class="text-slate-200 text-sm">
                        E-mail
                    </label>

                    <input
                        type="email"
                        placeholder="Digite seu e-mail"
                        class="mt-2 w-full rounded-xl bg-white/10 border border-white/10 text-white placeholder-slate-400 px-4 py-3 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/40">

                </div>

                <div>

                    <div class="flex justify-between mb-2">

                        <label class="text-slate-200 text-sm">
                            Senha
                        </label>

                        <a href="#"
                           class="text-cyan-300 text-sm hover:text-cyan-200 transition">
                            Esqueceu?
                        </a>

                    </div>

                    <div class="relative">

                        <input
                            id="password"
                            type="password"
                            placeholder="Digite sua senha"
                            class="w-full rounded-xl bg-white/10 border border-white/10 text-white placeholder-slate-400 px-4 py-3 pr-12 outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/40">

                        <button
                            type="button"
                            onclick="togglePassword()"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 hover:text-white">

                            👁

                        </button>

                    </div>

                </div>

                <div class="flex items-center justify-between">

                    <label class="flex items-center gap-2 text-sm text-slate-200">

                        <input
                            type="checkbox"
                            class="rounded border-slate-500 text-cyan-500">

                        Lembrar-me

                    </label>

                </div>

                <button
                    class="w-full py-3 rounded-xl bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white font-semibold transition duration-300 shadow-lg shadow-cyan-500/40 hover:scale-[1.02]">

                    Entrar

                </button>

            </form>

            <div class="mt-8 text-center text-slate-300 text-sm">

                Não possui uma conta?

                <a href="#"
                   class="text-cyan-300 hover:text-cyan-200 font-semibold">
                    Criar conta
                </a>

            </div>

        </div>

    </div>

<script>
function togglePassword(){

    const input = document.getElementById("password");

    input.type =
        input.type === "password"
        ? "text"
        : "password";

}
</script>

</body>
</html>