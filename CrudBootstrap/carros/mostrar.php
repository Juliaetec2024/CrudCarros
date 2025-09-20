<?php
if (!defined('BASEURL')) {
    define('BASEURL', 'http://localhost/crudbootstrap/');
}

$header_path = $_SERVER['DOCUMENT_ROOT'] . '/crudbootstrap/header.php';

require_once 'conexao.php';

if (!defined('IMAGES_DIR')) define('IMAGES_DIR', __DIR__ . '/imagens/');
if (!defined('IMAGES_URL')) define('IMAGES_URL', 'imagens/');

function encontrarImagem($nomeArquivo) {
    if (empty($nomeArquivo)) return false;
    $nomeBase = pathinfo($nomeArquivo, PATHINFO_FILENAME);
    $nomeBase = preg_replace('/[^a-z0-9]/i', '_', $nomeBase);
    $extensoes = ['jpg', 'jpeg', 'png', 'gif'];
    foreach ($extensoes as $ext) {
        $caminho = IMAGES_DIR . $nomeBase . '.' . $ext;
        if (file_exists($caminho)) {
            return IMAGES_URL . $nomeBase . '.' . $ext;
        }
    }
    return false;
}

$filtroSQL = "SELECT * FROM carros";
$filtros = [];

if (!empty($_GET['filtro_id'])) {
    $id = intval($_GET['filtro_id']);
    $filtros[] = "Id = $id";
}
if (!empty($_GET['filtro_modelo'])) {
    $modelo = $conexao->real_escape_string($_GET['filtro_modelo']);
    $filtros[] = "Modelo LIKE '%$modelo%'";
}
if (!empty($_GET['filtro_data'])) {
    $data = DateTime::createFromFormat('Y-m-d', $_GET['filtro_data']);
    if ($data) {
        $dataFormatada = $data->format('Y-m-d');
        $filtros[] = "DATE(DataCad) = '$dataFormatada'";
    }
}
if (!empty($_GET['filtro_preco_min'])) {
    $precoMin = floatval(str_replace(',', '.', str_replace('.', '', $_GET['filtro_preco_min'])));
    $filtros[] = "Preco >= $precoMin";
}
if (!empty($_GET['filtro_preco_max'])) {
    $precoMax = floatval(str_replace(',', '.', str_replace('.', '', $_GET['filtro_preco_max'])));
    $filtros[] = "Preco <= $precoMax";
}

if (!empty($filtros)) {
    $filtroSQL .= " WHERE " . implode(" AND ", $filtros);
}

$order = $_GET['ordem'] ?? '';
switch ($order) {
    case 'id_asc':
        $filtroSQL .= " ORDER BY Id ASC";
        break;
    case 'modelo_asc':
        $filtroSQL .= " ORDER BY Modelo ASC";
        break;
    case 'modelo_desc':
        $filtroSQL .= " ORDER BY Modelo DESC";
        break;
    case 'data_asc':
        $filtroSQL .= " ORDER BY DataCad ASC";
        break;
    case 'data_desc':
    default:
        $filtroSQL .= " ORDER BY DataCad DESC";
        break;
}

