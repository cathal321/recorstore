<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
  </head>
  <body>
    <form action="{{ route('listitem') }}" method = "post">
        @csrf
        <div>
            <input type="text" name="title" placeholder="Enter Title">
        </div>
        <div>
            <input type="text" name="artist" placeholder="Enter Artist">
        </div>
        <div>
            <input type="text" name="condition" placeholder="Enter Condition">
        </div>
         <div>
            <input type="decimal" name="price" placeholder="Enter Price">
        </div>
          <div>
            <input type="submit" name="submit" value="List Item">
        </div>
        
    </form>
  </body>
</html>

<style>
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