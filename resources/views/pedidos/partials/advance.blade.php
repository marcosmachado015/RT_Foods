{{--
    Botão para avançar o status do pedido.
    Quando o próximo passo é "Saiu para entrega", mostra a lista de motoboys ativos.
    Uso: @include('pedidos.partials.advance', ['order' => $order, 'couriers' => $couriers, 'inline' => false])
--}}
@if ($order->next_action_label)
    @php $toDelivery = $order->nextStatus() === 'entrega'; @endphp

    <form method="POST" action="{{ route('pedidos.avancar', $order) }}"
          class="{{ ($inline ?? false) ? 'advance-inline' : 'order-advance' }}">
        @csrf
        @method('PATCH')

        @if ($toDelivery)
            @if ($couriers->isNotEmpty())
                <select name="courier_id" class="courier-select" title="Motoboy da entrega">
                    @if ($couriers->count() > 1)
                        <option value="">Motoboy...</option>
                    @endif
                    @foreach ($couriers as $courier)
                        <option value="{{ $courier->id }}">{{ $courier->name }}</option>
                    @endforeach
                </select>
            @else
                <a href="{{ route('equipe.index') }}" class="courier-empty" title="Marque 'Faz entregas' no cadastro da Equipe">
                    Nenhum motoboy ativo
                </a>
            @endif
        @endif

        <button type="submit" class="{{ ($inline ?? false) ? 'btn-secondary btn-sm' : '' }}" title="Avançar status">
            @if ($toDelivery)<x-icon name="bike" :size="14" />@endif
            {{ $order->next_action_label }} →
        </button>
    </form>
@endif
