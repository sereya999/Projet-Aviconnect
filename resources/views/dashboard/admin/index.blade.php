@extends('layouts.app')

@section('title', 'Tableau de Bord - Administrateur')
@section('page-title', 'Panel d\'Administration')

@section('content')
<!-- Info boxes -->
<div class="row">
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm">
                <i class="bi bi-people-fill"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Utilisateurs</span>
                <span class="info-box-number">
                    {{ $stats['totalUsers'] }}
                </span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
    <!-- /.col -->
    
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-success shadow-sm">
                <i class="bi bi-box-seam-fill"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Produits</span>
                <span class="info-box-number">
                    {{ $stats['totalProducts'] }}
                </span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
    <!-- /.col -->
    
    <!-- fix for small devices only -->
    <div class="clearfix hidden-md-up d-block d-sm-none"></div>
    
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm">
                <i class="bi bi-chat-text-fill"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Avis</span>
                <span class="info-box-number">
                    {{ $stats['totalReviews'] }}
                </span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
    <!-- /.col -->
    
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-danger shadow-sm">
                <i class="bi bi-hand-thumbs-up-fill"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Likes</span>
                <span class="info-box-number">
                    {{ $stats['totalLikes'] }}
                </span>
            </div>
            <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
    </div>
    <!-- /.col -->
</div>
<!-- /.row -->

<!-- Deuxième ligne de statistiques - Version avancée -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title">Rapport de performance mensuel</h5>
                <div class="card-tools"></div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-md-8">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <strong>Statistiques mensuelles: {{ now()->format('M Y') }}</strong>
                            </div>         
                        </div>
                        <div style="position: relative; height: 300px;">
                            <canvas id="monthlyActivityChart"></canvas>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="percentage-summary">
                            @php
                                $maxValue = max([
                                    $stats['productsThisMonth'], 
                                    $stats['reviewsThisMonth'], 
                                    $stats['likesThisMonth'], 
                                    $stats['dislikesThisMonth']
                                ]);
                                
                                $productsPercent = $maxValue > 0 ? ($stats['productsThisMonth'] / $maxValue) * 100 : 0;
                                $reviewsPercent = $maxValue > 0 ? ($stats['reviewsThisMonth'] / $maxValue) * 100 : 0;
                                $likesPercent = $maxValue > 0 ? ($stats['likesThisMonth'] / $maxValue) * 100 : 0;
                                $dislikesPercent = $maxValue > 0 ? ($stats['dislikesThisMonth'] / $maxValue) * 100 : 0;
                            @endphp
                            <div class="d-flex flex-column gap-3">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-primary me-2 p-2">
                                        <i class="bi bi-circle-fill me-1"></i>
                                    </span>
                                    <div class="w-100">
                                        <div class="d-flex justify-content-between">
                                            <span>Produits</span>
                                            <strong>{{ number_format($productsPercent, 1) }}%</strong>
                                        </div>
                                        <div class="progress mt-1" style="height: 6px;">
                                            <div class="progress-bar bg-primary" style="width: {{ $productsPercent }}%"></div>
                                        </div>
                                        <small class="text-muted d-block mt-1">{{ $stats['productsThisMonth'] }} produits</small>
                                    </div>
                                </div>
                                
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-success me-2 p-2">
                                        <i class="bi bi-circle-fill me-1"></i>
                                    </span>
                                    <div class="w-100">
                                        <div class="d-flex justify-content-between">
                                            <span>Avis</span>
                                            <strong>{{ number_format($reviewsPercent, 1) }}%</strong>
                                        </div>
                                        <div class="progress mt-1" style="height: 6px;">
                                            <div class="progress-bar bg-success" style="width: {{ $reviewsPercent }}%"></div>
                                        </div>
                                        <small class="text-muted d-block mt-1">{{ $stats['reviewsThisMonth'] }} avis</small>
                                    </div>
                                </div>
                                
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-warning me-2 p-2">
                                        <i class="bi bi-circle-fill me-1"></i>
                                    </span>
                                    <div class="w-100">
                                        <div class="d-flex justify-content-between">
                                            <span>Likes</span>
                                            <strong>{{ number_format($likesPercent, 1) }}%</strong>
                                        </div>
                                        <div class="progress mt-1" style="height: 6px;">
                                            <div class="progress-bar bg-warning" style="width: {{ $likesPercent }}%"></div>
                                        </div>
                                        <small class="text-muted d-block mt-1">{{ $stats['likesThisMonth'] }} likes</small>
                                    </div>
                                </div>
                                
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-danger me-2 p-2">
                                        <i class="bi bi-circle-fill me-1"></i>
                                    </span>
                                    <div class="w-100">
                                        <div class="d-flex justify-content-between">
                                            <span>Dislikes</span>
                                            <strong>{{ number_format($dislikesPercent, 1) }}%</strong>
                                        </div>
                                        <div class="progress mt-1" style="height: 6px;">
                                            <div class="progress-bar bg-danger" style="width: {{ $dislikesPercent }}%"></div>
                                        </div>
                                        <small class="text-muted d-block mt-1">{{ $stats['dislikesThisMonth'] }} dislikes</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Row-->
            </div>
            <!-- ./card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.col -->
