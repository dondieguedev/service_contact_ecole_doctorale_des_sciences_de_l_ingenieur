<x-app-layout titre="Message de contact">

    <div style="margin-bottom:1.25rem;">
        <a href="{{ route('messages.index') }}" style="font-size:.875rem;font-weight:600;color:#388E24;">&larr; Retour aux messages</a>
    </div>

    <div style="display:grid;gap:1.5rem;grid-template-columns:1fr 1fr;">

        {{-- Message --}}
        <div class="card">
            <div class="card-header">
                <h2 style="font-size:1rem;font-weight:700;">{{ $message->sujet }}</h2>
                @php $cls = match($message->statut){ 'nouveau'=>'badge-amber','repondu'=>'badge-green',default=>'badge-gray' }; @endphp
                <span class="badge {{ $cls }}">{{ $message->statut }}</span>
            </div>
            <div class="card-body">
                <dl style="display:grid;grid-template-columns:auto 1fr;gap:.5rem 1.5rem;font-size:.9375rem;margin-bottom:1.25rem;">
                    <dt style="font-weight:600;color:#6b7280;">Nom</dt><dd>{{ $message->nom }}</dd>
                    <dt style="font-weight:600;color:#6b7280;">E-mail</dt><dd><a href="mailto:{{ $message->email }}" style="color:#388E24;">{{ $message->email }}</a></dd>
                    <dt style="font-weight:600;color:#6b7280;">WhatsApp</dt><dd>{{ $message->whatsapp ?? '-' }}</dd>
                    <dt style="font-weight:600;color:#6b7280;">Date</dt><dd>{{ $message->created_at->timezone('Africa/Porto-Novo')->format('d/m/Y H:i') }}</dd>
                </dl>
                <div style="background:#f8faf7;border:1px solid #dfe8dc;border-radius:.5rem;padding:1rem;font-size:.9375rem;line-height:1.6;white-space:pre-wrap;">{{ $message->message }}</div>
            </div>
        </div>

        {{-- Repondre --}}
        <div>
            <div class="card" style="margin-bottom:1.25rem;">
                <div class="card-header"><h2 style="font-size:1rem;font-weight:700;">Repondre</h2></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('messages.repondre', $message) }}">
                        @csrf
                        <div class="form-group" style="margin-bottom:1rem;">
                            <label class="form-label">Message <span class="req">*</span></label>
                            <textarea name="contenu" required rows="6"
                                class="form-input"
                                placeholder="Votre reponse...">{{ old('contenu') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;">Envoyer la reponse</button>
                    </form>
                </div>
            </div>

            {{-- Historique reponses --}}
            @if($message->reponses->count())
                <div class="card">
                    <div class="card-header"><h2 style="font-size:1rem;font-weight:700;">Historique ({{ $message->reponses->count() }})</h2></div>
                    <div class="card-body" style="display:flex;flex-direction:column;gap:1rem;">
                        @foreach($message->reponses->sortByDesc('created_at') as $rep)
                            <div style="border:1px solid #dfe8dc;border-radius:.5rem;padding:1rem;">
                                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.5rem;gap:.5rem;flex-wrap:wrap;">
                                    <span style="font-size:.875rem;font-weight:600;">{{ $rep->envoyePar?->name ?? 'Systeme' }}</span>
                                    <span style="font-size:.8125rem;color:#9ca3af;">{{ $rep->created_at->timezone('Africa/Porto-Novo')->format('d/m/Y H:i') }}</span>
                                </div>
                                <p style="font-size:.875rem;white-space:pre-wrap;color:#374151;">{{ $rep->contenu }}</p>
                                <div style="margin-top:.75rem;display:flex;gap:.5rem;flex-wrap:wrap;">
                                    @php
                                        $mailCls = match($rep->mail_statut){ 'envoye'=>'badge-green','echec'=>'badge-red',default=>'badge-gray' };
                                        $waCls   = match($rep->wa_statut)  { 'envoye'=>'badge-green','echec'=>'badge-red','non_applicable'=>'badge-gray',default=>'badge-amber' };
                                    @endphp
                                    <span class="badge {{ $mailCls }}">Mail: {{ $rep->mail_statut }}</span>
                                    <span class="badge {{ $waCls }}">WA: {{ $rep->wa_statut }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

    </div>

</x-app-layout>
