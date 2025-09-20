<?php 
	require_once('functions.php'); 
	view($_GET['id']);
    include(HEADER_TEMPLATE); 
?>

<style>
    :root {
        --azul-escuro: #1c3856ff;
        --azul-medio: #1976d2;
        --azul-claro: #e3f2fd;
        --cinza-escuro: #2d3748;
        --cinza-medio: #4a5568;
        --cinza-claro: #f8f9fa;
        --borda-arredondada: 10px;
    }
    
    .page-container {
        padding-top: 80px;
        padding-bottom: 50px;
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
    
    .card-custom {
        border: none;
        border-radius: var(--borda-arredondada);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 25px;
    }
    
    .card-header-custom {
        background: linear-gradient(to right, #f8f9fa, #e9ecef);
        border-bottom: 1px solid rgba(0,0,0,.08);
        padding: 15px 20px;
        border-top-left-radius: var(--borda-arredondada) !important;
        border-top-right-radius: var(--borda-arredondada) !important;
        font-weight: 600;
        color: var(--cinza-escuro);
    }
    
    .info-section {
        margin-bottom: 25px;
        padding: 20px;
        background: var(--cinza-claro);
        border-radius: 10px;
        border-left: 4px solid var(--azul-medio);
    }

    .info-section-title {
        color: var(--azul-escuro);
        font-weight: 600;
        margin-bottom: 15px;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .info-item {
        margin-bottom: 15px;
    }

    .info-label {
        font-weight: 600;
        color: var(--cinza-escuro);
        margin-bottom: 5px;
        display: block;
    }

    .info-value {
        background: white;
        padding: 12px 15px;
        border-radius: 8px;
        border: 1px solid #e9ecef;
        color: var(--cinza-medio);
        font-size: 1rem;
        min-height: 46px;
        display: flex;
        align-items: center;
    }

    .btn-custom {
        border-radius: 6px;
        font-weight: 500;
        padding: 10px 20px;
        transition: all 0.2s;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .btn-primary-custom {
        background: linear-gradient(to right, var(--azul-medio), var(--azul-escuro));
        color: white;
    }
    
    .btn-primary-custom:hover {
        background: linear-gradient(to right, var(--azul-escuro), var(--cinza-escuro));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .btn-secondary-custom {
        background: linear-gradient(to right, var(--cinza-medio), var(--cinza-escuro));
        color: white;
    }
    
    .btn-secondary-custom:hover {
        background: linear-gradient(to right, var(--cinza-escuro), var(--cinza-medio));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .alert-custom {
        border-radius: var(--borda-arredondada);
        padding: 15px 20px;
        margin-bottom: 25px;
        border: none;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .info-section {
            padding: 15px;
        }
    }
</style>

<div class="container page-container">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title"><i class="fas fa-user me-2"></i>Cliente #<?php echo $customer['id']; ?></h1>
                <p class="page-subtitle">Visualize os detalhes do cliente</p>
            </div>
            <div>
                <span class="badge bg-light text-dark p-2">
                    <i class="fas fa-calendar-alt me-1"></i> 
                    Cadastrado em: <?php echo formataData($customer['created'], "d/m/Y"); ?>
                </span>
            </div>
        </div>
    </div>

    <?php if (!empty($_SESSION['message'])) : ?>
        <div class="alert alert-<?php echo $_SESSION['type']; ?> alert-custom">
            <i class="fas fa-info-circle me-2"></i> <?php echo $_SESSION['message']; ?>
        </div>
    <?php endif; ?>

    <div class="card card-custom">
        <div class="card-header card-header-custom">
            <h6 class="m-0"><i class="fa-solid fa-id-card me-2"></i>Dados do Cliente</h6>
        </div>
        <div class="card-body">
            <div class="info-section">
                <h4 class="info-section-title"><i class="fa-solid fa-user me-2"></i>Dados Pessoais</h4>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Nome / Razão Social</span>
                        <div class="info-value"><?php echo $customer['name']; ?></div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">CPF / CNPJ</span>
                        <div class="info-value"><?php echo $customer['cpf_cnpj']; ?></div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Data de Nascimento</span>
                        <div class="info-value"><?php echo formataData($customer['birthdate'], "d/m/Y"); ?></div>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <h4 class="info-section-title"><i class="fa-solid fa-location-dot me-2"></i>Endereço</h4>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Endereço</span>
                        <div class="info-value"><?php echo $customer['address']; ?></div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Bairro</span>
                        <div class="info-value"><?php echo $customer['hood']; ?></div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">CEP</span>
                        <div class="info-value"><?php echo formataCEP($customer['zip_code']); ?></div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Cidade</span>
                        <div class="info-value"><?php echo $customer['city']; ?></div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">UF</span>
                        <div class="info-value"><?php echo $customer['state']; ?></div>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <h4 class="info-section-title"><i class="fa-solid fa-phone me-2"></i>Contato e Outros</h4>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Telefone</span>
                        <div class="info-value"><?php echo formataTel($customer['phone']); ?></div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Celular</span>
                        <div class="info-value"><?php echo formataTel($customer['mobile']); ?></div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Inscrição Estadual</span>
                        <div class="info-value"><?php echo $customer['ie']; ?></div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Data de Cadastro</span>
                        <div class="info-value"><?php echo formataData($customer['created'], "d/m/Y H:i:s"); ?></div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Última Atualização</span>
                        <div class="info-value"><?php echo formataData($customer['modified'], "d/m/Y H:i:s"); ?></div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12 d-flex gap-3 justify-content-end">
                    <a href="edit.php?id=<?php echo $customer['id']; ?>" class="btn btn-primary-custom btn-custom">
                        <i class="fa-solid fa-pen-to-square me-2"></i> Editar
                    </a>
                    <a href="index.php" class="btn btn-secondary-custom btn-custom">
                        <i class="fa-solid fa-arrow-rotate-left me-2"></i> Voltar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include(FOOTER_TEMPLATE); ?>