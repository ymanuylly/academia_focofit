```php
<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

// Dados do usuário
$nomeUsuario = $_SESSION['usuario_nome'];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Usuário</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body{
            background:#0f172a;
            color:white;
            display:flex;
        }

        /* MENU LATERAL */
        .sidebar{
            width:250px;
            height:100vh;
            background:#111827;
            padding:20px;
            position:fixed;
        }

        .sidebar h2{
            text-align:center;
            margin-bottom:30px;
            color:#60a5fa;
        }

        .sidebar a{
            display:block;
            padding:15px;
            margin-bottom:10px;
            text-decoration:none;
            color:#e5e7eb;
            border-radius:10px;
            transition:0.3s;
        }

        .sidebar a:hover{
            background:#1e3a8a;
            transform:translateX(5px);
        }

        .logout{
            background:#dc2626;
        }

        .logout:hover{
            background:#b91c1c !important;
        }

        /* CONTEÚDO */
        .main{
            margin-left:250px;
            width:100%;
            padding:30px;
        }

        .topbar{
            background:#1e293b;
            padding:20px;
            border-radius:15px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
            box-shadow:0 5px 15px rgba(0,0,0,0.3);
        }

        .topbar h1{
            font-size:24px;
        }

        .user-box{
            background:#2563eb;
            padding:10px 15px;
            border-radius:10px;
        }

        /* CARDS */
        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(220px,1fr));
            gap:20px;
        }

        .card{
            background:#1e293b;
            padding:25px;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,0.2);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
            background:#334155;
        }

        .card h3{
            margin-bottom:15px;
            color:#60a5fa;
        }

        .card p{
            color:#cbd5e1;
            margin-bottom:20px;
        }

        .card button{
            width:100%;
            padding:12px;
            border:none;
            border-radius:10px;
            background:#2563eb;
            color:white;
            cursor:pointer;
            font-weight:bold;
            transition:0.3s;
        }

        .card button:hover{
            background:#1d4ed8;
        }

        /* TABELA */
        .table-container{
            margin-top:40px;
            background:#1e293b;
            padding:20px;
            border-radius:15px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th,
        table td{
            padding:15px;
            text-align:left;
            border-bottom:1px solid #334155;
        }

        table th{
            color:#60a5fa;
        }

        .status{
            color:#22c55e;
            font-weight:bold;
        }

        @media(max-width:768px){

            .sidebar{
                width:100%;
                height:auto;
                position:relative;
            }

            .main{
                margin-left:0;
            }

            body{
                flex-direction:column;
            }
        }

    </style>
</head>

<body>

    <!-- MENU -->
    <div class="sidebar">
        <h2>🏋️ Painel</h2>

        <a href="index.php">🏠 Dashboard</a>
        <a href="listarUsuario.php">👤 Meu Perfil</a>
        <a href="editar.php">✏️ Editar Usuário</a>
        <a href="cadastroTreinos.php">💪 Novos Treinos</a>
        <a href="editarTreinos.php">📝 Editar Treinos</a>
        <a href="#">📅 Agenda</a>
        <a href="#">📊 Relatórios</a>
        <a href="#">⚙️ Configurações</a>

        <?php if(isset($_SESSION['usuario_admin'])): ?>
            <a href="listarUsuario.php">👥 Gerenciar Usuários</a>
        <?php endif; ?>

        <a href="logout.php" class="logout">🚪 Sair</a>
    </div>

    <!-- CONTEÚDO -->
    <div class="main">

        <!-- TOPO -->
        <div class="topbar">
            <h1>Bem-vindo(a), <?php echo $nomeUsuario; ?> 👋</h1>

            <div class="user-box">
                Usuário Online
            </div>
        </div>

        <!-- CARDS -->
        <div class="cards">

            <div class="card">
                <h3>👤 Perfil</h3>
                <p>Edite suas informações pessoais.</p>
                <button>Editar Perfil</button>
            </div>

            <div class="card">
                <h3>💪 Treinos</h3>
                <p>Visualize e altere seus treinos.</p>
                <button>Gerenciar Treinos</button>
            </div>

            <div class="card">
                <h3>📅 Agenda</h3>
                <p>Confira seus horários e atividades.</p>
                <button>Ver Agenda</button>
            </div>

            <div class="card">
                <h3>⚙️ Configurações</h3>
                <p>Personalize sua conta.</p>
                <button>Acessar</button>
            </div>

        </div>

        <!-- TABELA -->
        <div class="table-container">

            <h2 style="margin-bottom:20px;">📋 Últimos Treinos</h2>

            <table>
                <thead>
                    <tr>
                        <th>Treino</th>
                        <th>Data</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Treino Peito</td>
                        <td>15/05/2026</td>
                        <td class="status">Concluído</td>
                    </tr>

                    <tr>
                        <td>Treino Costas</td>
                        <td>14/05/2026</td>
                        <td class="status">Concluído</td>
                    </tr>

                    <tr>
                        <td>Treino Pernas</td>
                        <td>13/05/2026</td>
                        <td class="status">Concluído</td>
                    </tr>
                </tbody>

            </table>

        </div>

    </div>

</body>
</html>

