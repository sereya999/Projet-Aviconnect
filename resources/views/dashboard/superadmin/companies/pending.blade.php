@extends('layouts.app')

@section('title', 'Demandes entreprises en attente')
@section('page-title', 'Demandes entreprises en attente')

@section('content')
<div class="container-fluid">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Demandes d'entreprises </h3>
                <div class="card-tools">
                    <span class="badge text-bg-warning">
                        {{ $companies->total() }} en attente
                    </span>
                </div>
            </div>

            <div class="card-body p-0">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible m-3">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        {{ session('success') }}
                    </div>
                @endif

                <ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('superadmin.companies.pending') ? 'active' : '' }}"
           href="{{ route('superadmin.companies.pending') }}">
            En attente
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('superadmin.companies.approved') ? 'active' : '' }}"
           href="{{ route('superadmin.companies.approved') }}">
            Validées
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('superadmin.companies.rejected') ? 'active' : '' }}"
           href="{{ route('superadmin.companies.rejected') }}">
            Refusées
        </a>
    </li>
</ul>


                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th style="width: 25%">Entreprise</th>
                                <th style="width: 20%">Utilisateur</th>
                                <th style="width: 20%">Activité</th>
                                <th style="width: 15%">Date</th>
                                <th style="width: 20%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>

                        @forelse ($companies as $company)
                            <tr class="align-middle">

                                {{-- Entreprise --}}
                                {{-- <td>
                                    <div class="d-flex align-items-center">
                                        @if ($company->logo)
                                            <img src="{{ Storage::url($company->logo) }}"
                                                 class="rounded me-2"
                                                 style="width:50px;height:50px;object-fit:cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center me-2"
                                                 style="width:50px;height:50px;">
                                                <i class="bi bi-building text-muted"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <strong>{{ $company->name }}</strong><br>
                                            <small class="text-muted">{{ $company->phone }}</small>
                                        </div>
                                    </div>
                                </td> --}}
                                <td>
    <div class="d-flex align-items-center">
        @if($company->logo)
            <img src="{{ Storage::url($company->logo) }}"
                 alt="Logo {{ $company->name }}"
                 class="rounded me-2"
                 style="width: 50px; height: 50px; object-fit: cover;">
        @else
            <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center"
                 style="width: 50px; height: 50px;">
                <i class="bi bi-building text-secondary fs-5"></i>
            </div>
        @endif

        <div class="text-truncate" style="max-width: 220px;">
            <div><strong>{{ $company->name }}</strong></div>
            <small class="text-muted">
                {{ $company->phone ?? '—' }}
            </small>

            @if ($company->website)
                <br>
                <small>
                    <a href="{{ $company->website }}" target="_blank" class="text-primary" style="text-decoration: none;">
                        {{ Str::limit($company->website, 35) }}
                    </a>
                </small>
            @endif
        </div>
    </div>
</td>


                                {{-- Utilisateur --}}
                                <td>
                                    {{ $company->user->name }}<br>
                                    <small class="text-muted">{{ $company->user->email }}</small>
                                </td>

                                {{-- Activité --}}
                                {{-- <td>
                                    <span class="badge text-bg-info">
                                        {{ $company->activity_type }}
                                    </span>
                                </td> --}}

                                 <td>
                                    <small class="text-muted">
                                        {{ $company->activity_type }}
                                    </small>
                                </td>

                                {{-- Date --}}
                                <td>
                                    <small>{{ $company->created_at->format('d/m/Y') }}</small><br>
                                    <small class="text-muted">{{ $company->created_at->format('H:i') }}</small>
                                </td>

                                {{-- Actions --}}
                                <td>
                                    <div class="d-flex gap-1">

                                        <form action="{{ route('superadmin.companies.approve', $company) }}"
                                              method="POST">
                                            @csrf
                                            <button class="btn btn-sm btn-success"
                                                    onclick="return confirm('Valider cette entreprise ?')">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>

                                        <button class="btn btn-sm btn-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#rejectModal-{{ $company->id }}">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>

                                    {{-- Modal refus --}}
                                    <div class="modal fade" id="rejectModal-{{ $company->id }}">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <form action="{{ route('superadmin.companies.reject', $company) }}" method="POST">
                                                    @csrf
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">
                                                            Refuser {{ $company->name }}
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <textarea name="rejection_reason"
                                                                  class="form-control"
                                                                  rows="4"
                                                                  placeholder="Motif du refus (optionnel)"></textarea>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Annuler</button>
                                                        <button type="submit" class="btn btn-danger">
                                                            Confirmer
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="text-muted mt-2">
                                        Aucune demande
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

            @if($companies->hasPages())
                <div class="card-footer clearfix">
                    {{ $companies->links() }}
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
