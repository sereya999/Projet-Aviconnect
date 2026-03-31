@extends('layouts.app')

@section('title', 'Tableau de Bord - Administrateur')
@section('page-title', 'Panel d\'Administration')

@section('content')
<!-- Info boxes -->
<div class="row">
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm">
                @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('admin.users.index') }}" class="text-white">
                        <i class="bi bi-people-fill"></i>
                    </a>
                @else
                    <i class="bi bi-people-fill"></i>
                @endif
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Utilisateurs</span>
                <span class="info-box-number">
                    {{ $stats['totalUsers'] }}
                </span>
            </div>
        </div>
    </div>
    <!-- /.col -->

    <!-- Les autres boîtes restent inchangées -->
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-success shadow-sm">
                <i class="bi bi-box-seam-fill"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Produits</span>
                <span class="info-box-number">{{ $stats['totalProducts'] }}</span>
            </div>
        </div>
    </div>

    <div class="clearfix hidden-md-up d-block d-sm-none"></div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm">
                <i class="bi bi-chat-text-fill"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Avis</span>
                <span class="info-box-number">{{ $stats['totalReviews'] }}</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon text-bg-danger shadow-sm">
                <i class="bi bi-hand-thumbs-up-fill"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Likes</span>
                <span class="info-box-number">{{ $stats['totalLikes'] }}</span>
            </div>
        </div>
    </div>
</div>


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
                    



                    <!-- Section des barres à droite du graphique (nombres réels) -->
