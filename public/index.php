<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGFA - Sistema de Gestión Financiera Agrícola</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Login Screen -->
    <div id="login-screen" class="login-container">
        <div class="login-card">
            <div class="login-logo">
                <div class="logo-container">
                    <i class="fas fa-seedling fa-2x"></i>
                    <div class="logo-text">
                        <h1>SIGFA</h1>
                        <p>Sistema de Gestión Financiera Agrícola</p>
                    </div>
                </div>
            </div>
            <form id="login-form">
                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <input type="text" class="form-control" placeholder="Ingrese su usuario" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" class="form-control" placeholder="Ingrese su contraseña" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Recordar mis datos</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
            </form>
            <div class="text-center mt-3">
                <small class="text-muted">¿Olvidó su contraseña? <a href="#">Recuperar</a></small>
            </div>
        </div>
    </div>
    <!-- Main Application (hidden by default) -->
    <div id="main-app" style="display: none;">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <i class="fas fa-seedling me-2"></i>SIGFA - Sistema de Gestión Financiera Agrícola
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="fas fa-user me-1"></i> Agricultor</a>
                        </li>
                        <li class="nav-item">
                            <li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" id="configDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="fas fa-cog me-1"></i> Configuración
  </a>
  <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="configDropdown">
    <li><a class="dropdown-item" href="/perfil">Perfil</a></li>
    <li><a class="dropdown-item" href="/seguridad">Seguridad</a></li>
    <li><a class="dropdown-item" href="/apariencia">Tema</a></li>
    <li><a class="dropdown-item" href="/idioma">Idioma</a></li>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" href="/ayuda">Ayuda</a></li>
