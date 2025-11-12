<?php
// /Ubuntu/var/www/html/etlhub/templates/Pages/home.php
// Dashboard de exemplo com dados falsos de carregamento de ETL (estilo AdminLTE3)

// Dados falsos
$today = date('Y-m-d');
$jobs = [
    ['id'=>1,'name'=>'users_import','status'=>'Concluído','rows'=>12450,'duration'=>'00:02:13','time'=>'08:12','date'=>$today],
    ['id'=>2,'name'=>'orders_sync','status'=>'Falha','rows'=>0,'duration'=>'00:00:35','time'=>'09:05','date'=>$today],
    ['id'=>3,'name'=>'products_upsert','status'=>'Em andamento','rows'=>342,'duration'=>'00:01:05','time'=>'10:21','date'=>$today],
    ['id'=>4,'name'=>'sales_aggregate','status'=>'Concluído','rows'=>5600,'duration'=>'00:04:10','time'=>'11:00','date'=>$today],
    ['id'=>5,'name'=>'customers_update','status'=>'Concluído','rows'=>230,'duration'=>'00:00:40','time'=>'11:30','date'=>$today],
];

$totalJobs = count($jobs);
$completed = count(array_filter($jobs, fn($j)=>$j['status']=='Concluído'));
$failed = count(array_filter($jobs, fn($j)=>$j['status']=='Falha'));
$running = count(array_filter($jobs, fn($j)=>$j['status']=='Em andamento'));