$resultado = $conexao->query($filtroSQL);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tabela de Carros | Sistema Automotivo</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASEURL; ?>css/bootstrap/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #132231ff;
            --light: #ecf0f1;
            --dark: #1a252f;
            --success: #2ecc71;
            --warning: #f39c12;
            --danger: #e74c3c;
            --text: #2c3e50;
            --text-light: #7f8c8d;
            --shadow: 0 10px 30px rgba(0,0,0,0.15);
            --transition: all 0.3s ease;
            --azul-escuro: #2c3e50;
            --azul-medio: #1c4670ff;
            --azul-claro: #e3f2fd;
            --cinza-escuro: #2d3748;
            --cinza-medio: #4a5568;
            --cinza-claro: #f8f9fa;
            --borda-arredondada: 10px;
        }
        
        * {
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }
        
        body {
            background: #f8f9fa;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            color: var(--cinza-escuro);
            position: relative;
            overflow-x: hidden;
        }
        
        .page-container {
            padding-top: 100px;
            padding-bottom: 40px;
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--azul-escuro), var(--cinza-escuro));
            color: white;
            padding: 25px;
            border-radius: var(--borda-arredondada);
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .page-title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .page-subtitle {
            font-size: 16px;
            opacity: 0.8;
            margin-bottom: 0;
        }
        
        .container-custom {
            max-width: 1400px;
            width: 95%;
            margin: 0 auto;
        }
        
        .card-custom {
            border: none;
            border-radius: var(--borda-arredondada);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            overflow: hidden;
        }
        
        .card-header-custom {
            background: linear-gradient(to right, #f8f9fa, #e9ecef);
            border-bottom: 1px solid rgba(0,0,0,.08);
            padding: 20px 30px;
            border-top-left-radius: var(--borda-arredondada) !important;
            border-top-right-radius: var(--borda-arredondada) !important;
            font-weight: 600;
            color: var(--cinza-escuro);
        }
        
        .card-body-custom {
            padding: 30px;
        }
        
        .filtro-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
            background-color: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .filtro-group {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 200px;
        }
        
        .filtro-label {
            font-size: 0.9em;
            color: var(--cinza-escuro);
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .filtro-container input,
        .filtro-container select {
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            background: white;
            color: var(--cinza-escuro);
            font-size: 1rem;
            transition: var(--transition);
        }
        
        .filtro-container input:focus,
        .filtro-container select:focus {
            outline: none;
            border-color: var(--azul-medio);
            box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.2);
        }
        
        .filtro-container input::placeholder {
            color: #6c757d;
        }
        
        .filtro-container input[name="filtro_preco_min"],
        .filtro-container input[name="filtro_preco_max"] {
            font-family: 'Montserrat', sans-serif;
            font-weight: normal;
            color: var(--cinza-escuro);
        }
        
        .filtro-container input[name="filtro_preco_min"]::placeholder,
        .filtro-container input[name="filtro_preco_max"]::placeholder {
            font-family: 'Montserrat', sans-serif;
            font-weight: normal;
            color: #6c757d;
        }
        
        .btn-buscar {
            background-color: var(--azul-medio);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: var(--transition);
            font-weight: 600;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            align-self: flex-end;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-buscar:hover {
            background-color: var(--azul-escuro);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }
        
        .btn-incluir {
            background-color: var(--azul-medio);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 1rem;
            margin-bottom: 25px;
            font-weight: 600;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .btn-incluir:hover {
            background-color: var(--azul-escuro);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
            text-decoration: none;
        }
        
        .carros-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border-radius: 8px;
        }
        
        .carros-table th {
            background: linear-gradient(135deg, var(--azul-escuro) 0%, var(--cinza-escuro) 100%);
            color: white;
            padding: 18px;
            text-align: left;
            font-weight: 500;
            letter-spacing: 0.5px;
            font-size: 0.95em;
        }
        
        .carros-table th:first-child {
            border-top-left-radius: 8px;
        }
        
        .carros-table th:last-child {
            border-top-right-radius: 8px;
        }
        
        .carros-table td {
            padding: 18px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            vertical-align: middle;
            color: var(--cinza-escuro);
        }
        
        .carros-table tr:nth-child(even) {
            background-color: #fafafa;
        }
        
        .carros-table tr:hover {
            background-color: #f5f7fa;
            transform: scale(1.002);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }
        
        .carros-table img {
            border-radius: 6px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.1);
            width: 180px;
            height: auto;
            object-fit: cover;
        }
        
        .carros-table img:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }
        
        .data-cadastro {
            white-space: nowrap;
            color: var(--cinza-medio);
            font-size: 0.9em;
        }
        
        .modelo {
            font-weight: 600;
            color: var(--azul-medio);
            font-size: 1.1em;
        }
        
        .marca {
            font-weight: 500;
            color: var(--azul-escuro);
            font-size: 1.05em;
        }
        
        .ano {
            font-weight: 500;
            color: var(--cinza-medio);
            font-size: 1.05em;
        }
        
        .id {
            color: var(--text-light);
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
        }
        
        .preco {
            font-weight: 600;
            color: var(--success);
            font-size: 1em;
        }
        
        .btn-editar {
            background-color: var(--azul-medio);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9em;
            font-weight: 500;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-right: 8px;
        }
        
        .btn-editar:hover {
            background-color: var(--azul-escuro);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            color: white;
            text-decoration: none;
        }
        
        .btn-excluir {
            background-color: #5c6b7c;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9em;
            font-weight: 500;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .btn-excluir:hover {
            background-color: #3a4756;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            color: white;
            text-decoration: none;
        }
        
        .btn-detalhes {
            background-color: #456585ff;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9em;
            font-weight: 500;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-left: 8px;
        }
        
        .btn-detalhes:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            color: white;
            text-decoration: none;
        }
        
        .no-image {
            width: 180px;
            height: 120px;
            background-color: var(--cinza-claro);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            color: var(--text-light);
            font-size: 0.9em;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .mensagem-vazia {
            text-align: center;
            padding: 40px;
            color: var(--text-light);
            font-size: 1.1em;
        }
        
        .actions-container {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .navbar-custom {
            background-color: #1c3856ff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0.8rem 1rem;
        }
        
        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: white !important;
            font-weight: 500;
        }
        
        .navbar-custom .nav-link:hover {
            color: #e3f2fd !important;
        }
        
        .navbar-custom .dropdown-menu {
            background-color: white;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        
        .navbar-custom .dropdown-item {
            color: #0a1929;
            transition: all 0.2s;
        }
        
        .navbar-custom .dropdown-item:hover {
            background-color: #e3f2fd;
            color: #1976d2;
        }
        
        .fixed-top {
            position: fixed;
            top: 0;
            right: 0;
            left: 0;
            z-index: 1030;
        }
        
        @media (max-width: 1200px) {
            .filtro-container {
                gap: 12px;
            }
            .filtro-container input,
            .filtro-container select {
                min-width: 180px;
                padding: 12px 15px;
            }
        }
        
        @media (max-width: 992px) {
            .container-custom {
                width: 98%;
            }
            
            .card-body-custom {
                padding: 20px;
            }
            
            .carros-table {
                display: block;
                overflow-x: auto;
            }
            
            .carros-table img {
                width: 140px;
            }
            
            .no-image {
                width: 140px;
                height: 100px;
            }
            
            .filtro-container {
                padding: 20px;
            }
            
            .page-container {
                padding-top: 90px;
            }
        }
        
        @media (max-width: 768px) {
            .page-title {
                font-size: 24px;
            }
            
            .carros-table th, 
            .carros-table td {
                padding: 12px;
                font-size: 0.9em;
            }
            
            .carros-table img {
                width: 100px;
            }
            
            .no-image {
                width: 100px;
                height: 80px;
                font-size: 0.8em;
            }
            
            .btn-editar,
            .btn-excluir,
            .btn-detalhes {
                padding: 8px 12px;
                font-size: 0.8em;
            }
            
            .btn-incluir {
                padding: 12px 20px;
                font-size: 1em;
            }
            
            .filtro-container {
                flex-direction: column;
                gap: 15px;
            }
            
            .filtro-container input,
            .filtro-container select {
                width: 100%;
                min-width: auto;
            }
            
            .btn-buscar {
                width: 100%;
                align-self: center;
            }
            
            .actions-container {
                flex-direction: column;
                gap: 5px;
            }
            
            .btn-editar,
            .btn-excluir,
            .btn-detalhes {
                margin: 2px 0;
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <?php 
    
    if (file_exists($header_path)) {
        include($header_path);
    } else {
        
        echo '
        <nav class="navbar navbar-expand-md navbar-custom fixed-top">
            <div class="container">
                <a class="navbar-brand" href="' . BASEURL . 'index.php">
                    <i class="fa-solid fa-house me-2"></i> CRUD 
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                               <i class="fa-solid fa-users me-1"></i> Clientes
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="' . BASEURL . 'customers">
                                        <i class="fa-solid fa-users me-1"></i> Gerenciar Clientes
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="' . BASEURL . 'customers/add.php">
                                        <i class="fa-solid fa-user-plus me-1"></i> Novo Cliente
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                               <i class="fa-solid fa-car me-1"></i> Carros
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="' . BASEURL . 'carros/mostrar.php">
                                        <i class="fa-solid fa-list me-1"></i> Gerenciar Carros
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="' . BASEURL . 'carros/incluir.php">
                                        <i class="fa-solid fa-car-side me-1"></i> Novo Carro
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>';
    }
    ?>
    
    <div class="container-custom page-container">
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="page-title"><i class="fas fa-car me-2"></i>Gerenciar Carros</h1>
                    <p class="page-subtitle">Visualize e gerencie todos os veículos cadastrados</p>
                </div>
            </div>
        </div>
        
        <div class="card card-custom">
            <div class="card-header card-header-custom">
                <h6 class="m-0"><i class="fas fa-list me-2"></i>Lista de Carros Cadastrados</h6>
            </div>
            <div class="card-body card-body-custom">
                <a href="incluir.php" class="btn-incluir">
                    <i class="fas fa-plus-circle"></i> Adicionar Novo Carro
                </a>
                
                <form method="GET" class="filtro-container" id="formBusca">
                    <div class="filtro-group">
                        <label class="filtro-label">Buscar por ID</label>
                        <input type="number" name="filtro_id" placeholder="Ex: 123" value="<?= htmlspecialchars($_GET['filtro_id'] ?? '') ?>" />
                    </div>
                    
                    <div class="filtro-group">
                        <label class="filtro-label">Buscar por Modelo</label>
                        <input type="text" name="filtro_modelo" placeholder="Ex: Gol, Civic" value="<?= htmlspecialchars($_GET['filtro_modelo'] ?? '') ?>" />
                    </div>
                    
                    <div class="filtro-group">
                        <label class="filtro-label">Data de Cadastro</label>
                        <input type="date" name="filtro_data" value="<?= htmlspecialchars($_GET['filtro_data'] ?? '') ?>" />
                    </div>
                    
                    <div class="filtro-group">
                        <label class="filtro-label">Preço Mínimo</label>
                        <input type="text" name="filtro_preco_min" placeholder="Ex: 15.000,00" value="<?= htmlspecialchars($_GET['filtro_preco_min'] ?? '') ?>" 
                               oninput="this.value = this.value.replace(/[^0-9,]/g, '').replace(/(,.*),/g, '$1');" />
                    </div>
                    
                    <div class="filtro-group">
                        <label class="filtro-label">Preço Máximo</label>
                        <input type="text" name="filtro_preco_max" placeholder="Ex: 50.000,00" value="<?= htmlspecialchars($_GET['filtro_preco_max'] ?? '') ?>" 
                               oninput="this.value = this.value.replace(/[^0-9,]/g, '').replace(/(,.*),/g, '$1');" />
                    </div>
                    
                    <div class="filtro-group">
                        <label class="filtro-label">Ordenar por</label>
                        <select name="ordem">
                            <option value="">Selecione...</option>
                            <option value="id_asc" <?= ($_GET['ordem'] ?? '') === 'id_asc' ? 'selected' : '' ?>>ID (Crescente)</option>
                            <option value="modelo_asc" <?= ($_GET['ordem'] ?? '') === 'modelo_asc' ? 'selected' : '' ?>>Modelo (A-Z)</option>
                            <option value="modelo_desc" <?= ($_GET['ordem'] ?? '') === 'modelo_desc' ? 'selected' : '' ?>>Modelo (Z-A)</option>
                            <option value="data_desc" <?= ($_GET['ordem'] ?? '') === 'data_desc' ? 'selected' : '' ?>>Mais Recentes</option>
                            <option value="data_asc" <?= ($_GET['ordem'] ?? '') === 'data_asc' ? 'selected' : '' ?>>Mais Antigos</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn-buscar">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                </form>

                <table class="carros-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Foto</th>
                            <th>Modelo</th>
                            <th>Marca</th>
                            <th>Ano</th>
                            <th>Preço</th>
                            <th>Cadastro</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultado && $resultado->num_rows > 0): ?>
                            <?php while ($carro = $resultado->fetch_assoc()): ?>
                                <tr>
                                    <td class="id"><?= $carro['Id'] ?></td>
                                    <td>
                                        <?php 
                                            $imagemUrl = encontrarImagem($carro['Foto']); 
                                            if ($imagemUrl): 
                                        ?>
                                            <img src="<?= $imagemUrl ?>" alt="Foto do carro <?= htmlspecialchars($carro['Modelo']) ?>" />
                                        <?php else: ?>
                                            <div class="no-image">Sem imagem</div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="modelo"><?= htmlspecialchars($carro['Modelo']) ?></td>
                                    <td class="marca"><?= htmlspecialchars($carro['Marca']) ?></td>
                                    <td class="ano"><?= htmlspecialchars($carro['Ano']) ?></td>
                                    <td class="preco">R$ <?= number_format($carro['Preco'], 2, ',', '.') ?></td>
                                    <td class="data-cadastro"><?= date('d/m/Y', strtotime($carro['DataCad'])) ?></td>
                                    <td>
                                        <div class="actions-container">
                                            <a href="editar.php?id=<?= $carro['Id'] ?>" class="btn-editar">
                                                <i class="fas fa-edit"></i> Editar
                                            </a>
                                            <a href="excluir.php?id=<?= $carro['Id'] ?>" class="btn-excluir" onclick="return confirm('Tem certeza que deseja excluir este carro?')">
                                                <i class="fas fa-trash"></i> Excluir
                                            </a>
                                            <a href="detalhes.php?id=<?= $carro['Id'] ?>" class="btn-detalhes">
                                                <i class="fas fa-eye"></i> Detalhes
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="mensagem-vazia">
                                    <i class="fas fa-car" style="font-size: 3em; margin-bottom: 15px; opacity: 0.5;"></i>
                                    <br>
                                    Nenhum carro encontrado.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="<?php echo BASEURL; ?>js/bootstrap/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const precoMinInput = document.querySelector('input[name="filtro_preco_min"]');
            const precoMaxInput = document.querySelector('input[name="filtro_preco_max"]');
            
            function validateNumberInput(event) {
                const allowedKeys = [8, 9, 13, 27, 46, 188, 110];
                
                if ((event.keyCode >= 48 && event.keyCode <= 57) || 
                    (event.keyCode >= 96 && event.keyCode <= 105)) {
                    return true;
                }
                
                if (allowedKeys.includes(event.keyCode)) {
                    if (event.keyCode === 188 || event.keyCode === 110) {
                        if (event.target.value.includes(',')) {
                            event.preventDefault();
                            return false;
                        }
                        return true;
                    }
                    return true;
                }
                
                if (event.keyCode >= 35 && event.keyCode <= 40) {
                    return true;
                }
                
                if (event.ctrlKey && [65, 67, 86, 88].includes(event.keyCode)) {
                    return true;
                }
                
                event.preventDefault();
                return false;
            }
            
            if (precoMinInput) {
                precoMinInput.addEventListener('keydown', validateNumberInput);
            }
            
            if (precoMaxInput) {
                precoMaxInput.addEventListener('keydown', validateNumberInput);
            }
        });
    </script>
</body>
</html>