</li>
                            <a class="dropdown-item" href="#" id="logout-btn"><i class="fas fa-sign-out-alt me-1"></i> Salir</a>
                        </li>  </ul>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-lg-2 sidebar p-3">
                    <h5 class="mt-3 mb-4 text-center">Menú Principal</h5>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-module="dashboard"><i class="fas fa-home me-2"></i>Inicio</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-module="costos"><i class="fas fa-money-bill-wave me-2"></i>Costos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-module="presupuestal"><i class="fas fa-calculator me-2"></i>Módulo Presupuestal</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-module="rentabilidad"><i class="fas fa-chart-line me-2"></i>Análisis Rentabilidad</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-module="reportes"><i class="fas fa-file-alt me-2"></i>Reportes</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-module="usuarios"><i class="fas fa-users me-2"></i>Usuarios</a>
                        </li>
                    </ul>
                </div>
                <!-- Main Content -->
                <div class="col-lg-10 main-content">
                    <!-- Dashboard -->
                    <div id="dashboard-module">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2><i class="fas fa-home me-2"></i>Bienvenido</h2>
                        </div>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <i class="fas fa-tasks me-2"></i>Actividades Recientes
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item">
                                                <i class="fas fa-check-circle text-success me-2"></i>Siembra completada
                                                <small class="text-muted d-block">15/03/2024</small>
                                            </li>
                                            <li class="list-group-item">
                                                <i class="fas fa-clock text-warning me-2"></i>Fertilización pendiente
                                                <small class="text-muted d-block">22/03/2024</small>
                                            </li>
                                            <li class="list-group-item">
                                                <i class="fas fa-clock text-warning me-2"></i>Control de pragas
                                                <small class="text-muted d-block">05/04/2024</small>
                                            </li>
                                            <li class="list-group-item">
                                                <i class="fas fa-clock text-secondary me-2"></i>Cosecha programada
                                                <small class="text-muted d-block">15/07/2024</small>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <i class="fas fa-calendar me-2"></i>Calendario de Cultivo
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Actividad</th>
                                                        <th>Días</th>
                                                        <th>Fecha Estimada</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Preparación del Terreno</td>
                                                        <td>120 días</td>
                                                        <td>01/01/2024</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Siembra</td>
                                                        <td>1 día</td>
                                                        <td>01/01/2024</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Cultivo</td>
                                                        <td>100 a 110 días</td>
                                                        <td>02/01/2024</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Desvare</td>
                                                        <td>1 día</td>
                                                        <td>15/04/2024</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Cosecha</td>
                                                        <td>1 día</td>
                                                        <td>15/07/2024</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="footer">
                            <p>© 2025 SIGFA - Sistema de Gestión Financiera Agrícola.
                             Todos los derechos reservados para el Tecnológico Nacional de México, Campus Perote.</p>
                        </div>
                    </div>
                    <!-- Módulo Costos -->
                    <div id="costos-module" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2><i class="fas fa-money-bill-wave me-2"></i>Módulo de Costos</h2>
                            <!--<div>
                            <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#nuevoCostoModal">
                                    <i class="fas fa-plus me-1"></i> Nuevo Costo
                                </button>
                                <button class="btn btn-accent" id="importarCostosBtn">
                                    <i class="fas fa-file-import me-1"></i> Importar desde Excel
                                </button>
                            </div>-->
                        </div>
                        <div class="accordion" id="costosAccordion">
                            <!-- Preparación del Terreno -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingPreparacion">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePreparacion" aria-expanded="true" aria-controls="collapsePreparacion">
                                        <i class="fas fa-truck me-2"></i>1. Preparación del Terreno
                                    </button>
                                </h2>
                                <div id="collapsePreparacion" class="accordion-collapse collapse show" aria-labelledby="headingPreparacion" data-bs-parent="#costosAccordion">
                                    <div class="accordion-body">
                                        <div class="module-header">
                                            <h5><i class="fas fa-search me-2"></i>Buscar Costos</h5>
                                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#nuevoCostoModal">
                                                <i class="fas fa-plus me-1"></i> Agregar Costo
                                            </button>
                                        </div>
                                        <div class="form-section">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control" placeholder="Nombre del costo">
                                                </div>
                                                <div class="col-md-3">
                                                    <select class="form-control">
                                                        <option>Todos los tipos</option>
                                                        <option>Renta de Terrenos/Bodegas</option>
                                                        <option>Mano de Obra</option>
                                                        <option>Renta de Maquinaria</option>
                                                        <option>Fertilizante</option>
                                                        <option>Agroquímicos</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="text" class="form-control" placeholder="Proveedor">
                                                </div>
                                                <div class="col-md-2">
                                                    <button class="btn btn-primary w-100">Buscar</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="fas fa-list me-2"></i>Detalles de Costos
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>Concepto</th>
                                                                <th>Unidad</th>
                                                                <th>Cantidad</th>
                                                                <th>Costo Unitario</th>
                                                                <th>Subtotal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Renta de Terrenos/Bodegas</td>
                                                                <td>Ha</td>
                                                                <td>1.5</td>
                                                                <td>$15,000</td>
                                                                <td>$22,500</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Mano de Obra</td>
                                                                <td>Jornal</td>
                                                                <td>10</td>
                                                                <td>$400</td>
                                                                <td>$4,000</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Renta de Maquinaria</td>
                                                                <td>Jornada</td>
                                                                <td>5</td>
                                                                <td>$1,200</td>
                                                                <td>$6,000</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Fertilizante</td>
                                                                <td>Kg</td>
                                                                <td>200</td>
                                                                <td>$20.40</td>
                                                                <td>$4,080</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Agroquímicos</td>
                                                                <td>Lt</td>
                                                                <td>50</td>
                                                                <td>$100</td>
                                                                <td>$5,000</td>
                                                            </tr>
                                                            <tr class="table-success">
                                                                <td colspan="4" class="fw-bold">TOTAL</td>
                                                                <td class="fw-bold">$41,580</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Siembra -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingSiembra">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSiembra" aria-expanded="false" aria-controls="collapseSiembra">
                                        <i class="fas fa-seedling me-2"></i>2. Siembra
                                    </button>
                                </h2>
                                <div id="collapseSiembra" class="accordion-collapse collapse" aria-labelledby="headingSiembra" data-bs-parent="#costosAccordion">
                                    <div class="accordion-body">
                                        <div class="module-header">
                                            <h5><i class="fas fa-search me-2"></i>Buscar Costos</h5>
                                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#nuevoCostoModal">
                                                <i class="fas fa-plus me-1"></i> Agregar Costo
                                            </button>
                                        </div>
                                        <div class="form-section">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control" placeholder="Nombre del costo">
                                                </div>
                                                <div class="col-md-3">
                                                    <select class="form-control">
                                                        <option>Todos los tipos</option>
                                                        <option>Mano de Obra</option>
                                                        <option>Fertilizantes</option>
                                                        <option>Agroquímicos</option>
                                                        <option>Maquinaria</option>
                                                        <option>Otros</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="text" class="form-control" placeholder="Proveedor">
                                                </div>
                                                <div class="col-md-2">
                                                    <button class="btn btn-primary w-100">Buscar</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="fas fa-list me-2"></i>Detalles de Costos
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>Concepto</th>
                                                                <th>Unidad</th>
                                                                <th>Cantidad</th>
                                                                <th>Costo Unitario</th>
                                                                <th>Subtotal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Mano de Obra</td>
                                                                <td>Jornal</td>
                                                                <td>5</td>
                                                                <td>$400</td>
                                                                <td>$2,000</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Fertilizantes</td>
                                                                <td>Kg</td>
                                                                <td>100</td>
                                                                <td>$16.20</td>
                                                                <td>$1,620</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Agroquímicos</td>
                                                                <td>Lt</td>
                                                                <td>20</td>
                                                                <td>$100</td>
                                                                <td>$2,000</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Maquinaria</td>
                                                                <td>Jornada</td>
                                                                <td>2</td>
                                                                <td>$1,200</td>
                                                                <td>$2,400</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Otros</td>
                                                                <td>Unidad</td>
                                                                <td>1</td>
                                                                <td>$500</td>
                                                                <td>$500</td>
                                                            </tr>
                                                            <tr class="table-success">
                                                                <td colspan="4" class="fw-bold">TOTAL</td>
                                                                <td class="fw-bold">$9,520</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Cultivo -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingCultivo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCultivo" aria-expanded="false" aria-controls="collapseCultivo">
                                        <i class="fas fa-leaf me-2"></i>3. Cultivo
                                    </button>
                                </h2>
                                <div id="collapseCultivo" class="accordion-collapse collapse" aria-labelledby="headingCultivo" data-bs-parent="#costosAccordion">
                                    <div class="accordion-body">
                                        <div class="module-header">
                                            <h5><i class="fas fa-search me-2"></i>Buscar Costos</h5>
                                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#nuevoCostoModal">
                                                <i class="fas fa-plus me-1"></i> Agregar Costo
                                            </button>
                                        </div>
                                        <div class="form-section">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control" placeholder="Nombre del costo">
                                                </div>
                                                <div class="col-md-3">
                                                    <select class="form-control">
                                                        <option>Todos los tipos</option>
                                                        <option>Mano de Obra</option>
                                                        <option>Fertilizantes</option>
                                                        <option>Agroquímicos</option>
                                                        <option>Maquinaria</option>
                                                        <option>Otros</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="text" class="form-control" placeholder="Proveedor">
                                                </div>
                                                <div class="col-md-2">
                                                    <button class="btn btn-primary w-100">Buscar</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="fas fa-list me-2"></i>Detalles de Costos
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>Concepto</th>
                                                                <th>Unidad</th>
                                                                <th>Cantidad</th>
                                                                <th>Costo Unitario</th>
                                                                <th>Subtotal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Mano de Obra</td>
                                                                <td>Jornal</td>
                                                                <td>15</td>
                                                                <td>$400</td>
                                                                <td>$6,000</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Fertilizantes</td>
                                                                <td>Kg</td>
                                                                <td>150</td>
                                                                <td>$16.20</td>
                                                                <td>$2,430</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Agroquímicos</td>
                                                                <td>Lt</td>
                                                                <td>30</td>
                                                                <td>$100</td>
                                                                <td>$3,000</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Maquinaria</td>
                                                                <td>Jornada</td>
                                                                <td>8</td>
                                                                <td>$1,200</td>
                                                                <td>$9,600</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Otros</td>
                                                                <td>Unidad</td>
                                                                <td>2</td>
                                                                <td>$250</td>
                                                                <td>$500</td>
                                                            </tr>
                                                            <tr class="table-success">
                                                                <td colspan="4" class="fw-bold">TOTAL</td>
                                                                <td class="fw-bold">$22,530</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Desvare -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingDesvare">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDesvare" aria-expanded="false" aria-controls="collapseDesvare">
                                        <i class="fas fa-hammer me-2"></i>4. Desvare
                                    </button>
                                </h2>
                                <div id="collapseDesvare" class="accordion-collapse collapse" aria-labelledby="headingDesvare" data-bs-parent="#costosAccordion">
                                    <div class="accordion-body">
                                        <div class="module-header">
                                            <h5><i class="fas fa-search me-2"></i>Buscar Costos</h5>
                                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#nuevoCostoModal">
                                                <i class="fas fa-plus me-1"></i> Agregar Costo
                                            </button>
                                        </div>
                                        <div class="form-section">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control" placeholder="Nombre del costo">
                                                </div>
                                                <div class="col-md-3">
                                                    <select class="form-control">
                                                        <option>Todos los tipos</option>
                                                        <option>Mano de Obra</option>
                                                        <option>Agroquímicos</option>
                                                        <option>Maquinaria</option>
                                                        <option>Otros</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="text" class="form-control" placeholder="Proveedor">
                                                </div>
                                                <div class="col-md-2">
                                                    <button class="btn btn-primary w-100">Buscar</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="fas fa-list me-2"></i>Detalles de Costos
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>Concepto</th>
                                                                <th>Unidad</th>
                                                                <th>Cantidad</th>
                                                                <th>Costo Unitario</th>
                                                                <th>Subtotal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Mano de Obra</td>
                                                                <td>Jornal</td>
                                                                <td>3</td>
                                                                <td>$400</td>
                                                                <td>$1,200</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Agroquímicos</td>
                                                                <td>Lt</td>
                                                                <td>10</td>
                                                                <td>$100</td>
                                                                <td>$1,000</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Maquinaria</td>
                                                                <td>Jornada</td>
                                                                <td>1</td>
                                                                <td>$1,200</td>
                                                                <td>$1,200</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Otros</td>
                                                                <td>Unidad</td>
                                                                <td>1</td>
                                                                <td>$300</td>
                                                                <td>$300</td>
                                                            </tr>
                                                            <tr class="table-success">
                                                                <td colspan="4" class="fw-bold">TOTAL</td>
                                                                <td class="fw-bold">$3,700</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Cosecha -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingCosecha">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCosecha" aria-expanded="false" aria-controls="collapseCosecha">
                                        <i class="fas fa-cut me-2"></i>5. Cosecha
                                    </button>
                                </h2>
                                <div id="collapseCosecha" class="accordion-collapse collapse" aria-labelledby="headingCosecha" data-bs-parent="#costosAccordion">
                                    <div class="accordion-body">
                                        <div class="module-header">
                                            <h5><i class="fas fa-search me-2"></i>Buscar Costos</h5>
                                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#nuevoCostoModal">
                                                <i class="fas fa-plus me-1"></i> Agregar Costo
                                            </button>
                                        </div>
                                        <div class="form-section">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control" placeholder="Nombre del costo">
                                                </div>
                                                <div class="col-md-3">
                                                    <select class="form-control">
                                                        <option>Todos los tipos</option>
                                                        <option>Mano de Obra</option>
                                                        <option>Material de Empaque</option>
                                                        <option>Maquinaria</option>
                                                        <option>Otros</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <input type="text" class="form-control" placeholder="Proveedor">
                                                </div>
                                                <div class="col-md-2">
                                                    <button class="btn btn-primary w-100">Buscar</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <div class="card-header">
                                                <i class="fas fa-list me-2"></i>Detalles de Costos
                                            </div>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>Concepto</th>
                                                                <th>Unidad</th>
                                                                <th>Cantidad</th>
                                                                <th>Costo Unitario</th>
                                                                <th>Subtotal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>Mano de Obra</td>
                                                                <td>Jornal</td>
                                                                <td>20</td>
                                                                <td>$400</td>
                                                                <td>$8,000</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Material de Empaque</td>
                                                                <td>Unidad</td>
                                                                <td>500</td>
                                                                <td>$0.50</td>
                                                                <td>$250</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Maquinaria</td>
                                                                <td>Jornada</td>
                                                                <td>3</td>
                                                                <td>$1,200</td>
                                                                <td>$3,600</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Otros</td>
                                                                <td>Unidad</td>
                                                                <td>1</td>
                                                                <td>$200</td>
                                                                <td>$200</td>
                                                            </tr>
                                                            <tr class="table-success">
                                                                <td colspan="4" class="fw-bold">TOTAL</td>
                                                                <td class="fw-bold">$12,550</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Módulo Presupuestal -->
                    <div id="presupuestal-module" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2><i class="fas fa-calculator me-2"></i>Módulo Presupuestal - Papa</h2>
                            <div>
                                <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#nuevoPresupuestoModal">
                                    <i class="fas fa-plus me-1"></i> Nuevo Presupuesto
                                </button>
                                <button class="btn btn-accent"><i class="fas fa-download me-1"></i> Exportar</button>
                            </div>
                        </div>
                        <!-- Precio en tiempo real de la papa -->
                        <div class="price-ticker">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="fas fa-chart-line me-2"></i>Precio Papa Blanca: 
                                    <span id="precio-papa" class="fs-5">$9,000.00</span>
                                    <span id="cambio-precio" class="price-change ms-2 positive">
                                        <i class="fas fa-arrow-up"></i> +1.5%
                                    </span>
                                </div>
                                <div>
                                    <small>Actualizado: <span id="fecha-actualizacion">15/08/2025 14:30</span></small>
                                </div>
                            </div>
                        </div>

                        <!-- Gráfico en tiempo real -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-chart-line me-2"></i>Evolución del Precio de la Papa (Últimos 30 días)
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="precioChart"></canvas>
                                </div>
                            </div>
                        </div>
                        <!-- Resumen Presupuestal -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="stat-card card">
                                    <div class="module-icon">
                                        <i class="fas fa-ruler-combined"></i>
                                    </div>
                                    <div class="stat-number">1.5</div>
                                    <div class="stat-label">Hectáreas</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card card">
                                    <div class="module-icon">
                                        <i class="fas fa-coins"></i>
                                    </div>
                                    <div class="stat-number">$92,880</div>
                                    <div class="stat-label">Costo Total</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card card">
                                    <div class="module-icon">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <div class="stat-number">$540,000</div>
                                    <div class="stat-label">Ingreso Estimado</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="stat-card card">
                                    <div class="module-icon">
                                        <i class="fas fa-percentage"></i>
                                    </div>
                                    <div class="stat-number">83%</div>
                                    <div class="stat-label">Rentabilidad</div>
                                </div>
                            </div>
                        </div>
                        <!-- Tablas de Costos -->
                        <div class="row">
                            <div class="col-md-12">
                                <!-- Tabla de Costo Total -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-list me-2"></i>Detalle de Costos Totales
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Concepto</th>
                                                        <th>Unidad</th>
                                                        <th>Cantidad</th>
                                                        <th>Costo Unitario</th>
                                                        <th>Subtotal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Preparación del Terreno</td>
                                                        <td>Ha</td>
                                                        <td>1.5</td>
                                                        <td>$27,720</td>
                                                        <td>$41,580</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Siembra</td>
                                                        <td>Ha</td>
                                                        <td>1.5</td>
                                                        <td>$6,347</td>
                                                        <td>$9,520</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Cultivo</td>
                                                        <td>Ha</td>
                                                        <td>1.5</td>
                                                        <td>$15,020</td>
                                                        <td>$22,530</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Desvare</td>
                                                        <td>Ha</td>
                                                        <td>1.5</td>
                                                        <td>$2,467</td>
                                                        <td>$3,700</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Cosecha</td>
                                                        <td>Ha</td>
                                                        <td>1.5</td>
                                                        <td>$8,367</td>
                                                        <td>$12,550</td>
                                                    </tr>
                                                    <tr class="table-success">
                                                        <td colspan="4" class="fw-bold">TOTAL</td>
                                                        <td class="fw-bold">$92,880</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <!-- Tabla de Costo por Hectárea -->
                                <div class="card">
                                    <div class="card-header">
                                        <i class="fas fa-list me-2"></i>Detalle de Costos por Hectárea
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Concepto</th>
                                                        <th>Unidad</th>
                                                        <th>Cantidad</th>
                                                        <th>Costo Unitario</th>
                                                        <th>Subtotal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Preparación del Terreno</td>
                                                        <td>Ha</td>
                                                        <td>1</td>
                                                        <td>$27,720</td>
                                                        <td>$27,720</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Siembra</td>
                                                        <td>Ha</td>
                                                        <td>1</td>
                                                        <td>$6,347</td>
                                                        <td>$6,347</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Cultivo</td>
                                                        <td>Ha</td>
                                                        <td>1</td>
                                                        <td>$15,020</td>
                                                        <td>$15,020</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Desvare</td>
                                                        <td>Ha</td>
                                                        <td>1</td>
                                                        <td>$2,467</td>
                                                        <td>$2,467</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Cosecha</td>
                                                        <td>Ha</td>
                                                        <td>1</td>
                                                        <td>$8,367</td>
                                                        <td>$8,367</td>
                                                    </tr>
                                                    <tr class="table-success">
                                                        <td colspan="4" class="fw-bold">TOTAL POR HECTÁREA</td>
                                                        <td class="fw-bold">$60,580</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Módulo Análisis de Rentabilidad -->
                    <div id="rentabilidad-module" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2><i class="fas fa-chart-line me-2"></i>Análisis de Rentabilidad</h2>
                            <button class="btn btn-primary">
                                <i class="fas fa-sync me-1"></i> Actualizar Análisis
                            </button>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <i class="fas fa-sliders-h me-2"></i>Parámetros
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Rendimiento (ton/ha)</label>
                                            <input type="number" class="form-control" value="40">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Precio de Venta ($/ton)</label>
                                            <input type="number" class="form-control" value="9000">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Hectáreas</label>
                                            <input type="number" class="form-control" value="1.5">
                                        </div>
                                        <button class="btn btn-primary w-100">Calcular</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <i class="fas fa-chart-bar me-2"></i>Resultados del Análisis
                                    </div>
                                    <div class="card-body">
                                        <div class="chart-container">
                                            <canvas id="rentabilidadChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <i class="fas fa-table me-2"></i>Comparativa por Escenarios
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Escenario</th>
                                                        <th>Rendimiento</th>
                                                        <th>Precio</th>
                                                        <th>Ingreso</th>
                                                        <th>Costo</th>
                                                        <th>Utilidad</th>
                                                        <th>Rentabilidad</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Mínimo</td>
                                                        <td>35 ton/ha</td>
                                                        <td>$7,500/ton</td>
                                                        <td>$393,750</td>
                                                        <td>$92,880</td>
                                                        <td>$299,870</td>
                                                        <td>76%</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Probable</td>
                                                        <td>40 ton/ha</td>
                                                        <td>$9,000/ton</td>
                                                        <td>$540,000</td>
                                                        <td>$92,880</td>
                                                        <td>$447,120</td>
                                                        <td>83%</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Máximo</td>
                                                        <td>45 ton/ha</td>
                                                        <td>$10,500/ton</td>
                                                        <td>$708,750</td>
                                                        <td>$92,880</td>
                                                        <td>$615,870</td>
                                                        <td>97%</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Módulo Reportes -->
                    <div id="reportes-module" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2><i class="fas fa-file-alt me-2"></i>Generación de Reportes</h2>
                            <div>
                                <button class="btn btn-primary me-2">
                                    <i class="fas fa-file-pdf me-1"></i> PDF
                                </button>
                                <button class="btn btn-success">
                                    <i class="fas fa-file-excel me-1"></i> Excel
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-file-invoice fa-3x mb-3" style="color: #2e7d32;"></i>
                                        <h5>Presupuesto Detallado</h5>
                                        <p class="text-muted">Costos por actividad y hectárea</p>
                                        <button class="btn btn-primary btn-sm">Generar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-chart-pie fa-3x mb-3" style="color: #ff9800;"></i>
                                        <h5>Análisis de Costos</h5>
                                        <p class="text-muted">Distribución por categorías</p>
                                        <button class="btn btn-primary btn-sm">Generar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-chart-line fa-3x mb-3" style="color: #4caf50;"></i>
                                        <h5>Rentabilidad</h5>
                                        <p class="text-muted">Comparativa por ciclos</p>
                                        <button class="btn btn-primary btn-sm">Generar</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas fa-history fa-3x mb-3" style="color: #9c27b0;"></i>
                                        <h5>Historial de Actividades</h5>
                                        <p class="text-muted">Registro de ejecución</p>
                                        <button class="btn btn-primary btn-sm">Generar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card mt-4">
                            <div class="card-header">
                                <i class="fas fa-filter me-2"></i>Filtros para Reportes
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="form-label">Cultivo</label>
                                        <select class="form-control">
                                            <option>Papa Blanca</option>
                                            <option>Papa Amarilla</option>
                                            <option>Papa Roja</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Zona</label>
                                        <select class="form-control">
                                            <option>Zona A</option>
                                            <option>Zona B</option>
                                            <option>Zona C</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Ciclo</label>
                                        <select class="form-control">
                                            <option>2023</option>
                                            <option>2024</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Tecnología</label>
                                        <select class="form-control">
                                            <option>Convencional</option>
                                            <option>Orgánica</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Fecha Inicio</label>
                                        <input type="date" class="form-control">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Fecha Fin</label>
                                        <input type="date" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Módulo Administración de Usuarios -->
                    <div id="usuarios-module" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2><i class="fas fa-users me-2"></i>Administración de Usuarios</h2>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#nuevoUsuarioModal">
                                <i class="fas fa-user-plus me-1"></i> Nuevo Usuario
                            </button>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <i class="fas fa-list me-2"></i>Listado de Usuarios
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nombre</th>
                                                <th>Email</th>
                                                <th>Rol</th>
                                                <th>Estado</th>
                                                <th>Último Acceso</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Juan Pérez</td>
                                                <td>juan@agro.com</td>
                                                <td>Agricultor</td>
                                                <td><span class="badge bg-success">Activo</span></td>
                                                <td>15/03/2024 14:30</td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
                                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>María González</td>
                                                <td>maria@agro.com</td>
                                                <td>Administrador</td>
                                                <td><span class="badge bg-success">Activo</span></td>
                                                <td>14/03/2024 10:15</td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
                                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Carlos López</td>
                                                <td>carlos@agro.com</td>
                                                <td>Consultor</td>
                                                <td><span class="badge bg-warning">Inactivo</span></td>
                                                <td>10/03/2024 09:45</td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></button>
                                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modals -->
    <div class="modal fade" id="nuevoCostoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Nuevo Costo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Concepto</label>
                        <input type="text" class="form-control" placeholder="Ej: Renta de Terrenos/Bodegas">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categoría</label>
                        <select class="form-control">
                            <option>Preparación del Terreno</option>
                            <option>Siembra</option>
                            <option>Cultivo</option>
                            <option>Desvare</option>
                            <option>Cosecha</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unidad</label>
                        <input type="text" class="form-control" placeholder="Ej: Ha, Jornal, Kg, Lt">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cantidad</label>
                        <input type="number" class="form-control" placeholder="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Costo Unitario</label>
                        <input type="number" class="form-control" placeholder="0.00">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary">Guardar Costo</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="nuevoInsumoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-box me-2"></i>Nuevo Insumo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Insumo</label>
                        <input type="text" class="form-control" placeholder="Ej: Semilla Papa Blanca">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categoría</label>
                        <select class="form-control">
                            <option>Preparación del Terreno</option>
                            <option>Siembra</option>
                            <option>Cultivo</option>
                            <option>Desvare</option>
                            <option>Cosecha</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unidad</label>
                        <input type="text" class="form-control" placeholder="Ej: Kg, Bolsa, Litro">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Precio Unitario</label>
                        <input type="number" class="form-control" placeholder="0.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stock Disponible</label>
                        <input type="number" class="form-control" placeholder="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Proveedor</label>
                        <input type="text" class="form-control" placeholder="Nombre del proveedor">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary">Guardar Insumo</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="nuevoPersonalModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Nuevo Personal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" placeholder="Ej: Juan Pérez">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipo</label>
                        <select class="form-control">
                            <option>Temporal</option>
                            <option>Permanente</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Actividad</label>
                        <input type="text" class="form-control" placeholder="Ej: Siembra">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Costo por Día</label>
                        <input type="number" class="form-control" placeholder="0.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Días Trabajados</label>
                        <input type="number" class="form-control" placeholder="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary">Guardar Personal</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="nuevoJornaleroModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-friends me-2"></i>Nuevo Jornalero</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre Completo</label>
                        <input type="text" class="form-control" placeholder="Ej: Carlos López">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unidad de Pago</label>
                        <select class="form-control">
                            <option>Reja</option>
                            <option>Arpilla</option>
                            <option>Jornal</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Costo por Unidad</label>
                        <input type="number" class="form-control" placeholder="0.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Unidades Trabajadas</label>
                        <input type="number" class="form-control" placeholder="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha</label>
                        <input type="date" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary">Guardar Jornalero</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="nuevaRentaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-landmark me-2"></i>Nueva Renta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Ubicación</label>
                        <input type="text" class="form-control" placeholder="Ej: Zona A - Parcela 1">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Superficie (Ha)</label>
                        <input type="number" class="form-control" placeholder="0.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Costo por Hectárea</label>
                        <input type="number" class="form-control" placeholder="0.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha Inicio</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha Fin</label>
                        <input type="date" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary">Guardar Renta</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="nuevoPresupuestoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-calculator me-2"></i>Nuevo Presupuesto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Presupuesto</label>
                        <input type="text" class="form-control" placeholder="Ej: Ciclo 2024 - Zona A">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hectáreas</label>
                        <input type="number" class="form-control" value="1.5">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cultivo</label>
                        <select class="form-control">
                            <option>Papa Blanca</option>
                            <option>Papa Amarilla</option>
                            <option>Papa Roja</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tecnología</label>
                        <select class="form-control">
                            <option>Convencional</option>
                            <option>Orgánica</option>
                            <option>Hidropónica</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary">Crear Presupuesto</button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Login functionality
            const loginForm = document.getElementById('login-form');
            const loginScreen = document.getElementById('login-screen');
            const mainApp = document.getElementById('main-app');
            const logoutBtn = document.getElementById('logout-btn');
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                // Simular login exitoso
                loginScreen.style.display = 'none';
                mainApp.style.display = 'block';
            });
            logoutBtn.addEventListener('click', function(e) {
                e.preventDefault();
                mainApp.style.display = 'none';
                loginScreen.style.display = 'flex';
            });
            // Navigation between modules
            const navLinks = document.querySelectorAll('.sidebar .nav-link');
            const modules = document.querySelectorAll('[id$="-module"]');
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    // Remove active class from all links
                    navLinks.forEach(l => l.classList.remove('active'));
                    // Add active class to clicked link
                    this.classList.add('active');
                    // Hide all modules
                    modules.forEach(module => {
                        module.style.display = 'none';
                    });
                    // Show corresponding module
                    const module = this.getAttribute('data-module');
                    const moduleElement = document.getElementById(module + '-module');
                    if (moduleElement) {
                        moduleElement.style.display = 'block';
                        // Initialize charts if needed
                        if (module === 'presupuestal') {
                            initCharts();
                        } else if (module === 'rentabilidad') {
                            initRentabilidadChart();
                        } else if (module === 'dashboard') {
                            initDashboardChart();
                        }
                    }
                });
            });
            // Importar costos functionality
            const importarCostosBtn = document.getElementById('importarCostosBtn');
            // Creamos el área de carga dinámicamente para evitar errores
            let uploadArea = null;
            const fileInput = document.createElement('input');
            fileInput.type = 'file';
            fileInput.accept = '.xlsx, .xls';
            fileInput.style.display = 'none';
            document.body.appendChild(fileInput);
            if (importarCostosBtn) {
                importarCostosBtn.addEventListener('click', function() {
                    // Crear área de carga si no existe
                    if (!uploadArea) {
                        uploadArea = document.createElement('div');
                        uploadArea.className = 'upload-area mb-4';
                        uploadArea.innerHTML = `
                            <i class="fas fa-file-excel"></i>
                            <h5>Importar datos desde Excel</h5>
                            <p>Arrastra y suelta tu archivo aquí o haz clic para seleccionarlo</p>
                            <button class="btn btn-primary mt-2" id="selectFileBtn">Seleccionar archivo</button>
                        `;
                        importarCostosBtn.parentNode.insertBefore(uploadArea, importarCostosBtn.nextSibling);
                        // Agregar evento al botón de selección
                        const selectFileBtn = uploadArea.querySelector('#selectFileBtn');
                        selectFileBtn.addEventListener('click', function() {
                            fileInput.click();
                        });
                    }
                    uploadArea.style.display = 'block';
                });
            }
            fileInput.addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    const fileName = file.name;
                    const fileSize = (file.size / 1024 / 1024).toFixed(2); // MB
                    alert(`Archivo seleccionado: ${fileName}
Tamaño: ${fileSize} MB
El archivo se procesaría para importar los datos de costos.`);
                    // Aquí iría la lógica real para procesar el archivo Excel
                    // En una implementación real, se usaría una librería como SheetJS
                    if (uploadArea) uploadArea.style.display = 'none';
                }
            });
            // Initialize charts
            function initCharts() {
                initPrecioChart();
            }
            function initDashboardChart() {
                const ctx = document.getElementById('dashboardChart');
                if (ctx) {
                    if (window.dashboardChartInstance) {
                        window.dashboardChartInstance.destroy();
                    }
                    window.dashboardChartInstance = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: ['Preparación', 'Siembra', 'Cultivo', 'Desvare', 'Cosecha'],
                            datasets: [{
                                label: 'Costo ($)',
                                data: [41580, 9520, 22530, 3700, 12550],
                                backgroundColor: [
                                    '#2e7d32',
                                    '#66bb6a',
                                    '#ff9800',
                                    '#4caf50',
                                    '#8bc34a'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                }
            }
            function initRentabilidadChart() {
                const ctx = document.getElementById('rentabilidadChart');
                if (ctx) {
                    if (window.rentabilidadChartInstance) {
                        window.rentabilidadChartInstance.destroy();
                    }
                    window.rentabilidadChartInstance = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: ['Mínimo', 'Probable', 'Máximo'],
                            datasets: [{
                                label: 'Utilidad ($)',
                                data: [299870, 447120, 615870],
                                backgroundColor: [
                                    '#f44336',
                                    '#2e7d32',
                                    '#4caf50'
                                ]
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                }
            }
            function initPrecioChart() {
                const ctx = document.getElementById('precioChart');
                if (ctx) {
                    if (window.precioChartInstance) {
                        window.precioChartInstance.destroy();
                    }
                    // Generar datos simulados para los últimos 30 días
                    const now = new Date();
                    const labels = [];
                    const data = [];
                    let basePrice = 8800;
                    for (let i = 29; i >= 0; i--) {
                        const date = new Date(now);
                        date.setDate(date.getDate() - i);
                        labels.push(date.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit' }));
                        // Simular variación aleatoria
                        const variation = (Math.random() - 0.5) * 400;
                        basePrice += variation;
                        data.push(basePrice);
                    }
                    window.precioChartInstance = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Precio Papa Blanca ($/ton)',
                                data: data,
                                borderColor: '#2e7d32',
                                backgroundColor: 'rgba(46, 125, 50, 0.1)',
                                borderWidth: 2,
                                fill: true,
                                tension: 0.1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: false
                                }
                            }
                        }
                    });
                }
            }
            // Simular actualización en tiempo real del precio
            function actualizarPrecioEnTiempoReal() {
                const precioElement = document.getElementById('precio-papa');
                const cambioElement = document.getElementById('cambio-precio');
                const fechaElement = document.getElementById('fecha-actualizacion');
                if (precioElement && cambioElement && fechaElement) {
                    // Simular variación aleatoria
                    const variacion = (Math.random() - 0.5) * 200;
                    const precioActual = parseFloat(precioElement.textContent.replace('$', '').replace(',', ''));
                    const nuevoPrecio = precioActual + variacion;
                    precioElement.textContent = '$' + nuevoPrecio.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    // Actualizar cambio porcentual
                    const cambioPorcentual = ((nuevoPrecio - precioActual) / precioActual * 100);
                    cambioElement.innerHTML = (cambioPorcentual >= 0 ? 
                        `<i class="fas fa-arrow-up"></i> +${cambioPorcentual.toFixed(2)}%` : 
                        `<i class="fas fa-arrow-down"></i> ${cambioPorcentual.toFixed(2)}%`);
                    cambioElement.className = 'price-change ms-2 ' + (cambioPorcentual >= 0 ? 'positive' : 'negative');
                    // Actualizar fecha
                    const now = new Date();
                    fechaElement.textContent = now.toLocaleDateString('es-ES') + ' ' + now.toLocaleTimeString('es-ES');
                }
            }
            // Inicializar gráficos al cargar
            initCharts();
            initDashboardChart();
            // Actualizar precio cada 5 segundos
            setInterval(actualizarPrecioEnTiempoReal, 5000);
        });
    </script>
</body>
</html>
