@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2 class="mt-4">My Recipes</h2>
            <a href="/recipes/create" class="btn btn-primary mb-3">Add New Recipe</a>
            
            @if(count($recipes) > 0)
                <div class="row">
                    @foreach($recipes as $recipe)
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $recipe->name }}</h5>
                                    <p class="card-text">{{ $recipe->description }}</p>
                                    
                                    <a href="/recipes/{{ $recipe->id }}" class="btn btn-info btn-sm">View</a>
                                    <a href="/recipes/{{ $recipe->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
                                    <form method="POST" action="/recipes/{{ $recipe->id }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" >Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p>No recipes yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection