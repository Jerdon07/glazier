@php
    $unread = $notifications->whereNull('read_at');
    $read = $notifications->whereNotNull('read_at');
@endphp

<div class="dropdown dropdown-end">
    <button type="button" tabindex="0" class="btn btn-ghost btn-sm btn-square indicator" aria-label="Notifications ({{ $unread_count }} unread)">
        <x-lucide-bell class="size-5" />
        @if ($unread_count > 0)
            <span class="indicator-item badge badge-primary badge-xs tabular-nums">{{ $unread_count }}</span>
        @endif
    </button>

    <div tabindex="-1" class="dropdown-content z-40 mt-2 w-80 max-w-[calc(100vw-2rem)] rounded-box border border-base-300 bg-base-100 shadow-lg">
        <div class="flex items-center justify-between border-b border-base-300 px-4 py-3">
            <p class="text-sm font-semibold">Notifications</p>
            @if ($unread_count > 0)
                <form action="/notifications/read-all" method="post">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-ghost btn-xs">Mark all as read</button>
                </form>
            @endif
        </div>

        @if ($notifications->isEmpty())
            <p class="px-4 py-8 text-center text-sm text-base-content/60">You're all caught up.</p>
        @else
            <div class="max-h-96 overflow-y-auto">
                @foreach (['New' => $unread, 'Earlier' => $read] as $group => $items)
                    @if ($items->isNotEmpty())
                        <p class="px-4 pb-1 pt-3 text-xs font-semibold uppercase tracking-wider text-base-content/50">{{ $group }}</p>
                        <ul>
                            @foreach ($items as $notification)
                                <li class="flex items-start gap-3 px-4 py-2 hover:bg-base-200">
                                    <span @class(['mt-1.5 size-2 shrink-0 rounded-full', 'bg-primary' => ! $notification->read_at, 'bg-transparent' => $notification->read_at])></span>
                                    <div class="min-w-0 flex-1">
                                        <p @class(['text-sm', 'font-medium' => ! $notification->read_at, 'text-base-content/70' => $notification->read_at])>
                                            {{ $notification->data['message'] }}
                                        </p>
                                        <p class="text-xs text-base-content/50">{{ $notification->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="flex shrink-0 gap-1">
                                        @unless ($notification->read_at)
                                            <form action="/notifications/{{ $notification->id }}/read" method="post">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-ghost btn-xs btn-square" aria-label="Mark as read">
                                                    <x-lucide-check class="size-4" />
                                                </button>
                                            </form>
                                        @endunless
                                        <form action="/notifications/{{ $notification->id }}" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-ghost btn-xs btn-square text-error" aria-label="Delete notification">
                                                <x-lucide-trash-2 class="size-4" />
                                            </button>
                                        </form>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</div>
