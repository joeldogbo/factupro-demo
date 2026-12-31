@extends('layouts.app')

@section('title', 'Notifications')
@section('breadcrumb', 'Notifications')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <span class="title-icon"><i class="bi bi-bell-fill"></i></span>
        Notifications
    </h1>
    @if(auth()->user()->unreadNotifications()->exists())
    <form method="POST" action="{{ route('notifications.readAll') }}">
        @csrf
        <button type="submit" class="btn-green-outline">
            <i class="bi bi-check2-all"></i> Tout marquer comme lu
        </button>
    </form>
    @endif
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-bell me-2 text-success"></i>Toutes les notifications</span>
        <span class="text-muted" style="font-size:.8rem;font-weight:400;">{{ $notifications->total() }} notification(s)</span>
    </div>

    <div class="list-group list-group-flush">
        @forelse($notifications as $notif)
        @php
            $data    = $notif->data;
            $isUnread = is_null($notif->read_at);
            $icone   = $data['icone'] ?? 'bi-bell';
            $couleur = $data['couleur'] ?? '#16a34a';
            $titre   = $data['titre'] ?? 'Notification';
        @endphp
        <div class="list-group-item border-0 px-4 py-3 {{ $isUnread ? '' : '' }}"
             style="{{ $isUnread ? 'background:#fafdf8;' : '' }}">
            <div class="d-flex align-items-start gap-3">
                <div style="width:40px;height:40px;border-radius:10px;flex-shrink:0;
                            background:{{ $couleur }}20;
                            display:flex;align-items:center;justify-content:center;
                            font-size:1.1rem;color:{{ $couleur }};">
                    <i class="bi {{ $icone }}"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        @if($isUnread)
                            <span style="width:8px;height:8px;border-radius:50%;background:var(--green-600);flex-shrink:0;"></span>
                        @endif
                        <span style="font-weight:{{ $isUnread ? '600' : '500' }};font-size:.875rem;color:#0a1f0a;">
                            {{ $titre }}
                        </span>
                    </div>
                    @if(isset($data['client_nom']))
                        <div style="font-size:.8rem;color:#6b8c6b;">
                            <i class="bi bi-person me-1"></i>{{ $data['client_nom'] }}
                        </div>
                    @endif
                    <div style="font-size:.75rem;color:#9cad9c;margin-top:3px;">
                        <i class="bi bi-clock me-1"></i>{{ $notif->created_at->diffForHumans() }}
                        @if(!$isUnread)
                            &middot; <span style="color:#c3d9c3;">Lu {{ $notif->read_at->diffForHumans() }}</span>
                        @endif
                    </div>
                </div>
                <div class="d-flex gap-1 flex-shrink-0">
                    @if(isset($data['facture_id']))
                    <a href="{{ route('factures.show', $data['facture_id']) }}"
                       class="btn btn-sm btn-ghost" title="Voir la facture">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                    @endif
                    @if($isUnread)
                    <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-ghost" title="Marquer comme lu"
                                style="color:var(--green-600);">
                            <i class="bi bi-check2"></i>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @if(!$loop->last)
            <div style="border-bottom:1px solid #f0f5f0;margin:0 20px;"></div>
        @endif
        @empty
        <div class="text-center py-5" style="color:#9cad9c;">
            <i class="bi bi-bell-slash display-5 d-block mb-3"></i>
            <div style="font-size:.95rem;font-weight:500;">Aucune notification</div>
            <div style="font-size:.82rem;margin-top:4px;">Vous recevrez des notifications lors de nouvelles factures ou de changements de statut.</div>
        </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
    <div class="card-footer bg-white border-top pt-3 pb-3 px-4" style="border-color:#f0f5f0 !important;">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection
