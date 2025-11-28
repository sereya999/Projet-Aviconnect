<!-- Message de bienvenue -->
<div class="row mb-4">
  <div class="col-12">
    <div class="callout callout-info">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h5 class="mb-1">👋 Bienvenue, {{ auth()->user()->name }} !</h5>
          <p class="mb-0">Vous êtes connecté en tant que <strong class="text-capitalize">{{ auth()->user()->role }}</strong></p>
        </div>
        <div class="text-end">
          <small class="text-muted">Dernière connexion: {{ now()->format('d/m/Y à H:i') }}</small>
        </div>
      </div>
    </div>
  </div>
</div>