<?php
if (!defined('BASEURL')) {
    define('BASEURL', 'http://localhost/crudbootstrap/');
}

$header_path = $_SERVER['DOCUMENT_ROOT'] . '/crudbootstrap/header.php';

require_once 'conexao.php';

if (!defined('IMAGES_DIR')) define('IMAGES_DIR', __DIR__ . '/imagens/');
if (!defined('IMAGES_URL')) define('IMAGES_URL', 'imagens/');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $modelo = trim($_POST['modelo']);
    $marca = trim($_POST['marca']);
    $ano = trim($_POST['ano']);
    
    $preco = trim($_POST['preco']);
    $preco = str_replace('.', '', $preco); 
    $preco = str_replace(',', '.', $preco); 
    
    $detalhes = trim($_POST['detalhes']);
    $fotoAntiga = $_POST['foto_antiga'];

    $nomeArquivo = $fotoAntiga;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $arquivoTmp = $_FILES['foto']['tmp_name'];
        $nomeOriginal = $_FILES['foto']['name'];
        $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));
        $permitidos = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($extensao, $permitidos)) {
            $novoNome = uniqid() . '.' . $extensao;
            $caminhoCompleto = IMAGES_DIR . $novoNome;

            if (move_uploaded_file($arquivoTmp, $caminhoCompleto)) {
                if (!empty($fotoAntiga) && file_exists(IMAGES_DIR . $fotoAntiga)) {
                    unlink(IMAGES_DIR . $fotoAntiga);
                }
                $nomeArquivo = $novoNome;
            }
        }
    }

    $stmt = $conexao->prepare("UPDATE carros SET Modelo=?, Marca=?, Ano=?, Preco=?, Detalhes=?, Foto=? WHERE Id=?");
    $stmt->bind_param('ssssssi', $modelo, $marca, $ano, $preco, $detalhes, $nomeArquivo, $id);

    if ($stmt->execute()) {
        header("Location: mostrar.php?success=edit");
    } else {
        header("Location: mostrar.php?error=1");
    }
    exit();
}

$id = $_GET['id'] ?? 0;
$result = $conexao->query("SELECT * FROM carros WHERE Id = $id");

if ($result->num_rows == 0) {
    die("<h3>Carro não encontrado!</h3>");
}

$carro = $result->fetch_assoc();

