@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2 class="mt-4">{{ $recipe->name }}</h2>
            
            <div class="mb-3">
                <a href="/recipes/{{ $recipe->id }}/edit" class="btn btn-warning">Edit</a>
                <a href="/recipes" class="btn btn-secondary">Back</a>
            </div>
            
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Description</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">{{ $recipe->description }}</p>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Ingredients</h5>
                </div>
                <div class="card-body">
                    <p class="card-text" style="white-space: pre-line;">{{ $recipe->ingredients }}</p>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Instructions</h5>
                </div>
                <div class="card-body">
                    <p class="card-text" style="white-space: pre-line;">{{ $recipe->instructions }}</p>
                </div>
            </div>
            
            <form method="POST" action="/recipes/{{ $recipe->id }}" class="mt-3">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete Recipe</button>
            </form> 
        </div>
    </div>
</div>
@endsection