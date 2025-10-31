<?php
session_start();
require 'conexao.php'; 

$erro = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    // CORREÇÃO CRÍTICA: AGORA SELECIONA 'nivel_acesso' DO BANCO DE DADOS
    $stmt = $conn->prepare("SELECT id, nome, senha, nivel_acesso FROM usuarios WHERE email = ?");
    
    if (!$stmt) {
        $erro = "Erro na preparação do SQL: A coluna 'nivel_acesso' pode não existir.";
    } else {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $usuario = $resultado->fetch_assoc();

            if (password_verify($senha, $usuario['senha'])) {
                
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                // PASSO ESSENCIAL: Armazena o nível na sessão
                $_SESSION['nivel_acesso'] = $usuario['nivel_acesso']; 

                // LÓGICA DE REDIRECIONAMENTO CONDICIONAL
                if ($usuario['nivel_acesso'] == 1) {
                    header("Location: dashboard.php"); // Admin
                } else {
                    header("Location: index.php"); // Cliente
                }
                exit;
                
            } else {
                $erro = "❌ Senha incorreta.";
            }
        } else {
            $erro = "⚠️ Usuário não encontrado.";
        }
        $stmt->close();
    }
}

// Variáveis de estado do usuário (necessárias para o cabeçalho)
$is_admin = isset($_SESSION['nivel_acesso']) && $_SESSION['nivel_acesso'] == 1;
$is_logged_in = isset($_SESSION['usuario_id']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Cafeteria Expresso ☕</title>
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
        /* O restante do estilo customizado foi substituído por classes Tailwind */
    </style>
</head>
<body class="bg-stone-50 text-gray-800 font-sans min-h-screen flex flex-col">
    
    <!-- CABEÇALHO PADRÃO -->
    <header class="bg-white shadow-lg sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-6">
            
            <!-- 1. ROW PRINCIPAL: LOGO & BOTÕES DE AÇÃO (Login/Carrinho) -->
            <div class="py-4 flex justify-between items-center">
                <h1 class="text-3xl font-extrabold text-[var(--cor-primaria)]">
                    ☕ Cafeteria <span class="text-red-600">Expresso</span>
                </h1>
                
                <!-- BOTÕES DE USUÁRIO / ADMIN -->
                <div class="flex gap-3 items-center">
                    <?php if ($is_logged_in): ?>
                        
                        <?php if ($is_admin): ?>
                            <a href="dashboard.php" class="bg-[var(--cor-primaria)] text-white px-4 py-2 rounded-lg font-semibold hover:bg-[var(--cor-hover)] transition shadow-md">Painel Admin</a>
                            <a href="logout.php" class="border border-gray-400 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">Sair</a>
                        <?php else: ?>
                            <a href="carrinho.php" class="border border-[var(--cor-primaria)] text-[var(--cor-primaria)] px-4 py-2 rounded-lg font-semibold hover:bg-[var(--cor-primaria)] hover:text-white transition shadow-sm">
                                🛒 Carrinho
                            </a>
                            <a href="logout.php" class="border border-gray-400 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-100 transition">Sair</a>
                        <?php endif; ?>
                        
                    <?php else: ?>
                        <!-- No login page, we only show the option to register if not logged in -->
                        <a href="cadastro.php" class="bg-red-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-700 transition shadow-lg">Cadastrar</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 2. ROW DE NAVEGAÇÃO PRINCIPAL -->
            <nav class="hidden md:flex space-x-8 text-lg font-medium text-gray-700 border-t border-gray-100">
                <a href="index.php" class="nav-link py-3 hover:text-red-600 transition">Início</a>
                <a href="index.php#produtos" class="nav-link py-3 hover:text-red-600 transition">Produtos</a>
                <a href="sobre.php" class="nav-link py-3 hover:text-red-600 transition">Sobre</a>
                <!-- O link de Login é omitido ou desativado pois já estamos na página -->
            </nav>
        </div>
    </header>
    <!-- FIM DO CABEÇALHO PADRÃO -->

    <!-- CONTEÚDO PRINCIPAL (Centraliza o Formulário) -->
    <main class="flex-grow flex justify-center items-center py-16">
        <form method="POST" class="bg-white p-8 rounded-xl shadow-2xl w-full max-w-sm border border-gray-100">
            <!-- Título do Formulário -->
            <h2 class="text-2xl font-bold text-[var(--cor-primaria)] text-center mb-6">Acesse sua Conta</h2> 

            <?php if (!empty($erro)): ?>
                <p class="text-red-500 text-sm text-center mb-4 p-2 bg-red-50 rounded-lg border border-red-200"><?= $erro ?></p>
            <?php endif; ?>
            
            <input type="email" name="email" placeholder="Email" required 
                   class="w-full mb-4 p-3 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 transition">
            
            <input type="password" name="senha" placeholder="Senha" required 
                   class="w-full mb-6 p-3 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 transition">
            
            <button type="submit" 
                    class="w-full bg-[var(--cor-primaria)] text-white p-3 rounded-lg font-semibold hover:bg-[var(--cor-hover)] transition shadow-md">
                Entrar
            </button>
            
            <a href="cadastro.php" class="text-red-600 text-sm text-center block mt-4 hover:underline transition">
                Não tem conta? Cadastre-se
            </a> 
        </form>
    </main>
    <!-- FIM DO CONTEÚDO PRINCIPAL -->
    
    <!-- FOOTER -->
    <footer class="bg-gray-900 text-gray-300 text-center py-6">
        © 2025 Cafeteria Expresso. Todos os direitos reservados.
    </footer>

</body>
</html>