</div>
<!-- /.row -->

<!-- Graphiques ou tableau récent -->
<div class="row mt-4">
    <div class="col-md-6">
        <!-- PRODUCT LIST -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Produits récents</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                    </button>
                    <button type="button" class="btn btn-tool" data-lte-toggle="card-remove">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body p-0">
                <div class="px-2">
                    @if($stats['recentProducts']->count() > 0)
                        @foreach($stats['recentProducts'] as $product)
                            <div class="d-flex border-top py-2 px-1">
                                <div class="col-2">
                                    @if($product->media->count() > 0)
                                        @if(in_array($product->media[0]->file_type, ['image/jpeg', 'image/png', 'image/gif']))
                                            <img src="{{ asset($product->media[0]->file_path) }}" 
                                                 alt="{{ $product->title }}" 
                                                 class="rounded"
                                                 style="width: 50px; height: 50px; object-fit: cover;">
                                        @elseif($product->media[0]->file_type == 'video/mp4')
                                            <div class="bg-dark rounded d-flex align-items-center justify-content-center"
                                                 style="width: 50px; height: 50px;">
                                                <i class="bi bi-play-circle-fill text-white fs-6"></i>
                                            </div>
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                                 style="width: 50px; height: 50px;">
                                                <i class="bi bi-file-earmark text-secondary fs-6"></i>
                                            </div>
                                        @endif
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                             style="width: 50px; height: 50px;">
                                            <i class="bi bi-image text-secondary fs-6"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-10">
                                    <a href="javascript:void(0)" class="fw-bold" style="text-decoration: none;">
                                        {{ $product->title }}
                                        @php
                                            $likeCount = $product->likes()->where('type', 'like')->count();
                                            $dislikeCount = $product->likes()->where('type', 'dislike')->count();
                                            
                                            // Choisir la couleur du badge en fonction du ratio likes/dislikes
                                            if($likeCount + $dislikeCount > 0) {
                                                $likePercentage = ($likeCount / ($likeCount + $dislikeCount)) * 100;
                                                if($likePercentage >= 70) {
                                                    $badgeClass = 'text-bg-success';
                                                } elseif($likePercentage >= 40) {
                                                    $badgeClass = 'text-bg-warning';
                                                } else {
                                                    $badgeClass = 'text-bg-danger';
                                                }
                                            } else {
                                                $badgeClass = 'text-bg-secondary';
                                            }
                                        @endphp
                                        <span class="badge {{ $badgeClass }} float-end">
                                            <i class="bi bi-hand-thumbs-up-fill me-1"></i>{{ $likeCount }}
                                            <i class="bi bi-hand-thumbs-down-fill ms-2 me-1"></i>{{ $dislikeCount }}
                                        </span>
                                    </a>
                                    <div class="text-truncate">
                                        {!! Str::limit(strip_tags($product->description, '<b><i><u><em><strong><h1><h2>'), 100) !!}
                                    </div>
                                    <small class="text-muted">
                                        Ajouté {{ $product->created_at->locale('fr')->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                            <!-- /.item -->
                        @endforeach
                    @else
                        <div class="p-3 text-center">
                            <p class="text-muted">Aucun produit récent.</p>
                        </div>
                    @endif
                </div>
            </div>
            <!-- /.card-body -->
            <div class="card-footer text-center">
                <a href="{{ route('products.index') }}" class="uppercase" style="text-decoration: none;">Voir tous les produits</a>
            </div>
            <!-- /.card-footer -->
        </div>
        <!-- /.card -->
    </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Graphique Chart.js pour l'activité mensuelle (courbes)
    const monthlyActivityChart = document.getElementById('monthlyActivityChart');
    if (monthlyActivityChart) {
        const ctx = monthlyActivityChart.getContext('2d');
        
        // Récupérer les données mensuelles ou utiliser des données par défaut
        const monthlyData = @json($stats['monthlyData'] ?? null);
        
        // Si les données mensuelles n'existent pas, créer des données par défaut
        let chartData;
        if (monthlyData && monthlyData.labels && monthlyData.products) {
            // Utiliser les données réelles
            chartData = {
                labels: monthlyData.labels,
                products: monthlyData.products,
                reviews: monthlyData.reviews,
                likes: monthlyData.likes,
                dislikes: monthlyData.dislikes
            };
        } else {
            // Créer des données par défaut pour les 6 derniers mois
            const months = [];
            const monthNames = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
            const currentYear = new Date().getFullYear().toString().slice(-2);
            
            for (let i = 5; i >= 0; i--) {
                const date = new Date();
                date.setMonth(date.getMonth() - i);
                const monthName = monthNames[date.getMonth()];
                months.push(`${monthName} '${currentYear}`);
            }
            
            // Données par défaut basées sur les statistiques actuelles
            chartData = {
                labels: months,
                products: [30, 45, 60, 75, 85, {{ $stats['productsThisMonth'] }}],
                reviews: [40, 55, 65, 70, 80, {{ $stats['reviewsThisMonth'] }}],
                likes: [50, 65, 75, 80, 85, {{ $stats['likesThisMonth'] }}],
                dislikes: [20, 30, 35, 40, 45, {{ $stats['dislikesThisMonth'] }}]
            };
        }
        
        // Calculer les pourcentages par rapport au maximum de chaque mois
        const calculatePercentages = (dataArray) => {
            const maxValue = Math.max(...dataArray);
            return maxValue > 0 ? dataArray.map(value => (value / maxValue) * 100) : dataArray.map(() => 0);
        };
        
        // Préparation des données pour le graphique
        const productsPercentages = calculatePercentages(chartData.products);
        const reviewsPercentages = calculatePercentages(chartData.reviews);
        const likesPercentages = calculatePercentages(chartData.likes);
        const dislikesPercentages = calculatePercentages(chartData.dislikes);
        
        // Créer le graphique en courbes
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'Produits ajoutés (%)',
                        data: productsPercentages,
                        borderColor: 'rgb(54, 162, 235)',
                        backgroundColor: 'rgba(54, 162, 235, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: 'rgb(54, 162, 235)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    },
                    {
                        label: 'Avis postés (%)',
                        data: reviewsPercentages,
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: 'rgb(75, 192, 192)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    },
                    {
                        label: 'Likes donnés (%)',
                        data: likesPercentages,
                        borderColor: 'rgb(255, 159, 64)',
                        backgroundColor: 'rgba(255, 159, 64, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: 'rgb(255, 159, 64)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    },
                    {
                        label: 'Dislikes donnés (%)',
                        data: dislikesPercentages,
                        borderColor: 'rgb(255, 99, 132)',
                        backgroundColor: 'rgba(255, 99, 132, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: 'rgb(255, 99, 132)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    title: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += context.parsed.y.toFixed(1) + '%';
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        title: {
                            display: true,
                            text: 'Pourcentage (%)'
                        },
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Mois'
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'nearest'
                },
                elements: {
                    line: {
                        tension: 0.4
                    }
                }
            }
        });
    }
    
    // Mettre à jour les pourcentages en haut à droite
    function updatePercentageSummary() {
        const maxValue = Math.max(
            {{ $stats['productsThisMonth'] }},
            {{ $stats['reviewsThisMonth'] }},
            {{ $stats['likesThisMonth'] }},
            {{ $stats['dislikesThisMonth'] }}
        );
        
        if (maxValue > 0) {
            const productsPercent = ({{ $stats['productsThisMonth'] }} / maxValue) * 100;
            const reviewsPercent = ({{ $stats['reviewsThisMonth'] }} / maxValue) * 100;
            const likesPercent = ({{ $stats['likesThisMonth'] }} / maxValue) * 100;
            const dislikesPercent = ({{ $stats['dislikesThisMonth'] }} / maxValue) * 100;
            
            document.querySelectorAll('.percentage-summary .badge').forEach((badge, index) => {
                const percentages = [productsPercent, reviewsPercent, likesPercent, dislikesPercent];
                const labels = ['Products', 'Reviews', 'Likes', 'Dislikes'];
                const percentText = percentages[index].toFixed(1);
                badge.innerHTML = `<i class="bi bi-circle-fill me-1"></i>${labels[index]}: ${percentText}%`;
            });
        }
    }
    
    // Animer les indicateurs de performance
    const performanceBars = document.querySelectorAll('.progress-group .progress-bar');
    performanceBars.forEach(bar => {
        const originalWidth = bar.style.width;
        bar.style.width = '0%';
        setTimeout(() => {
            bar.style.width = originalWidth;
        }, 600);
    });
    
    // Animation des compteurs dans les info-box
    function animateCounter(element, targetValue) {
        const duration = 1000; // durée en ms
        const step = 20; // intervalle en ms
        const increment = targetValue / (duration / step);
        let currentValue = 0;
        
        const timer = setInterval(() => {
            currentValue += increment;
            if (currentValue >= targetValue) {
                element.textContent = targetValue.toLocaleString('fr-FR');
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(currentValue).toLocaleString('fr-FR');
            }
        }, step);
    }
    
    // Appliquer l'animation à tous les compteurs des info-box
    document.querySelectorAll('.info-box .info-box-number').forEach(counter => {
        const text = counter.textContent.trim();
        const targetValue = parseInt(text.replace(/\D/g, ''));
        if (!isNaN(targetValue)) {
            animateCounter(counter, targetValue);
        }
    });
    
    // Initialiser les pourcentages
    updatePercentageSummary();
});
</script>
@endsection

