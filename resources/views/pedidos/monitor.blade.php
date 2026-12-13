@extends('layouts.app')

@section('title', 'Monitor de Pedidos')
@section('subtitle', 'Acompanhamento em tempo real • Atualiza a cada 30 segundos')

@section('content')

    <section class="kanban">

        @foreach ($columns as $column)

            <div class="kanban-col">

                <div class="kanban-head">
                    <div class="icon-box {{ $column['style'] }}">
                        <x-icon :name="$column['icon']" />
                    </div>

                    <div>
                        <h2>{{ $column['title'] }}</h2>
                        <p>{{ $column['subtitle'] }}</p>
                    </div>

                    <span class="kanban-count">{{ $column['orders']->count() }}</span>
                </div>

                <div class="kanban-list">

                    @forelse ($column['orders'] as $order)

                        @php
                            $minutes = (int) ($order->status_changed_at ?? $order->created_at)->diffInMinutes(now());
                        @endphp

                        <article class="order-card {{ $minutes >= 30 ? 'late' : '' }}">

                            <div class="order-customer">
                                <x-icon name="user" :size="17" />
                                {{ $order->customer_name }}
                                <span class="order-meta">#{{ $order->id }}</span>
                            </div>

                            <div class="order-label">Pedido</div>
                            <ul class="order-items">
                                @foreach ($order->items as $item)
                                    <li>
                                        {{ $item->summary }}
                                        @if ($item->notes)
                                            <em>Obs.: {{ $item->notes }}</em>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>

                            @if ($order->notes)
                                <div class="order-note">{{ $order->notes }}</div>
                            @endif

                            <div class="order-label">Horário do Pedido</div>
                            <div class="order-time">
                                <x-icon name="timer" :size="14" />
                                {{ $order->created_at->format('H:i') }}
                                <span class="elapsed">há {{ $minutes }} min</span>
                                <span class="order-meta">{{ $order->type_label }}</span>
                            </div>

                            @if ($order->next_action_label)
                                <form method="POST" action="{{ route('pedidos.avancar', $order) }}" class="order-advance">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit">{{ $order->next_action_label }} →</button>
                                </form>
                            @endif

                        </article>

                    @empty

                        <div class="kanban-empty">Nenhum pedido nesta etapa.</div>

                    @endforelse

                </div>

            </div>

        @endforeach

    </section>

@endsection

@push('scripts')
    <script>
        // Atualiza o monitor automaticamente a cada 30 segundos
        setTimeout(() => window.location.reload(), 30000);
    </script>
@endpush
