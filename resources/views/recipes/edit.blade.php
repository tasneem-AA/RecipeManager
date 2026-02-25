@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2 class="mt-4">Edit Recipe</h2>
            

            <form method="POST" action="/recipes/{{ $recipe->id }}">
                @csrf
                @method('PUT')
                
                <div class="form-group mb-3">
                    <label for="name">Recipe Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $recipe->name) }}" required>
                </div>
                
                <div class="form-group mb-3">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description', $recipe->description) }}</textarea>
                </div>
                
                <div class="form-group mb-3">
                    <label for="ingredients">Ingredients</label>
                    <textarea class="form-control" id="ingredients" name="ingredients" rows="3" required>{{ old('ingredients', $recipe->ingredients) }}</textarea>
                    </div>
                
                <div class="form-group mb-3">
                    <label for="instructions">Instructions</label>
                    <textarea class="form-control" id="instructions" name="instructions" rows="3" required>{{ old('instructions', $recipe->instructions) }}</textarea>
                     </div>
                
                <button type="submit" class="btn btn-primary">Update Recipe</button>
                <a href="/recipes" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection