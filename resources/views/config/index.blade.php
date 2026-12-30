<x-app-layout titre="Configuration des canaux">

    {{-- Ajouter un service --}}
    <div class="card" style="margin-bottom:1.5rem;">
        <div class="card-header"><h2 style="font-size:1rem;font-weight:700;">Ajouter un service</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('config.service') }}" style="display:flex;gap:1rem;align-items:flex-end;">
                @csrf
                <div class="form-group" style="flex:1;margin-bottom:0;">
                    <label class="form-label">Slug du service <span class="req">*</span></label>
                    <input type="text" name="service_slug" required placeholder="ex: mon_nouveau_service" class="form-input">
                </div>
                <button type="submit" class="btn btn-primary">Ajouter</button>
            </form>
        </div>
    </div>

    {{-- Config par service --}}
    <div class="card">
        <div class="card-header">
            <h2 style="font-size:1rem;font-weight:700;">Canaux de notification par service</h2>
            <p style="font-size:.875rem;color:#6b7280;">
                Si WhatsApp est desactive mais mail aussi, le mail sera force automatiquement.
                Si les deux sont actifs, les deux canaux sont utilises.
            </p>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr>
                    <th>Service</th>
                    <th style="text-align:center;">Mail</th>
                    <th style="text-align:center;">WhatsApp</th>
                    <th style="text-align:center;">Comportement</th>
                    <th style="text-align:right;">Action</th>
                </tr></thead>
                <tbody>
                    @foreach($configs as $config)
                        <tr>
                            <td style="font-weight:600;">
                                <code style="font-size:.875rem;background:#f3f4f6;padding:.2rem .5rem;border-radius:.25rem;">
                                    {{ $config->service_slug }}
                                </code>
                            </td>
                            <td style="text-align:center;">
                                <span class="badge {{ $config->mail_actif ? 'badge-green' : 'badge-gray' }}">
                                    {{ $config->mail_actif ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                            <td style="text-align:center;">
                                <span class="badge {{ $config->whatsapp_actif ? 'badge-green' : 'badge-gray' }}">
                                    {{ $config->whatsapp_actif ? 'Actif' : 'Inactif' }}
                                </span>
                            </td>
                            <td style="text-align:center;font-size:.875rem;color:#6b7280;">
                                @if($config->mail_actif && $config->whatsapp_actif)
                                    Mail + WhatsApp
                                @elseif($config->mail_actif)
                                    Mail uniquement
                                @elseif($config->whatsapp_actif)
                                    WhatsApp uniquement
                                @else
                                    Mail force (fallback)
                                @endif
                            </td>
                            <td class="td-actions">
                                <button class="btn btn-secondary btn-sm" onclick="openModal('cfg-{{ $config->id }}')">Modifier</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modals --}}
    @foreach($configs as $config)
        <div class="modal-backdrop" id="cfg-{{ $config->id }}">
            <div class="modal">
                <div class="modal-header">
                    <h2>{{ $config->service_slug }}</h2>
                    <button class="modal-close" onclick="closeModal('cfg-{{ $config->id }}')">x</button>
                </div>
                <form method="POST" action="{{ route('config.canaux', $config->service_slug) }}">
                    @csrf @method('PUT')
                    <div class="modal-body" style="display:flex;flex-direction:column;gap:1rem;">
                        <label style="display:flex;align-items:center;gap:.75rem;cursor:pointer;">
                            <input type="hidden" name="mail_actif" value="0">
                            <input type="checkbox" name="mail_actif" value="1" @checked($config->mail_actif)
                                   style="width:1.1rem;height:1.1rem;accent-color:#388E24;">
                            <span style="font-size:.9375rem;font-weight:600;">Activer le canal Mail</span>
                        </label>
                        <label style="display:flex;align-items:center;gap:.75rem;cursor:pointer;">
                            <input type="hidden" name="whatsapp_actif" value="0">
                            <input type="checkbox" name="whatsapp_actif" value="1" @checked($config->whatsapp_actif)
                                   style="width:1.1rem;height:1.1rem;accent-color:#388E24;">
                            <span style="font-size:.9375rem;font-weight:600;">Activer le canal WhatsApp</span>
                        </label>
                        <p style="font-size:.8125rem;color:#9ca3af;">
                            Si les deux sont desactives, le mail sera envoye automatiquement (fallback).
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeModal('cfg-{{ $config->id }}')">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

</x-app-layout>