// Dados para gráfico (últimos 7 dias - fake)
$days = [];
$loads = [];
for ($i=6;$i>=0;$i--){
    $d = date('d/m', strtotime("-{$i} days"));
    $days[] = $d;
    // gerar números falsos de linhas processadas
    $loads[] = rand(2000, 15000);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>ETL Hub - Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- AdminLTE 3 via CDN (inclui Bootstrap 4 e FontAwesome) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">
    <style>
        /* Pequenos ajustes visuais */
        .small-box .inner { text-align: left; }
        .table-sm td, .table-sm th { padding: .3rem; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
    <!-- Content Header -->
    <section class="content-header p-3">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Dashboard ETL <small class="text-muted">Visão geral</small></h1>
                </div>
                <div class="col-sm-6 text-right">
                    <span class="badge badge-secondary">Data: <?php echo date('d/m/Y'); ?></span>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content p-3">
        <div class="container-fluid">
            <!-- Small boxes -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?php echo number_format($totalJobs); ?></h3>
                            <p>Jobs hoje</p>
                        </div>
                        <div class="icon"><i class="fas fa-tasks"></i></div>
                        <a href="#" class="small-box-footer">Detalhes <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?php echo number_format($completed); ?></h3>
                            <p>Concluídos</p>
                        </div>
                        <div class="icon"><i class="fas fa-check-circle"></i></div>
                        <a href="#" class="small-box-footer">Ver relatórios <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3><?php echo number_format($failed); ?></h3>
                            <p>Falhas</p>
                        </div>
                        <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
                        <a href="#" class="small-box-footer">Investigar <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?php echo number_format($running); ?></h3>
                            <p>Em andamento</p>
                        </div>
                        <div class="icon"><i class="fas fa-spinner"></i></div>
                        <a href="#" class="small-box-footer">Monitorar <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Row: Chart + Recent jobs -->
            <div class="row">
                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-header border-0">
                            <h3 class="card-title">Volumes processados (últimos 7 dias)</h3>
                            <div class="card-tools">
                                <button class="btn btn-tool" title="Atualizar" id="reloadChart"><i class="fas fa-sync-alt"></i></button>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="loadsChart" style="height:250px;"></canvas>
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-4 text-center">
                                    <h5 class="mb-0"><?php echo number_format(array_sum($loads)); ?></h5>
                                    <span class="text-muted">Total linhas</span>
                                </div>
                                <div class="col-4 text-center">
                                    <h5 class="mb-0"><?php echo number_format(max($loads)); ?></h5>
                                    <span class="text-muted">Máximo/dia</span>
                                </div>
                                <div class="col-4 text-center">
                                    <h5 class="mb-0"><?php echo number_format((int)(array_sum($loads)/count($loads))); ?></h5>
                                    <span class="text-muted">Média/dia</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Jobs recentes</h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Job</th>
                                        <th>Status</th>
                                        <th>Linhas</th>
                                        <th>Tempo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($jobs as $j): ?>
                                    <tr>
                                        <td><?php echo $j['id']; ?></td>
                                        <td><?php echo htmlspecialchars($j['name']); ?><br><small class="text-muted"><?php echo $j['date'].' '.$j['time']; ?></small></td>
                                        <td>
                                            <?php if($j['status']=='Concluído'): ?>
                                                <span class="badge badge-success"><?php echo $j['status']; ?></span>
                                            <?php elseif($j['status']=='Falha'): ?>
                                                <span class="badge badge-danger"><?php echo $j['status']; ?></span>
                                            <?php else: ?>
                                                <span class="badge badge-warning"><?php echo $j['status']; ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo number_format($j['rows']); ?></td>
                                        <td><?php echo $j['duration']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer text-right">
                            <a href="#" class="btn btn-sm btn-primary">Ver todos</a>
                        </div>
                    </div>

                    <!-- SLA / Progress -->
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">SLA diário</h5>
                            <?php
                                $slaPercent = 92; // valor fake
                            ?>
                            <div class="progress mb-2" style="height:18px;">
                                <div class="progress-bar <?php echo $slaPercent>=95 ? 'bg-success' : ($slaPercent>=80 ? 'bg-warning' : 'bg-danger'); ?>" role="progressbar" style="width: <?php echo $slaPercent; ?>%;" aria-valuenow="<?php echo $slaPercent; ?>" aria-valuemin="0" aria-valuemax="100"><?php echo $slaPercent; ?>%</div>
                            </div>
                            <small class="text-muted">Percentual de jobs completados dentro do SLA</small>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Recent errors / timeline (exemplo) -->
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Últimas falhas</h3>
                            <div class="card-tools">
                                <span class="text-muted">2 registros</span>
                            </div>
                        </div>
                        <div class="card-body p-3">
                            <div class="timeline">
                                <div class="timeline-item">
                                    <h6 class="timeline-header"><i class="fas fa-exclamation-circle text-danger mr-2"></i> orders_sync - Falha em 09:05</h6>
                                    <div class="timeline-body text-muted small">Erro de conexão com o serviço externo. Código: ECONNREFUSED. Tentativas: 3</div>
                                </div>
                                <div class="timeline-item">
                                    <h6 class="timeline-header"><i class="fas fa-exclamation-triangle text-warning mr-2"></i> export_archive - Atrasado</h6>
                                    <div class="timeline-body text-muted small">Job ficou acima do tempo esperado. Durou 00:12:30 (threshold 00:05:00)</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <a href="#" class="btn btn-sm btn-outline-secondary">Abrir logs</a>
                        </div>
                    </div>
                </div>

                <!-- KPIs / quick actions -->
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Ações rápidas</h3>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <button class="btn btn-success btn-block mb-2"><i class="fas fa-play mr-1"></i> Executar Job</button>
                                </div>
                                <div class="col-6">
                                    <button class="btn btn-danger btn-block mb-2"><i class="fas fa-ban mr-1"></i> Parar Job</button>
                                </div>
                            </div>
                            <hr>
                            <p class="small text-muted">Última sincronização: <?php echo date('H:i:s'); ?> | Ambiente: produção</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- JS: jQuery, Bootstrap, AdminLTE, Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const ctx = document.getElementById('loadsChart').getContext('2d');
    const labels = <?php echo json_encode($days); ?>;
    const dataVals = <?php echo json_encode($loads); ?>;

    const loadsChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Linhas processadas',
                data: dataVals,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0,123,255,0.15)',
                fill: true,
                tension: 0.25,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                x: { display: true },
                y: { display: true, beginAtZero: true }
            }
        }
    });

    // Simular reload do gráfico com novos dados fake
    $('#reloadChart').on('click', function(){
        const newData = dataVals.map(v => Math.max(0, v + Math.round((Math.random()-0.5)*2000)));
        loadsChart.data.datasets[0].data = newData;
        loadsChart.update();
    });
});
</script>
</body>
</html>