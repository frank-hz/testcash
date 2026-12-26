<!doctype html>
<html lang="es" data-rp-theme="light">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Dashboard — Replicant</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" />
        <link rel="stylesheet" href="/css/replicant.css" />
        <link rel="stylesheet" href="/css/dashboard.css">
    </head>
    <body style="margin: 0">
        <div class="rp-dash">
            <input type="checkbox" id="rp-nav" class="rp-dash-toggle" aria-label="Abrir menú" />
            <label for="rp-nav" class="rp-dash-backdrop"></label>

            <!-- Sidebar -->
            <aside class="rp-dash-sidebar">
                <a href="#" class="rp-dash-brand"><i class="bx bxs-bar-chart-alt-2"></i>Replic<b>ant</b></a>

                <span class="rp-dash-section">General</span>
                <ul class="rp-dash-nav">
                    <li>
                        <a href="#" class="rp-dash-link is-active"><i class="bx bx-home-alt"></i>Resumen</a>
                    </li>
                    <li>
                        <a href="#" class="rp-dash-link"><i class="bx bx-line-chart"></i>Analítica</a>
                    </li>
                    <li>
                        <a href="#" class="rp-dash-link"><i class="bx bx-receipt"></i>Pedidos</a>
                    </li>
                </ul>

                <span class="rp-dash-section">Cuenta</span>
                <ul class="rp-dash-nav">
                    <li>
                        <a href="#" class="rp-dash-link"><i class="bx bx-user"></i>Clientes</a>
                    </li>
                    <li>
                        <a href="#" class="rp-dash-link"><i class="bx bx-cog"></i>Ajustes</a>
                    </li>
                </ul>

                <div class="rp-dash-user">
                    <span class="rp-avatar">JH</span>
                    <div>Jan H.<small>Administrador</small></div>
                </div>
            </aside>

            <!-- Contenido -->
            <div class="rp-dash-main">
                <header class="rp-dash-topbar">
                    <label for="rp-nav" class="rp-dash-menu" aria-label="Menú">☰</label>
                    <div class="rp-search"><input class="rp-input" type="search" placeholder="Buscar…" /></div>
                    <div class="rp-dash-actions">
                        <button
                            class="rp-btn rp-btn-ghost rp-btn-sm"
                            onclick="document.documentElement.dataset.rpTheme = document.documentElement.dataset.rpTheme === 'dark' ? 'light' : 'dark'"
                        >
                            Tema
                        </button>
                        <span class="rp-avatar">JH</span>
                    </div>
                </header>

                <main class="rp-dash-content">
                    <div class="rp-card">
                        <?= print_r($clientes); ?>
                    </div>
                    <div class="rp-dash-head">
                        <h1 class="rp-dash-title">Resumen<small>Últimos 30 días</small></h1>
                        <button class="rp-btn rp-btn-primary"><i class="bx bx-plus"></i>Nuevo pedido</button>
                    </div>

                    <!-- Métricas -->
                    <div class="rp-grid">
                        <div class="rp-card rp-stat rp-col-12 rp-col-sm-6 rp-col-xl-3">
                            <span class="rp-stat-label">Ingresos</span>
                            <span class="rp-stat-value">S/ 48,230</span>
                            <span class="rp-stat-delta rp-stat-up">▲ 12.4% <span>vs. mes anterior</span></span>
                        </div>
                        <div class="rp-card rp-stat rp-col-12 rp-col-sm-6 rp-col-xl-3">
                            <span class="rp-stat-label">Pedidos</span>
                            <span class="rp-stat-value">1,284</span>
                            <span class="rp-stat-delta rp-stat-up">▲ 4.1% <span>vs. mes anterior</span></span>
                        </div>
                        <div class="rp-card rp-stat rp-col-12 rp-col-sm-6 rp-col-xl-3">
                            <span class="rp-stat-label">Clientes nuevos</span>
                            <span class="rp-stat-value">312</span>
                            <span class="rp-stat-delta rp-stat-down">▼ 2.3% <span>vs. mes anterior</span></span>
                        </div>
                        <div class="rp-card rp-stat rp-col-12 rp-col-sm-6 rp-col-xl-3">
                            <span class="rp-stat-label">Tasa de conversión</span>
                            <span class="rp-stat-value">3.8%</span>
                            <span class="rp-stat-delta rp-stat-up">▲ 0.6% <span>vs. mes anterior</span></span>
                        </div>
                    </div>

                    <!-- Gráfico + medidores -->
                    <div class="rp-grid">
                        <div class="rp-card rp-col-12 rp-col-lg-8">
                            <h2 class="rp-card-title">Ventas por día</h2>
                            <div class="rp-bars">
                                <span style="--h: 45%" data-label="Lun"></span>
                                <span style="--h: 70%" data-label="Mar"></span>
                                <span style="--h: 55%" data-label="Mié"></span>
                                <span style="--h: 90%" data-label="Jue" class="is-active"></span>
                                <span style="--h: 65%" data-label="Vie"></span>
                                <span style="--h: 80%" data-label="Sáb"></span>
                                <span style="--h: 40%" data-label="Dom"></span>
                            </div>
                        </div>

                        <div class="rp-card rp-stack rp-col-12 rp-col-lg-4">
                            <h2 class="rp-card-title" style="margin: 0">Objetivos</h2>
                            <div class="rp-meter">
                                <div class="rp-meter-head">Ventas <span>82%</span></div>
                                <progress class="rp-progress" value="82" max="100"></progress>
                            </div>
                            <div class="rp-meter">
                                <div class="rp-meter-head">Nuevos clientes <span>54%</span></div>
                                <progress class="rp-progress" value="54" max="100"></progress>
                            </div>
                            <div class="rp-meter">
                                <div class="rp-meter-head">Satisfacción <span>91%</span></div>
                                <progress class="rp-progress" value="91" max="100"></progress>
                            </div>
                        </div>
                    </div>

                    <!-- Tabla -->
                    <div class="rp-table-wrap">
                        <table class="rp-table">
                            <thead>
                                <tr>
                                    <th>Pedido</th>
                                    <th>Cliente</th>
                                    <th>Estado</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#1042</td>
                                    <td>Ana Ríos</td>
                                    <td><span class="rp-tag rp-tag-success">Pagado</span></td>
                                    <td>S/ 320.00</td>
                                </tr>
                                <tr>
                                    <td>#1041</td>
                                    <td>Luis Pérez</td>
                                    <td><span class="rp-tag rp-tag-warning">Pendiente</span></td>
                                    <td>S/ 148.50</td>
                                </tr>
                                <tr>
                                    <td>#1040</td>
                                    <td>María Soto</td>
                                    <td><span class="rp-tag rp-tag-danger">Cancelado</span></td>
                                    <td>S/ 89.90</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
