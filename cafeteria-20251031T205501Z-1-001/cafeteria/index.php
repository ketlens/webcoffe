<?php
session_start(); // Início da sessão
require 'conexao.php'; // Inclui o arquivo de conexão

// Variáveis de estado do usuário
$is_admin = isset($_SESSION['nivel_acesso']) && $_SESSION['nivel_acesso'] == 1;
$is_logged_in = isset($_SESSION['usuario_id']);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cafeteria Expresso ☕</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            /* Marrom Café Escuro */
            --cor-primaria: #4A2C2A; 
            /* Marrom um pouco mais claro para hover */
            --cor-hover: #5d3835;
        }
        .nav-link:hover {
            color: #dc2626; /* Cor vermelha para hover */
        }
    </style>
</head>
<body class="bg-stone-50 text-gray-800 font-sans">
    
    <header class="bg-white shadow-lg sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-6">
            
            <!-- 1. ROW PRINCIPAL: LOGO & BOTÕES DE AÇÃO (Login/Carrinho) -->
            <div class="py-4 flex justify-between items-center">
                <h1 class="text-3xl font-extrabold text-[var(--cor-primaria)]">
                    ☕ Café & <span class="text-red-600">Aroma</span>
                </h1>
                
                <!-- BOTÕES DE USUÁRIO / ADMIN -->
                <div class="flex gap-3 items-center">
                    <?php if ($is_logged_in): ?>
                        
                        <?php if ($is_admin): ?>
                            <a href="dashboard.php" class="bg-[var(--cor-primaria)] text-white px-4 py-2 rounded-lg font-semibold hover:bg-[var(--cor-hover)] transition shadow-md">Painel Admin</a>
                        <?php else: ?>
                            <a href="carrinho.php" class="border border-[var(--cor-primaria)] text-[var(--cor-primaria)] px-4 py-2 rounded-lg font-semibold hover:bg-[var(--cor-primaria)] hover:text-white transition shadow-sm">
                                🛒 Carrinho
                            </a>
                        <?php endif; ?>
                        
                        <a href="logout.php" class="border border-gray-400 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">Sair</a>
                        
                    <?php else: ?>
                        <a href="login.php" class="bg-[var(--cor-primaria)] text-white px-4 py-2 rounded-lg font-semibold hover:bg-[var(--cor-hover)] transition shadow-lg">Entrar / Cadastrar</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 2. ROW DE NAVEGAÇÃO PRINCIPAL (Visível apenas em desktop) -->
            <nav class="hidden md:flex space-x-8 text-lg font-medium text-gray-700 border-t border-gray-100">
                <!-- Links Solicitados -->
                <a href="index.php" class="nav-link py-3 text-red-600 border-b-2 border-red-600">Início</a>
                <a href="#produtos" class="nav-link py-3 hover:text-red-600 transition">Produtos</a>
                <a href="sobre.php" class="nav-link py-3 hover:text-red-600 transition">Sobre</a>
            </nav>
            
            <!-- Adicione um botão de menu (hamburguer) e um menu lateral para mobile se for necessário -->
            
        </div>
    </header>

    <!-- BANNER HERO -->
    <section class="bg-[var(--cor-primaria)] text-white py-20 text-center shadow-xl">
        <h2 class="text-5xl font-extrabold mb-4 tracking-tight">O sabor do café que desperta momentos </h2>
        <p class="text-xl opacity-90 mb-8">Conheça nossa seleção especial de cafés, doces e quitutes fresquinhos, com entrega rápida.</p>
        <a href="#produtos" class="bg-red-600 text-white px-8 py-3 rounded-full font-bold shadow-lg hover:bg-red-700 transition transform hover:scale-105">
            Explorar Menu Completo
        </a>
    </section>

    <!-- SEÇÃO DE PRODUTOS -->
    <main id="produtos" class="max-w-7xl mx-auto px-6 py-16">
        <h2 class="text-4xl font-bold text-center mb-12 text-[var(--cor-primaria)]">Nossos Produtos em Destaque</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            // Conexão e query (garantindo que $conn está definido em conexao.php)
            if (isset($conn)) {
                $produtos = $conn->query("SELECT * FROM produtos LIMIT 6"); // Limitar para um visual melhor
                while ($p = $produtos->fetch_assoc()):
                ?>
                <div class="bg-white rounded-xl shadow-xl overflow-hidden p-6 border border-gray-100 hover:shadow-2xl hover:scale-[1.02] transition duration-300">
                    <img src="<?= htmlspecialchars($p['imagem']) ?>" alt="<?= htmlspecialchars($p['nome']) ?>" class="rounded-lg w-full h-52 object-cover mb-4 shadow-md">
                    <h3 class="text-2xl font-bold text-gray-900 mb-1"><?= htmlspecialchars($p['nome']) ?></h3>
                    <p class="text-sm text-gray-600 h-10 overflow-hidden"><?= htmlspecialchars($p['descricao']) ?></p>
                    
                    <div class="flex justify-between items-center mt-4">
                        <p class="font-extrabold text-3xl text-red-600">R$ <?= number_format($p['preco'], 2, ',', '.') ?></p>
                        
                        <?php if ($is_logged_in && !$is_admin): ?>
                            <form action="adicionar_carrinho.php" method="POST" class="flex gap-2 items-center">
                                <input type="hidden" name="produto_id" value="<?= $p['id'] ?>">
                                <input type="number" name="quantidade" value="1" min="1" class="w-14 border border-gray-300 p-2 rounded-lg text-center font-medium">
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 transition shadow-md">
                                    Pedir
                                </button>
                            </form>
                        <?php elseif (!$is_logged_in): ?>
                            <a href="login.php" class="text-center text-sm bg-gray-300 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-400 transition">
                                Login para pedir
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile;
            } else {
                echo "<p class='text-center col-span-full text-red-500'>Erro: A conexão com o banco de dados não está disponível.</p>";
            }
            ?>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-gray-300 text-center py-8 mt-16">
        <div class="max-w-7xl mx-auto px-6">
            <p>© 2025 Café & aroma. Todos os direitos reservados.</p>
            <p class="text-sm mt-1">Desenvolvido com paixão pelo café.</p>
        </div>
    </footer>
</body>
</html>