<style>
/* Styles personnalisés pour les info-box */
.info-box {
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    border-radius: 0.25rem;
    background-color: #fff;
    display: flex;
    margin-bottom: 1rem;
    min-height: 80px;
    padding: .5rem;
    position: relative;
}

.info-box .info-box-icon {
    border-radius: 0.25rem;
    align-items: center;
    display: flex;
    font-size: 1.875rem;
    justify-content: center;
    text-align: center;
    width: 70px;
    color: white !important;
}

.info-box .info-box-content {
    display: flex;
    flex-direction: column;
    justify-content: center;
    line-height: 1.8;
    flex: 1;
    padding: 0 10px;
}

.info-box .info-box-text {
    font-size: 0.875rem;
    color: #6c757d;
    text-transform: uppercase;
    font-weight: 600;
}

.info-box .info-box-number {
    font-weight: 700;
    font-size: 1.5rem;
    color: #343a40;
}

/* Couleurs personnalisées pour les icônes */
.bg-purple {
    background-color: #6f42c1 !important;
}

.bg-teal {
    background-color: #20c997 !important;
}

/* Styles pour la barre de progression */
.progress {
    height: 10px;
    margin: 5px 0;
}

.progress-bar {
    position: relative;
}

.progress-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: white;
    font-weight: bold;
    font-size: 12px;
    white-space: nowrap;
}

