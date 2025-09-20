<?php
    require_once('functions.php');
    index();
?>

<?php include(HEADER_TEMPLATE); ?>

<style>
    :root {
        --azul-escuro: #2c3e50;
        --azul-medio: #1976d2;
        --azul-claro: #e3f2fd;
        --cinza-escuro: #2d3748;
        --cinza-medio: #4a5568;
        --cinza-claro: #f8f9fa;
        --borda-arredondada: 10px;
    }
    
    .page-container {
        padding-top: 80px;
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
    
    .table-custom {
        margin-bottom: 0;
    }
    
    .table-custom thead th {
        background-color: var(--azul-escuro);
        color: white;
        border: none;
        padding: 12px 15px;
        font-weight: 500;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }
    
    .table-custom tbody td {
        padding: 15px;
        vertical-align: middle;
        border-color: #f1f3f6;
    }
    
    .table-custom tbody tr {
        transition: all 0.2s;
    }
    
    .table-custom tbody tr:hover {
        background-color: rgba(25, 118, 210, 0.03);
        transform: translateY(-1px);
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    
    .btn-custom {
        border-radius: 6px;
        font-weight: 500;
        padding: 8px 16px;
        transition: all 0.2s;
        border: none;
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
    
    .btn-outline-custom {
        background: transparent;
        border: 1px solid var(--cinza-medio);
        color: var(--cinza-medio);
    }
    
    .btn-outline-custom:hover {
        background: var(--cinza-medio);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .btn-action {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        padding: 0;
    }
    
    .btn-view {
        background-color: rgba(25, 118, 210, 0.1);
        color: var(--azul-medio);
    }
    
    .btn-view:hover {
        background-color: var(--azul-medio);
        color: white;
    }
    
    .btn-edit {
        background-color: rgba(255, 193, 7, 0.1);
        color: #ffc107;
    }
    
    .btn-edit:hover {
        background-color: #ffc107;
        color: black;
    }
    
    .btn-delete {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545;
    }
    
    .btn-delete:hover {
        background-color: #dc3545;
        color: white;
    }
    
    .search-box {
        position: relative;
        width: 250px;
    }
    
    .search-input {
        border-radius: 20px;
        padding-left: 40px;
        border: 1px solid #dee2e6;
        height: 38px;
        font-size: 0.9rem;
    }
    
    .search-icon {
        position: absolute;
        left: 15px;
        top: 10px;
        color: #6c757d;
    }
    
    .filter-btn {
        border-radius: 20px;
        padding: 8px 16px;
        font-size: 0.9rem;
        margin-left: 10px;
    }
    
    .status-badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    
    .badge-active {
        background-color: rgba(40, 167, 69, 0.15);
        color: #28a745;
    }
    
    .badge-inactive {
        background-color: rgba(108, 117, 125, 0.15);
        color: #6c757d;
    }
    
    .empty-state {
        padding: 40px 20px;
        text-align: center;
    }
    
    .empty-state-icon {
        font-size: 60px;
        color: #dee2e6;
        margin-bottom: 20px;
    }
    
    .alert-custom {
        border-radius: var(--borda-arredondada);
        border: none;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    }
</style>

<div class="container page-container">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title"><i class="fas fa-users me-2"></i>Clientes</h1>
                <p class="page-subtitle">Gerencie os clientes do sistema</p>
            </div>
        </div>
    </div>

    <?php if (!empty($_SESSION['message'])) : ?>
        <div class="alert alert-<?php echo $_SESSION['type']; ?> alert-custom alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-circle-check me-2"></i>
                <div><?php echo $_SESSION['message']; ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php ?>
    <?php endif; ?>

    <div class="card card-custom">
        <div class="card-header card-header-custom d-flex justify-content-between align-items-center">
            <h6 class="m-0">Lista de Clientes</h6>
            <div class="d-flex">
                <div class="search-box">
                    <i class="fa-solid fa-search search-icon"></i>
                    <input type="text" class="form-control search-input" placeholder="Buscar por nome..." id="searchInput">
                </div>
                <button class="btn btn-outline-secondary filter-btn">
                    <i class="fa-solid fa-filter me-1"></i> Filtrar
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-custom table-hover" id="customerTable">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col" width="30%">Nome</th>
                            <th scope="col">CPF/CNPJ</th>
                            <th scope="col">Telefone</th>
                            <th scope="col">Atualizado em</th>
                            <th scope="col" class="text-center">Opções</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($customers) : ?>
                    <?php foreach ($customers as $customer) : ?>
                        <tr>
                            <td class="fw-bold">#<?php echo $customer['id']; ?></td>
                            <td class="fw-semibold"><?php echo $customer['name']; ?></td>
                            <td><?php echo $customer['cpf_cnpj']; ?></td>
                            <td><?php echo formataTel($customer['phone']); ?></td>
                            <td>
                                <div class="small">
                                    <div><?php echo formataData($customer['modified'], "d/m/Y"); ?></div>
                                    <div class="text-muted"><?php echo formataData($customer['modified'], "H:i:s"); ?></div>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center">
                                    <a href="view.php?id=<?php echo $customer['id']; ?>" class="btn btn-action btn-view me-2" data-bs-toggle="tooltip" title="Visualizar">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="edit.php?id=<?php echo $customer['id']; ?>" class="btn btn-action btn-edit me-2" data-bs-toggle="tooltip" title="Editar">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="#" class="btn btn-action btn-delete" data-bs-toggle="modal" data-bs-target="#delete-modal" data-customer="<?php echo $customer['id']; ?>" data-bs-toggle="tooltip" title="Excluir">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fa-solid fa-users-slash empty-state-icon"></i>
                                    <h5 class="text-muted">Nenhum cliente encontrado</h5>
                                    <p class="text-muted mb-4">Você ainda não possui clientes cadastrados.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include "modal.php"; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
        
        const searchInput = document.getElementById('searchInput');
        const customerTable = document.getElementById('customerTable');
        
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchText = this.value.toLowerCase();
                const rows = customerTable.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
                
                for (let i = 0; i < rows.length; i++) {
                    const nameColumn = rows[i].getElementsByTagName('td')[1];
                    if (nameColumn) {
                        const name = nameColumn.textContent || nameColumn.innerText;
                        if (name.toLowerCase().indexOf(searchText) > -1) {
                            rows[i].style.display = '';
                        } else {
                            rows[i].style.display = 'none';
                        }
                    }
                }
            });
        }
    });
</script>

<?php include(FOOTER_TEMPLATE); ?>