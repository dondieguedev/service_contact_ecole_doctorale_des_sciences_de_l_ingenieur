<x-app-layout titre="Tableau de bord">

    {{-- Statut WhatsApp --}}
    <div style="margin-bottom:1.5rem;padding:1rem 1.25rem;border-radius:.75rem;border:1px solid {{ $wa_connecte ? '#bbf7d0' : '#fecaca' }};background:{{ $wa_connecte ? '#f0fdf4' : '#fef2f2' }};display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;">
        <div style="display:flex;align-items:center;gap:.75rem;">
            <span style="display:inline-block;width:.75rem;height:.75rem;border-radius:50%;background:{{ $wa_connecte ? '#16a34a' : '#dc2626' }};{{ $wa_connecte ? 'box-shadow:0 0 0 3px rgba(22,163,74,.25)' : '' }}"></span>
            <span style="font-weight:700;color:{{ $wa_connecte ? '#15803d' : '#dc2626' }};">
                WhatsApp {{ $wa_connecte ? 'connecte' : 'deconnecte' }}
            </span>
            @if(!$wa_connecte)
                <span style="font-size:.875rem;color:#9ca3af;">Reconnectez depuis le tableau de bord Convessa.</span>
            @endif
        </div>
        <a href="https://convessa.epac-uac-optica-chapter.bj" target="_blank"
           style="font-size:.875rem;font-weight:600;color:#388E24;border:1px solid #388E24;padding:.35rem .875rem;border-radius:.375rem;">
            Tableau Convessa
        </a>
    </div>

    {{-- Stats --}}
    <div style="display:grid;gap:1rem;grid-template-columns:repeat(auto-fill,minmax(12rem,1fr));margin-bottom:1.75rem;">
        @foreach([
            ['Messages nouveaux', $stats['messages_nouveaux'], '#fef3c7', '#b45309', route('messages.index', ['statut'=>'nouveau'])],
            ['Messages total',    $stats['messages_total'],    '#dbeafe', '#1d4ed8', route('messages.index')],
            ['Notifs envoyees',   $stats['notifs_envoyes'],    '#dcfce7', '#15803d', route('notifications.index', ['statut'=>'envoye'])],
            ['Notifs echouees',   $stats['notifs_echec'],      '#fee2e2', '#dc2626', route('notifications.index', ['statut'=>'echec'])],
            ['Notifs total',      $stats['notifs_total'],      '#f3f4f6', '#374151', route('notifications.index')],
        ] as [$label, $val, $bg, $col, $lien])
            <a href="{{ $lien }}" style="background:#fff;border:1px solid #dfe8dc;border-radius:.75rem;padding:1.25rem;display:block;">
                <p style="font-size:.8125rem;font-weight:600;color:#6b7280;margin-bottom:.4rem;">{{ $label }}</p>
                <p style="font-size:2rem;font-weight:700;color:{{ $col }};">{{ $val }}</p>
            </a>
        @endforeach
    </div>

    <div style="display:grid;gap:1.5rem;grid-template-columns:1fr 1fr;">

        {{-- Derniers messages --}}
        <div class="card">
            <div class="card-header">
                <h2 style="font-size:1rem;font-weight:700;">Derniers messages</h2>
                <a href="{{ route('messages.index') }}" style="font-size:.875rem;font-weight:600;color:#388E24;">Voir tout</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr>
                        <th>De</th><th>Sujet</th><th>Statut</th>
                    </tr></thead>
                    <tbody>
                        @forelse($derniers_messages as $m)
                            <tr>
                                <td style="font-size:.875rem;">{{ $m->nom }}</td>
                                <td style="font-size:.875rem;">{{ Str::limit($m->sujet, 30) }}</td>
                                <td>
                                    @php $cls = match($m->statut){ 'nouveau'=>'badge-amber','repondu'=>'badge-green',default=>'badge-gray' }; @endphp
                                    <span class="badge {{ $cls }}">{{ $m->statut }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align:center;color:#9ca3af;padding:1.5rem;">Aucun message.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Derniers logs --}}
        <div class="card">
            <div class="card-header">
                <h2 style="font-size:1rem;font-weight:700;">Derniers envois</h2>
                <a href="{{ route('notifications.index') }}" style="font-size:.875rem;font-weight:600;color:#388E24;">Voir tout</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr>
                        <th>Service</th><th>Canal</th><th>Statut</th>
                    </tr></thead>
                    <tbody>
                        @forelse($derniers_logs as $log)
                            <tr>
                                <td style="font-size:.8125rem;">{{ $log->service_slug }}</td>
                                <td><span class="badge {{ $log->canal === 'mail' ? 'badge-blue' : 'badge-green' }}">{{ $log->canal }}</span></td>
                                <td>
                                    @php $cls = match($log->statut){ 'envoye'=>'badge-green','echec'=>'badge-red',default=>'badge-amber' }; @endphp
                                    <span class="badge {{ $cls }}">{{ $log->statut }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align:center;color:#9ca3af;padding:1.5rem;">Aucun envoi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</x-app-layout>
