@extends('layouts.app')

@section('title', 'Главная страница')

@section('content')
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Новости</h1>

            @if($news->count() > 0)
                @foreach($news as $item)
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->title }}</h5>
                            <p class="card-text">{{ $item->text }}</p>
                            <small class="text-muted">
                                <i class="fas fa-calendar"></i>
                                {{ $item->created_at->format('d.m.Y H:i') }}
                            </small>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    Новости отсутствуют
                </div>
            @endif
        </div>
    </div>
@endsection
