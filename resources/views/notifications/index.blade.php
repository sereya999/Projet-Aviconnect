    @extends('layouts.front')

@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')
<div class="container py-4" style="max-width: 620px;">
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">

        <!-- Header -->
        <div class="border-bottom px-4 py-4 d-flex align-items-center bg-white">
            <a href="javascript:history.back()" class="me-4 text-dark">
                <i class="bi bi-arrow-left fs-4"></i>
            </a>
            <h5 class="mb-0 fw-bold flex-grow-1">Toutes les notifications</h5>
        </div>

        <div class="list-group list-group-flush">
            @if($notifications->count() > 0)
                @foreach($notifications as $notification)
                    @php
                        $data = is_array($notification->data) ? $notification->data : json_decode($notification->data, true) ?? [];
                        $causer = $notification->causer ?? null;
                        $causerName = $causer['name'] ?? 'Système';
                        $avatar = $causer['avatar'] ?? asset('images/default-avatar.png');

                        $message = $data['message'] ?? '';
                        if (str_contains($notification->type, 'comment_report')) {
                            $message = $causerName . ' a signalé un commentaire';
                        }

                        $productTitle = $data['product_title'] ?? null;
                        $url = $data['url'] ?? '#';
                        $time = $notification->created_at?->locale('fr')->diffForHumans() ?? 'il y a un instant';
                        $isUnread = is_null($notification->read_at);
                    @endphp

                    <!-- Notification item -->
                    <div class="list-group-item px-4 py-3 border-bottom position-relative {{ $isUnread ? 'bg-light' : '' }}">
                        <div class="d-flex align-items-start gap-3">
                            <!-- Avatar -->
                            <img src="{{ $avatar }}"
                                 alt="{{ $causerName }}"
                                 class="rounded-circle flex-shrink-0"
                                 width="48" height="48"
                                 style="object-fit: cover; border: 2px solid #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">

                            <!-- Contenu -->
                            <div class="flex-grow-1 min-width-0">
                                <p class="mb-1 fw-medium text-dark">{{ $message }}</p>
                                @if($productTitle)
                                    <p class="mb-1 small text-primary">
                                        Produit : <strong>{{ Str::limit($productTitle, 40) }}</strong>
                                    </p>
                                @endif
                                <p class="mb-0 small text-muted">
                                    {{-- <i class="bi bi-clock-fill me-1"></i> --}}
                                     {{ $time }}
                                </p>
                            </div>

                            <!-- Lien cliquable -->
                            @if($url !== '#')
                                <a href="{{ $url }}" class="stretched-link" onclick="markAsRead({{ $notification->id }})"></a>
                            @endif
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-bell-slash fs-1 opacity-50"></i>
                    <p class="mt-3 mb-0">Aucune notification pour le moment</p>
                </div>
            @endif
        </div>

        <!-- Pagination -->
        @if($notifications->hasPages())
            <div class="card-footer bg-white border-top px-4 py-3">
                {{ $notifications->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

@endsection
