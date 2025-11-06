<!DOCTYPE html>
<html lang="en">
<head>
  <title> Modern Home  Customer Contact  </title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


  <style>
 td {
    padding-top: 5px;
    padding-bottom: 5px;

    padding-left: 20px;
    padding-right: 20px;
}

.card{
    padding: 50px;
    background-color: #FFFAFA;
}

.left-coloum{
    font-size: 16px;
    font-weight:800;
    font-family: 'Georgia', serif;
}

</style>


</head>
<body>

<div class="container my-1">
    <div class="card">
        <h2>New Contact </h2>
        <p><strong>Name:</strong> {{ $data['name'] }}</p>
        <p><strong>Email:</strong> {{ $data['email'] }}</p>
        <p><strong>Subject:</strong> {{ $data['subject'] }}</p>
        <p><strong>Message:</strong><br>{{ $data['description'] }}</p>
    </div>
</div>

</body>
</html>
