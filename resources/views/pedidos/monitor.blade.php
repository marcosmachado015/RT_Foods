@extends('layouts.app')

@section('title', 'Monitor de Pedidos')
@section('subtitle', 'Acompanhamento em tempo real • Pedidos em andamento')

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

                        <article class="order-card">

                            <div class="order-customer">
                                <x-icon name="user" :size="17" />
                                {{ $order['customer'] }}
                            </div>

                            <div class="order-label">Pedido</div>
                            <div class="order-text">{{ $order['items'] }}</div>

                            <div class="order-label">Horário do Pedido</div>
                            <div class="order-time">
                                <x-icon name="timer" :size="14" />
                                {{ $order['time'] }}
                                <span class="order-meta">
                                    #{{ $order['id'] }} • {{ $order['type'] }}
                                </span>
                            </div>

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
