<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8">
        <title>CRUD com Bootstrap</title>
        <meta name="description" content="">
        <meta name="keyword" content="">
        <meta name="author" content="Júlia e Lana">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="stylesheet" href="<?php echo BASEURL; ?>css/bootstrap/bootstrap.min.css">
        <link rel="stylesheet" href="<?php echo BASEURL; ?>css/awesome/all.min.css">
        <link rel="stylesheet" href="<?php echo BASEURL; ?>css/style.css">
        <style>
            .navbar-custom {
                background-color: #1c3856ff;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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
        </style>       
    </head>
    <body>

        <nav class="navbar navbar-expand-md navbar-custom fixed-top">
            <div class="container">
                <a class="navbar-brand" href="<?php echo BASEURL; ?>index.php">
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
                                    <a class="dropdown-item" href="<?php echo BASEURL; ?>customers">
                                        <i class="fa-solid fa-users me-1"></i> Gerenciar Clientes
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?php echo BASEURL; ?>customers/add.php">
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
                                    <a class="dropdown-item" href="<?php echo BASEURL; ?>carros/mostrar.php">
                                        <i class="fa-solid fa-list me-1"></i> Gerenciar Carros
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?php echo BASEURL; ?>carros/incluir.php">
                                        <i class="fa-solid fa-car-side me-1"></i> Novo Carro
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                    
                </div>
            </div>
        </nav>

        <main class="container">