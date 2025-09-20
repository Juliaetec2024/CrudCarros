<?php 
    include 'config.php'; 
    include DBAPI; 
    include(HEADER_TEMPLATE);
    $db = open_database(); 
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Gestão de Carros e Clientes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="dashboard-title">Programação Web</h1>
                    <p class="dashboard-subtitle">Sistema de Gestão de Carros e Clientes</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <?php if ($db) : ?>
            <div class="connection-status status-connected">
                <i class="fa-solid fa-check-circle mr-2"></i>Conectado ao Banco de Dados
            </div>

            <div class="row">
                <div class="col-md-6 mb-4">
                    <h3 class="mb-4 section-title"><i class="fa-solid fa-users mr-2"></i>Clientes</h3>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <a href="customers/add.php" class="btn-dashboard btn-dashboard-primary">
                                <i class="fa-solid fa-user-plus btn-icon"></i>
                                <span class="btn-text">Novo Cliente</span>
                            </a>
                        </div>
                        <div class="col-6 mb-3">
                            <a href="customers" class="btn-dashboard btn-dashboard-light">
                                <i class="fa-solid fa-users btn-icon"></i>
                                <span class="btn-text">Gerenciar Clientes</span>
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <h3 class="mb-4 section-title"><i class="fa-solid fa-car mr-2"></i>Carros</h3>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <a href="carros/incluir.php" class="btn-dashboard btn-dashboard-secondary">
                                <i class="fa-solid fa-car-side btn-icon"></i>
                                <span class="btn-text">Novo Carro</span>
                            </a>
                        </div>
                        <div class="col-6 mb-3">
                            <a href="carros/mostrar.php" class="btn-dashboard btn-dashboard-light">
                                <i class="fa-solid fa-list btn-icon"></i>
                                <span class="btn-text">Ver Carros</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="stats-container">
                <h4 class="stats-title"><i class="fa-solid fa-chart-line mr-2"></i>Estatísticas do Sistema</h4>
                <div class="row">
                    <div class="col-md-3 col-6 text-center mb-3">
                        <div class="card-dashboard p-3">
                            <i class="fa-solid fa-users stats-icon"></i>
                            <h5 class="mt-2">Total Clientes</h5>
                            <h3 class="stats-value">
                                <?php
                                    $sql = "SELECT COUNT(*) as total FROM customers";
                                    $result = $db->query($sql);
                                    if ($result) {
                                        $row = $result->fetch_assoc();
                                        echo $row['total'];
                                    } else {
                                        echo "0";
                                    }
                                ?>
                            </h3>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 text-center mb-3">
                        <div class="card-dashboard p-3">
                            <i class="fa-solid fa-car stats-icon"></i>
                            <h5 class="mt-2">Total Carros</h5>
                            <h3 class="stats-value">
                                <?php
                                    $sql = "SELECT COUNT(*) as total FROM carros";
                                    $result = $db->query($sql);
                                    if ($result) {
                                        $row = $result->fetch_assoc();
                                        echo $row['total'];
                                    } else {
                                        echo "0";
                                    }
                                ?>
                            </h3>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 text-center mb-3">
                        <div class="card-dashboard p-3">
                            <i class="fa-solid fa-check-circle stats-icon"></i>
                            <h5 class="mt-2">Disponíveis</h5>
                            <h3 class="stats-value">
                                <?php
                                    $sql = "SELECT COUNT(*) as total FROM carros";
                                    $result = $db->query($sql);
                                    if ($result) {
                                        $row = $result->fetch_assoc();
                                        echo $row['total'];
                                    } else {
                                        echo "0";
                                    }
                                ?>
                            </h3>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 text-center mb-3">
                        <div class="card-dashboard p-3">
                            <i class="fa-solid fa-tools stats-icon"></i>
                            <h5 class="mt-2">Em Manutenção</h5>
                            <h3 class="stats-value">
                                <?php
                                    $sql = "SELECT COUNT(*) as total FROM cars WHERE disponivel = 1";
                                    $result = $db->query($sql);
                                    if ($result) {
                                        $row = $result->fetch_assoc();
                                        echo $row['total'];
                                    } else {
                                        echo "0";
                                    }
                                ?>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

        <?php else : ?>
            <div class="alert alert-danger text-center p-4" role="alert">
                <i class="fa-solid fa-exclamation-circle fa-3x mb-3"></i>
                <h4 class="alert-heading">Erro de Conexão</h4>
                <p class="mb-0">Não foi possível conectar ao Banco de Dados. Verifique as configurações.</p>
            </div>
            
            <div class="connection-status status-error">
                <i class="fa-solid fa-times-circle mr-2"></i>Falha na Conexão
            </div>
        <?php endif; ?>
    </div>

    <script>
      
        document.addEventListener('DOMContentLoaded', function() {
            const title = document.querySelector('.dashboard-title');
            if (title) {
                const originalText = title.textContent;
                title.textContent = '';
                let i = 0;
                
                function typeWriter() {
                    if (i < originalText.length) {
                        title.textContent += originalText.charAt(i);
                        i++;
                        setTimeout(typeWriter, 100);
                    }
                }
                
                typeWriter();
            }
        });
    </script>
</body>
</html>

<?php include(FOOTER_TEMPLATE); ?>