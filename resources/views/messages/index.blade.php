<x-app-layout titre="Messages de contact">

    <div class="tabs">
        @foreach(['tous'=>'Tous','nouveau'=>'Nouveaux','lu'=>'Lus','repondu'=>'Repondus'] as $val=>$lab)
            <a href="{{ route('messages.index', ['statut'=>$val]) }}"
               class="tab {{ $statut===$val ? 'active' : '' }}">
                {{ $lab }}<span class="tab-count">{{ $compteurs[$val] }}</span>
            </a>
        @endforeach
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead><tr>
                    <th>Nom</th><th>E-mail</th><th>WhatsApp</th><th>Sujet</th><th>Date</th><th>Statut</th><th style="text-align:right">Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($liste as $m)
                        <tr>
                            <td style="font-weight:600;">{{ $m->nom }}</td>
                            <td style="font-size:.875rem;">{{ $m->email }}</td>
                            <td style="font-size:.875rem;">{{ $m->whatsapp ?? '-' }}</td>
                            <td style="font-size:.875rem;">{{ Str::limit($m->sujet, 40) }}</td>
                            <td style="font-size:.8125rem;color:#6b7280;white-space:nowrap;">
                                {{ $m->created_at->timezone('Africa/Porto-Novo')->format('d/m/Y H:i') }}
                            </td>
                            <td>
                                @php $cls = match($m->statut){ 'nouveau'=>'badge-amber','repondu'=>'badge-green',default=>'badge-gray' }; @endphp
                                <span class="badge {{ $cls }}">{{ $m->statut }}</span>
                            </td>
                            <td class="td-actions">
                                <a href="{{ route('messages.show', $m) }}" class="btn-link">Voir</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;padding:2.5rem;color:#9ca3af;">Aucun message.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($liste->hasPages())
            <div style="padding:1rem 1.25rem;border-top:1px solid #edf1eb;">{{ $liste->links() }}</div>
        @endif
    </div>

</x-app-layout>
