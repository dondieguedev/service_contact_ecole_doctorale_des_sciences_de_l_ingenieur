<x-app-layout titre="Journal des notifications">

    {{-- Filtres --}}
    <div style="display:flex;flex-wrap:wrap;gap:1rem;margin-bottom:1.25rem;align-items:flex-end;">
        <div class="tabs" style="margin-bottom:0;">
            @foreach(['tous'=>'Tous','en_attente'=>'En attente','envoye'=>'Envoyes','echec'=>'Echoues'] as $val=>$lab)
                <a href="{{ route('notifications.index', array_merge(request()->query(), ['statut'=>$val])) }}"
                   class="tab {{ $statut===$val ? 'active' : '' }}">
                    {{ $lab }}<span class="tab-count">{{ $compteurs[$val] }}</span>
                </a>
            @endforeach
        </div>

        <form method="GET" style="display:flex;gap:.5rem;align-items:center;">
            @foreach(request()->except(['canal','service']) as $k=>$v)
                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endforeach
            <select name="canal" onchange="this.form.submit()" class="form-input" style="width:auto;padding:.4rem .75rem;font-size:.875rem;">
                <option value="tous" @selected($canal==='tous')>Tous canaux</option>
                <option value="mail" @selected($canal==='mail')>Mail</option>
                <option value="whatsapp" @selected($canal==='whatsapp')>WhatsApp</option>
            </select>
            <select name="service" onchange="this.form.submit()" class="form-input" style="width:auto;padding:.4rem .75rem;font-size:.875rem;">
                <option value="tous" @selected($service==='tous')>Tous services</option>
                @foreach($services as $s)
                    <option value="{{ $s }}" @selected($service===$s)>{{ $s }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead><tr>
                    <th>Service</th><th>Canal</th><th>Destinataire</th><th>Sujet</th><th>Statut</th><th>Date</th><th style="text-align:right">Actions</th>
                </tr></thead>
                <tbody>
                    @forelse($liste as $log)
                        <tr>
                            <td><code style="font-size:.8125rem;background:#f3f4f6;padding:.15rem .4rem;border-radius:.25rem;">{{ $log->service_slug }}</code></td>
                            <td><span class="badge {{ $log->canal==='mail' ? 'badge-blue' : 'badge-green' }}">{{ $log->canal }}</span></td>
                            <td style="font-size:.875rem;">{{ $log->destinataire }}</td>
                            <td style="font-size:.875rem;">{{ Str::limit($log->sujet ?? '-', 35) }}</td>
                            <td>
                                @php $cls = match($log->statut){ 'envoye'=>'badge-green','echec'=>'badge-red',default=>'badge-amber' }; @endphp
                                <span class="badge {{ $cls }}">{{ $log->statut }}</span>
                                @if($log->erreur)
                                    <span title="{{ $log->erreur }}" style="font-size:.75rem;color:#dc2626;cursor:help;margin-left:.25rem;">&#9432;</span>
                                @endif
                            </td>
                            <td style="font-size:.8125rem;color:#6b7280;white-space:nowrap;">
                                {{ $log->created_at->timezone('Africa/Porto-Novo')->format('d/m/Y H:i') }}
                            </td>
                            <td class="td-actions">
                                @if($log->statut === 'echec')
                                    <form method="POST" action="{{ route('notifications.renvoyer', $log->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="btn-link" onclick="return confirm('Renvoyer ce message ?')">Renvoyer</button>
                                    </form>
                                @endif
                                @if($log->canal === 'whatsapp' && $log->convessa_message_id)
                                    <form method="POST" action="{{ route('notifications.sync', $log->id) }}" class="inline" style="margin-left:.75rem;">
                                        @csrf
                                        <button type="submit" class="btn-link" style="color:#6b7280;">Sync</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align:center;padding:2.5rem;color:#9ca3af;">Aucune notification.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($liste->hasPages())
            <div style="padding:1rem 1.25rem;border-top:1px solid #edf1eb;">{{ $liste->links() }}</div>
        @endif
    </div>

</x-app-layout>
