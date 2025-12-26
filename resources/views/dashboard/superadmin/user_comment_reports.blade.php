@extends('layouts.app')
@section('title', 'Signalements de ' . $user->name)
@section('page-title', 'Signalements de ' . $user->name)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="mb-1">{{ $user->name }}</h4>
                            <p class="text-muted mb-0">{{ $user->email }}</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-danger fs-5">{{ $totalReports }} signalement(s)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Détail des signalements</h3>
            <a href="{{ route('admin.comment_reports.index') }}" class="btn btn-secondary btn-sm">
                ← Retour à la liste
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Commentaire signalé</th>
                            <th>Signalé par</th>
                            <th>Motif</th>
                            <th>Produit</th>
                            <th class="text-center">Actions</th> <!-- ← Nouvelle colonne -->
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $report)
                        <tr>
                            <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <small>{{ Str::limit($report->review->comment, 80) }}</small>
                            </td>
                            <td>{{ $report->reporter->name }}</td>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    @php
                                        $motifs = [
                                            'spam'          => 'Spam ou arnaque',
                                            'harassment'    => 'Harcèlement ou insulte',
                                            'inappropriate' => 'Contenu inapproprié',
                                            'fake_account'  => 'Compte falsifié',
                                            'other'         => 'Autre'
                                        ];
                                    @endphp
                                    {{ $motifs[$report->reason] ?? 'Motif inconnu' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('user.show', $report->review->product) }}" target="_blank" class="text-decoration-none">
                                    {{ $report->review->product->title }}
                                </a>
                            </td>
                            <!-- === COLONNE ACTIONS === -->
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <!-- Bouton Masquer -->
                                    <form action="{{ route('admin.comment_reports.hide_comment', $report) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" 
                                                class="btn btn-sm btn-warning" 
                                                title="Masquer le commentaire (invisible publiquement, preuve conservée)"
                                                onclick="return confirm('Masquer ce commentaire ? Il ne sera plus visible publiquement.')">
                                            <i class="bi bi-eye-slash"></i>
                                        </button>
                                    </form>

                                    <!-- Bouton Supprimer -->
                                    <form action="{{ route('admin.comment_reports.delete_comment', $report) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-danger" 
                                                title="Supprimer définitivement le commentaire"
                                                onclick="return confirm('Supprimer définitivement ce commentaire ? Cette action est irréversible.')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Aucun signalement pour cet utilisateur.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer">
            {{ $reports->links() }}
        </div>
    </div>

    <!-- Bouton retour en bas aussi -->
    <div class="mt-3">
        <a href="{{ route('admin.comment_reports.index') }}" class="btn btn-secondary">
            ← Retour à la liste des utilisateurs signalés
        </a>
    </div>
</div>
@endsection