/* Styles supplémentaires pour la nouvelle carte */
.card-footer .text-center {
    padding: 10px;
}

.card-footer .text-center h5 {
    font-size: 1.5rem;
    margin: 5px 0;
}

.card-footer .text-center span:first-child {
    font-size: 0.85rem;
}

.card-footer .text-center .text-uppercase {
    font-size: 0.75rem;
    color: #6c757d;
    letter-spacing: 0.5px;
}

/* Pour les pourcentages en haut à droite */
.percentage-summary .badge {
    font-size: 0.75rem;
    padding: 0.35rem 0.65rem;
}

.percentage-summary .badge i {
    font-size: 0.5rem;
}

/* Styles pour le design des produits récents */
.img-size-50 {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 0.25rem;
}

.card-header .card-tools {
    position: absolute;
    right: 1rem;
    top: 0.5rem;
}

/* Responsive adjustments */
@media (max-width: 767.98px) {
    .info-box .info-box-icon {
        width: 60px;
        font-size: 1.5rem;
    }
    
    .info-box .info-box-number {
        font-size: 1.25rem;
    }
    
    .percentage-summary {
        margin-top: 10px;
    }
    
    .percentage-summary .badge {
        font-size: 0.65rem;
        padding: 0.25rem 0.5rem;
    }
    
    .img-size-50 {
        width: 40px;
        height: 40px;
    }
}
</style>
@endsection