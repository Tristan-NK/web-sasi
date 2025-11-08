@component('mail::message')
# Nouvelle inscription à une formation

**Formation :** {{ $formation->titre }}  
**Date de début :** {{ $formation->date_debut->format('d/m/Y') }}  
**Durée :** {{ $formation->duree }}

---

**Nom :** {{ $data['nom'] }}  
**Email :** {{ $data['email'] }}  
**Téléphone :** {{ $data['numero'] }}

**Message :**  
{{ $data['message'] ?? 'Aucun message' }}

@component('mail::button', ['url' => url('/admin/formations/inscriptions')])
Voir les inscriptions
@endcomponent

Merci,<br>
**SASI**
@endcomponent