<div class="col-md-4">
    <div class="activity-summary">
        <h6 class="fw-bold mb-4 text-center">Activité ce mois-ci</h6>
        <div class="d-flex flex-column gap-4">
            <div class="d-flex align-items-center">
                <span class="badge bg-primary me-3 p-3 rounded-circle">
                    <i class="bi bi-box-seam-fill fs-5"></i>
                </span>
                <div class="w-100">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-medium">Produits ajoutés</span>
                        <strong class="text-primary">{{ $stats['productsThisMonth'] }}</strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-primary progress-bar-animated" role="progressbar" style="width: 0%" data-target="{{ $stats['productsThisMonth'] }}"></div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center">
                <span class="badge bg-success me-3 p-3 rounded-circle">
                    <i class="bi bi-chat-text-fill fs-5"></i>
                </span>
                <div class="w-100">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-medium">Avis postés</span>
                        <strong class="text-success">{{ $stats['reviewsThisMonth'] }}</strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success progress-bar-animated" role="progressbar" style="width: 0%" data-target="{{ $stats['reviewsThisMonth'] }}"></div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center">
                <span class="badge bg-warning me-3 p-3 rounded-circle">
                    <i class="bi bi-hand-thumbs-up-fill fs-5"></i>
                </span>
                <div class="w-100">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-medium">Likes</span>
                        <strong class="text-warning">{{ $stats['likesThisMonth'] }}</strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-warning progress-bar-animated" role="progressbar" style="width: 0%" data-target="{{ $stats['likesThisMonth'] }}"></div>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center">
                <span class="badge bg-danger me-3 p-3 rounded-circle">
                    <i class="bi bi-hand-thumbs-down-fill fs-5"></i>
                </span>
                <div class="w-100">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-medium">Dislikes</span>
                        <strong class="text-danger">{{ $stats['dislikesThisMonth'] }}</strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-danger progress-bar-animated" role="progressbar" style="width: 0%" data-target="{{ $stats['dislikesThisMonth'] }}"></div>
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

    <!-- NOUVELLE SECTION : COMMENTAIRES RÉCENTS -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Commentaires récents</h3>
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
            <div class="card-body p-0">
                <div class="px-2">
                    @if($stats['recentReviews']->count() > 0)
                        @foreach($stats['recentReviews'] as $review)
                            <div class="d-flex border-top py-2 px-1 align-items-start">
                                <div class="col-2 text-center">
                                    <img src="{{ $review->user->avatar_url ?? asset('images/default-avatar.png') }}"
                                         class="rounded-circle"
                                         alt="{{ $review->user->name }}"
                                         style="width: 40px; height: 40px; object-fit: cover;">
                                    <small class="d-block text-muted mt-1">
                                        {{ Str::limit($review->user->name, 10) }}
                                    </small>
                                </div>
                                <div class="col-10">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <a href="{{ route('admin.products.reviews', $review->product_id) }}#review-{{ $review->id }}"
                                               class="fw-bold text-dark"
                                               style="text-decoration: none;">
                                               {{ $review->product?->title }}

                                            </a>
                                            @if($review->parent_id)
                                                <small class="text-primary ms-2">(réponse)</small>
                                            @endif
                                        </div>
                                        <small class="text-muted">
                                            {{ $review->created_at->locale('fr')->diffForHumans() }}
                                        </small>
                                    </div>
                                    <p class="mb-1 small text-muted">
                                        "{{ Str::limit($review->comment, 120) }}"
                                    </p>
                                    <div class="small">
                                        <i class="bi bi-hand-thumbs-up-fill text-primary me-1"></i>
                                        {{ $review->reviewLikes()->where('type', true)->count() }}
                                        <i class="bi bi-hand-thumbs-down-fill text-danger ms-3 me-1"></i>
                                        {{ $review->reviewLikes()->where('type', false)->count() }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="p-3 text-center">
                            <p class="text-muted">Aucun commentaire récent.</p>
                        </div>
                    @endif
                </div>
            </div>
            <div class="card-footer text-center">
                <a href="{{ route('products.index') ?? '#' }}" class="uppercase" style="text-decoration: none;">
                    Voir tous les commentaires
                </a>
            </div>
        </div>
    </div>
</div>
{{-- 
        </div>
    </div> --}}
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // === GRAPHIQUE : Valeurs absolues (nombres réels) ===
    const monthlyActivityChart = document.getElementById('monthlyActivityChart');
    if (monthlyActivityChart) {
        const ctx = monthlyActivityChart.getContext('2d');

        const monthlyData = @json($stats['monthlyData'] ?? null);

        let chartData = {
            labels: [],
            products: [],
            reviews: [],
            likes: [],
            dislikes: []
        };

        if (monthlyData && monthlyData.labels) {
            chartData = monthlyData;
        } else {
            // Fallback (au cas où)
            const months = ['Jul 25', 'Août 25', 'Sep 25', 'Oct 25', 'Nov 25', 'Déc 25'];
            chartData = {
                labels: months,
                products: [0, 0, 0, 0, 0, {{ $stats['productsThisMonth'] }}],
                reviews: [0, 0, 0, 0, 0, {{ $stats['reviewsThisMonth'] }}],
                likes: [0, 0, 0, 0, 0, {{ $stats['likesThisMonth'] }}],
                dislikes: [0, 0, 0, 0, 0, {{ $stats['dislikesThisMonth'] }}]
            };
        }

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'Produits ajoutés',
                        data: chartData.products,
                        borderColor: 'rgb(54, 162, 235)',
                        backgroundColor: 'rgba(54, 162, 235, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Avis postés',
                        data: chartData.reviews,
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Likes',
                        data: chartData.likes,
                        borderColor: 'rgb(255, 159, 64)',
                        backgroundColor: 'rgba(255, 159, 64, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Dislikes',
                        data: chartData.dislikes,
                        borderColor: 'rgb(255, 99, 132)',
                        backgroundColor: 'rgba(255, 99, 132, 0.1)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: context => context.dataset.label + ': ' + context.parsed.y
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    }

    // === ANIMATION DES BARRES DE PROGRESSION À DROITE ===
    const progressBars = document.querySelectorAll('.activity-summary .progress-bar');
    progressBars.forEach(bar => {
        const target = parseInt(bar.getAttribute('data-target')) || 0;
        const maxValue = Math.max(
            {{ $stats['productsThisMonth'] }},
            {{ $stats['reviewsThisMonth'] }},
            {{ $stats['likesThisMonth'] }},
            {{ $stats['dislikesThisMonth'] }}
        );

        let width = 0;
        if (maxValue > 0) {
            width = (target / maxValue) * 100;
        }

        // Animation fluide
        bar.style.width = '0%';
        setTimeout(() => {
            bar.style.transition = 'width 1.2s ease-in-out';
            bar.style.width = width + '%';
        }, 300);
    });

    // === ANIMATION DES COMPTEURS INFO-BOX ===
    function animateCounter(element, targetValue) {
        let current = 0;
        const increment = targetValue / 50; // 50 steps pour fluidité
        const timer = setInterval(() => {
            current += increment;
            if (current >= targetValue) {
                element.textContent = targetValue.toLocaleString('fr-FR');
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current).toLocaleString('fr-FR');
            }
        }, 30);
    }

    document.querySelectorAll('.info-box .info-box-number').forEach(counter => {
        const value = parseInt(counter.textContent.replace(/\D/g, ''));
        if (!isNaN(value)) {
            animateCounter(counter, value);
        }
    });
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