$precoFormatado = number_format($carro['Preco'], 2, ',', '.');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Carro | Sistema Automotivo</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASEURL; ?>css/bootstrap/bootstrap.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #1976d2;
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
            --azul-medio: #1976d2;
            --azul-claro: #e3f2fd;
            --cinza-escuro: #2d3748;
            --cinza-medio: #4a5568;
            --cinza-claro: #f8f9fa;
            --borda-arredondada: 10px;
        }
        
        * { 
            box-sizing: border-box; 
            margin: 0;
            padding: 0;
        }
        
        body { 
            background: #f8f9fa;
            margin: 0; 
            padding: 0;
            min-height: 100vh;
            font-family: 'Montserrat', sans-serif;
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
            max-width: 1200px;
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
        
        .form-group { 
            margin-bottom: 25px; 
            position: relative;
        }
        
        .form-group label {
            display: block; 
            margin-bottom: 10px; 
            font-weight: 500;
            color: var(--cinza-escuro);
            font-size: 1rem;
            display: flex;
            align-items: center;
        }
        
        .form-group label i {
            margin-right: 10px;
            color: var(--azul-medio);
            width: 20px;
            text-align: center;
        }
        
        .form-group input, .form-group textarea, .form-group select {
            width: 100%; 
            padding: 12px 15px 12px 40px; 
            border: 1px solid #dee2e6;
            border-radius: 8px; 
            background: white;
            color: var(--cinza-escuro);
            font-size: 1rem;
            transition: var(--transition);
        }
        
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus {
            outline: none;
            border-color: var(--azul-medio);
            box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.2);
        }
        
        .form-group input::placeholder, .form-group textarea::placeholder {
            color: #6c757d;
        }
        
        .form-group textarea {
            resize: vertical; 
            min-height: 120px;
        }
        
        .input-icon {
            position: relative;
        }
        
        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--cinza-medio);
        }
        
        .input-icon input, .input-icon textarea, .input-icon select {
            padding-left: 40px;
        }
        
        .btn-container {
            display: flex; 
            gap: 15px; 
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 25px; 
            border: none; 
            border-radius: 8px;
            cursor: pointer; 
            font-size: 1rem; 
            flex: 1;
            min-width: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: var(--transition);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-salvar {
            background: linear-gradient(to right, var(--azul-medio), var(--azul-escuro));
            color: white;
            box-shadow: 0 4px 15px rgba(25, 118, 210, 0.3);
        }
        
        .btn-salvar:hover {
            background: linear-gradient(to right, var(--azul-escuro), var(--cinza-escuro));
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(25, 118, 210, 0.4);
            color: white;
        }
        
        .btn-cancelar {
            background: white;
            color: var(--cinza-medio);
            border: 1px solid #dee2e6;
        }
        
        .btn-cancelar:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            color: var(--cinza-escuro);
            border-color: #ced4da;
        }
        
        .preview-container {
            margin-top: 15px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .preview-img {
            max-width: 100%; 
            max-height: 250px;
            margin-top: 15px; 
            border-radius: 10px; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 2px solid var(--azul-medio);
        }
        
        .file-upload {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        
        .file-upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            background: #f8f9fa;
            cursor: pointer;
            transition: var(--transition);
            text-align: center;
        }
        
        .file-upload-label:hover {
            border-color: var(--azul-medio);
            background: #e9ecef;
        }
        
        .file-upload-label i {
            font-size: 2rem;
            color: var(--azul-medio);
            margin-bottom: 10px;
        }
        
        .file-upload-label span {
            color: var(--cinza-medio);
            font-weight: 500;
        }
        
        .file-upload-input {
            position: absolute;
            top: 0;
            right: 0;
            margin: 0;
            padding: 0;
            font-size: 20px;
            cursor: pointer;
            opacity: 0;
            height: 100%;
            width: 100%;
        }
        
        .is-invalid {
            border-color: var(--danger) !important;
            box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.2) !important;
        }
        
        .invalid-feedback {
            display: none;
            width: 100%;
            margin-top: 0.5rem;
            font-size: 0.875rem;
            color: var(--danger);
            font-weight: 500;
        }
        
        .alert-validation {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 10px;
            background: var(--danger);
            color: white;
            box-shadow: var(--shadow);
            transform: translateX(150%);
            transition: transform 0.3s ease;
            z-index: 1000;
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 400px;
        }
        
        .alert-validation.show {
            transform: translateX(0);
        }
        
        .current-image {
            margin-top: 15px;
            text-align: center;
        }
        
        .current-image-label {
            font-weight: 500;
            color: var(--cinza-escuro);
            margin-bottom: 10px;
            display: block;
        }
        
        @media (max-width: 992px) {
            .container-custom {
                width: 98%;
            }
            
            .card-body-custom {
                padding: 20px;
            }
        }
        
        @media (max-width: 768px) {
            .page-container {
                padding-top: 90px;
            }
            
            .page-title {
                font-size: 24px;
            }
            
            .btn-container {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
            
            .alert-validation {
                top: 10px;
                right: 10px;
                left: 10px;
                max-width: none;
            }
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
                    <h1 class="page-title"><i class="fas fa-edit me-2"></i>Editar Carro</h1>
                    <p class="page-subtitle">Atualize os detalhes do veículo</p>
                </div>
            </div>
        </div>
        
        <div class="card card-custom">
            <div class="card-header card-header-custom">
                <h6 class="m-0"><i class="fas fa-car me-2"></i>Formulário de Edição</h6>
            </div>
            <div class="card-body card-body-custom">
                <form method="POST" action="editar.php" enctype="multipart/form-data" id="carForm">
                    <input type="hidden" name="id" value="<?= $carro['Id'] ?>">
                    <input type="hidden" name="foto_antiga" value="<?= htmlspecialchars($carro['Foto']) ?>">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="modelo"><i class="fas fa-tag"></i> Modelo:</label>
                                <div class="input-icon">
                                    <i class="fas fa-car"></i>
                                    <input type="text" id="modelo" name="modelo" value="<?= htmlspecialchars($carro['Modelo']) ?>" required placeholder="Ex: Civic, Corolla, Onix">
                                </div>
                                <div class="invalid-feedback" id="modelo-error">
                                    Por favor, informe o modelo do carro.
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="marca"><i class="fas fa-industry"></i> Marca:</label>
                                <div class="input-icon">
                                    <i class="fas fa-building"></i>
                                    <input type="text" id="marca" name="marca" value="<?= htmlspecialchars($carro['Marca']) ?>" required placeholder="Ex: Honda, Toyota, Chevrolet">
                                </div>
                                <div class="invalid-feedback" id="marca-error">
                                    Por favor, informe a marca do carro.
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="ano"><i class="fas fa-calendar-alt"></i> Ano:</label>
                                <div class="input-icon">
                                    <i class="fas fa-calendar"></i>
                                    <input type="number" id="ano" name="ano" value="<?= htmlspecialchars($carro['Ano']) ?>" required min="1886" max="2099" placeholder="Ex: 2023">
                                </div>
                                <div class="invalid-feedback" id="ano-error">
                                    Por favor, informe um ano válido (entre 1886 e 2099).
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="preco"><i class="fas fa-tag"></i> Preço (R$):</label>
                                <div class="input-icon">
                                    <i class="fas fa-dollar-sign"></i>
                                    <input type="text" id="preco" name="preco" value="<?= $precoFormatado ?>" required placeholder="Ex: 68.000,00">
                                </div>
                                <div class="invalid-feedback" id="preco-error">
                                    Por favor, informe um preço válido no formato brasileiro (ex: 68.000,00).
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="foto"><i class="fas fa-camera"></i> Alterar Foto:</label>
                                <div class="file-upload">
                                    <label class="file-upload-label">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <span>Selecionar nova imagem</span>
                                        <input type="file" id="foto" name="foto" accept="image/*" class="file-upload-input">
                                    </label>
                                </div>
                                <div class="invalid-feedback" id="foto-error">
                                    Por favor, selecione uma imagem válida.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="detalhes"><i class="fas fa-align-left"></i> Detalhes:</label>
                        <div class="input-icon">
                            <i class="fas fa-info-circle"></i>
                            <textarea id="detalhes" name="detalhes" placeholder="Detalhes adicionais sobre o veículo..."><?= htmlspecialchars($carro['Detalhes']) ?></textarea>
                        </div>
                    </div>

                    <div class="current-image">
                        <span class="current-image-label"><i class="fas fa-image me-2"></i>Foto Atual:</span>
                        <?php if (!empty($carro['Foto']) && file_exists(IMAGES_DIR . $carro['Foto'])): ?>
                            <img src="<?= IMAGES_URL . $carro['Foto'] ?>" class="preview-img">
                        <?php else: ?>
                            <p>Sem imagem disponível.</p>
                        <?php endif; ?>
                    </div>

                    <div class="preview-container">
                        <img id="novaPreview" class="preview-img" style="display:none;">
                    </div>

                    <div class="btn-container">
                        <button type="submit" class="btn btn-salvar"><i class="fas fa-save"></i> Salvar Alterações</button>
                        <a href="mostrar.php" class="btn btn-cancelar"><i class="fas fa-times"></i> Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="alert-validation" id="validation-alert">
        <i class="fas fa-exclamation-circle"></i>
        <span id="alert-message">Por favor, corrija os erros no formulário.</span>
    </div>

    <script>
        function showAlert(message) {
            const alert = document.getElementById('validation-alert');
            const alertMessage = document.getElementById('alert-message');
            
            alertMessage.textContent = message;
            alert.classList.add('show');
            
            setTimeout(() => {
                alert.classList.remove('show');
            }, 5000);
        }
        
        function validateYear(year) {
            const currentYear = new Date().getFullYear();
            const nextYear = currentYear + 1;
            return year >= 1886 && year <= nextYear;
        }
        
        function validatePrice(price) {
            const numericPrice = parseFloat(price.replace(/\./g, '').replace(',', '.'));
            return !isNaN(numericPrice) && numericPrice > 0;
        }
        
        function formatPrice(input) {
            let value = input.value.replace(/\D/g, '');
            
            if (value === '') return;
            
            const numericValue = parseInt(value) / 100;
            input.value = numericValue.toLocaleString('pt-BR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
        
        function validateImage(file) {
            if (!file) return true;

            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            const maxSize = 2 * 1024 * 1024; 
            
            return allowedTypes.includes(file.type) && file.size <= maxSize;
        }
        
        function showError(fieldId, errorId, message) {
            const field = document.getElementById(fieldId);
            const error = document.getElementById(errorId);
            
            field.classList.add('is-invalid');
            error.style.display = 'block';
            if (message) {
                error.textContent = message;
            }
        }
        
        function removeError(fieldId, errorId) {
            const field = document.getElementById(fieldId);
            const error = document.getElementById(errorId);
            
            field.classList.remove('is-invalid');
            error.style.display = 'none';
        }
    
        function validateField(fieldId, errorId, validationFn, errorMessage) {
            const field = document.getElementById(fieldId);
            const value = field.value.trim();
            
            if (!validationFn(value)) {
                showError(fieldId, errorId, errorMessage);
                return false;
            } else {
                removeError(fieldId, errorId);
                return true;
            }
        }
        
        function validateForm() {
            let isValid = true;
            let firstErrorField = null;
            
            if (!validateField('modelo', 'modelo-error', value => value !== '', 'Por favor, informe o modelo do carro.')) {
                isValid = false;
                firstErrorField = firstErrorField || document.getElementById('modelo');
            }
            
            if (!validateField('marca', 'marca-error', value => value !== '', 'Por favor, informe a marca do carro.')) {
                isValid = false;
                firstErrorField = firstErrorField || document.getElementById('marca');
            }
            
            if (!validateField('ano', 'ano-error', value => {
                const year = parseInt(value);
                return !isNaN(year) && validateYear(year);
            }, 'Por favor, informe um ano válido (entre 1886 e ' + (new Date().getFullYear() + 1) + ').')) {
                isValid = false;
                firstErrorField = firstErrorField || document.getElementById('ano');
            }
            
            if (!validateField('preco', 'preco-error', value => validatePrice(value), 'Por favor, informe um preço válido no formato brasileiro (ex: 68.000,00).')) {
                isValid = false;
                firstErrorField = firstErrorField || document.getElementById('preco');
            }
            
            const fileInput = document.getElementById('foto');
            const file = fileInput.files[0];
            if (file && !validateImage(file)) {
                showError('foto', 'foto-error', 'Por favor, selecione uma imagem válida (JPEG, PNG ou GIF, máximo 2MB).');
                isValid = false;
                firstErrorField = firstErrorField || fileInput;
            } else {
                removeError('foto', 'foto-error');
            }
            
            if (firstErrorField) {
                firstErrorField.focus();
            }
            
            return isValid;
        }
        
        document.getElementById('modelo').addEventListener('blur', function() {
            validateField('modelo', 'modelo-error', value => value !== '', 'Por favor, informe o modelo do carro.');
        });
        
        document.getElementById('marca').addEventListener('blur', function() {
            validateField('marca', 'marca-error', value => value !== '', 'Por favor, informe a marca do carro.');
        });
        
        document.getElementById('ano').addEventListener('blur', function() {
            validateField('ano', 'ano-error', value => {
                const year = parseInt(value);
                return !isNaN(year) && validateYear(year);
            }, 'Por favor, informe um ano válido (entre 1886 e ' + (new Date().getFullYear() + 1) + ').');
        });
        
        document.getElementById('preco').addEventListener('blur', function() {
            validateField('preco', 'preco-error', value => validatePrice(value), 'Por favor, informe um preço válido no formato brasileiro (ex: 68.000,00).');
        });
        
        document.getElementById('preco').addEventListener('input', function() {
         
            formatPrice(this);
        });
        
        document.getElementById('foto').addEventListener('change', function() {
            const file = this.files[0];
            const preview = document.getElementById('novaPreview');
            
            if (file) {
                if (!validateImage(file)) {
                    showError('foto', 'foto-error', 'Por favor, selecione uma imagem válida (JPEG, PNG ou GIF, máximo 2MB).');
                    preview.style.display = 'none';
                } else {
                    removeError('foto', 'foto-error');
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            } else {
                preview.style.display = 'none';
                removeError('foto', 'foto-error');
            }
        });
        
        document.getElementById('carForm').addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                showAlert('Por favor, corrija os erros destacados no formulário antes de enviar.');
            }
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            const precoInput = document.getElementById('preco');
            if (precoInput.value) {
                formatPrice(precoInput);
            }
        });
    </script>
    
    <script src="<?php echo BASEURL; ?>js/bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>