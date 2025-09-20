<?php 
require_once('functions.php'); 
edit();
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
    
    .form-group label {
        color: var(--cinza-escuro);
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 12px 15px;
        transition: all 0.3s ease;
        background-color: var(--cinza-claro);
    }

    .form-control:focus {
        border-color: var(--azul-medio);
        box-shadow: 0 0 0 0.2rem rgba(25, 118, 210, 0.25);
        background-color: white;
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

    .form-section {
        margin-bottom: 25px;
        padding: 20px;
        background: var(--cinza-claro);
        border-radius: 10px;
        border-left: 4px solid var(--azul-medio);
    }

    .form-section-title {
        color: var(--azul-escuro);
        font-weight: 600;
        margin-bottom: 15px;
        font-size: 1.1rem;
    }

    @media (max-width: 768px) {
        .form-section {
            padding: 15px;
        }
    }
</style>

<div class="container page-container">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="page-title"><i class="fas fa-user-edit me-2"></i>Atualizar Cliente</h1>
                <p class="page-subtitle">Edite os dados do cliente #<?php echo $customer['id']; ?></p>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="card-header card-header-custom">
            <h6 class="m-0"><i class="fa-solid fa-id-card me-2"></i>Dados do Cliente</h6>
        </div>
        <div class="card-body">
            <form action="edit.php?id=<?php echo $customer['id']; ?>" method="post">
                <div class="form-section">
                    <h4 class="form-section-title"><i class="fa-solid fa-user me-2"></i>Dados Pessoais</h4>
                    <div class="row">
                        <div class="form-group col-md-7">
                            <label for="name">Nome / Razão Social</label>
                            <input type="text" id="name" class="form-control" name="customer['name']" required maxlength="100"
                                value="<?php echo $customer['name']; ?>"> 
                        </div>

                        <div class="form-group col-md-3">
                            <label for="cpf">CNPJ / CPF</label>
                            <input type="text" id="cpf" class="form-control" name="customer['cpf_cnpj']" required maxlength="18" 
                                value="<?php echo $customer['cpf_cnpj']; ?>"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        </div>

                        <div class="form-group col-md-2">
                            <label for="dn">Data de Nascimento</label>
                            <input type="date" id="dn" class="form-control" name="customer['birthdate']" required 
                                value="<?php echo $customer['birthdate']; ?>"> 
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h4 class="form-section-title"><i class="fa-solid fa-location-dot me-2"></i>Endereço</h4>
                    <div class="row">
                        <div class="form-group col-md-5">
                            <label for="end">Endereço</label>
                            <input type="text" id="end" class="form-control" name="customer['address']" required 
                                value="<?php echo $customer['address']; ?>">
                        </div>

                        <div class="form-group col-md-3">
                            <label for="bairro">Bairro</label>
                            <input type="text" id="bairro" class="form-control" name="customer['hood']" required 
                                value="<?php echo $customer["hood"]; ?>">
                        </div>
                        
                        <div class="form-group col-md-2">
                            <label for="cep">CEP</label>
                            <input type="text" id="cep" class="form-control" name="customer['zip_code']" required maxlength="8" 
                                value="<?php echo $customer['zip_code']; ?>"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        </div>
                        
                        <div class="form-group col-md-2">
                            <label for="dc">Data de Cadastro</label>
                            <input type="date" id="dc" class="form-control" name="customer['created']" disabled 
                                value="<?php echo $customer['created']; ?>">
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h4 class="form-section-title"><i class="fa-solid fa-phone me-2"></i>Contato e Outros</h4>
                    <div class="row">
                        <div class="form-group col-md-5">
                            <label for="muni">Município</label>
                            <input type="text" id="muni" class="form-control" name="customer['city']" required 
                                value="<?php echo $customer['city']; ?>">
                        </div>
                        
                        <div class="form-group col-md-2">
                            <label for="tel">Telefone</label>
                            <input type="text" id="tel" class="form-control" name="customer['phone']" required maxlength="11" 
                                value="<?php echo $customer['phone']; ?>" 
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        </div>
                        
                        <div class="form-group col-md-2">
                            <label for="cel">Celular</label>
                            <input type="text" id="cel" class="form-control" name="customer['mobile']" required maxlength="11" 
                                value="<?php echo $customer['mobile']; ?>" 
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        </div>
                        
                        <div class="form-group col-md-1">
                            <label for="uf">UF</label>
                            <input type="text" id="uf" class="form-control" name="customer['state']" required maxlength="2" 
                                value="<?php echo $customer['state']; ?>" 
                                oninput="this.value = this.value.replace(/[^a-zA-Z]/g, '').toUpperCase()">
                        </div>
                        
                        <div class="form-group col-md-2">
                            <label for="ie">Inscrição Estadual</label>
                            <input type="text" id="ie" class="form-control" name="customer['ie']" required maxlength="9" 
                                value="<?php echo $customer['ie']; ?>" 
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        </div>
                    </div>
                </div>
                
                <div class="row mt-4">
                    <div class="col-md-12 d-flex gap-3 justify-content-end">
                        <button type="submit" class="btn btn-primary-custom btn-custom">
                            <i class="fa-solid fa-floppy-disk me-2"></i> Salvar
                        </button>
                        <a href="index.php" class="btn btn-secondary-custom btn-custom">
                            <i class="fa-solid fa-times me-2"></i> Cancelar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function formatarCPFCNPJ(valor) {
        valor = valor.replace(/\D/g, '');
        if (valor.length <= 11) { 
            return valor.replace(/(\d{3})(\d)/, '$1.$2')
                        .replace(/(\d{3})(\d)/, '$1.$2')
                        .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        } else { 
            return valor.replace(/^(\d{2})(\d)/, '$1.$2')
                        .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
                        .replace(/\.(\d{3})(\d)/, '.$1/$2')
                        .replace(/(\d{4})(\d)/, '$1-$2');
        }
    }

    const cpfInput = document.getElementById('cpf');
    cpfInput.addEventListener('blur', function() {
        this.value = formatarCPFCNPJ(this.value);
    });

    cpfInput.addEventListener('focus', function() {
        this.value = this.value.replace(/\D/g, '');
    });

    // Aplicar formatação inicial
    cpfInput.value = formatarCPFCNPJ(cpfInput.value);
});
</script>

<?php include(FOOTER_TEMPLATE); ?>