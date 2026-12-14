
<!DOCTYPE html>
<div class="main">
    <h1 class="test">Record Store</h1>
    <ul>
        @foreach ($records as $record)
            <li>{{ $record->artist }} - {{ $record->title }} ({{ $record->condition }}) - £{{ $record->price }}</li>
        @endforeach
</div>
</html>

<style>
    .main {
        text-align: center;
        margin-top: 50px;
        color: #000000;
    }
    .test {
        font-size: 36px;
        font-weight: bold;
        color: #ffffff;
    }


body{
  background-color: #303030;
}

</style>