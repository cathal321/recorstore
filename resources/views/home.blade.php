<!DOCTYPE html>
<div>
    <h1>Record Store</h1>
    <ul>
        @foreach ($records as $record)
            <li>{{ $record->artist }} - {{ $record->title }} ({{ $record->condition }}) - ${{ $record->price }}</li>
        @endforeach
</div>
</html>