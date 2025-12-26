<x-mail::message>
# Nouveau message de contact

Vous avez reçu un message via le formulaire de contact de **ProductReview**.

**Expéditeur :** {{ $data['first_name'] }} {{ $data['last_name'] ?? '' }}  
**Email :** [{{ $data['email'] }}](mailto:{{ $data['email'] }})  
**Téléphone :** {{ $data['phone'] ?? 'Non renseigné' }}  

**Date :** {{ now()->format('d/m/Y à H:i') }}

### Message :
{{ $data['message'] }}

<x-mail::button :url="url('/contact')" color="primary">
    Voir la page Contact
</x-mail::button>

Merci de traiter cette demande rapidement !  
L’équipe ProductReview
</x-mail::message>