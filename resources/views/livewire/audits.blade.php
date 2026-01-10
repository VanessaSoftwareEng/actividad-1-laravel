<div>
    <div class="section">
        <h4 class="center-align">Auditoría del Sistema</h4>
    </div>

    <div class="section">
        <table class="striped highlight responsive-table">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Acción</th>
                    <th>Modelo</th>
                    <th>ID Modelo</th>
                    <th>Cambios (Anterior -> Nuevo)</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @foreach($audits as $audit)
                <tr>
                    <td>{{ $audit->user ? $audit->user->name : 'Sistema' }}</td>
                    <td>{{ $audit->event }}</td>
                    <td>{{ class_basename($audit->auditable_type) }}</td>
                    <td>{{ $audit->auditable_id }}</td>
                    <td>
                        <div style="max-height: 100px; overflow-y: auto;">
                            @if($audit->event == 'updated')
                                @foreach($audit->old_values as $key => $value)
                                    <div><strong>{{ $key }}:</strong> {{ $value }} -> {{ $audit->new_values[$key] ?? 'N/A' }}</div>
                                @endforeach
                            @elseif($audit->event == 'created')
                                @foreach($audit->new_values as $key => $value)
                                    <div><strong>{{ $key }}:</strong> {{ $value }}</div>
                                @endforeach
                            @elseif($audit->event == 'deleted')
                                @foreach($audit->old_values as $key => $value)
                                    <div><strong>{{ $key }}:</strong> {{ $value }}</div>
                                @endforeach
                            @endif
                        </div>
                    </td>
                    <td>{{ $audit->created_at->format('Y-m-d H:i:s') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
