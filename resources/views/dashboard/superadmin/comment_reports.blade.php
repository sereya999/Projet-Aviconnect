@extends('layouts.app')
@section('title', 'Signalements de commentaires')
@section('page-title', 'Signalements de commentaires')

@section('content')
<div class="container-fluid">

    <!-- Utilisateurs les plus signalés -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Utilisateurs signalés</h3>
            <span class="badge bg-danger fs-6">{{ $usersWithReports->total() }} utilisateur(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Utilisateur</th>
                            <th>Email</th>
                            <th>Signalements</th>
                            <!-- <th>Total signalements</th> -->
                            <th>Actions rapides</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($usersWithReports as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge bg-danger">{{ $user->comment_reports_count }}</span>
                            </td>
                            <!-- <td>
                                <span class="badge bg-warning text-dark">{{ $user->commentReports()->count() }}</span>
                            </td> -->
                            <!-- <td class="d-flex gap-1">
                                <a href="{{ route('superadmin.users.index') }}#user-{{ $user->id }}" 
                                   class="btn btn-sm btn-info">Voir profil</a>
                                
                                @if($user->role !== 'super_admin')
                                <form action="{{ route('superadmin.users.destroy', $user) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Bannir définitivement {{ $user->name }} ?')">
                                        Bannir
                                    </button>
                                </form>
                                @endif
                            </td> -->
                            <td class="d-flex gap-1 flex-wrap">
    <a href="{{ route('admin.comment_reports.user', $user) }}" 
       class="btn btn-sm btn-primary">
        Détails <!--({{ $user->comment_reports_count }})-->
    </a>

    <a href="{{ route('admin.users.index') }}#user-{{ $user->id }}" 
       class="btn btn-sm btn-info">Profil</a>

    @if($user->role !== 'super_admin')
    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-danger" 
                onclick="return confirm('Bannir définitivement {{ $user->name }} ?')">
            Bannir
        </button>
    </form>
    @endif
</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Aucun signalement pour le moment.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $usersWithReports->links() }}
        </div>
    </div>


        <div class="card-footer">
            {{ $reports->links() }}
        </div>
    </div>
</div>
@endsection