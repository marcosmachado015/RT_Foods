@extends('layouts.app')

@section('title', $title)
@section('subtitle', $subtitle ?? 'Módulo em desenvolvimento')

@section('content')

    <div class="card placeholder">

        <div class="icon-box">
            <x-icon :name="$icon ?? 'construction'" :size="30" />
        </div>

        <h2>{{ $title }}</h2>

        <p>
            Esta tela ainda está em construção e
            ficará disponível nas próximas etapas do sistema.
        </p>

        <a href="{{ route('dashboard') }}" class="btn-outline">
            <x-icon name="arrow-left" :size="16" />
            Voltar ao Dashboard
        </a>

    </div>

@endsection
