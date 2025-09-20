<?php
require_once 'conexao.php';
if (!defined('IMAGES_DIR')) define('IMAGES_DIR', __DIR__ . '/imagens/');
if (!defined('IMAGES_URL')) define('IMAGES_URL', 'imagens/');

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$sql = "SELECT * FROM carros WHERE Id = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "<h2 style='color: white; text-align:center; font-family: Montserrat;'>Carro não encontrado!</h2>";
    exit;
}

$carro = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Carro</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }
        body {
            background-color: #1a1d24;
            color: #f0f2f5;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 1200px;
            margin: 40px auto;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
            padding: 40px;
            overflow: hidden;
            border: none;
            position: relative;
            z-index: 1;
            animation: fadeIn 0.6s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            font-family: 'Playfair Display', serif;
            font-size: 2.2em;
            font-weight: 600;
            letter-spacing: 0.5px;
            position: relative;
        }
        h1:after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #2c3e50, #1a252f);
            border-radius: 2px;
        }
        .conteudo-principal {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: start;
        }
        .detalhes-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .detalhe {
            margin-bottom: 15px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            min-height: 100px;
        }
        .detalhe-grande {
            grid-column: span 2;
        }
        .detalhe strong {
            display: block;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 0.95em;
            letter-spacing: 0.3px;
        }
        .detalhe span {
            color: #333;
            font-size: 1.1em;
            line-height: 1.5;
        }
        .preco {
            color: #27ae60;
            font-weight: 600;
            font-size: 1.3em;
        }
        .imagem-container {
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .imagem-container img {
            width: 100%;
            max-height: 400px;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            margin-bottom: 20px;
        }
        .imagem-container img:hover {
            transform: scale(1.02);
        }
        .sem-imagem {
            width: 100%;
            height: 300px;
            background-color: #ecf0f1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            color: #7f8c8d;
            font-size: 0.9em;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .btn-voltar {
            display: inline-block;
            background-color: #2c3e50;
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1.1em;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            text-decoration: none;
            text-align: center;
            font-weight: 500;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-top: 30px;
        }
        .btn-voltar:hover {
            background-color: #1a252f;
            transform: translateY(-3px);
            box-shadow: 0 7px 14px rgba(44, 62, 80, 0.25);
        }
        .detalhes-extras {
            background-color: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            margin-top: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            grid-column: span 2;
        }
        .detalhes-extras strong {
            display: block;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1.1em;
        }
        .detalhes-extras p {
            color: #333;
            line-height: 1.6;
            white-space: pre-line;
            font-size: 1.05em;
        }
        .acoes-container {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        .btn-acao {
            flex: 1;
            text-align: center;
            padding: 12px;
            border-radius: 6px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .btn-editar {
            background-color: #2c3e50;
            color: white;
        }
        .btn-editar:hover {
            background-color: #1a252f;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(44, 62, 80, 0.2);
        }
        .btn-excluir {
            background-color: #5c6b7c;
            color: white;
        }
        .btn-excluir:hover {
            background-color: #3a4756;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(92, 107, 124, 0.2);
        }
        @media (max-width: 992px) {
            .conteudo-principal {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            .detalhes-container {
                grid-template-columns: 1fr;
            }
            .detalhe-grande {
                grid-column: span 1;
            }
            .detalhes-extras {
                grid-column: span 1;
            }
        }
        @media (max-width: 768px) {
            .container {
                padding: 25px;
                margin: 20px auto;
            }
            h1 {
                font-size: 1.8em;
            }
            .acoes-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Detalhes do Carro</h1>
        
        <div class="conteudo-principal">
            <div class="detalhes-container">
                <div class="detalhe">
                    <strong>Modelo</strong>
                    <span><?= htmlspecialchars($carro['Modelo']) ?></span>
                </div>
                
                <div class="detalhe">
                    <strong>Marca</strong>
                    <span><?= htmlspecialchars($carro['Marca']) ?></span>
                </div>
                
                <div class="detalhe">
                    <strong>Ano</strong>
                    <span><?= htmlspecialchars($carro['Ano']) ?></span>
                </div>
                
                <div class="detalhe">
                    <strong>Preço</strong>
                    <span class="preco">R$ <?= number_format((float)$carro['Preco'], 2, ',', '.') ?></span>
                </div>
                
                <div class="detalhe detalhe-grande">
                    <strong>Cadastrado em</strong>
                    <span><?= date('d/m/Y H:i', strtotime($carro['DataCad'])) ?></span>
                </div>

                <?php if (!empty($carro['Detalhes'])): ?>
                <div class="detalhes-extras">
                    <strong>Informações Adicionais</strong>
                    <p><?= nl2br(htmlspecialchars($carro['Detalhes'])) ?></p>
                </div>
                <?php endif; ?>
            </div>

            <div class="imagem-container">
                <?php if (!empty($carro['Foto']) && file_exists(IMAGES_DIR . $carro['Foto'])): ?>
                    <img src="<?= IMAGES_URL . htmlspecialchars($carro['Foto']) ?>" alt="<?= htmlspecialchars($carro['Modelo']) ?>">
                <?php else: ?>
                    <div class="sem-imagem">Imagem não disponível</div>
                <?php endif; ?>
                
                <div class="acoes-container">
                    <a href="editar.php?id=<?= $carro['Id'] ?>" class="btn-acao btn-editar"> Editar</a>
                    <a href="excluir.php?id=<?= $carro['Id'] ?>" class="btn-acao btn-excluir" onclick="return confirm('Tem certeza que deseja excluir este carro?')">Excluir</a>
                </div>
            </div>
        </div>

        <div style="text-align: center;">
            <a href="mostrar.php" class="btn-voltar">← Voltar para a lista</a>
        </div>
    </div>
</body>
</html>