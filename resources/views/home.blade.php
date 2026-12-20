
<!DOCTYPE html>
<div class="main">
    <h1 class="test">Record Store</h1>
    <ul>
        @foreach ($records as $record)
            <p>{{ $record->artist }} - {{ $record->title }} ({{ $record->condition }}) - £{{ $record->price }} </p>
        @endforeach
</div>

<div class="list">
    <button onclick="myFunction()">List an Item</button>
</div>
</html>

<style>

    .list{
        text-align: center;
    }
    .main {
        text-align: center;
        margin-top: 50px;
        color: #b8b8b8;
    }
    .test {
        font-size: 36px;
        font-weight: bold;
        color: #ffffff;
    }


body{
  background-color: #222222;
}

</style>